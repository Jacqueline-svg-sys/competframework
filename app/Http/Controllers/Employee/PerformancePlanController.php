<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceCoreValueTemplate;
use App\Models\PerformanceCycle;
use App\Models\PerformancePlan;
use App\Models\PerformancePlanLdObjective;
use App\Models\PerformancePlanTarget;
use App\Notifications\PerformancePlanSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformancePlanController extends Controller
{
    public function show()
    {
        $employee = $this->employeeOrFail();

        $cycle = $this->resolveActiveCycle($employee);

        if (! $cycle) {
            return view('employee.performance.plan', [
                'employee' => $employee,
                'cycle' => null,
                'plan' => null,
            ]);
        }

        $plan = $this->findOrCreatePlan($cycle, $employee);
        $plan->load('coreValues', 'targets', 'ldObjectives');

        return view('employee.performance.plan', [
            'employee' => $employee,
            'cycle' => $cycle,
            'plan' => $plan,
        ]);
    }

    public function submit(Request $request)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        $plan->load('coreValues', 'targets', 'ldObjectives');

        if (! $plan->isReadyToSubmit()) {
            $cycle = $plan->cycle;

            return redirect()
                ->route('employee.performance.plan')
                ->with('error', sprintf(
                    'Cannot submit: Individual Targets total %d%% (need exactly %d%%), Learning & Development totals %d%% (need exactly %d%%), and you have %d target(s) (need %s%s).',
                    $plan->targetsWeightTotal(),
                    $cycle->individual_targets_weight,
                    $plan->ldWeightTotal(),
                    $cycle->ld_weight,
                    $plan->targets->count(),
                    $cycle->min_targets ? "at least {$cycle->min_targets}" : 'any number',
                    $cycle->max_targets ? " and at most {$cycle->max_targets}" : ''
                ));
        }

        $plan->update(['status' => 'submitted', 'submitted_at' => now()]);

        $employee->manager?->notify(new PerformancePlanSubmitted($plan));

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Your performance plan has been submitted for supervisor approval.');
    }

    // =========================================================================
    // Individual Performance Targets — granular CRUD (IPT-01)
    // =========================================================================

    public function storeTarget(Request $request)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('employee.performance.plan')->with('error', $error);
        }

        $plan->targets()->create($validated + ['sort_order' => $plan->targets()->count()]);

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Target added.');
    }

    public function updateTarget(Request $request, PerformancePlanTarget $target)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        abort_if($target->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'], $target)) {
            return redirect()->route('employee.performance.plan')->with('error', $error);
        }

        $target->update($validated);

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Target updated.');
    }

    public function destroyTarget(PerformancePlanTarget $target)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        abort_if($target->performance_plan_id !== $plan->id, 404);

        $target->delete();

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Target removed.');
    }

    // =========================================================================
    // Learning & Development — granular CRUD (LND-01)
    // =========================================================================

    public function storeLd(Request $request)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('employee.performance.plan')->with('error', $error);
        }

        $plan->ldObjectives()->create($validated + ['sort_order' => $plan->ldObjectives()->count()]);

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Learning & Development objective added.');
    }

    public function updateLd(Request $request, PerformancePlanLdObjective $ld)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'], $ld)) {
            return redirect()->route('employee.performance.plan')->with('error', $error);
        }

        $ld->update($validated);

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Learning & Development objective updated.');
    }

    public function destroyLd(PerformancePlanLdObjective $ld)
    {
        $employee = $this->employeeOrFail();
        $plan = $this->editablePlanOrFail($employee);

        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $ld->delete();

        return redirect()
            ->route('employee.performance.plan')
            ->with('success', 'Learning & Development objective removed.');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * More than one cycle can be status=active at once (admin may keep old
     * cycles active for record purposes), so "current" is whichever active
     * cycle was created most recently. Older active cycles are reference
     * only (see Employee\PerformanceHistoryController), never something an
     * employee picks between to populate.
     */
    private function resolveActiveCycle(Employee $employee): ?PerformanceCycle
    {
        $cycle = $this->currentCycle();

        if (! $cycle) {
            return null;
        }

        $phase = $cycle->phases->firstWhere('type', 'target_setting');

        return $phase && $phase->isOpenFor($employee) ? $cycle : null;
    }

    private function currentCycle(): ?PerformanceCycle
    {
        return PerformanceCycle::where('status', 'active')
            ->with('phases.activeReopenings')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }

    private function findOrCreatePlan(PerformanceCycle $cycle, Employee $employee): PerformancePlan
    {
        $plan = PerformancePlan::firstOrCreate(
            ['performance_cycle_id' => $cycle->id, 'employee_id' => $employee->id],
            ['status' => 'draft']
        );

        if ($plan->wasRecentlyCreated) {
            $this->snapshotCoreValues($plan);
        }

        return $plan;
    }

    private function snapshotCoreValues(PerformancePlan $plan): void
    {
        PerformanceCoreValueTemplate::seedIfEmpty();

        foreach (PerformanceCoreValueTemplate::orderBy('sort_order')->get() as $order => $template) {
            $plan->coreValues()->create([
                'core_value' => $template->core_value,
                'target' => $template->target,
                'weight' => $template->weight,
                'sort_order' => $order,
            ]);
        }
    }

    private function editablePlanOrFail(Employee $employee): PerformancePlan
    {
        $cycle = $this->resolveActiveCycle($employee);

        abort_if(! $cycle, 404, 'There is no open Target Setting window for you right now.');

        $plan = $this->findOrCreatePlan($cycle, $employee);

        abort_unless($plan->isEditableByEmployee(), 403, 'This plan is not currently editable.');

        return $plan;
    }

    private function validateTargetFields(Request $request): array
    {
        return $request->validate([
            'key_performance_area' => 'required|string|max:255',
            'objective' => 'nullable|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    /**
     * Individual Targets must never total more than the cycle's cap (IPT-06)
     * — checked as each target is added/edited so the employee gets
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
     * the employee gets immediate feedback, not just a rejection at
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

    private function validateLdFields(Request $request): array
    {
        return $request->validate([
            'learning_need' => 'required|string|max:255',
            'development_activity' => 'nullable|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
