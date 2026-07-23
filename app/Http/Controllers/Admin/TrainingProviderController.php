<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TrainingProviderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\TrainingProvider\StoreTrainingProviderRequest;
use App\Http\Requests\TrainingProvider\UpdateTrainingProviderRequest;
use App\Models\TrainingProvider;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TrainingProviderController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingProvider::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name',              'like', "%{$search}%")
                  ->orWhere('area_of_expertise', 'like', "%{$search}%")
                  ->orWhere('country',           'like', "%{$search}%")
                  ->orWhere('contact_person',    'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $providers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.training-providers.index', compact('providers'));
    }

    public function create()
    {
        $types = TrainingProvider::TYPES;
        return view('admin.training-providers.create', compact('types'));
    }

    public function store(StoreTrainingProviderRequest $request)
    {
        TrainingProvider::create($request->validated());

        return redirect()
            ->route('admin.training-providers.index')
            ->with('success', 'Training provider created successfully.');
    }

    public function show(TrainingProvider $trainingProvider)
    {
        return view('admin.training-providers.show', compact('trainingProvider'));
    }

    public function edit(TrainingProvider $trainingProvider)
    {
        $types = TrainingProvider::TYPES;
        return view('admin.training-providers.edit', compact('trainingProvider', 'types'));
    }

    public function update(UpdateTrainingProviderRequest $request, TrainingProvider $trainingProvider)
    {
        $trainingProvider->update($request->validated());

        return redirect()
            ->route('admin.training-providers.index')
            ->with('success', 'Training provider updated successfully.');
    }

    public function destroy(TrainingProvider $trainingProvider)
    {
        $trainingProvider->delete();

        return redirect()
            ->route('admin.training-providers.index')
            ->with('success', 'Training provider deleted successfully.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new TrainingProviderExport($request->search, $request->type),
            'training-providers-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}