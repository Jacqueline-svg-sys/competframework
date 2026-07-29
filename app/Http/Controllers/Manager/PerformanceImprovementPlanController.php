<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceImprovementPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceImprovementPlanController extends Controller
{
    public function index()
    {
        $employeeIds = Employee::where('manager_id', Auth::id())->pluck('id');

        $plans = PerformanceImprovementPlan::with(['employee', 'items'])
            ->whereIn('employee_id', $employeeIds)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        return view('manager.performance-improvement-plans.index', compact('plans'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $this->authorizePlan($performance_improvement_plan);

        $performance_improvement_plan->load(['employee', 'items.assessedBy', 'adminNote.user', 'managerNote.user', 'closedBy']);

        $employeePlans = PerformanceImprovementPlan::where('employee_id', $performance_improvement_plan->employee_id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        return view('manager.performance-improvement-plans.show', ['pip' => $performance_improvement_plan, 'employeePlans' => $employeePlans]);
    }

    /**
     * Manager can't close a plan outright — they submit it to admin for
     * approval. Nothing is editable (by manager or employee) from this
     * point on; only admin can approve (close), or reopen it later. Saves
     * any item assessments and the manager's own comment (its own row,
     * scoped by role — never overwrites the admin's or employee's) in the
     * same step.
     */
    public function submitForApproval(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        $this->authorizePlan($performance_improvement_plan);

        abort_unless($performance_improvement_plan->isActive(), 422, 'This plan is already submitted or closed.');

        $itemIds = $performance_improvement_plan->items()->pluck('id');

        $rules = [
            'status' => 'nullable|in:pass,fail',
            'note' => 'nullable|string',
        ];
        foreach ($itemIds as $itemId) {
            $rules["items.{$itemId}.assessment"] = 'nullable|in:met,not_met';
            $rules["items.{$itemId}.assessment_comment"] = "required_with:items.{$itemId}.assessment|nullable|string";
        }

        $validated = $request->validate($rules);

        foreach ($validated['items'] ?? [] as $itemId => $row) {
            if (empty($row['assessment'])) {
                continue;
            }

            $performance_improvement_plan->items()->whereKey($itemId)->update([
                'assessment' => $row['assessment'],
                'assessment_comment' => $row['assessment_comment'],
                'assessed_by' => Auth::id(),
                'assessed_at' => now(),
            ]);
        }

        if (! empty($validated['note'])) {
            $performance_improvement_plan->notes()->updateOrCreate(
                ['role' => 'manager'],
                ['user_id' => Auth::id(), 'status' => $validated['status'] ?? null, 'note' => $validated['note']]
            );
        }

        $performance_improvement_plan->update([
            'status' => PerformanceImprovementPlan::STATUS_PENDING_APPROVAL,
            'submitted_for_approval_by' => Auth::id(),
            'submitted_for_approval_at' => now(),
        ]);

        return redirect()
            ->route('manager.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Submitted for admin approval.');
    }

    private function authorizePlan(PerformanceImprovementPlan $pip): void
    {
        abort_if($pip->employee->manager_id !== Auth::id(), 403, 'This plan does not belong to your team.');
        abort_unless($pip->hasDatesSet(), 404);
    }
}
