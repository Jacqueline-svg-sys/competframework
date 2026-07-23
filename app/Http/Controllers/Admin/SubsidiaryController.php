<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subsidiary;
use Illuminate\Http\Request;

class SubsidiaryController extends Controller
{
    public function index()
    {
        $subsidiaries = Subsidiary::with('parent')
            ->orderBy('is_group_wide', 'desc') // group-wide floats to top
            ->orderBy('is_main', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.subsidiaries.index', compact('subsidiaries'));
    }

    public function create()
    {
        $possibleParents = Subsidiary::orderBy('is_group_wide', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.subsidiaries.create', compact('possibleParents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:subsidiaries,code',
            'description'   => 'nullable|string',
            'parent_id'     => 'nullable|exists:subsidiaries,id',
            'is_main'       => 'boolean',
            'is_group_wide' => 'boolean',
        ]);

        // Only one group-wide entity may exist at a time
        if ($request->boolean('is_group_wide')) {
            Subsidiary::where('is_group_wide', true)->update(['is_group_wide' => false]);
        }

        // Only one main head office may exist at a time
        if ($request->boolean('is_main')) {
            Subsidiary::where('is_main', true)->update(['is_main' => false]);
        }

        // Group-wide entity has no parent — enforce it regardless of what was submitted
        if ($request->boolean('is_group_wide')) {
            $validated['parent_id'] = null;
        }

        Subsidiary::create($validated);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Subsidiary created successfully.');
    }

    public function edit(Subsidiary $subsidiary)
    {
        $possibleParents = Subsidiary::where('id', '!=', $subsidiary->id)
            ->orderBy('is_group_wide', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.subsidiaries.edit', compact('subsidiary', 'possibleParents'));
    }

    public function update(Request $request, Subsidiary $subsidiary)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:subsidiaries,code,' . $subsidiary->id,
            'description'   => 'nullable|string',
            'parent_id'     => 'nullable|exists:subsidiaries,id',
            'is_main'       => 'boolean',
            'is_group_wide' => 'boolean',
        ]);

        // Transferring group-wide status to this record — strip it from whoever had it
        if ($request->boolean('is_group_wide') && !$subsidiary->is_group_wide) {
            Subsidiary::where('is_group_wide', true)->update(['is_group_wide' => false]);
        }

        // Transferring main status to this record — strip it from whoever had it
        if ($request->boolean('is_main') && !$subsidiary->is_main) {
            Subsidiary::where('is_main', true)->update(['is_main' => false]);
        }

        // Group-wide entity must always sit at the root
        if ($request->boolean('is_group_wide')) {
            $validated['parent_id'] = null;
        }

        $subsidiary->update($validated);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Subsidiary updated successfully.');
    }

    public function destroy(Subsidiary $subsidiary)
    {
        if ($subsidiary->is_group_wide) {
            return back()->with('error', 'Cannot delete the group-wide entity.');
        }

        if ($subsidiary->is_main) {
            return back()->with('error', 'Cannot delete the main head office.');
        }

        if ($subsidiary->children()->exists() || $subsidiary->companies()->exists()) {
            return back()->with('error', 'Cannot delete a subsidiary that has children or companies.');
        }

        $subsidiary->delete();

        return back()->with('success', 'Subsidiary deleted successfully.');
    }
}