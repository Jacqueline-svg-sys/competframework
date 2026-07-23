<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use App\Exports\EmployeesExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class CompetencyAssessmentController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')->get();
        return view('admin.assessments.index', compact('employees'));
    }

    public function edit(Employee $employee)
    {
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

        return view('admin.assessments.edit', compact(
            'employee', 'competencies', 'profile', 'selfAssessments', 'existing'
        ));
    }

    // Added 'assessment_cycle' to the updateOrCreate match keys, mirroring
    // Manager\AssessmentController::update(), so a new cycle creates a new
    // row instead of overwriting the last one, giving journey() a real
    // history to chart.
    public function update(Request $request, Employee $employee)
    {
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

        // Same cadence/logic as the manager side — keep in sync if the
        // cycle definition ever changes (e.g. quarterly -> yearly).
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

        return redirect()->route('admin.assessments.index')
            ->with('success', 'Assessment saved for ' . $employee->full_name);
    }

    // ── aiSuggest: return a single AI activity suggestion ───────
    public function aiSuggest(Request $request, Employee $employee)
    {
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

        $fullName    = $employee->full_name;
        $jobTitle    = $employee->job_title  ?? 'N/A';
        $jobGrade    = $employee->job_grade  ?? 'N/A';
        $compName    = $competency->name;
        $requiredStr = $required   ?? 'N/A';
        $selfStr     = $selfScore  ?? 'N/A';
        $managerStr  = $request->manager_score ?? 'N/A';

        $prompt = <<<EOT
Employee: {$fullName}
Job Title: {$jobTitle}, Grade: {$jobGrade}
Competency: {$compName}
Required Score: {$requiredStr}
Self Score: {$selfStr}
Manager Score: {$managerStr}

Suggest ONE short, specific learning activity (max 10 words) to help this employee improve this competency.
Return ONLY the activity text, nothing else. No punctuation at the end.
EOT;

        $openAiClient = \OpenAI::factory()
            ->withApiKey(config('openai.api_key'))
            ->withHttpClient(new \GuzzleHttp\Client(['verify' => false]))
            ->make();

        $response = $openAiClient->chat()->create([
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

    // ── journey: admin-facing competency history/timeline view. ──
    // Admin has no manager-scoping restriction, so any employee can be
    // viewed directly. Duplicated from Manager\AssessmentController::
    // buildJourneyView() (also duplicated in Employee\AssessmentController) —
    // if this logic drifts across the three, consider extracting it into a
    // shared trait/service.
    public function journey(Employee $employee)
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

        return view('admin.assessments.journey', compact(
            'employee', 'journey', 'snapshotByType', 'allCycles'
        ));
    }

    public function report(Employee $employee)
    {
        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $assessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->get()
            ->keyBy('competency_id');

        $rows = $competencies->map(function ($competency) use ($profile, $assessments) {
            $required   = $profile->get($competency->id, 0);
            $assessment = optional($assessments->get($competency->id))->assessment_score;
            $actual     = $assessment ?? 0;
            $gap        = $required - $actual;

            return [
                'competency' => $competency,
                'required'   => $required,
                'assessment' => $assessment,
                'actual'     => $actual,
                'gap'        => $gap,
                'activity'   => optional($assessments->get($competency->id))->recommended_activity,
            ];
        });

        return view('admin.reports.show', compact(
            'employee', 'competencies', 'profile', 'assessments', 'rows'
        ));
    }

    public function export(Request $request)
    {
        $filters = $request->only([
            'subsidiary_id',
            'company_id',
            'department_id',
            'job_grade',
        ]);

        return Excel::download(
            new EmployeesExport($filters),
            'employees_' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }
}