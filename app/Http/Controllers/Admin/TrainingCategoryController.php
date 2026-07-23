<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingCategory;
use Illuminate\Http\Request;

class TrainingCategoryController extends Controller
{
    public function index()
    {
        $categories = TrainingCategory::latest()->paginate(10);

        return view('admin.training-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.training-categories.create');
    }

    /**
     * Store new training category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        TrainingCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('admin.training-categories.index')
            ->with('success', 'Training category created successfully.');
    }

    public function edit(TrainingCategory $training_category)
    {
        return view('admin.training-categories.edit', [
            'training_category' => $training_category
        ]);
    }

    /**
     * Update training category
     */
    public function update(Request $request, TrainingCategory $training_category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $training_category->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('admin.training-categories.index')
            ->with('success', 'Training category updated successfully.');
    }

    /**
     * Delete category
     */
    public function destroy(TrainingCategory $training_category)
    {
        $training_category->delete();

        return redirect()
            ->route('admin.training-categories.index')
            ->with('success', 'Training category deleted successfully.');
    }
}