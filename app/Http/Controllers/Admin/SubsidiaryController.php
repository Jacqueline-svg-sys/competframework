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
            ->orderBy('is_main', 'desc')
            ->orderBy('name')
            ->get();

        return view('admin.subsidiaries.index', compact('subsidiaries'));
    }

    public function create()
    {
        $possibleParents = Subsidiary::orderBy('name')->get();
        return view('admin.subsidiaries.create', compact('possibleParents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50|unique:subsidiaries,code',
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:subsidiaries,id',
            'is_main'     => 'boolean',
        ]);

        // Ensure only one main subsidiary
        if ($request->boolean('is_main')) {
            Subsidiary::where('is_main', true)->update(['is_main' => false]);
        }

        Subsidiary::create($validated);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Subsidiary created successfully.');
    }

    public function edit(Subsidiary $subsidiary)
    {
        $possibleParents = Subsidiary::where('id', '!=', $subsidiary->id)->orderBy('name')->get();
        return view('admin.subsidiaries.edit', compact('subsidiary', 'possibleParents'));
    }

    public function update(Request $request, Subsidiary $subsidiary)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50|unique:subsidiaries,code,' . $subsidiary->id,
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:subsidiaries,id',
            'is_main'     => 'boolean',
        ]);

        if ($request->boolean('is_main') && !$subsidiary->is_main) {
            Subsidiary::where('is_main', true)->update(['is_main' => false]);
        }

        $subsidiary->update($validated);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Subsidiary updated successfully.');
    }

    public function destroy(Subsidiary $subsidiary)
    {
        // Prevent deletion of main head office or if has children/companies
        if ($subsidiary->is_main) {
            return back()->with('error', 'Cannot delete the Main Head Office.');
        }

        if ($subsidiary->children()->exists() || $subsidiary->companies()->exists()) {
            return back()->with('error', 'Cannot delete subsidiary that has children or companies.');
        }

        $subsidiary->delete();

        return back()->with('success', 'Subsidiary deleted successfully.');
    }
}
