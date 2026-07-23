<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceImprovementPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceImprovementPlanController extends Controller
{
    public function index()
    {
        $employee = $this->employeeOrFail();

        $plans = PerformanceImprovementPlan::with('items')
            ->where('employee_id', $employee->id)
            ->latest()
            ->get();

        return view('employee.performance-improvement-plans.index', compact('employee', 'plans'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $employee = $this->employeeOrFail();

        abort_if($performance_improvement_plan->employee_id !== $employee->id, 403);

        $performance_improvement_plan->load(['items', 'notes.user', 'closedBy']);

        return view('employee.performance-improvement-plans.show', ['pip' => $performance_improvement_plan]);
    }

    public function storeNote(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        $employee = $this->employeeOrFail();

        abort_if($performance_improvement_plan->employee_id !== $employee->id, 403);

        $validated = $request->validate(['note' => 'required|string']);

        $performance_improvement_plan->notes()->create([
            'user_id' => Auth::id(),
            'note' => $validated['note'],
        ]);

        return redirect()
            ->route('employee.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Progress note added.');
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
