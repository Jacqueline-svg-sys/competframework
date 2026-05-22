<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use Illuminate\Http\Request;

class CompetencyController extends Controller
{
    /**
     * List all competencies grouped by type and broad competency.
     */
    public function index()
    {
        $competencies = Competency::orderBy('competency_type')
            ->orderBy('broad_competency')
            ->orderBy('order')
            ->get();

        return view('admin.competencies.index', compact('competencies'));
    }

    /**
     * Show the form to create a new competency.
     */
    public function create()
    {
        return view('admin.competencies.create');
    }

    /**
     * Store a newly created competency.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'competency_type'   => 'required|string|max:255',
            'broad_competency'  => 'required|string|max:255',
            'sub_competency'    => 'required|string|max:255',
            'definition'        => 'nullable|string',
            'order'             => 'nullable|integer',
            'awareness_lmi_1_4'   => 'nullable|boolean',
            'knowledge_lmi_5_6'   => 'nullable|boolean',
            'skill_lmi_7_9'       => 'nullable|boolean',
            'advanced_lmi_10_11'  => 'nullable|boolean',
            'expert_lmi_12_15'    => 'nullable|boolean',
        ]);

        Competency::create($validated);

        return redirect()->route('admin.competencies.index')
            ->with('success', 'Competency created successfully.');
    }

    /**
     * Show the form to edit an existing competency.
     */
    public function edit(Competency $competency)
    {
        return view('admin.competencies.edit', compact('competency'));
    }

    /**
     * Update the specified competency.
     */
    public function update(Request $request, Competency $competency)
    {
        $validated = $request->validate([
            'competency_type'   => 'required|string|max:255',
            'broad_competency'  => 'required|string|max:255',
            'sub_competency'    => 'required|string|max:255',
            'definition'        => 'nullable|string',
            'order'             => 'nullable|integer',
            'awareness_lmi_1_4'   => 'nullable|boolean',
            'knowledge_lmi_5_6'   => 'nullable|boolean',
            'skill_lmi_7_9'       => 'nullable|boolean',
            'advanced_lmi_10_11'  => 'nullable|boolean',
            'expert_lmi_12_15'    => 'nullable|boolean',
        ]);

        $competency->update($validated);

        return redirect()->route('admin.competencies.index')
            ->with('success', 'Competency updated successfully.');
    }

    /**
     * Delete the specified competency.
     */
    public function destroy(Competency $competency)
    {
        $competency->delete();

        return redirect()->route('admin.competencies.index')
            ->with('success', 'Competency deleted successfully.');
    }
}