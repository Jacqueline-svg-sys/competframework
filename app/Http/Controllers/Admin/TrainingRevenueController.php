<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revenue;
use App\Models\Subsidiary;
use Illuminate\Http\Request;

class TrainingRevenueController extends Controller
{
    public function index()
    {
        $revenues = Revenue::with('subsidiary')->latest()->get();
        $subsidiaries = Subsidiary::orderBy('name')->get();
        return view('admin.revenues.index', compact('revenues', 'subsidiaries'));
    }

    public function create()
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        return view('admin.revenues.create', compact('subsidiaries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subsidiary_id' => 'required|exists:subsidiaries,id',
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
        return view('admin.revenues.edit', compact('revenue', 'subsidiaries'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $data = $request->validate([
            'subsidiary_id' => 'required|exists:subsidiaries,id',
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
}