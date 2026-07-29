<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Successor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Manager's mirror of Admin\SuccessorController (the Succession Pipeline),
 * scoped to the manager's own team. Admin assesses readiness and submits it
 * for approval; the manager reviews it, can tweak scores/notes, and approves
 * — a single action that saves any changes and approves in the same step —
 * or reopens it for admin to revise. Nominating a new successor or removing
 * one stays admin-only.
 */
class SuccessorController extends Controller
{
    public function index()
    {
        $teamEmployeeIds = $this->getManagerEmployees()->pluck('id');

        $successors = Successor::with(['criticalRole', 'employee'])
            ->whereIn('employee_id', $teamEmployeeIds)
            ->latest()
            ->paginate(10);

        return view('manager.successors.index', compact('successors'));
    }

    public function show(Successor $successor)
    {
        $this->authorizeEmployee($successor->employee);

        $successor->load(['criticalRole', 'employee', 'competencyScores', 'submittedForApprovalBy', 'approvedBy']);
        $assessment = $successor->readinessAssessment();

        return view('manager.successors.show', compact('successor', 'assessment'));
    }

    public function storeAssessment(Request $request, Successor $successor)
    {
        $this->authorizeEmployee($successor->employee);

        abort_if($successor->isApproved(), 422, 'This record is approved. Reopen it before making changes.');

        $competencyIds = $successor->requiredCompetencies()->pluck('competency_id');

        $rules = [
            'notes' => 'nullable|string',
            'scores' => 'nullable|array',
            'interventions' => 'nullable|array',
            'target_year' => 'nullable|array',
            'target_month' => 'nullable|array',
        ];

        foreach ($competencyIds as $competencyId) {
            $rules["scores.{$competencyId}"] = 'nullable|integer|min:0|max:5';
            $rules["interventions.{$competencyId}"] = 'nullable|string|max:255';
            $rules["target_year.{$competencyId}"] = 'nullable|integer|min:2000|max:2100';
            $rules["target_month.{$competencyId}"] = 'nullable|integer|min:1|max:12';
        }

        $validated = $request->validate($rules);

        foreach ($validated['scores'] ?? [] as $competencyId => $score) {
            if ($score === null || $score === '') {
                continue;
            }

            $successor->competencyScores()->updateOrCreate(
                ['competency_id' => $competencyId],
                [
                    'score' => $score,
                    'intervention' => $validated['interventions'][$competencyId] ?? null,
                    'target_year' => $validated['target_year'][$competencyId] ?? null,
                    'target_month' => $validated['target_month'][$competencyId] ?? null,
                ]
            );
        }

        // Readiness is always derived from the scores just saved, never entered manually.
        $successor->unsetRelation('competencyScores');
        $computedReadiness = $successor->readinessAssessment()['suggestedReadiness'];

        // Approving always saves whatever the manager just changed in the same step.
        $successor->update([
            'readiness' => $computedReadiness,
            'notes' => $validated['notes'] ?? null,
            'status' => Successor::STATUS_APPROVED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('manager.successors.show', $successor)
            ->with('success', 'Readiness assessment saved and approved.');
    }

    /**
     * Reopens a record the manager approved, so admin can revise and
     * resubmit it.
     */
    public function reopen(Successor $successor)
    {
        $this->authorizeEmployee($successor->employee);

        abort_unless($successor->isApproved(), 422, 'This record is not approved.');

        $successor->update([
            'status' => Successor::STATUS_ACTIVE,
            'submitted_for_approval_by' => null,
            'submitted_for_approval_at' => null,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()
            ->route('manager.successors.show', $successor)
            ->with('success', 'Successor record reopened.');
    }

    // ── Shared helpers (mirrors Manager\DevelopmentPlanController) ──────
    private function getManagerEmployees(): \Illuminate\Database\Eloquent\Collection
    {
        $user = Auth::user();

        $employees = Employee::where('manager_id', $user->id)->get();

        if ($employees->isEmpty()) {
            $managerEmployee = Employee::where('user_id', $user->id)->first();

            if ($managerEmployee) {
                $employees = Employee::where('manager_id', $managerEmployee->id)->get();
            }
        }

        return $employees;
    }

    private function authorizeEmployee(?Employee $employee): void
    {
        abort_if(! $employee, 403);

        $user = Auth::user();

        $authorizedByUserId = $employee->manager_id === $user->id;
        $managerEmployee = Employee::where('user_id', $user->id)->first();
        $authorizedByEmployeeId = $managerEmployee && $employee->manager_id === $managerEmployee->id;

        abort_if(
            ! $authorizedByUserId && ! $authorizedByEmployeeId,
            403,
            'This employee is not under your supervision.'
        );
    }
}
