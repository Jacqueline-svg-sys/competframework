<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerformanceCoreValueTemplate;
use Illuminate\Http\Request;

class CoreValueTemplateController extends Controller
{
    public function edit()
    {
        PerformanceCoreValueTemplate::seedIfEmpty();

        $values = PerformanceCoreValueTemplate::orderBy('sort_order')->get();

        return view('admin.performance-core-values.edit', compact('values'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'values' => 'required|array|min:1',
            'values.*.core_value' => 'required|string|max:255',
            'values.*.target' => 'required|string',
            'values.*.weight' => 'required|integer|min:0|max:2',
        ]);

        $total = collect($validated['values'])->sum('weight');

        if ($total !== 10) {
            return back()->withInput()->withErrors([
                'values' => "Core Value weights must sum to exactly 10% (currently {$total}%).",
            ]);
        }

        PerformanceCoreValueTemplate::query()->delete();

        foreach (array_values($validated['values']) as $order => $value) {
            PerformanceCoreValueTemplate::create($value + ['sort_order' => $order]);
        }

        return redirect()
            ->route('admin.performance-core-values.edit')
            ->with('success', 'Core Values template updated successfully.');
    }
}
