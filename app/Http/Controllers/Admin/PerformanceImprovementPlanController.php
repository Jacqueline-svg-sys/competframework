<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerformanceImprovementPlan;
use App\Models\Subsidiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Org-wide view of every auto-generated Performance Improvement Plan.
 * Nothing here is created by hand — PerformancePlan::maybeGenerateImprovementPlan()
 * is the only thing that ever creates one, triggered from End-Year Calibration.
 */
class PerformanceImprovementPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = PerformanceImprovementPlan::with(['employee.subsidiary', 'employee.department', 'items'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'active');
        }

        if ($request->filled('subsidiary_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('subsidiary_id', $request->subsidiary_id));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $plans = $query->paginate(20)->withQueryString();

        $subsidiaries = Subsidiary::orderBy('name')->get(['id', 'name']);

        return view('admin.performance-improvement-plans.index', compact('plans', 'subsidiaries'));
    }

    public function show(PerformanceImprovementPlan $performance_improvement_plan)
    {
        $performance_improvement_plan->load(['employee.subsidiary', 'employee.department', 'employee.manager', 'items', 'notes.user', 'closedBy', 'performancePlan.cycle']);

        return view('admin.performance-improvement-plans.show', ['pip' => $performance_improvement_plan]);
    }

    public function storeNote(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        $validated = $request->validate(['note' => 'required|string']);

        $performance_improvement_plan->notes()->create([
            'user_id' => Auth::id(),
            'note' => $validated['note'],
        ]);

        return redirect()
            ->route('admin.performance-improvement-plans.show', $performance_improvement_plan)
            ->with('success', 'Note added.');
    }

    public function close(Request $request, PerformanceImprovementPlan $performance_improvement_plan)
    {
        abort_unless($performance_improvement_plan->isActive(), 422, 'This plan is already closed.');

        $validated = $request->validate(['closure_notes' => 'nullable|string']);

        $performance_improvement_plan->update([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_by' => Auth::id(),
            'closure_notes' => $validated['closure_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.performance-improvement-plans.index')
            ->with('success', 'Performance Improvement Plan closed.');
    }
}
