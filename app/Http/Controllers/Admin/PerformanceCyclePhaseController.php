<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerformanceCycle;
use App\Models\PerformanceCyclePhase;
use App\Models\PerformanceCyclePhaseReopening;
use App\Models\Subsidiary;
use Illuminate\Http\Request;

class PerformanceCyclePhaseController extends Controller
{
    public function update(Request $request, PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase)
    {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $phase->update($validated);

        return redirect()
            ->route('admin.performance-cycles.edit', $performance_cycle)
            ->with('success', $phase->label() . ' phase updated.');
    }

    public function open(PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase)
    {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        if (! $phase->start_date || ! $phase->end_date) {
            return back()->with('error', $phase->label() . ' needs both a start and end date before it can be opened.');
        }

        $today = now()->startOfDay();

        if ($today->lt($phase->start_date) || $today->gt($phase->end_date)) {
            return back()->with('error', $phase->label() . " can only be opened between {$phase->start_date->format('d M Y')} and {$phase->end_date->format('d M Y')} — today is outside that window.");
        }

        $phase->update(['status' => 'open', 'opened_at' => now()]);

        return back()->with('success', $phase->label() . ' phase opened.');
    }

    public function close(PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase)
    {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        $phase->update(['status' => 'closed', 'closed_at' => now()]);

        return back()->with('success', $phase->label() . ' phase closed.');
    }

    public function createReopening(PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase)
    {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        if (! $phase->isClosed()) {
            return redirect()
                ->route('admin.performance-cycles.edit', $performance_cycle)
                ->with('error', 'Only a closed phase can be reopened for a specific scope.');
        }

        $phase->load('activeReopenings.subsidiary', 'activeReopenings.department', 'activeReopenings.employee');
        $subsidiaries = Subsidiary::orderBy('name')->get(['id', 'name']);

        return view('admin.performance-cycles.phases.reopen', [
            'cycle' => $performance_cycle,
            'phase' => $phase,
            'subsidiaries' => $subsidiaries,
        ]);
    }

    public function storeReopening(Request $request, PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase)
    {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        if (! $phase->isClosed()) {
            return redirect()
                ->route('admin.performance-cycles.edit', $performance_cycle)
                ->with('error', 'Only a closed phase can be reopened for a specific scope.');
        }

        $validated = $request->validate([
            'scope_type' => 'required|string|in:' . implode(',', array_keys(PerformanceCyclePhaseReopening::SCOPE_TYPES)),
            'subsidiary_id' => 'nullable|required_if:scope_type,subsidiary|exists:subsidiaries,id',
            'department_id' => 'nullable|required_if:scope_type,department|exists:departments,id',
            'employee_id' => 'nullable|required_if:scope_type,employee|exists:employees,id',
            'reason' => 'nullable|string',
            'reopened_until' => 'nullable|date|after_or_equal:today',
        ]);

        $phase->reopenings()->create($validated + ['reopened_by' => auth()->id()]);

        return redirect()
            ->route('admin.performance-cycles.phases.reopenings.create', [$performance_cycle, $phase])
            ->with('success', 'Phase reopened for the selected scope.');
    }

    public function destroyReopening(
        PerformanceCycle $performance_cycle,
        PerformanceCyclePhase $phase,
        PerformanceCyclePhaseReopening $reopening
    ) {
        $this->assertBelongsToCycle($performance_cycle, $phase);

        if ($reopening->performance_cycle_phase_id !== $phase->id) {
            abort(404);
        }

        $reopening->update(['revoked_at' => now(), 'revoked_by' => auth()->id()]);

        return back()->with('success', 'Reopening revoked.');
    }

    private function assertBelongsToCycle(PerformanceCycle $performance_cycle, PerformanceCyclePhase $phase): void
    {
        if ($phase->performance_cycle_id !== $performance_cycle->id) {
            abort(404);
        }
    }
}
