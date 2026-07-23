<?php

namespace App\Http\Controllers\Manager;

use App\Exports\ManagerRecommendationsExport;
use App\Http\Controllers\Controller;
use App\Models\CompetencyAssessment;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DevelopmentPlanController extends Controller
{
    public function index(Request $request)
    {
        $teamEmployeeIds = $this->getManagerEmployees()->pluck('id');

        $baseQuery = CompetencyAssessment::query()
            ->where('assessor_type', 'manager')
            ->whereNotNull('recommended_activity')
            ->where('recommended_activity', '!=', '')
            ->whereIn('employee_id', $teamEmployeeIds)
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->whereHas('employee', function ($q2) use ($search) {
                        $q2->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                            ->orWhereHas('subsidiary', fn ($q3) => $q3->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('department', fn ($q3) => $q3->where('name', 'like', "%{$search}%"));
                    })->orWhereHas('competency', fn ($q2) => $q2->where('sub_competency', 'like', "%{$search}%"));
                });
            });

        // ── Per-employee summary, for the overview cards ──
        $employeeStats = (clone $baseQuery)
            ->with('employee')
            ->get()
            ->groupBy('employee_id')
            ->map(fn ($rows) => (object) [
                'total' => $rows->count(),
                'withDate' => $rows->filter(fn ($r) => $r->target_year !== null)->count(),
            ]);

        $selectedEmployeeId = $request->filled('employee') ? (int) $request->employee : null;

        $statsQuery = (clone $baseQuery)->when($selectedEmployeeId, fn ($q) =>
            $q->where('employee_id', $selectedEmployeeId)
        );

        $stats = [
            'total_recommendations' => (clone $statsQuery)->count(),
            'with_date' => (clone $statsQuery)->whereNotNull('target_year')->count(),
            'pending_date' => (clone $statsQuery)->whereNull('target_year')->count(),
            'unique_employees' => $selectedEmployeeId ? 1 : $employeeStats->count(),
        ];

        $employees = Employee::whereIn('id', $employeeStats->keys())
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $selectedEmployee = $selectedEmployeeId ? Employee::find($selectedEmployeeId) : null;

        $recommendations = null;

        if ($selectedEmployeeId) {
            $recommendations = (clone $baseQuery)
                ->where('employee_id', $selectedEmployeeId)
                ->with(['competency', 'employee'])
                ->latest()
                ->paginate(20)
                ->withQueryString();
        }

        return view('manager.development-plans.index', compact(
            'recommendations', 'employees', 'stats', 'employeeStats', 'selectedEmployee', 'selectedEmployeeId'
        ));
    }

    public function exportExcel(Request $request)
    {
        $teamEmployeeIds = $this->getManagerEmployees()->pluck('id')->all();

        return Excel::download(
            new ManagerRecommendationsExport($teamEmployeeIds, $request->only(['search', 'employee'])),
            'development_plans_' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }

    public function updateTargetDate(Request $request, CompetencyAssessment $assessment)
    {
        $this->authorizeEmployee($assessment->employee);

        $validated = $request->validate([
            'target_year' => 'nullable|integer|min:2000|max:2100',
            'target_month' => 'nullable|integer|min:1|max:12',
        ]);

        $assessment->update([
            'target_year' => $validated['target_year'] ?? null,
            'target_month' => $validated['target_month'] ?? null,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Target date updated.');
    }

    // ── Shared helpers (mirrors AssessmentController; kept local to avoid a
    // premature shared trait for two small methods) ─────────────────────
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
