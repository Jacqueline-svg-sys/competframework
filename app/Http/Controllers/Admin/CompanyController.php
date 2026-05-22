<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Subsidiary;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('subsidiary')->orderBy('name')->get();
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        return view('admin.companies.create', compact('subsidiaries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:companies',
            'description'   => 'nullable|string',
            'location'      => 'nullable|string|max:255',
            'subsidiary_id' => 'required|exists:subsidiaries,id',
        ]);

        Company::create($validated);

        return redirect()->route('admin.companies.index')
            ->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        return view('admin.companies.edit', compact('company', 'subsidiaries'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:companies,code,' . $company->id,
            'description'   => 'nullable|string',
            'location'      => 'nullable|string|max:255',
            'subsidiary_id' => 'required|exists:subsidiaries,id',
        ]);

        $company->update($validated);

        return redirect()->route('admin.companies.index')
            ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('admin.companies.index')
            ->with('success', 'Company deleted successfully.');
    }
}
