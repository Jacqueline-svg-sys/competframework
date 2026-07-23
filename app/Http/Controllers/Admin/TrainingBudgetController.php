<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Subsidiary;
use App\Models\TrainingBudget;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TrainingBudgetController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.trainings.index', ['tab' => 'budget']);
    }

    public function create()
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::where('is_active', true)->orderBy('name')->get();
        $fiscalYears  = $this->fiscalYearOptions();

        return view('admin.training-budgets.create', compact('subsidiaries', 'companies', 'fiscalYears'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id'          => ['required', 'exists:companies,id'],
            'subsidiary_id'       => ['required', Rule::exists('subsidiaries', 'id')],
            'fiscal_year'         => ['required', 'string', 'max:20'],
            'budget_code'         => ['nullable', 'string', 'max:100'],
            'opening_balance'     => ['required', 'numeric', 'min:0'],
            'outstanding_balance' => ['nullable', 'numeric', 'min:0'],
            'current_year_budget' => ['required', 'numeric', 'min:0'],
            'notes'               => ['nullable', 'string'],
        ]);

        $this->assertSubsidiaryMatchesCompany($data['company_id'], $data['subsidiary_id']);

        $data['created_by']          = Auth::id();
        $data['outstanding_balance'] = $data['outstanding_balance'] ?? 0;
        $data['total_budget']        = $data['opening_balance']
                                     + $data['current_year_budget']
                                     + $data['outstanding_balance'];

        try {
            TrainingBudget::create($data);
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withInput()
                ->withErrors([
                    'fiscal_year' => 'A budget for this company and fiscal year already exists.',
                ]);
        }

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'budget'])
            ->with('success', 'Budget record created successfully.');
    }

    public function show(TrainingBudget $trainingBudget)
    {
        $trainingBudget->load('subsidiary', 'company', 'createdBy');

        return view('admin.training-budgets.show', compact('trainingBudget'));
    }

    public function edit(TrainingBudget $trainingBudget)
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::where('is_active', true)->orderBy('name')->get();
        $fiscalYears  = $this->fiscalYearOptions();

        return view('admin.training-budgets.edit', compact('trainingBudget', 'subsidiaries', 'companies', 'fiscalYears'));
    }

    public function update(Request $request, TrainingBudget $trainingBudget)
    {
        $data = $request->validate([
            'company_id'          => ['required', 'exists:companies,id'],
            'subsidiary_id'       => ['required', Rule::exists('subsidiaries', 'id')],
            'fiscal_year'          => 'required|integer|min:2020|max:2099',
            'budget_code'         => ['nullable', 'string', 'max:100'],
            'opening_balance'     => ['required', 'numeric', 'min:0'],
            'current_year_budget' => ['required', 'numeric', 'min:0'],
            'outstanding_balance' => ['nullable', 'numeric', 'min:0'],
            'notes'               => ['nullable', 'string'],
        ]);

        $this->assertSubsidiaryMatchesCompany($data['company_id'], $data['subsidiary_id']);

        $data['outstanding_balance'] = $data['outstanding_balance'] ?? 0;
        $data['total_budget']        = $data['opening_balance']
                                     + $data['current_year_budget']
                                     + $data['outstanding_balance'];

        try {
            $trainingBudget->update($data);
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withInput()
                ->withErrors([
                    'fiscal_year' => 'A budget for this company and fiscal year already exists.',
                ]);
        }

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'budget'])
            ->with('success', 'Budget record updated successfully.');
    }

    public function destroy(TrainingBudget $trainingBudget)
    {
        $trainingBudget->delete();

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'budget'])
            ->with('success', 'Budget record deleted.');
    }

    private function assertSubsidiaryMatchesCompany(int|string $companyId, int|string $subsidiaryId): void
    {
        $company = Company::find($companyId);

        if ((int) $company->subsidiary_id !== (int) $subsidiaryId) {
            abort(422, 'The selected subsidiary does not belong to the selected company.');
        }
    }

    private function fiscalYearOptions(): \Illuminate\Support\Collection
    {
        $current = now()->year;

        return collect(range($current - 2, $current + 2))
            ->map(fn ($y) => "{$y}/" . ($y + 1));
    }
}