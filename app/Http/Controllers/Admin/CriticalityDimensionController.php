<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CriticalityDimension;
use Illuminate\Http\Request;

class CriticalityDimensionController extends Controller
{
    /**
     * Maximum number of dimensions allowed. Weights of all dimensions must sum to 100%.
     */
    private const MAX_DIMENSIONS = 6;

    private const TOTAL_WEIGHT_TARGET = 100;

    public function index()
    {
        $dimensions = CriticalityDimension::with('levels')->latest()->paginate(10);
        $totalWeight = CriticalityDimension::sum('weight');

        return view('admin.criticality-dimensions.index', compact('dimensions', 'totalWeight'));
    }

    public function create()
    {
        if (CriticalityDimension::count() >= self::MAX_DIMENSIONS) {
            return redirect()
                ->route('admin.criticality-dimensions.index')
                ->with('error', 'You already have the maximum of ' . self::MAX_DIMENSIONS . ' criticality dimensions.');
        }

        $totalOtherWeight = CriticalityDimension::sum('weight');

        return view('admin.criticality-dimensions.create', compact('totalOtherWeight'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateDimension($request);

        $existingTotal = CriticalityDimension::sum('weight');
        $this->assertWeightBudget($existingTotal, $validated['weight']);

        if (CriticalityDimension::count() >= self::MAX_DIMENSIONS) {
            return back()->withInput()->withErrors([
                'name' => 'You already have the maximum of ' . self::MAX_DIMENSIONS . ' criticality dimensions.',
            ]);
        }

        if (! empty($validated['is_scarcity_dimension'])) {
            CriticalityDimension::query()->update(['is_scarcity_dimension' => false]);
        }

        $dimension = CriticalityDimension::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'definition' => $validated['definition'] ?? null,
            'weight' => $validated['weight'],
            'rating_scale_max' => $validated['rating_scale_max'],
            'is_scarcity_dimension' => ! empty($validated['is_scarcity_dimension']),
        ]);

        foreach ($validated['levels'] as $level) {
            $dimension->levels()->create($level);
        }

        return redirect()
            ->route('admin.criticality-dimensions.index')
            ->with('success', 'Criticality dimension created successfully.');
    }

    public function edit(CriticalityDimension $criticality_dimension)
    {
        $criticality_dimension->load('levels');

        $totalOtherWeight = CriticalityDimension::where('id', '!=', $criticality_dimension->id)->sum('weight');

        return view('admin.criticality-dimensions.edit', [
            'dimension' => $criticality_dimension,
            'totalOtherWeight' => $totalOtherWeight,
        ]);
    }

    public function update(Request $request, CriticalityDimension $criticality_dimension)
    {
        $validated = $this->validateDimension($request, $criticality_dimension->id);

        $existingTotal = CriticalityDimension::where('id', '!=', $criticality_dimension->id)->sum('weight');
        $this->assertWeightBudget($existingTotal, $validated['weight']);

        if (! empty($validated['is_scarcity_dimension'])) {
            CriticalityDimension::where('id', '!=', $criticality_dimension->id)->update(['is_scarcity_dimension' => false]);
        }

        $criticality_dimension->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'definition' => $validated['definition'] ?? null,
            'weight' => $validated['weight'],
            'rating_scale_max' => $validated['rating_scale_max'],
            'is_scarcity_dimension' => ! empty($validated['is_scarcity_dimension']),
        ]);

        // Replace levels wholesale to keep scores/names/definitions in sync with the form.
        $criticality_dimension->levels()->delete();
        foreach ($validated['levels'] as $level) {
            $criticality_dimension->levels()->create($level);
        }

        return redirect()
            ->route('admin.criticality-dimensions.index')
            ->with('success', 'Criticality dimension updated successfully.');
    }

    public function destroy(CriticalityDimension $criticality_dimension)
    {
        $criticality_dimension->delete();

        return redirect()
            ->route('admin.criticality-dimensions.index')
            ->with('success', 'Criticality dimension deleted successfully.');
    }

    private function validateDimension(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:criticality_dimensions,code' . ($ignoreId ? ',' . $ignoreId : ''),
            'definition' => 'nullable|string',
            'weight' => 'required|integer|min:1|max:100',
            'rating_scale_max' => 'required|integer|min:1|max:255',
            'levels' => 'required|array|min:1',
            'levels.*.score' => 'required|integer|min:1',
            'levels.*.name' => 'required|string|max:255',
            'levels.*.definition' => 'nullable|string',
            'is_scarcity_dimension' => 'nullable|boolean',
        ]);
    }

    /**
     * Ensure the combined weight of all dimensions never exceeds 100%.
     * (It only needs to equal exactly 100% once all dimensions are entered.)
     */
    private function assertWeightBudget(int $existingTotal, int $newWeight): void
    {
        $projectedTotal = $existingTotal + $newWeight;

        if ($projectedTotal > self::TOTAL_WEIGHT_TARGET) {
            $remaining = max(self::TOTAL_WEIGHT_TARGET - $existingTotal, 0);

            throw \Illuminate\Validation\ValidationException::withMessages([
                'weight' => "Total weight across all dimensions cannot exceed 100%. Currently allocated: {$existingTotal}%. You can use at most {$remaining}% here.",
            ]);
        }
    }
}