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

class AssessmentController extends Controller
{
    // ── Resolve the current manager's Employee record (if any) ──
    //
    // employees.manager_id is a User FK (→ users.id).
    // Auth::id() is the User ID of whoever is logged in.
    // So the correct query is always:
    //
    //   Employee::where('manager_id', Auth::id())
    //
    // If your database has rows where manager_id was accidentally
    // set to the manager's *Employee* ID instead of their *User* ID,
    // the fallback below will also catch those rows.
    //
    private function getManagerEmployees(): \Illuminate\Database\Eloquent\Collection
    {
        $user = Auth::user();

        // Primary lookup: manager_id = users.id  (correct FK)
        $employees = Employee::where('manager_id', $user->id)
            ->with(['department', 'subsidiary'])
            ->get();

        // Fallback: manager_id was saved as the manager's Employee.id
        // (common data-entry mistake). Merge without duplicates.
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

    // ── index: list all employees under this manager ────────────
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

    // ── edit: show manager assessment form for an employee ──────
    public function edit(Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $hasSelfAssessment = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->exists();

        abort_if(!$hasSelfAssessment, 403, 'Employee has not submitted a self-assessment yet.');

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

    // ── update: store / update manager assessment ────────────────
    public function update(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $request->validate([
            'scores'       => 'required|array',
            'scores.*'     => 'nullable|integer|min:0|max:5',
            'activities'   => 'nullable|array',
            'activities.*' => 'nullable|string|max:500',
        ]);

        foreach ($request->scores as $competencyId => $score) {
            if (is_null($score)) continue;

            CompetencyAssessment::updateOrCreate(
                [
                    'employee_id'   => $employee->id,
                    'competency_id' => $competencyId,
                    'assessor_type' => 'manager',
                ],
                [
                    'assessment_score'     => $score,
                    'recommended_activity' => $request->activities[$competencyId] ?? null,
                    'assessed_by'          => Auth::id(),
                    'assessed_at'          => now(),
                ]
            );
        }

        return redirect()->route('manager.assessments.index')
            ->with('success', "Assessment for {$employee->full_name} submitted successfully.");
    }

    // ── aiSuggest: AI activity suggestion ───────────────────────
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

        // Extract variables first — PHP does not allow ?? inside heredoc interpolation
        $promptName      = $employee->full_name;
        $promptTitle     = $employee->job_title  ?? 'N/A';
        $promptGrade     = $employee->job_grade   ?? 'N/A';
        $promptComp      = $competency->name;
        $promptRequired  = $required              ?? 'N/A';
        $promptSelf      = $selfScore             ?? 'N/A';
        $promptManager   = $request->manager_score ?? 'N/A';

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

    // ── report: side-by-side self vs manager results ─────────────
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

    // ── export ───────────────────────────────────────────────────
    public function export(Employee $employee = null)
    {
        if ($employee) {
            $this->authorizeEmployee($employee);
            $employees = collect([$employee]);
        } else {
            $employees = $this->getManagerEmployees();
        }

        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $data = $employees->map(function ($emp) use ($competencies) {
            $profile = CompetencyProfile::where('job_grade', $emp->job_grade)
                ->pluck('required_score', 'competency_id');

            $selfAssessments = CompetencyAssessment::where('employee_id', $emp->id)
                ->self()
                ->get()
                ->keyBy('competency_id');

            $managerAssessments = CompetencyAssessment::where('employee_id', $emp->id)
                ->manager()
                ->get()
                ->keyBy('competency_id');

            return [
                'employee'           => $emp,
                'profile'            => $profile,
                'selfAssessments'    => $selfAssessments,
                'managerAssessments' => $managerAssessments,
                'competencies'       => $competencies,
            ];
        });

        return view('manager.assessments.export', compact('data', 'competencies'));
    }

    // ── Authorization helper ─────────────────────────────────────
    //
    // Checks both FK conventions: manager_id = User ID (correct)
    // and manager_id = Employee ID (legacy fallback).
    //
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