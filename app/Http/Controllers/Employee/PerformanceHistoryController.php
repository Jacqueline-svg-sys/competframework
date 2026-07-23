<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformancePlan;
use Illuminate\Support\Facades\Auth;

/**
 * Read-only view of every cycle an employee has a performance plan in.
 * Distinct from the active Target Setting/Mid-Year/End-Year "populate"
 * flows (Employee\PerformancePlanController, MidYearReviewController,
 * EndYearReviewController), which only ever resolve to the single
 * current cycle. Every other cycle — including other cycles left
 * status=active for record purposes — is reference only and lives here.
 */
class PerformanceHistoryController extends Controller
{
    public function index()
    {
        $employee = $this->employeeOrFail();

        $plans = PerformancePlan::with('cycle')
            ->where('employee_id', $employee->id)
            ->get()
            ->sortByDesc(fn (PerformancePlan $plan) => $plan->cycle->created_at)
            ->values();

        return view('employee.performance.history', [
            'employee' => $employee,
            'plans' => $plans,
        ]);
    }

    public function show(PerformancePlan $plan)
    {
        $employee = $this->employeeOrFail();

        abort_if($plan->employee_id !== $employee->id, 403);

        $plan->load('coreValues', 'targets', 'ldObjectives', 'cycle.ratingBands', 'attachments');

        return view('employee.performance.history-show', [
            'employee' => $employee,
            'plan' => $plan,
            'midYearSelfScore' => $plan->midYearSelfOverallScore(),
            'midYearSupervisorScore' => $plan->midYearSupervisorOverallScore(),
            'midYearCalibrated' => $plan->isCalibrated(),
            'midYearFinalScore' => $plan->isCalibrated() ? $plan->calibrationFinalScore() : null,
            'endYearSelfScore' => $plan->endYearSelfOverallScore(),
            'endYearSupervisorScore' => $plan->endYearSupervisorOverallScore(),
            'endYearCalibrated' => $plan->isEndYearCalibrated(),
            'endYearFinalScore' => $plan->isEndYearCalibrated() ? $plan->endYearCalibrationFinalScore() : null,
        ]);
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
