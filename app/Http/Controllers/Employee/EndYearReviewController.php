<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceCycle;
use App\Models\PerformancePlan;
use App\Notifications\EndYearSelfAssessmentSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EndYearReviewController extends Controller
{
    public function show()
    {
        $employee = $this->employeeOrFail();
        $plan = $this->resolvePlan($employee);

        if ($plan) {
            $plan->load('coreValues', 'targets', 'ldObjectives', 'cycle.ratingBands', 'attachments');
        }

        return view('employee.performance.end-year', [
            'employee' => $employee,
            'plan' => $plan,
        ]);
    }

    public function saveDraft(Request $request)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        $this->syncScores($plan, $request);

        return redirect()
            ->route('employee.performance.end-year')
            ->with('success', 'Self-assessment draft saved.');
    }

    public function submit(Request $request)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        $this->syncScores($plan, $request);
        $plan->load('coreValues', 'targets', 'ldObjectives');

        if (! $plan->isEndYearSelfReadyToSubmit()) {
            return redirect()
                ->route('employee.performance.end-year')
                ->with('error', 'Cannot submit: every Core Value, Target, and Learning & Development objective must have an achievement score and comment before submission.');
        }

        $plan->update(['end_year_self_submitted_at' => now()]);

        $employee->manager?->notify(new EndYearSelfAssessmentSubmitted($plan));

        return redirect()
            ->route('employee.performance.end-year')
            ->with('success', 'Your End-Year self-assessment has been submitted to your supervisor.');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * More than one cycle can be status=active at once, so "current" is
     * whichever active cycle was created most recently. The employee's
     * End-Year plan lives in that cycle only — past cycles are for
     * reference only (see Employee\PerformanceHistoryController), not
     * something to pick between.
     */
    private function resolvePlan(Employee $employee): ?PerformancePlan
    {
        $cycle = PerformanceCycle::where('status', 'active')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        if (! $cycle) {
            return null;
        }

        $plan = PerformancePlan::with('cycle.phases.activeReopenings')
            ->where('employee_id', $employee->id)
            ->where('performance_cycle_id', $cycle->id)
            ->where('status', 'approved')
            ->first();

        if (! $plan) {
            return null;
        }

        return ($plan->isEndYearOpenFor($employee) || $plan->end_year_self_submitted_at) ? $plan : null;
    }

    private function editablePlanOrFail(Employee $employee): PerformancePlan
    {
        $plan = $this->resolvePlan($employee);

        abort_if(! $plan, 404, 'There is no open End-Year Review window for you right now.');

        $plan->load('coreValues', 'targets', 'ldObjectives');

        abort_unless($plan->isEndYearSelfEditable($employee), 403, 'This End-Year self-assessment is not currently editable.');

        return $plan;
    }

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
                'end_year_self_score' => $row['score'] ?? null,
                'end_year_self_comment' => $row['comment'] ?? null,
            ]);
        }

        foreach ($validated['targets'] ?? [] as $row) {
            $plan->targets()->whereKey($row['id'])->update([
                'end_year_self_score' => $row['score'] ?? null,
                'end_year_self_comment' => $row['comment'] ?? null,
            ]);
        }

        foreach ($validated['ld'] ?? [] as $row) {
            $plan->ldObjectives()->whereKey($row['id'])->update([
                'end_year_self_score' => $row['score'] ?? null,
                'end_year_self_comment' => $row['comment'] ?? null,
            ]);
        }
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
