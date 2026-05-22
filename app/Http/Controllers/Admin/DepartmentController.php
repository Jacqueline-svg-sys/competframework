<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display a listing of all departments
     */
    public function index(): View
    {
        $departments = Department::with('company.subsidiary')
            ->orderBy('name')
            ->get();

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show form to create a new department
     */
    public function create(): View
    {
        $companies = Company::with('subsidiary')
            ->orderBy('name')
            ->get();

        return view('admin.departments.create', compact('companies'));
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => [
                'nullable', 'string', 'max:50',
                Rule::unique('departments', 'code')
                    ->where('company_id', $request->company_id),
            ],
            'description' => 'nullable|string',
            'company_id'  => 'required|exists:companies,id',
        ]);

        $department = $this->findOrCreateDepartment(
            code:      $validated['code'] ?? '',
            companyId: $validated['company_id'],
            name:      $validated['name'],
            extra:     $validated,
        );

        return redirect()
            ->route('admin.departments.index')
            ->with('success', $department->wasRecentlyCreated
                ? 'Department created successfully.'
                : 'Department already exists — no duplicate created.'
            );
    }

    /**
     * Show form to edit an existing department
     */
    public function edit(Department $department): View
    {
        $companies = Company::with('subsidiary')
            ->orderBy('name')
            ->get();

        return view('admin.departments.edit', compact('department', 'companies'));
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => [
                'nullable', 'string', 'max:50',
                Rule::unique('departments', 'code')
                    ->where('company_id', $request->company_id)
                    ->ignore($department->id),
            ],
            'description' => 'nullable|string',
            'company_id'  => 'required|exists:companies,id',
        ]);

        $department->update($validated);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department
     */
    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete department that has employees assigned.');
        }

        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    // ========================================
    // Private Helpers
    // ========================================

    /**
     * Find an existing department by code + company, or create a new one.
     * Uses firstOrCreate to avoid race conditions.
     */
    private function findOrCreateDepartment(
        string $code,
        int $companyId,
        string $name,
        array $extra = [],
    ): Department {
        return Department::firstOrCreate(
            ['code' => $code, 'company_id' => $companyId],
            array_merge(['name' => $name], $extra),
        );
    }
}