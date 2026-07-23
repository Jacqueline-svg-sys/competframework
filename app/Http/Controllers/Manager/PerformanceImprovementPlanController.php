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
            ->latest()
            ->get();

        return view('manager.performance-improvement-plans.index', compact('plans'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $this->authorizePlan($performance_improvement_plan);

        $performance_improvement_plan->load(['employee', 'items', 'notes.user', 'closedBy']);

        return view('manager.performance-improvement-plans.show', ['pip' => $performance_improvement_plan]);
    }

    public function storeNote(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        $this->authorizePlan($performance_improvement_plan);

        $validated = $request->validate(['note' => 'required|string']);

        $performance_improvement_plan->notes()->create([
            'user_id' => Auth::id(),
            'note' => $validated['note'],
        ]);

        return redirect()
            ->route('manager.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Note added.');
    }

    public function close(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        $this->authorizePlan($performance_improvement_plan);

        abort_unless($performance_improvement_plan->isActive(), 422, 'This plan is already closed.');

        $validated = $request->validate(['closure_notes' => 'nullable|string']);

        $performance_improvement_plan->update([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_by' => Auth::id(),
            'closure_notes' => $validated['closure_notes'] ?? null,
        ]);

        return redirect()
            ->route('manager.performance-improvement-plans.index')
            ->with('success', 'Performance Improvement Plan closed.');
    }

    private function authorizePlan(PerformanceImprovementPlan $pip): void
    {
        abort_if($pip->employee->manager_id !== Auth::id(), 403, 'This plan does not belong to your team.');
    }
}
