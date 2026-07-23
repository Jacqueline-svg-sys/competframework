<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Subsidiary;
use App\Models\TrainingBudget;
use App\Models\TrainingPayment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingPaymentController extends Controller
{
    public function index()
    {
        $payments = TrainingPayment::with(['company', 'subsidiary', 'createdBy'])
            ->latest()
            ->paginate(20);

        return view('admin.training-payments.index', compact('payments'));
    }

    public function create()
{
    $subsidiaries = Subsidiary::orderBy('name')->get();
    $companies    = Company::where('is_active', 1)->orderBy('name')->get();
    $fiscalYears  = TrainingPayment::fiscalYears(); // add this line

    return view('admin.training-payments.create', compact('subsidiaries', 'companies', 'fiscalYears'));
}
 

    public function store(Request $request)
    {
        $request->validate([
            'company_id'                   => ['required', 'exists:companies,id'],
            'fiscal_year'                  => 'required|integer|min:2020|max:2099',
            'month'                        => ['required', 'string'],
            'payment_date'                 => ['nullable', 'date'],
            'notes'                        => ['nullable', 'string'],
            'subsidiaries'                 => ['required', 'array', 'min:1'],
            'subsidiaries.*.subsidiary_id' => ['required', 'exists:subsidiaries,id'],
            'subsidiaries.*.amount_due'    => ['required', 'numeric', 'min:0'],
            'subsidiaries.*.amount_paid'   => ['required', 'numeric', 'min:0'],
        ]);

        $company = Company::findOrFail($request->company_id);

        foreach ($request->subsidiaries as $row) {
            // Guard: subsidiary must belong to the selected company
            if ((int) $company->subsidiary_id !== (int) $row['subsidiary_id']) {
                abort(422, 'A subsidiary does not match the selected company.');
            }

            TrainingPayment::create(
                TrainingPayment::computeFields([
                    'company_id'    => $request->company_id,
                    'subsidiary_id' => $row['subsidiary_id'],
                    'fiscal_year'   => $request->fiscal_year,
                    'month'         => $request->month,
                    'amount_due'    => $row['amount_due'],
                    'amount_paid'   => $row['amount_paid'],
                    'payment_date'  => $request->payment_date,
                    'notes'         => $request->notes,
                    'created_by'    => auth()->id(),
                ])
            );
        }

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'payments'])
            ->with('success', 'Payment records saved successfully.');
    }

    public function show(TrainingPayment $trainingPayment)
    {
        $trainingPayment->load(['company', 'subsidiary', 'createdBy']);

        $allRows = TrainingPayment::with(['company', 'subsidiary'])
            ->where('fiscal_year', $trainingPayment->fiscal_year)
            ->where('month',       $trainingPayment->month)
            ->get();

        $summary = [
            'total_due'         => $allRows->sum('amount_due'),
            'total_paid'        => $allRows->sum('amount_paid'),
            'total_outstanding' => $allRows->sum('outstanding'),
        ];

        return view('admin.training-payments.show', compact('trainingPayment', 'allRows', 'summary'));
    }

    public function edit(TrainingPayment $trainingPayment)
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::where('is_active', true)->orderBy('name')->get();
        $fiscalYears  = TrainingBudget::distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year');

        return view('admin.training-payments.edit', compact('trainingPayment', 'subsidiaries', 'companies', 'fiscalYears'));
    }

    public function update(Request $request, TrainingPayment $trainingPayment)
    {
        $request->validate([
            'company_id'    => ['required', 'exists:companies,id'],
            'subsidiary_id' => ['required', Rule::exists('subsidiaries', 'id')],
            'fiscal_year'   => ['required', 'string'],
            'month'         => ['required', 'string'],
            'amount_due'    => ['required', 'numeric', 'min:0'],
            'amount_paid'   => ['required', 'numeric', 'min:0'],
            'payment_date'  => ['nullable', 'date'],
            'notes'         => ['nullable', 'string'],
        ]);

        $company = Company::findOrFail($request->company_id);

        if ((int) $company->subsidiary_id !== (int) $request->subsidiary_id) {
            abort(422, 'The selected subsidiary does not belong to the selected company.');
        }

        $trainingPayment->update(
            TrainingPayment::computeFields([
                'company_id'    => $request->company_id,
                'subsidiary_id' => $request->subsidiary_id,
                'fiscal_year'   => $request->fiscal_year,
                'month'         => $request->month,
                'amount_due'    => $request->amount_due,
                'amount_paid'   => $request->amount_paid,
                'payment_date'  => $request->payment_date,
                'notes'         => $request->notes,
            ])
        );

        return redirect()
            ->route('admin.training-payments.show', $trainingPayment)
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(TrainingPayment $trainingPayment)
    {
        $trainingPayment->delete();

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'payments'])
            ->with('success', 'Payment deleted successfully.');
    }
}