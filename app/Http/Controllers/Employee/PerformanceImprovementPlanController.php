<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformanceImprovementPlan;
use Illuminate\Support\Facades\Auth;

class PerformanceImprovementPlanController extends Controller
{
    public function index()
    {
        $employee = $this->employeeOrFail();

        $plans = PerformanceImprovementPlan::with('items')
            ->where('employee_id', $employee->id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        $stats = [
            'active' => $plans->where('status', PerformanceImprovementPlan::STATUS_ACTIVE)->count(),
            'pending_approval' => $plans->where('status', PerformanceImprovementPlan::STATUS_PENDING_APPROVAL)->count(),
            'closed' => $plans->where('status', PerformanceImprovementPlan::STATUS_CLOSED)->count(),
        ];

        return view('employee.performance-improvement-plans.index', compact('employee', 'plans', 'stats'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $employee = $this->employeeOrFail();

        abort_if($performance_improvement_plan->employee_id !== $employee->id, 403);
        abort_unless($performance_improvement_plan->hasDatesSet(), 404);

        $performance_improvement_plan->load(['items', 'adminNote.user', 'managerNote.user', 'closedBy']);

        $employeePlans = PerformanceImprovementPlan::where('employee_id', $employee->id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        return view('employee.performance-improvement-plans.show', ['pip' => $performance_improvement_plan, 'employeePlans' => $employeePlans]);
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
