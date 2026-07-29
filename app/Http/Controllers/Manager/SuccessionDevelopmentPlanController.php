<?php

namespace App\Http\Controllers\Manager;

use App\Exports\EmployeeDevelopmentPlanExport;
use App\Http\Controllers\Controller;
use App\Models\CompetencyAssessment;
use App\Models\Employee;
use App\Models\Successor;
use App\Models\SuccessorCompetencyScore;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Succession Development Plan — mirrors Admin\DevelopmentPlanController's
 * layout: 9-Box classification, then two toggle-able panels (Current Role
 * L&D Interventions — competency-assessment recommendations, read-only —
 * and Succession Pipeline L&D Interventions — editable, approved-successor
 * scores only), plus notes and the admin-submits/manager-approves workflow.
 * Team-scoped.
 */
class SuccessionDevelopmentPlanController extends Controller
{
    public function index(Request $request)
    {
        $teamEmployeeIds = $this->getManagerEmployees()->pluck('id');

        $planEmployeesQuery = Employee::query()
            ->whereIn('id', $teamEmployeeIds)
            ->with(['department', 'successorIdentification'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                        ->orWhere('job_title', 'like', "%{$search}%");
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name');

        $stats = [
            'total_employees' => (clone $planEmployeesQuery)->count(),
            'classified' => (clone $planEmployeesQuery)->whereHas('successorIdentification', function ($q) {
                $q->whereNotNull('potential_rating')->whereNotNull('performance_rating');
            })->count(),
            'in_pipeline' => (clone $planEmployeesQuery)->whereHas('successors')->count(),
        ];

        $employees = $planEmployeesQuery->paginate(12)->withQueryString();

        $selectedEmployeeId = $request->filled('employee') ? (int) $request->employee : null;
        $selectedEmployee = null;
        $recommendations = null;
        $interventions = null;

        if ($selectedEmployeeId) {
            $selectedEmployee = $this->authorizedTeamEmployee($teamEmployeeIds, $selectedEmployeeId);
            $selectedEmployee->load(['developmentPlanSubmittedBy', 'developmentPlanApprovedBy']);

            $recommendations = CompetencyAssessment::query()
                ->where('assessor_type', 'manager')
                ->whereNotNull('recommended_activity')
                ->where('recommended_activity', '!=', '')
                ->where('employee_id', $selectedEmployeeId)
                ->with('competency')
                ->latest()
                ->paginate(20, ['*'], 'rec_page')
                ->withQueryString();

            $interventions = SuccessorCompetencyScore::query()
                ->whereNotNull('intervention')
                ->where('intervention', '!=', '')
                ->whereHas('successor', fn ($q) => $q->where('employee_id', $selectedEmployeeId)
                    ->where('status', Successor::STATUS_APPROVED))
                ->with(['competency', 'successor.criticalRole'])
                ->latest()
                ->paginate(20, ['*'], 'interv_page')
                ->withQueryString();
        }

        return view('manager.succession-development-plan.index', compact(
            'employees', 'stats', 'selectedEmployee', 'selectedEmployeeId', 'recommendations', 'interventions'
        ));
    }

    public function updateIntervention(Request $request, SuccessorCompetencyScore $score)
    {
        $score->load('successor.employee');
        $this->authorizeEmployee($score->successor->employee);
        abort_if($score->successor->employee->isDevelopmentPlanApproved(), 422, 'This development plan is approved. Reopen it before making changes.');

        $validated = $request->validate([
            'intervention' => 'nullable|string|max:255',
            'target_year' => 'nullable|integer|min:2000|max:2100',
            'target_month' => 'nullable|integer|min:1|max:12',
        ]);

        $score->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Intervention updated.');
    }

    /**
     * Approves the development plan admin submitted (or one still active,
     * if the manager wants to approve ahead of a formal submission).
     * Approving always saves the notes and any other changes made in the
     * same step. Interventions still save individually, row by row.
     */
    public function approve(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($employee);
        abort_if($employee->isDevelopmentPlanApproved(), 422, 'This development plan is already approved.');

        $validated = $request->validate([
            'development_plan_notes' => 'nullable|string|max:5000',
        ]);

        $employee->update([
            'development_plan_notes' => $validated['development_plan_notes'] ?? null,
            'development_plan_status' => Employee::DEV_PLAN_STATUS_APPROVED,
            'development_plan_approved_by' => Auth::id(),
            'development_plan_approved_at' => now(),
        ]);

        return redirect()
            ->route('manager.succession-development-plan.index', ['employee' => $employee->id])
            ->with('success', 'Development plan approved.');
    }

    /**
     * Reopens a development plan the manager approved, so admin can revise
     * and resubmit it.
     */
    public function reopen(Employee $employee)
    {
        $this->authorizeEmployee($employee);
        abort_unless($employee->isDevelopmentPlanApproved(), 422, 'This development plan is not approved.');

        $employee->update([
            'development_plan_status' => Employee::DEV_PLAN_STATUS_ACTIVE,
            'development_plan_submitted_by' => null,
            'development_plan_submitted_at' => null,
            'development_plan_approved_by' => null,
            'development_plan_approved_at' => null,
        ]);

        return redirect()
            ->route('manager.succession-development-plan.index', ['employee' => $employee->id])
            ->with('success', 'Development plan reopened.');
    }

    public function exportEmployeeExcel(Employee $employee)
    {
        $this->authorizeEmployee($employee);

        $fileName = Str::slug($employee->full_name) . '_development_plan_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new EmployeeDevelopmentPlanExport($employee), $fileName);
    }

    public function exportEmployeePdf(Employee $employee)
    {
        $this->authorizeEmployee($employee);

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

    // ── Shared helpers (mirrors Manager\DevelopmentPlanController) ──────
    private function getManagerEmployees(): \Illuminate\Database\Eloquent\Collection
    {
        $user = Auth::user();

        $employees = Employee::where('manager_id', $user->id)->get();

        if ($employees->isEmpty()) {
            $managerEmployee = Employee::where('user_id', $user->id)->first();

            if ($managerEmployee) {
                $employees = Employee::where('manager_id', $managerEmployee->id)->get();
            }
        }

        return $employees;
    }

    private function authorizedTeamEmployee(\Illuminate\Support\Collection $teamEmployeeIds, int $employeeId): Employee
    {
        $employee = Employee::whereIn('id', $teamEmployeeIds)
            ->with('successorIdentification')
            ->find($employeeId);

        abort_if(! $employee, 403, 'This employee is not under your supervision.');

        return $employee;
    }

    private function authorizeEmployee(Employee $employee): void
    {
        $user = Auth::user();

        $authorizedByUserId = $employee->manager_id === $user->id;
        $managerEmployee = Employee::where('user_id', $user->id)->first();
        $authorizedByEmployeeId = $managerEmployee && $employee->manager_id === $managerEmployee->id;

        abort_if(
            ! $authorizedByUserId && ! $authorizedByEmployeeId,
            403,
            'This employee is not under your supervision.'
        );
    }
}
