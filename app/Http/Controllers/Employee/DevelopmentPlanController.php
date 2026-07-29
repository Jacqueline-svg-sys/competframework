<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CompetencyAssessment;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

/**
 * Employee's own read-only Development Plan — competency assessment
 * recommendations only. Separate from SuccessionDevelopmentPlanController
 * (9-Box classification + succession pipeline interventions), which is a
 * different feature. Nothing here is editable.
 */
class DevelopmentPlanController extends Controller
{
    public function show()
    {
        $employee = $this->employeeOrFail();

        $recommendations = CompetencyAssessment::query()
            ->where('assessor_type', 'manager')
            ->whereNotNull('recommended_activity')
            ->where('recommended_activity', '!=', '')
            ->where('employee_id', $employee->id)
            ->with('competency')
            ->latest()
            ->paginate(20);

        return view('employee.development-plans.show', compact('employee', 'recommendations'));
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
