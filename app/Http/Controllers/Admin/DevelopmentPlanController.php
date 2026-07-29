<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DevelopmentPlansExport;
use App\Exports\EmployeeDevelopmentPlanExport;
use App\Http\Controllers\Controller;
use App\Models\CompetencyAssessment;
use App\Models\CriticalRole;
use App\Models\DevelopmentPlan;
use App\Models\Employee;
use App\Models\Successor;
use App\Models\SuccessorCompetencyScore;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class DevelopmentPlanController extends Controller
{
    public function index(Request $request)
    {
        // ── Development Plans: every employee's assessment-based
        // recommendations + their 9-Box recommended development action ──
        $hasRecommendation = function ($q) {
            $q->where('assessor_type', 'manager')
                ->whereNotNull('recommended_activity')
                ->where('recommended_activity', '!=', '');
        };

        $planEmployeesQuery = Employee::query()
            ->with(['department', 'subsidiary', 'successorIdentification'])
            ->withCount(['competencyAssessments as recommendation_count' => $hasRecommendation])
            ->when($request->filled('plan_search'), function ($q) use ($request) {
                $search = $request->plan_search;
                $q->where(function ($q) use ($search) {
                    $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                        ->orWhereHas('subsidiary', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('department', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name');

        $planStats = [
            'total_employees' => (clone $planEmployeesQuery)->count(),
            'with_recommendations' => (clone $planEmployeesQuery)->whereHas('competencyAssessments', $hasRecommendation)->count(),
            'classified' => (clone $planEmployeesQuery)->whereHas('successorIdentification', function ($q) {
                $q->whereNotNull('potential_rating')->whereNotNull('performance_rating');
            })->count(),
        ];

        $planEmployees = $planEmployeesQuery->paginate(12, ['*'], 'plan_page')->withQueryString();

        $selectedPlanEmployeeId = $request->filled('plan_employee') ? (int) $request->plan_employee : null;
        $selectedPlanEmployee = $selectedPlanEmployeeId
            ? Employee::with(['successorIdentification', 'developmentPlanSubmittedBy', 'developmentPlanApprovedBy'])->find($selectedPlanEmployeeId)
            : null;

        $planRecommendations = null;
        $planInterventions = null;

        if ($selectedPlanEmployeeId) {
            $planRecommendations = CompetencyAssessment::query()
                ->where('assessor_type', 'manager')
                ->whereNotNull('recommended_activity')
                ->where('recommended_activity', '!=', '')
                ->where('employee_id', $selectedPlanEmployeeId)
                ->with('competency')
                ->latest()
                ->paginate(20, ['*'], 'plan_rec_page')
                ->withQueryString();

            $planInterventions = SuccessorCompetencyScore::query()
                ->whereNotNull('intervention')
                ->where('intervention', '!=', '')
                ->whereHas('successor', fn ($q) => $q->where('employee_id', $selectedPlanEmployeeId)
                    ->where('status', Successor::STATUS_APPROVED))
                ->with(['competency', 'successor.criticalRole'])
                ->latest()
                ->paginate(20, ['*'], 'plan_interv_page')
                ->withQueryString();
        }

        return view('admin.development-plans.index', compact(
            'planEmployees', 'planStats', 'selectedPlanEmployee', 'selectedPlanEmployeeId',
            'planRecommendations', 'planInterventions'
        ));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new DevelopmentPlansExport($request->only(['plan_search'])),
            'development_plans_' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }

    public function exportEmployeeExcel(Employee $employee)
    {
        $fileName = Str::slug($employee->full_name) . '_development_plan_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new EmployeeDevelopmentPlanExport($employee), $fileName);
    }

    public function exportEmployeePdf(Employee $employee)
    {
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
            ->whereHas('successor', fn ($q) => $q->where('employee_id', $employee->id)
                ->where('status', Successor::STATUS_APPROVED))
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

    public function updateIntervention(Request $request, SuccessorCompetencyScore $score)
    {
        $score->load('successor.employee');
        abort_if($score->successor->employee->isDevelopmentPlanApproved(), 422, 'This development plan is approved. Ask the manager to reopen it before making changes.');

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
     * Admin can't approve their own development plan — they submit it to
     * the employee's manager, who can tweak it further and approve, or
     * reopen it later for admin to revise. Submitting always saves the
     * notes and any other changes made in the same step.
     */
    public function submitForApproval(Request $request, Employee $employee)
    {
        abort_if($employee->isDevelopmentPlanApproved(), 422, 'This development plan is already approved.');

        $validated = $request->validate([
            'development_plan_notes' => 'nullable|string|max:5000',
        ]);

        $employee->update([
            'development_plan_notes' => $validated['development_plan_notes'] ?? null,
            'development_plan_status' => Employee::DEV_PLAN_STATUS_PENDING_APPROVAL,
            'development_plan_submitted_by' => auth()->id(),
            'development_plan_submitted_at' => now(),
        ]);

        return redirect()
            ->route('admin.development-plans.index', ['plan_employee' => $employee->id])
            ->with('success', 'Development plan submitted for manager approval.');
    }

    public function create()
    {
        $employees = Employee::orderBy('first_name')->get();
        $roles = CriticalRole::orderBy('job_title')->get();

        return view('admin.development-plans.create', compact('employees', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'critical_role_id' => 'nullable|exists:critical_roles,id',
            'focus_area' => 'required|string|max:255',
            'development_actions' => 'required|string',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Not Started,In Progress,Completed,On Hold',
            'progress_notes' => 'nullable|string',
        ]);

        DevelopmentPlan::create($validated);

        return redirect()
            ->route('admin.development-plans.index')
            ->with('success', 'Development plan created successfully.');
    }

    public function edit(DevelopmentPlan $development_plan)
    {
        $employees = Employee::orderBy('first_name')->get();
        $roles = CriticalRole::orderBy('job_title')->get();

        return view('admin.development-plans.edit', [
            'plan' => $development_plan,
            'employees' => $employees,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, DevelopmentPlan $development_plan)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'critical_role_id' => 'nullable|exists:critical_roles,id',
            'focus_area' => 'required|string|max:255',
            'development_actions' => 'required|string',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Not Started,In Progress,Completed,On Hold',
            'progress_notes' => 'nullable|string',
        ]);

        $development_plan->update($validated);

        return redirect()
            ->route('admin.development-plans.index')
            ->with('success', 'Development plan updated successfully.');
    }

    public function destroy(DevelopmentPlan $development_plan)
    {
        $development_plan->delete();

        return redirect()
            ->route('admin.development-plans.index')
            ->with('success', 'Development plan deleted successfully.');
    }
}
