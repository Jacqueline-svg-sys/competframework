<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    // ── Index ──────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Employee::with([
                'department.company.subsidiary',
                'user',
                'manager',
            ])
            ->orderBy('last_name')
            ->orderBy('first_name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        $employees = $query->get();

        return view('admin.employees.index', compact('employees'));
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $subsidiaries    = Subsidiary::orderBy('name')->get();
        $managers        = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $users           = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $preselectedUser = $request->filled('user_id')
            ? User::find($request->user_id)
            : null;

        return view('admin.employees.create', compact(
            'subsidiaries', 'managers', 'users', 'preselectedUser'
        ));
    }

    // ── Store ──────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        $department = Department::findOrFail($validated['department_id']);

        DB::transaction(function () use ($validated, $department) {
            Employee::create(array_merge($validated, [
                'company_id'    => $department->company_id,
                'subsidiary_id' => $department->company?->subsidiary_id,
                'user_category' => $validated['user_category'] ?? null,
            ]));
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee created successfully.');
    }

    // ── Edit ───────────────────────────────────────────────────────────────

    public function edit(Employee $employee)
    {
        $employee->load([
            'department.company.subsidiary',
            'user',
            'manager',
            'managerChanges.previousManager',
            'managerChanges.newManager',
            'managerChanges.changedBy',
        ]);

        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::where('subsidiary_id', $employee->subsidiary_id)->orderBy('name')->get();
        $departments  = Department::where('company_id', $employee->company_id)->orderBy('name')->get();
        $managers     = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $users        = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('admin.employees.edit', compact(
            'employee', 'subsidiaries', 'companies', 'departments', 'managers', 'users'
        ));
    }

    // ── Update ─────────────────────────────────────────────────────────────

    public function update(Request $request, Employee $employee)
    {
        $validated = $this->validateEmployee($request, $employee->id);

        $department = Department::findOrFail($validated['department_id']);

        DB::transaction(function () use ($validated, $department, $employee) {
            $previousManagerId = $employee->manager_id;
            $newManagerId = $validated['manager_id'] ?? null;

            $employee->update(array_merge($validated, [
                'company_id'    => $department->company_id,
                'subsidiary_id' => $department->company?->subsidiary_id,
                'user_category' => $validated['user_category'] ?? null,
            ]));

            if ($newManagerId != $previousManagerId) {
                $employee->managerChanges()->create([
                    'previous_manager_id' => $previousManagerId,
                    'new_manager_id' => $newManagerId,
                    'changed_by' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    // ── Destroy ────────────────────────────────────────────────────────────

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    // ── JSON Endpoints ─────────────────────────────────────────────────────

    public function getCompaniesBySubsidiary(Request $request)
    {
        $validated = $request->validate([
            'subsidiary_id' => 'required|exists:subsidiaries,id',
        ]);

        $companies = Company::where('subsidiary_id', $validated['subsidiary_id'])
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($companies);
    }

    public function getDepartmentsByCompany(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
        ]);

        $departments = Department::where('company_id', $validated['company_id'])
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($departments);
    }

    public function getJobTitlesByFilters(Request $request)
    {
        $validated = $request->validate([
            'subsidiary_id' => 'nullable|exists:subsidiaries,id',
            'company_id' => 'nullable|exists:companies,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $titles = $this->applyOrgScope(Employee::query(), $validated)
            ->whereNotNull('job_title')
            ->where('job_title', '!=', '')
            ->distinct()
            ->orderBy('job_title')
            ->pluck('job_title');

        return response()->json($titles);
    }

    public function getJobGradesByFilters(Request $request)
    {
        $validated = $request->validate([
            'subsidiary_id' => 'nullable|exists:subsidiaries,id',
            'company_id' => 'nullable|exists:companies,id',
            'department_id' => 'nullable|exists:departments,id',
            'job_title' => 'nullable|string',
        ]);

        $grades = $this->applyOrgScope(Employee::query(), $validated)
            ->when($validated['job_title'] ?? null, fn ($q, $v) => $q->where('job_title', $v))
            ->whereNotNull('job_grade')
            ->where('job_grade', '!=', '')
            ->distinct()
            ->orderBy('job_grade')
            ->pluck('job_grade');

        return response()->json($grades);
    }

    public function getEmployeesByFilters(Request $request)
    {
        $validated = $request->validate([
            'subsidiary_id' => 'nullable|exists:subsidiaries,id',
            'company_id' => 'nullable|exists:companies,id',
            'department_id' => 'nullable|exists:departments,id',
            'job_title' => 'nullable|string',
        ]);

        $employees = $this->applyOrgScope(Employee::query(), $validated)
            ->when($validated['job_title'] ?? null, fn ($q, $v) => $q->where('job_title', $v))
            ->with(['department', 'company', 'subsidiary'])
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'email', 'job_title', 'job_grade', 'department_id', 'company_id', 'subsidiary_id'])
            ->map(fn ($employee) => [
                'id' => $employee->id,
                'name' => $employee->full_name,
                'email' => $employee->email,
                'job_title' => $employee->job_title,
                'job_grade' => $employee->job_grade,
                'department' => $employee->department?->name,
                'company' => $employee->company?->name,
                'subsidiary' => $employee->subsidiary?->name,
            ]);

        return response()->json($employees);
    }

    /**
     * Scope a query to the narrowest selected org filter. Department implies
     * company implies subsidiary, so ANDing all three would fail whenever an
     * employee's own subsidiary_id/company_id columns drift from the actual
     * subsidiary/company their department belongs to.
     */
    private function applyOrgScope($query, array $filters)
    {
        if (! empty($filters['department_id'])) {
            return $query->where('department_id', $filters['department_id']);
        }

        if (! empty($filters['company_id'])) {
            return $query->where('company_id', $filters['company_id']);
        }

        if (! empty($filters['subsidiary_id'])) {
            return $query->where('subsidiary_id', $filters['subsidiary_id']);
        }

        return $query;
    }

    // ── Shared Validation ────────────────────────────────────────────────────

    private function validateEmployee(Request $request, ?int $employeeId = null): array
    {
        return $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'employee_id'       => 'nullable|string|max:50|unique:employees,employee_id,' . $employeeId,
            'email'             => 'nullable|email|unique:employees,email,' . $employeeId,
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'hire_date'         => 'nullable|date',
            'employment_status' => 'required|in:active,inactive,terminated,on_leave',
            'employment_type'   => 'nullable|string|max:50',
            'job_title'         => 'required|string|max:255',
            'job_grade'         => 'required|string|max:100',
            'notes'             => 'nullable|string',
            'department_id'     => 'required|exists:departments,id',
            'user_id'           => 'nullable|exists:users,id',
            'manager_id'        => 'nullable|exists:users,id',
            'user_category'     => 'nullable|in:' . implode(',', array_keys(Employee::USER_CATEGORIES)),
        ]);
    }
}