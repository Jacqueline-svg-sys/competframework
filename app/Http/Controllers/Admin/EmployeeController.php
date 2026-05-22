<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with([
                'department.company.subsidiary',
                'user',
                'manager', // ✅ ADDED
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'employee_id'       => 'nullable|string|max:50|unique:employees,employee_id',
            'email'             => 'nullable|email|unique:employees,email',
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'hire_date'         => 'nullable|date',
            'employment_status' => 'required|in:active,inactive,terminated,on_leave',
            'job_title'         => 'required|string|max:255',
            'job_grade'         => 'required|string|max:100',
            'notes'             => 'nullable|string',
            'department_id'     => 'required|exists:departments,id',
            'user_id'           => 'nullable|exists:users,id',
            'manager_id'        => 'nullable|exists:users,id',
        ]);

        $department = Department::findOrFail($validated['department_id']);

        Employee::create(array_merge($validated, [
            'company_id'    => $department->company_id,
            'subsidiary_id' => $department->company?->subsidiary_id ?? null,
        ]));

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $employee->load([ // ✅ ADDED eager load
            'department.company.subsidiary',
            'user',
            'manager',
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

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'employee_id'       => 'nullable|string|max:50|unique:employees,employee_id,' . $employee->id,
            'email'             => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'hire_date'         => 'nullable|date',
            'employment_status' => 'required|in:active,inactive,terminated,on_leave',
            'job_title'         => 'required|string|max:255',
            'job_grade'         => 'required|string|max:100',
            'notes'             => 'nullable|string',
            'department_id'     => 'required|exists:departments,id',
            'user_id'           => 'nullable|exists:users,id',
            'manager_id'        => 'nullable|exists:users,id',
        ]);

        $department = Department::findOrFail($validated['department_id']);

        $employee->update(array_merge($validated, [
            'company_id'    => $department->company_id,
            'subsidiary_id' => $department->company?->subsidiary_id ?? null,
        ]));

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function getCompaniesBySubsidiary(Request $request)
    {
        $companies = Company::where('subsidiary_id', $request->query('subsidiary_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($companies);
    }

    public function getDepartmentsByCompany(Request $request)
    {
        $departments = Department::where('company_id', $request->query('company_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($departments);
    }
}