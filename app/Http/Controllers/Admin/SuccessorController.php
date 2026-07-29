<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CriticalRole;
use App\Models\Employee;
use App\Models\Successor;
use Illuminate\Http\Request;

class SuccessorController extends Controller
{
    public function index()
    {
        $successors = Successor::with(['criticalRole', 'employee'])
            ->latest()
            ->paginate(10);

        return view('admin.successors.index', compact('successors'));
    }

    public function create()
    {
        $roles = $this->criticalRoleOptions();
        $jobGrades = $this->jobGradeOptions();
        $jobTitles = $this->jobTitleOptions();

        return view('admin.successors.create', [
            'roles' => $roles,
            'employees' => collect(),
            'jobGrades' => $jobGrades,
            'jobTitles' => $jobTitles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateSuccessor($request);

        $successor = Successor::create($validated);

        return redirect()
            ->route('admin.successors.assess', $successor)
            ->with('success', 'Successor added. Now score their readiness for this role.');
    }

    public function edit(Successor $successor)
    {
        $roles = $this->criticalRoleOptions();
        $jobGrades = $this->jobGradeOptions();
        $jobTitles = $this->jobTitleOptions();

        // Preserve the current role selection even if it's no longer critical.
        if ($successor->criticalRole && ! $roles->contains('id', $successor->critical_role_id)) {
            $roles->push($successor->criticalRole);
        }

        $employees = $successor->criticalRole
            ? Employee::where('job_title', $successor->criticalRole->job_title)->orderBy('first_name')->get()
            : collect();

        // Preserve the current selection even if they no longer match the role's job title.
        if ($successor->employee && ! $employees->contains('id', $successor->employee_id)) {
            $employees->push($successor->employee);
        }

        return view('admin.successors.edit', compact('successor', 'roles', 'employees', 'jobGrades', 'jobTitles'));
    }

    public function update(Request $request, Successor $successor)
    {
        $validated = $this->validateSuccessor($request);

        $successor->update($validated);

        return redirect()
            ->route('admin.successors.index')
            ->with('success', 'Successor updated successfully.');
    }

    public function show(Successor $successor)
    {
        $successor->load(['criticalRole', 'employee', 'competencyScores', 'submittedForApprovalBy', 'approvedBy']);
        $assessment = $successor->readinessAssessment();

        return view('admin.successors.show', compact('successor', 'assessment'));
    }

    public function assess(Successor $successor)
    {
        if ($successor->isApproved()) {
            return redirect()
                ->route('admin.successors.show', $successor)
                ->with('error', 'This record is approved. Reopen it before making changes.');
        }

        if (! $successor->target_job_grade) {
            return redirect()
                ->route('admin.successors.edit', $successor)
                ->with('error', 'Set a target job grade for this successor before assessing them.');
        }

        $successor->load(['criticalRole', 'employee', 'competencyScores']);
        $competencies = $successor->requiredCompetencies();
        $existingScores = $successor->competencyScores->pluck('score', 'competency_id');
        $existingInterventions = $successor->competencyScores->pluck('intervention', 'competency_id');
        $existingTargetYears = $successor->competencyScores->pluck('target_year', 'competency_id');
        $existingTargetMonths = $successor->competencyScores->pluck('target_month', 'competency_id');
        $assessment = $successor->readinessAssessment();

        return view('admin.successors.assess', compact(
            'successor', 'competencies', 'existingScores', 'existingInterventions',
            'existingTargetYears', 'existingTargetMonths', 'assessment'
        ));
    }

    // ── aiSuggestIntervention: return a single AI L&D intervention suggestion ───────
    public function aiSuggestIntervention(Request $request, Successor $successor)
    {
        $request->validate([
            'competency_id' => 'required|exists:competencies,id',
            'score' => 'nullable|integer|min:0|max:5',
        ]);

        $competency = Competency::findOrFail($request->competency_id);

        $required = CompetencyProfile::where('job_grade', $successor->target_job_grade)
            ->where('competency_id', $competency->id)
            ->value('required_score');

        $employeeName = $successor->employee?->full_name ?? 'N/A';
        $targetTitle = $successor->target_job_title ?? 'N/A';
        $targetGrade = $successor->target_job_grade ?? 'N/A';
        $compName = $competency->sub_competency;
        $requiredStr = $required ?? 'N/A';
        $scoreStr = $request->score ?? 'N/A';

        $prompt = <<<EOT
Employee: {$employeeName}
Target Role: {$targetTitle}, Grade: {$targetGrade}
Competency: {$compName}
Required Score: {$requiredStr}
Current Readiness Score: {$scoreStr}

Suggest ONE short, specific L&D (Learning & Development) intervention (max 10 words) to help this employee close the gap and become ready for the target role.
Return ONLY the intervention text, nothing else. No punctuation at the end.
EOT;

        $openAiClient = \OpenAI::factory()
            ->withApiKey(config('openai.api_key'))
            ->withHttpClient(new \GuzzleHttp\Client(['verify' => false]))
            ->make();

        $response = $openAiClient->chat()->create([
            'model' => 'gpt-4o',
            'max_tokens' => 30,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are an L&D advisor for succession planning. Return only a short intervention suggestion of maximum 10 words. No explanation, no punctuation at the end.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
        ]);

        $suggestion = trim($response->choices[0]->message->content);

        return response()->json(['suggestion' => $suggestion]);
    }

    public function storeAssessment(Request $request, Successor $successor)
    {
        abort_if($successor->isApproved(), 422, 'This record is approved. Reopen it before making changes.');

        $competencyIds = $successor->requiredCompetencies()->pluck('competency_id');

        $rules = [
            'notes' => 'nullable|string',
            'scores' => 'nullable|array',
            'interventions' => 'nullable|array',
            'target_year' => 'nullable|array',
            'target_month' => 'nullable|array',
        ];

        foreach ($competencyIds as $competencyId) {
            $rules["scores.{$competencyId}"] = 'nullable|integer|min:0|max:5';
            $rules["interventions.{$competencyId}"] = 'nullable|string|max:255';
            $rules["target_year.{$competencyId}"] = 'nullable|integer|min:2000|max:2100';
            $rules["target_month.{$competencyId}"] = 'nullable|integer|min:1|max:12';
        }

        $validated = $request->validate($rules);

        foreach ($validated['scores'] ?? [] as $competencyId => $score) {
            if ($score === null || $score === '') {
                continue;
            }

            $successor->competencyScores()->updateOrCreate(
                ['competency_id' => $competencyId],
                [
                    'score' => $score,
                    'intervention' => $validated['interventions'][$competencyId] ?? null,
                    'target_year' => $validated['target_year'][$competencyId] ?? null,
                    'target_month' => $validated['target_month'][$competencyId] ?? null,
                ]
            );
        }

        // Readiness is always derived from the scores just saved, never entered manually.
        $successor->unsetRelation('competencyScores');
        $computedReadiness = $successor->readinessAssessment()['suggestedReadiness'];

        // Admin can't approve their own assessment — saving always submits it to
        // the employee's manager in the same step. Only the manager can approve,
        // or reopen it later for admin to revise.
        $successor->update([
            'readiness' => $computedReadiness,
            'notes' => $validated['notes'] ?? null,
            'status' => Successor::STATUS_PENDING_APPROVAL,
            'submitted_for_approval_by' => auth()->id(),
            'submitted_for_approval_at' => now(),
        ]);

        return redirect()
            ->route('admin.successors.show', $successor)
            ->with('success', 'Readiness assessment saved and submitted for manager approval.');
    }

    public function destroy(Successor $successor)
    {
        $successor->delete();

        return redirect()
            ->route('admin.successors.index')
            ->with('success', 'Successor removed successfully.');
    }

    private function validateSuccessor(Request $request): array
    {
        return $request->validate([
            'critical_role_id' => 'required|exists:critical_roles,id',
            'employee_id' => 'required|exists:employees,id',
            'target_job_title' => 'nullable|string|max:255',
            'target_job_grade' => 'nullable|string|max:255',
        ]);
    }

    private function criticalRoleOptions()
    {
        return CriticalRole::where('criticality_score', '>=', CriticalRole::CRITICAL_THRESHOLD)
            ->orderBy('job_title')
            ->get();
    }

    private function jobGradeOptions()
    {
        return CompetencyProfile::whereNotNull('job_grade')
            ->where('job_grade', '!=', '')
            ->distinct()
            ->orderBy('job_grade')
            ->pluck('job_grade');
    }

    private function jobTitleOptions()
    {
        return Employee::whereNotNull('job_title')
            ->where('job_title', '!=', '')
            ->distinct()
            ->orderBy('job_title')
            ->pluck('job_title');
    }
}
