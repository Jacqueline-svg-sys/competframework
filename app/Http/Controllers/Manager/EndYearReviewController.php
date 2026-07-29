<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\PerformancePlan;
use App\Notifications\EndYearSupervisorAssessmentCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EndYearReviewController extends Controller
{
    public function review(PerformancePlan $plan)
    {
        $this->authorizePlan($plan);

        abort_unless($plan->status === 'approved', 404, 'Target Setting has not been approved for this employee yet.');

        $plan->load('coreValues', 'targets.amendments.changedBy', 'ldObjectives', 'employee', 'cycle.ratingBands', 'cycle.phases.activeReopenings', 'attachments');

        return view('manager.performance.end-year-review', compact('plan'));
    }

    public function assessmentDraft(Request $request, PerformancePlan $plan)
    {
        $this->authorizePlan($plan);
        abort_unless($plan->isEndYearSupervisorEditable(), 403, 'This End-Year assessment is not currently editable.');

        $this->syncScores($plan, $request);

        return redirect()
            ->route('manager.performance.plans.end-year', $plan)
            ->with('success', 'Assessment draft saved.');
    }

    public function assessmentSubmit(Request $request, PerformancePlan $plan)
    {
        $this->authorizePlan($plan);
        abort_unless($plan->isEndYearSupervisorEditable(), 403, 'This End-Year assessment is not currently editable.');

        $this->syncScores($plan, $request);
        $plan->load('coreValues', 'targets', 'ldObjectives');

        if (! $plan->isEndYearSupervisorReadyToSubmit()) {
            return redirect()
                ->route('manager.performance.plans.end-year', $plan)
                ->with('error', 'Cannot submit: every Core Value, Target, and Learning & Development objective must have a supervisor score and comment before submission.');
        }

        $plan->update(['end_year_supervisor_submitted_at' => now()]);

        $plan->employee->user?->notify(new EndYearSupervisorAssessmentCompleted($plan));

        return redirect()
            ->route('manager.performance.plans.index')
            ->with('success', 'End-Year assessment submitted. It is now pending calibration.');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    private function syncScores(PerformancePlan $plan, Request $request): void
    {
        $validated = $request->validate([
            'core_values' => 'nullable|array',
            'core_values.*.id' => 'required|integer|exists:performance_plan_core_values,id',
            'core_values.*.score' => 'nullable|numeric|in:0,0.5,1,1.5,2',
            'core_values.*.comment' => 'nullable|string',

            'targets' => 'nullable|array',
            'targets.*.id' => 'required|integer|exists:performance_plan_targets,id',
            'targets.*.score' => 'nullable|integer|min:0|max:200',
            'targets.*.comment' => 'nullable|string',

            'ld' => 'nullable|array',
            'ld.*.id' => 'required|integer|exists:performance_plan_ld_objectives,id',
            'ld.*.score' => 'nullable|integer|min:0|max:200',
            'ld.*.comment' => 'nullable|string',
        ]);

        foreach ($validated['core_values'] ?? [] as $row) {
            $plan->coreValues()->whereKey($row['id'])->update([
                'end_year_supervisor_score' => $row['score'] ?? null,
                'end_year_supervisor_comment' => $row['comment'] ?? null,
            ]);
        }

        foreach ($validated['targets'] ?? [] as $row) {
            $plan->targets()->whereKey($row['id'])->update([
                'end_year_supervisor_score' => $row['score'] ?? null,
                'end_year_supervisor_comment' => $row['comment'] ?? null,
            ]);
        }

        foreach ($validated['ld'] ?? [] as $row) {
            $plan->ldObjectives()->whereKey($row['id'])->update([
                'end_year_supervisor_score' => $row['score'] ?? null,
                'end_year_supervisor_comment' => $row['comment'] ?? null,
            ]);
        }
    }

    private function authorizePlan(PerformancePlan $plan): void
    {
        abort_if($plan->employee->manager_id !== Auth::id(), 403, 'This plan does not belong to your team.');
    }
}
