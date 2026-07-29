<?php

namespace App\Http\Controllers\Employee;

use App\Exports\EmployeeDevelopmentPlanExport;
use App\Http\Controllers\Controller;
use App\Models\CompetencyAssessment;
use App\Models\Employee;
use App\Models\Successor;
use App\Models\SuccessorCompetencyScore;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Employee's own read-only Succession Development Plan — 9-Box
 * classification and the full readiness assessment (every required
 * competency, not just the ones with a comment) for every Successor
 * nomination they hold. Separate from DevelopmentPlanController
 * (competency assessment recommendations), which is a different feature.
 * Same export Excel/PDF as Admin's per-employee report, view only.
 */
class SuccessionDevelopmentPlanController extends Controller
{
    public function show()
    {
        $employee = $this->employeeOrFail();
        $employee->load('successorIdentification');

        $identification = $employee->successorIdentification;
        $box = $identification?->nineBox();

        $successorAssessments = Successor::where('employee_id', $employee->id)
            ->with(['criticalRole', 'competencyScores'])
            ->get()
            ->map(fn (Successor $successor) => (object) [
                'successor' => $successor,
                'assessment' => $successor->readinessAssessment(),
            ]);

        return view('employee.succession-development-plan.show', compact(
            'employee', 'identification', 'box', 'successorAssessments'
        ));
    }

    public function exportExcel()
    {
        $employee = $this->employeeOrFail();

        $fileName = Str::slug($employee->full_name) . '_development_plan_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new EmployeeDevelopmentPlanExport($employee), $fileName);
    }

    public function exportPdf()
    {
        $employee = $this->employeeOrFail();
        $employee->load('successorIdentification');
        $identification = $employee->successorIdentification;
        $box = $identification?->nineBox();

        $recommendations = CompetencyAssessment::query()
            ->where('assessor_type', 'manager')
            ->whereNotNull('recommended_activity')
            ->where('recommended_activity', '!=', '')
            ->where('employee_id', $employee->id)
            ->with('competency')
            ->latest()
            ->get();

        $interventions = SuccessorCompetencyScore::query()
            ->whereNotNull('intervention')
            ->where('intervention', '!=', '')
            ->whereHas('successor', fn ($q) => $q->where('employee_id', $employee->id))
            ->with(['competency', 'successor.criticalRole'])
            ->latest()
            ->get();

        $successors = Successor::where('employee_id', $employee->id)
            ->with('criticalRole')
            ->get();

        $pdf = Pdf::loadView('admin.development-plans.employee_pdf', compact(
            'employee', 'identification', 'box', 'recommendations', 'interventions', 'successors'
        ))->setPaper('a4', 'portrait');

        $fileName = Str::slug($employee->full_name) . '_development_plan_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($fileName);
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
