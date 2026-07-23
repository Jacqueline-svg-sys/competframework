<?php
// app/Http/Controllers/Manager/AssessmentController.php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenAI\Laravel\Facades\OpenAI;
use App\Notifications\ManagerAssessmentCompleted;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ManagerEmployeesExport;

class AssessmentController extends Controller
{
    private function getManagerEmployees(): \Illuminate\Database\Eloquent\Collection
    {
        $user = Auth::user();

        $employees = Employee::where('manager_id', $user->id)
            ->with(['department', 'subsidiary'])
            ->get();

        if ($employees->isEmpty()) {
            $managerEmployee = Employee::where('user_id', $user->id)->first();

            if ($managerEmployee) {
                $employees = Employee::where('manager_id', $managerEmployee->id)
                    ->with(['department', 'subsidiary'])
                    ->get();
            }
        }

        return $employees;
    }

    // ── index ────────────────────────────────────────────────────
    public function index()
    {
        $employees = $this->getManagerEmployees();

        $employees->each(function ($emp) {
            $emp->hasSelfAssessment = CompetencyAssessment::where('employee_id', $emp->id)
                ->self()
                ->exists();

            $emp->managerHasAssessed = CompetencyAssessment::where('employee_id', $emp->id)
                ->manager()
                ->exists();
        });

        return view('manager.assessments.index', compact('employees'));
    }

    // ── edit ─────────────────────────────────────────────────────
    public function edit(Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $hasSelfAssessment = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->exists();

        // Redirect back with a friendly message instead of a raw 403
        if (!$hasSelfAssessment) {
            return redirect()->route('manager.assessments.index')
                ->with('error', 'This employee has not submitted a self-assessment yet.');
        }

        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->get()
            ->keyBy('competency_id');

        $selfAssessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->get()
            ->keyBy('competency_id');

        $existing = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->get()
            ->keyBy('competency_id');

        return view('manager.assessments.edit', compact(
            'employee', 'competencies', 'profile', 'selfAssessments', 'existing'
        ));
    }

    // ── update ───────────────────────────────────────────────────
    // Added 'assessment_cycle' to the updateOrCreate match keys so a new
    // cycle creates a new row instead of overwriting the last one, giving
    // us a real history to chart in journey().
    public function update(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $request->validate([
            'scores'            => 'required|array',
            'scores.*'          => 'nullable|integer|min:0|max:5',
            'activities'        => 'nullable|array',
            'activities.*'      => 'nullable|string|max:500',
            'target_year'       => 'nullable|array',
            'target_year.*'     => 'nullable|integer|min:2000|max:2100',
            'target_month'      => 'nullable|array',
            'target_month.*'    => 'nullable|integer|min:1|max:12',
        ]);

        // Define how a "cycle" is calculated. Quarterly shown here — change
        // to yearly/half-yearly to match your actual review cadence. Cast
        // to (int) since ceil() returns a float in PHP.
        $cycle = now()->year . '-Q' . (int) ceil(now()->month / 3);

        foreach ($request->scores as $competencyId => $score) {
            if (is_null($score)) continue;

            CompetencyAssessment::updateOrCreate(
                [
                    'employee_id'      => $employee->id,
                    'competency_id'    => $competencyId,
                    'assessor_type'    => 'manager',
                    'assessment_cycle' => $cycle,
                ],
                [
                    'assessment_score'     => $score,
                    'recommended_activity' => $request->activities[$competencyId] ?? null,
                    'target_year'          => $request->input("target_year.{$competencyId}"),
                    'target_month'         => $request->input("target_month.{$competencyId}"),
                    'assessed_by'          => Auth::id(),
                    'assessed_at'          => now(),
                ]
            );
        }

        $employeeUser = \App\Models\User::find($employee->user_id);
        if ($employeeUser) {
            $employeeUser->notify(new ManagerAssessmentCompleted($employee));
        }

        return redirect()->route('manager.assessments.index')
            ->with('success', "Assessment for {$employee->full_name} submitted successfully.");
    }

    // ── aiSuggest ────────────────────────────────────────────────
    public function aiSuggest(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $request->validate([
            'competency_id' => 'required|exists:competencies,id',
            'manager_score' => 'nullable|integer|min:0|max:5',
        ]);

        $competency = Competency::findOrFail($request->competency_id);

        $selfScore = CompetencyAssessment::where('employee_id', $employee->id)
            ->where('competency_id', $competency->id)
            ->self()
            ->value('assessment_score');

        $required = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->where('competency_id', $competency->id)
            ->value('required_score');

        $promptName     = $employee->full_name;
        $promptTitle    = $employee->job_title   ?? 'N/A';
        $promptGrade    = $employee->job_grade    ?? 'N/A';
        $promptComp     = $competency->name;
        $promptRequired = $required               ?? 'N/A';
        $promptSelf     = $selfScore              ?? 'N/A';
        $promptManager  = $request->manager_score ?? 'N/A';

        $prompt = <<<EOT
Employee: {$promptName}
Job Title: {$promptTitle}, Grade: {$promptGrade}
Competency: {$promptComp}
Required Score: {$promptRequired}
Self Score: {$promptSelf}
Manager Score: {$promptManager}

Suggest ONE short, specific learning activity (max 10 words) to help this employee improve this competency.
Return ONLY the activity text, nothing else. No punctuation at the end.
EOT;

        $response = OpenAI::chat()->create([
            'model'      => 'gpt-4o',
            'max_tokens' => 30,
            'messages'   => [
                [
                    'role'    => 'system',
                    'content' => 'You are a competency development advisor. Return only a short learning activity suggestion of maximum 10 words. No explanation, no punctuation at the end.',
                ],
                [
                    'role'    => 'user',
                    'content' => $prompt,
                ],
            ],
        ]);

        $suggestion = trim($response->choices[0]->message->content);

        return response()->json(['suggestion' => $suggestion]);
    }

    // ── report ───────────────────────────────────────────────────
    public function report(Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $selfAssessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->with('assessor')
            ->get()
            ->keyBy('competency_id');

        $managerAssessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->with('assessor')
            ->get()
            ->keyBy('competency_id');

        $gaps = $competencies->mapWithKeys(function ($competency) use ($profile, $selfAssessments, $managerAssessments) {
            $required     = $profile->get($competency->id);
            $selfModel    = $selfAssessments->get($competency->id);
            $managerModel = $managerAssessments->get($competency->id);
            $selfScore    = $selfModel?->assessment_score;
            $managerScore = $managerModel?->assessment_score;
            $gap          = (!is_null($required) && !is_null($managerScore))
                                ? ($required - $managerScore)
                                : null;

            return [
                $competency->id => [
                    'competency'    => $competency,
                    'required'      => $required,
                    'self_model'    => $selfModel,
                    'self_score'    => $selfScore,
                    'manager_model' => $managerModel,
                    'manager_score' => $managerScore,
                    'gap'           => $gap,
                    'activity'      => $managerModel?->recommended_activity,
                    'assessed_at'   => $managerModel?->assessed_at,
                ],
            ];
        });

        $lastAssessed = $managerAssessments
            ->filter(fn($a) => !is_null($a->assessed_at))
            ->sortByDesc('assessed_at')
            ->first();

        return view('manager.assessments.results', compact(
            'employee',
            'competencies',
            'profile',
            'selfAssessments',
            'managerAssessments',
            'gaps',
            'lastAssessed'
        ));
    }

    // ── journey ──────────────────────────────────────────────────
    // Manager-facing entry point for the competency history/timeline view.
    public function journey(Employee $employee)
    {
        $this->authorizeEmployee($employee);

        return $this->buildJourneyView($employee);
    }

    // Shared builder so both manager and employee routes stay in sync.
    // Employee\AssessmentController::buildJourneyView() duplicates this —
    // if this logic drifts, consider extracting it into a shared
    // trait/service consumed by both controllers.
    private function buildJourneyView(Employee $employee)
    {
        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $required = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $history = CompetencyAssessment::where('employee_id', $employee->id)
            ->whereIn('assessor_type', ['self', 'manager'])
            ->whereNotNull('assessment_cycle')
            ->orderBy('assessment_cycle')
            ->get()
            ->groupBy('competency_id');

        // All cycles that appear anywhere in this employee's history, sorted.
        $allCycles = $history->flatten()
            ->pluck('assessment_cycle')
            ->unique()
            ->sort()
            ->values();

        // Per-competency data: current snapshot + full timeline series.
        $journey = $competencies->map(function ($competency) use ($history, $required, $allCycles) {
            $rows = $history->get($competency->id, collect())->groupBy('assessment_cycle');

            $selfSeries    = [];
            $managerSeries = [];
            foreach ($allCycles as $cycle) {
                $cycleRows = $rows->get($cycle, collect());
                $selfSeries[]    = $cycleRows->firstWhere('assessor_type', 'self')?->assessment_score;
                $managerSeries[] = $cycleRows->firstWhere('assessor_type', 'manager')?->assessment_score;
            }

            // Latest manager score = current standing, for the snapshot chart.
            $latestManagerScore = collect($managerSeries)->filter(fn($v) => !is_null($v))->last();

            return [
                'id'             => $competency->id,
                'name'           => $competency->sub_competency ?? $competency->name,
                'type'           => $competency->competency_type,
                'required'       => $required->get($competency->id),
                'latest_manager' => $latestManagerScore,
                'self_series'    => $selfSeries,
                'manager_series' => $managerSeries,
            ];
        });

        // Group snapshot data by competency_type for the radar/grouped bar view.
        $snapshotByType = $journey->groupBy('type');

        return view('manager.assessments.journey', compact(
            'employee', 'journey', 'snapshotByType', 'allCycles'
        ));
    }

    // ── export ───────────────────────────────────────────────────
    public function export(Request $request, ?Employee $employee = null)
    {
        if ($employee) {
            $this->authorizeEmployee($employee);
        }

        return Excel::download(
            new ManagerEmployeesExport($request, $employee),
            'employee-assessments-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    // ── Authorization helper ─────────────────────────────────────
    private function authorizeEmployee(Employee $employee): void
    {
        $user = Auth::user();

        $authorizedByUserId     = $employee->manager_id === $user->id;
        $managerEmployee        = Employee::where('user_id', $user->id)->first();
        $authorizedByEmployeeId = $managerEmployee && $employee->manager_id === $managerEmployee->id;

        abort_if(
            !$authorizedByUserId && !$authorizedByEmployeeId,
            403,
            'This employee is not under your supervision.'
        );
    }
}