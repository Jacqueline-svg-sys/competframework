<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PerformancePlansExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceCycle;
use App\Models\PerformancePlan;
use App\Models\PerformancePlanLdObjective;
use App\Models\PerformancePlanTarget;
use App\Models\PerformancePlanTargetAmendment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PerformancePlanController extends Controller
{
    /**
     * Org-wide view of every performance plan across every cycle — the
     * per-cycle "Completion" page only covers Target Setting for one cycle
     * at a time; this is the single place HR can see status across all of
     * them, filterable by cycle/status/subsidiary and searchable by name.
     */
    public function index(Request $request)
    {
        $query = PerformancePlan::with([
            'employee.department', 'employee.subsidiary', 'cycle.ratingBands',
            'coreValues', 'targets', 'ldObjectives',
        ])
            ->latest('submitted_at');

        if ($request->filled('cycle_id')) {
            $query->where('performance_cycle_id', $request->cycle_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subsidiary_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('subsidiary_id', $request->subsidiary_id));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $plans = $query->paginate(20)->withQueryString();

        $cycles = PerformanceCycle::orderByDesc('start_date')->get();
        $subsidiaries = \App\Models\Subsidiary::orderBy('name')->get();

        return view('admin.performance-plans.index', compact('plans', 'cycles', 'subsidiaries'));
    }

    public function show(PerformancePlan $plan)
    {
        $plan->load('coreValues', 'targets', 'ldObjectives', 'employee.department', 'employee.subsidiary', 'employee.manager', 'cycle.ratingBands');

        return view('admin.performance-plans.show', compact('plan'));
    }

    /**
     * Deletes the plan outright. This database runs on MyISAM, which never
     * enforces the FK cascade declared in the migrations — so core values,
     * targets (and their amendments), L&D objectives, and attachments are
     * deleted by hand here rather than relying on it. Attachment files are
     * removed from disk too. Any linked Performance Improvement Plan is
     * kept — it has its own independent record and just loses the
     * (informational-only) traceability link back to this one.
     */
    public function destroy(PerformancePlan $plan)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($plan) {
            foreach ($plan->attachments as $attachment) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($attachment->path);
            }
            $plan->attachments()->delete();

            foreach ($plan->targets as $target) {
                $target->amendments()->delete();
            }
            $plan->targets()->delete();

            $plan->coreValues()->delete();
            $plan->ldObjectives()->delete();

            $plan->delete();
        });

        return redirect()
            ->route('admin.performance-plans.index')
            ->with('success', 'Performance contract deleted.');
    }

    // =========================================================================
    // Full performance record export — Target Setting through End-Year
    // Review, for one employee. Admin-only (HR/Admin reporting, not
    // something employees or managers can pull for themselves/their team).
    // =========================================================================

    /**
     * Lets HR pick which cycle (year) and which section to export before
     * downloading, rather than always dumping every cycle/section at once.
     */
    public function exportEmployeeForm(Employee $employee)
    {
        $cycles = PerformanceCycle::whereIn('id', PerformancePlan::where('employee_id', $employee->id)->pluck('performance_cycle_id'))
            ->orderByDesc('start_date')
            ->get();

        return view('admin.performance-plans.export', compact('employee', 'cycles'));
    }

    public function exportEmployeeExcel(Request $request, Employee $employee)
    {
        [$cycleId, $section, $showComments] = $this->exportFilters($request);

        $fileName = Str::slug($employee->full_name) . '_performance_record_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new PerformancePlansExport($employee, $cycleId, $section, $showComments), $fileName);
    }

    public function exportEmployeePdf(Request $request, Employee $employee)
    {
        [$cycleId, $section, $showComments, $orientation] = $this->exportFilters($request);

        $plans = PerformancePlan::where('employee_id', $employee->id)
            ->when($cycleId, fn ($q) => $q->where('performance_cycle_id', $cycleId))
            ->with(['cycle', 'coreValues', 'targets', 'ldObjectives', 'endYearCalibratedBy'])
            ->get()
            ->sortByDesc(fn (PerformancePlan $plan) => $plan->cycle?->created_at)
            ->values();

        $pdf = Pdf::loadView('reports.performance-plan-pdf', compact('employee', 'plans', 'section', 'showComments'))
            ->setPaper('a4', $orientation);

        $fileName = Str::slug($employee->full_name) . '_performance_record_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * @return array{0: ?int, 1: string, 2: bool, 3: string}
     */
    private function exportFilters(Request $request): array
    {
        $validated = $request->validate([
            'cycle_id' => 'nullable|integer|exists:performance_cycles,id',
            'section' => 'nullable|string|in:' . implode(',', PerformancePlansExport::SECTIONS),
            'orientation' => 'nullable|string|in:portrait,landscape',
        ]);

        return [
            $validated['cycle_id'] ?? null,
            $validated['section'] ?? 'all',
            $request->boolean('show_comments'),
            $validated['orientation'] ?? 'portrait',
        ];
    }

    // =========================================================================
    // Individual Performance Targets — granular CRUD (IPT-01)
    // =========================================================================

    public function storeTarget(Request $request, PerformancePlan $plan)
    {
        // Unlike the Manager amendment window (restricted to an open Mid-Year
        // Review phase), HR/Admin may amend Individual Performance Targets on
        // a plan at any phase, including after approval.
        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('admin.performance-plans.show', $plan)->with('error', $error);
        }

        $target = $plan->targets()->create($validated + ['sort_order' => $plan->targets()->count()]);

        $target->amendments()->create([
            'field' => 'created',
            'new_value' => json_encode($validated),
            'changed_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Target added.');
    }

    public function updateTarget(Request $request, PerformancePlan $plan, PerformancePlanTarget $target)
    {
        abort_if($target->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateTargetFields($request);

        if ($error = $this->targetWeightCapError($plan, $validated['weight'], $target)) {
            return redirect()->route('admin.performance-plans.show', $plan)->with('error', $error);
        }

        foreach ($validated as $field => $newValue) {
            $oldValue = $target->{$field};
            $oldComparable = $oldValue instanceof \Carbon\Carbon ? $oldValue->format('Y-m-d') : $oldValue;

            if ((string) $oldComparable !== (string) $newValue) {
                $target->amendments()->create([
                    'field' => $field,
                    'old_value' => $oldComparable,
                    'new_value' => $newValue,
                    'changed_by' => Auth::id(),
                ]);
            }
        }

        $target->update($validated);

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Target updated.');
    }

    public function destroyTarget(PerformancePlan $plan, PerformancePlanTarget $target)
    {
        abort_if($target->performance_plan_id !== $plan->id, 404);

        PerformancePlanTargetAmendment::create([
            'performance_plan_target_id' => $target->id,
            'field' => 'deleted',
            'old_value' => json_encode($target->only([
                'key_performance_area', 'objective', 'kpi', 'weight',
                'success_measure', 'due_date', 'means_of_verification',
            ])),
            'changed_by' => Auth::id(),
        ]);

        $target->delete();

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Target removed.');
    }

    // =========================================================================
    // Learning & Development — granular CRUD (LND-01)
    // =========================================================================

    public function storeLd(Request $request, PerformancePlan $plan)
    {
        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'])) {
            return redirect()->route('admin.performance-plans.show', $plan)->with('error', $error);
        }

        $plan->ldObjectives()->create($validated + ['sort_order' => $plan->ldObjectives()->count()]);

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Learning & Development objective added.');
    }

    public function updateLd(Request $request, PerformancePlan $plan, PerformancePlanLdObjective $ld)
    {
        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $validated = $this->validateLdFields($request);

        if ($error = $this->ldWeightCapError($plan, $validated['weight'], $ld)) {
            return redirect()->route('admin.performance-plans.show', $plan)->with('error', $error);
        }

        $ld->update($validated);

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Learning & Development objective updated.');
    }

    public function destroyLd(PerformancePlan $plan, PerformancePlanLdObjective $ld)
    {
        abort_if($ld->performance_plan_id !== $plan->id, 404);

        $ld->delete();

        return redirect()
            ->route('admin.performance-plans.show', $plan)
            ->with('success', 'Learning & Development objective removed.');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    private function validateTargetFields(Request $request): array
    {
        return $request->validate([
            'key_performance_area' => 'required|string|max:255',
            'objective' => 'required|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    private function validateLdFields(Request $request): array
    {
        return $request->validate([
            'learning_need' => 'required|string|max:255',
            'development_activity' => 'required|string',
            'weight' => 'required|integer|min:0|max:100',
        ]);
    }

    /**
     * Individual Targets must never total more than the cycle's cap (IPT-06)
     * — checked as each target is added/edited so HR gets immediate
     * feedback, not just a rejection at submission time.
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
     * HR gets immediate feedback, not just a rejection at submission time.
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
}
