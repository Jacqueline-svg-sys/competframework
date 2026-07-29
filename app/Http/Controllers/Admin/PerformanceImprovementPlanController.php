<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerformanceImprovementPlan;
use App\Models\Subsidiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Org-wide view of every auto-generated Performance Improvement Plan.
 * Nothing here is created by hand — PerformancePlan::maybeGenerateImprovementPlan()
 * is the only thing that ever creates one, triggered from End-Year Calibration.
 */
class PerformanceImprovementPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = PerformanceImprovementPlan::with(['employee.subsidiary', 'employee.department', 'items', 'closedBy'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', [PerformanceImprovementPlan::STATUS_ACTIVE, PerformanceImprovementPlan::STATUS_PENDING_APPROVAL]);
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

        $subsidiaries = Subsidiary::orderBy('name')->get(['id', 'name']);

        return view('admin.performance-improvement-plans.index', compact('plans', 'subsidiaries'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $performance_improvement_plan->load([
            'employee.subsidiary', 'employee.department', 'employee.manager', 'items.assessedBy',
            'adminNote.user', 'managerNote.user', 'closedBy', 'performancePlan.cycle',
        ]);

        $employeePlans = PerformanceImprovementPlan::where('employee_id', $performance_improvement_plan->employee_id)
            ->latest()
            ->get();

        return view('admin.performance-improvement-plans.show', ['pip' => $performance_improvement_plan, 'employeePlans' => $employeePlans]);
    }

    /**
     * Deletes the plan outright. This database runs on MyISAM, which never
     * enforces the FK cascade declared in the migrations — so items and
     * role notes are deleted by hand here rather than relying on it.
     */
    public function destroy(PerformanceImprovementPlan $performance_improvement_plan)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($performance_improvement_plan) {
            $performance_improvement_plan->items()->delete();
            $performance_improvement_plan->notes()->delete();
            $performance_improvement_plan->delete();
        });

        return redirect()
            ->route('admin.performance-improvement-plans.index')
            ->with('success', 'Performance Improvement Plan deleted.');
    }

    /**
     * Sets the plan's start/end dates. Admin-only, editable any time the
     * plan isn't closed (reopening sets these same two fields — see
     * reopen() below).
     */
    public function updateDates(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        abort_if($performance_improvement_plan->isClosed(), 422, 'This plan is closed. Reopen it before making changes.');

        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $performance_improvement_plan->update($validated);

        return redirect()
            ->route('admin.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Plan dates saved.');
    }

    /**
     * Approves (closes) a plan — admin can only do this once the manager
     * has finished assessing and submitted it for approval. Admin never
     * touches the item assessments themselves (that's the manager's call
     * during submitForApproval) — only adds their own overall comment
     * (its own row, scoped by role — never overwrites the manager's) and
     * the closure fields.
     */
    public function close(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        abort_unless($performance_improvement_plan->isPendingApproval(), 422, 'This plan must be submitted by the manager before it can be approved.');

        $validated = $request->validate([
            'status' => 'nullable|in:pass,fail',
            'note' => 'nullable|string',
            'closure_notes' => 'nullable|string',
            'approved_by_name' => 'nullable|string|max:255',
        ]);

        if (! empty($validated['note'])) {
            $performance_improvement_plan->notes()->updateOrCreate(
                ['role' => 'admin'],
                ['user_id' => Auth::id(), 'status' => $validated['status'] ?? null, 'note' => $validated['note']]
            );
        }

        $performance_improvement_plan->update([
            'status' => PerformanceImprovementPlan::STATUS_CLOSED,
            'closed_at' => now(),
            'closed_by' => Auth::id(),
            'approved_by_name' => $validated['approved_by_name'] ?? null,
            'closure_notes' => $validated['closure_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.performance-improvement-plans.index')
            ->with('success', 'Performance Improvement Plan closed.');
    }

    /**
     * Admin-only — reopens a plan closed by anyone (admin or manager), so it
     * can be edited again. Reuses the same start_date/end_date fields as
     * updateDates() so admin can set a new review window in the same step;
     * left blank, the existing dates are kept.
     */
    public function reopen(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        abort_unless($performance_improvement_plan->isClosed(), 422, 'This plan is not closed.');

        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $performance_improvement_plan->update([
            'start_date' => $validated['start_date'] ?? $performance_improvement_plan->start_date,
            'end_date' => $validated['end_date'] ?? $performance_improvement_plan->end_date,
            'end_date_reminder_sent_at' => null,
            'status' => PerformanceImprovementPlan::STATUS_ACTIVE,
            'submitted_for_approval_by' => null,
            'submitted_for_approval_at' => null,
            'closed_at' => null,
            'closed_by' => null,
            'closure_notes' => null,
        ]);

        return redirect()
            ->route('admin.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Performance Improvement Plan reopened.');
    }
}
