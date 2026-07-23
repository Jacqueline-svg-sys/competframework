<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RevenueExport;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Revenue;
use App\Models\Subsidiary;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RevenueController extends Controller
{
    public function index()
    {
        $revenues     = Revenue::with(['subsidiary', 'company'])->latest()->get();
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::with('subsidiary')
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->get();

        return view('admin.training-revenue.index', compact('revenues', 'subsidiaries', 'companies'));
    }

    public function create()
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::with('subsidiary')
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->get();

        return view('admin.training-revenue.create', compact('subsidiaries', 'companies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subsidiary_id' => 'required|exists:subsidiaries,id',
            'company_id'    => 'nullable|exists:companies,id',
            'fiscal_year'   => 'required|string|max:20',
            'month'         => 'required|string|max:50',
            'revenue'       => 'required|numeric|min:0',
        ]);

        $data['created_by'] = auth()->id();
        Revenue::create($data);

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'revenue'])
            ->with('success', 'Revenue recorded successfully.');
    }

    public function edit(Revenue $revenue)
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::with('subsidiary')
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->get();

        return view('admin.training-revenue.edit', compact('revenue', 'subsidiaries', 'companies'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $data = $request->validate([
            'subsidiary_id' => 'required|exists:subsidiaries,id',
            'company_id'    => 'nullable|exists:companies,id',
            'fiscal_year'   => 'required|string|max:20',
            'month'         => 'required|string|max:50',
            'revenue'       => 'required|numeric|min:0',
        ]);

        $revenue->update($data);

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'revenue'])
            ->with('success', 'Revenue updated successfully.');
    }

    public function destroy(Revenue $revenue)
    {
        $revenue->delete();

        return redirect()
            ->route('admin.trainings.index', ['tab' => 'revenue'])
            ->with('success', 'Revenue deleted successfully.');
    }

    // ── Export ─────────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $filename = 'revenue-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new RevenueExport(
                $request->subsidiary_id,
                $request->company_id,
                $request->fiscal_year,
            ),
            $filename
        );
    }
}