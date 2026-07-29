<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceCycle;
use App\Models\PerformancePlan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PerformanceCycleController extends Controller
{
    /**
     * Section weightings (Core Values / Individual Targets / L&D) must always
     * total exactly this many percentage points. Per FRS FRM-01 / FRM-02.
     */
    private const TOTAL_WEIGHT_TARGET = 100;

    public function index()
    {
        $cycles = PerformanceCycle::withCount('phases')
            ->with(['phases' => fn ($q) => $q->select('id', 'performance_cycle_id', 'status')])
            ->latest('start_date')
            ->paginate(10);

        return view('admin.performance-cycles.index', compact('cycles'));
    }

    public function create()
    {
        return view('admin.performance-cycles.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCycle($request);

        $cycle = PerformanceCycle::create($validated + ['created_by' => auth()->id()]);
        $cycle->seedDefaultPhases();
        $cycle->seedDefaultRatingBands();

        return redirect()
            ->route('admin.performance-cycles.edit', $cycle)
            ->with('success', 'Performance cycle created with default phases and rating scale.');
    }

    public function edit(PerformanceCycle $performance_cycle)
    {
        $performance_cycle->load(['phases.activeReopenings', 'ratingBands']);

        return view('admin.performance-cycles.edit', ['cycle' => $performance_cycle]);
    }

    public function update(Request $request, PerformanceCycle $performance_cycle)
    {
        $validated = $this->validateCycle($request);

        $performance_cycle->update($validated);

        return redirect()
            ->route('admin.performance-cycles.edit', $performance_cycle)
            ->with('success', 'Performance cycle updated successfully.');
    }

    public function destroy(PerformanceCycle $performance_cycle)
    {
        $this->deleteCascade($performance_cycle);

        return redirect()
            ->route('admin.performance-cycles.index')
            ->with('success', 'Performance cycle deleted successfully.');
    }

    /**
     * This app's tables use MyISAM, which doesn't enforce foreign keys or
     * cascading deletes at the database level — deleting a cycle directly
     * would silently orphan every phase, reopening, rating band, and plan
     * (with its core values/targets/L&D/target amendments) that reference
     * it. Delete every dependent explicitly, children first.
     */
    private function deleteCascade(PerformanceCycle $performance_cycle): void
    {
        $performance_cycle->load('phases', 'plans.targets');

        foreach ($performance_cycle->phases as $phase) {
            $phase->reopenings()->delete();
        }
        $performance_cycle->phases()->delete();

        $performance_cycle->ratingBands()->delete();

        foreach ($performance_cycle->plans as $plan) {
            foreach ($plan->targets as $target) {
                $target->amendments()->delete();
            }
            $plan->targets()->delete();
            $plan->ldObjectives()->delete();
            $plan->coreValues()->delete();
        }
        $performance_cycle->plans()->delete();

        $performance_cycle->delete();
    }

    /**
     * Per-employee plan status for this cycle (TSW-05 / PCA-12).
     */
    public function completion(PerformanceCycle $performance_cycle)
    {
        $plans = PerformancePlan::where('performance_cycle_id', $performance_cycle->id)
            ->get()
            ->keyBy('employee_id');

        $employees = Employee::with(['department', 'subsidiary'])
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get()
            ->map(function ($employee) use ($plans) {
                $plan = $plans->get($employee->id);

                return [
                    'employee' => $employee,
                    'status' => $plan?->status ?? 'not_started',
                    'submitted_at' => $plan?->submitted_at,
                    'approved_at' => $plan?->approved_at,
                ];
            });

        $summary = $employees->countBy('status');

        return view('admin.performance-cycles.completion', [
            'cycle' => $performance_cycle,
            'rows' => $employees,
            'summary' => $summary,
        ]);
    }

    public function activate(PerformanceCycle $performance_cycle)
    {
        $performance_cycle->update(['status' => 'active']);

        return back()->with('success', 'Cycle activated.');
    }

    public function archive(PerformanceCycle $performance_cycle)
    {
        $performance_cycle->update(['status' => 'archived']);

        return back()->with('success', 'Cycle archived.');
    }

    public function updateRatingBands(Request $request, PerformanceCycle $performance_cycle)
    {
        $validated = $request->validate([
            'bands' => 'required|array|min:1',
            'bands.*.rating_value' => 'required|integer|min:1|max:255|distinct',
            'bands.*.label' => 'required|string|max:255',
            'bands.*.min_score' => 'nullable|integer|min:0|max:1000',
            'bands.*.max_score' => 'nullable|integer|min:0|max:1000',
        ]);

        // Replace wholesale to keep bands in sync with the submitted form.
        $performance_cycle->ratingBands()->delete();

        foreach (array_values($validated['bands']) as $order => $band) {
            $performance_cycle->ratingBands()->create($band + ['sort_order' => $order]);
        }

        return redirect()
            ->route('admin.performance-cycles.edit', $performance_cycle)
            ->with('success', 'Rating scale updated successfully.');
    }

    private function validateCycle(Request $request): array
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('performance_cycles', 'name')
                    ->ignore($request->route('performance_cycle')),
            ],
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'core_values_weight' => 'required|integer|min:0|max:100',
            'individual_targets_weight' => 'required|integer|min:0|max:100',
            'ld_weight' => 'required|integer|min:0|max:100',
            'min_targets' => 'nullable|integer|min:0',
            'max_targets' => 'nullable|integer|min:0|gte:min_targets',
        ]);

        // Every cycle is a full annual cycle in practice — no need to ask HR to pick a type.
        $validated['type'] = 'annual';

        $this->assertWeightsSumTo100(
            $validated['core_values_weight'],
            $validated['individual_targets_weight'],
            $validated['ld_weight']
        );

        return $validated;
    }

    /**
     * Per FRM-01 / FRM-02: Core Values + Individual Targets + L&D must sum to
     * exactly 100%, and the specific offending section(s) should be identified.
     */
    private function assertWeightsSumTo100(int $coreValues, int $individualTargets, int $ld): void
    {
        $total = $coreValues + $individualTargets + $ld;

        if ($total !== self::TOTAL_WEIGHT_TARGET) {
            $diff = self::TOTAL_WEIGHT_TARGET - $total;
            $direction = $diff > 0 ? "short by {$diff}%" : 'over by ' . abs($diff) . '%';

            throw ValidationException::withMessages([
                'core_values_weight' => "Core Values, Individual Targets, and L&D weights must sum to exactly 100%. Currently {$direction} (total: {$total}%).",
            ]);
        }
    }
}
