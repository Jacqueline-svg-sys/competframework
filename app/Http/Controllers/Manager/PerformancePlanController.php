<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformancePlan;
use App\Models\PerformancePlanLdObjective;
use App\Models\PerformancePlanTarget;
use App\Notifications\PerformancePlanApproved;
use App\Notifications\PerformancePlanReturned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformancePlanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $employeeIds = Employee::where('manager_id', $user->id)->pluck('id');

        $plans = PerformancePlan::with(['employee', 'cycle.phases.activeReopenings'])
            ->whereIn('employee_id', $employeeIds)
            ->latest('submitted_at')
            ->get();

        return view('manager.performance.index', compact('plans'));
    }

    public function review(PerformancePlan $plan)
    {
        $this->authorizePlan($plan);

        $plan->load('coreValues', 'targets', 'ldObjectives', 'employee', 'cycle');

        return view('manager.performance.review', compact('plan'));
    }

    public function approve(PerformancePlan $plan)
    {
        $this->authorizePlan($plan);

        abort_unless($plan->status === 'submitted', 422, 'This plan is not awaiting approval.');

        $plan->load('targets', 'ldObjectives');

        if (! $plan->isReadyToSubmit()) {
            $cycle = $plan->cycle;

            return redirect()
                ->route('manager.performance.plans.review', $plan)
                ->with('error', sprintf(
                    'Cannot approve: Individual Targets total %d%% (need exactly %d%%), Learning & Development totals %d%% (need exactly %d%%), and there are %d target(s) (need %s%s). Edit the targets/L&D below or return the plan to the employee.',
                    $plan->targetsWeightTotal(),
                    $cycle->individual_targets_weight,
                    $plan->ldWeightTotal(),
                    $cycle->ld_weight,
                    $plan->targets->count(),
                    $cycle->min_targets ? "at least {$cycle->min_targets}" : 'any number',
                    $cycle->max_targets ? " and at most {$cycle->max_targets}" : ''
                ));
        }

        $plan->update(['status' => 'approved', 'approved_at' => now()]);

        $plan->employee->user?->notify(new PerformancePlanApproved($plan));

        return redirect()
            ->route('manager.performance.plans.index')
            ->with('success', 'Plan approved.');
    }

    public function returnPlan(Request $request, PerformancePlan $plan)
    {
        $this->authorizePlan($plan);

        abort_unless($plan->status === 'submitted', 422, 'This plan is not awaiting approval.');

        $validated = $request->validate([
            'supervisor_comments' => 'required|string',
        ]);

        $plan->update([
            'status' => 'returned',
            'supervisor_comments' => $validated['supervisor_comments'],
        ]);

        $plan->employee->user?->notify(new PerformancePlanReturned($plan));

        return redirect()
            ->route('manager.performance.plans.index')
            ->with('success', 'Plan returned to employee for amendment.');
    }

    // =========================================================================
    // Individual Performance Targets — granular CRUD, submitted plans only
    // =========================================================================

    public function storeTarget(Request $request, PerformancePlan $plan)
    {
        $this->authorizeEditablePlan($plan);

        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('manager.performance.plans.review', $plan)->with('error', $error);
        }

        $plan->targets()->create($validated + ['sort_order' => $plan->targets()->count()]);

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Target added.');
    }

    public function updateTarget(Request $request, PerformancePlan $plan, PerformancePlanTarget $target)
    {
        $this->authorizeEditablePlan($plan);

        abort_if($target->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'], $target)) {
            return redirect()->route('manager.performance.plans.review', $plan)->with('error', $error);
        }

        $target->update($validated);

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Target updated.');
    }

    public function destroyTarget(PerformancePlan $plan, PerformancePlanTarget $target)
    {
        $this->authorizeEditablePlan($plan);

        abort_if($target->performance_plan_id !== $plan->id, 404);

        $target->delete();

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Target removed.');
    }

    // =========================================================================
    // Learning & Development — granular CRUD, submitted plans only
    // =========================================================================

    public function storeLd(Request $request, PerformancePlan $plan)
    {
        $this->authorizeEditablePlan($plan);

        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('manager.performance.plans.review', $plan)->with('error', $error);
        }

        $plan->ldObjectives()->create($validated + ['sort_order' => $plan->ldObjectives()->count()]);

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Learning & Development objective added.');
    }

    public function updateLd(Request $request, PerformancePlan $plan, PerformancePlanLdObjective $ld)
    {
        $this->authorizeEditablePlan($plan);

        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'], $ld)) {
            return redirect()->route('manager.performance.plans.review', $plan)->with('error', $error);
        }

        $ld->update($validated);

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Learning & Development objective updated.');
    }

    public function destroyLd(PerformancePlan $plan, PerformancePlanLdObjective $ld)
    {
        $this->authorizeEditablePlan($plan);

        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $ld->delete();

        return redirect()
            ->route('manager.performance.plans.review', $plan)
            ->with('success', 'Learning & Development objective removed.');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    private function authorizeEditablePlan(PerformancePlan $plan): void
    {
        $this->authorizePlan($plan);

        abort_unless($plan->isEditableByManager(), 422, 'This plan is not awaiting your review.');
    }

    private function validateTargetFields(Request $request): array
    {
        return $request->validate([
            'key_performance_area' => 'required|string|max:255',
            'objective' => 'nullable|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    private function validateLdFields(Request $request): array
    {
        return $request->validate([
            'learning_need' => 'required|string|max:255',
            'development_activity' => 'nullable|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    /**
     * Individual Targets must never total more than the cycle's cap (IPT-06)
     * — checked as each target is added/edited so the manager gets
     * immediate feedback, not just a rejection at submission time.
     */
    private function targetWeightCapError(PerformancePlan $plan, int $newWeight, ?PerformancePlanTarget $excluding = null): ?string
    {
        $cap = $plan->cycle->individual_targets_weight;
        $existingTotal = $plan->targetsWeightTotal() - ($excluding?->weight ?? 0);
        $prospectiveTotal = $existingTotal + $newWeight;

        if ($prospectiveTotal > $cap) {
            return "Cannot save: total Individual Target weight would be {$prospectiveTotal}%, exceeding the {$cap}% cap for this cycle.";
        }

        return null;
    }

    /**
     * Learning & Development objectives must never total more than the
     * cycle's cap (LND-01) — checked as each objective is added/edited so
     * the manager gets immediate feedback, not just a rejection at
     * submission time.
     */
    private function ldWeightCapError(PerformancePlan $plan, int $newWeight, ?PerformancePlanLdObjective $excluding = null): ?string
    {
        $cap = $plan->cycle->ld_weight;
        $existingTotal = $plan->ldWeightTotal() - ($excluding?->weight ?? 0);
        $prospectiveTotal = $existingTotal + $newWeight;

        if ($prospectiveTotal > $cap) {
            return "Cannot save: total Learning & Development weight would be {$prospectiveTotal}%, exceeding the {$cap}% cap for this cycle.";
        }

        return null;
    }

    private function authorizePlan(PerformancePlan $plan): void
    {
        abort_if($plan->employee->manager_id !== Auth::id(), 403, 'This plan does not belong to your team.');
    }
}
