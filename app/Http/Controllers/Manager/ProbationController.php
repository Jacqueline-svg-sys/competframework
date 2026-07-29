<?php

namespace App\Http\Controllers\Manager;

use App\Exports\ProbationExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Probation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ProbationController extends Controller
{
    public function index()
    {
        $employeeIds = Employee::where('manager_id', Auth::id())->pluck('id');

        $probations = Probation::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        $stats = [
            'active' => $probations->where('status', Probation::STATUS_ACTIVE)->count(),
            'pending_decision' => $probations->where('status', Probation::STATUS_PENDING_DECISION)->count(),
            'confirmed' => $probations->where('decision', Probation::DECISION_CONFIRMED)->count(),
            'extended' => $probations->where('decision', Probation::DECISION_EXTENDED)->count(),
            'terminated' => $probations->where('decision', Probation::DECISION_TERMINATED)->count(),
        ];

        return view('manager.probations.index', compact('probations', 'stats'));
    }

    public function show(Probation $probation)
    {
        $this->authorizeProbation($probation);

        $probation->load('employee');

        $employeeProbations = Probation::where('employee_id', $probation->employee_id)
            ->latest()
            ->get();

        return view('manager.probations.show', compact('probation', 'employeeProbations'));
    }

    public function exportExcel(Probation $probation)
    {
        $this->authorizeProbation($probation);

        $probation->loadMissing(['employee.subsidiary', 'employee.department', 'employee.manager', 'decidedBy']);

        $fileName = Str::slug($probation->employee?->full_name ?? 'probation') . '_probation_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new ProbationExport($probation), $fileName);
    }

    public function exportPdf(Probation $probation)
    {
        $this->authorizeProbation($probation);

        $probation->loadMissing(['employee.subsidiary', 'employee.department', 'employee.manager', 'decidedBy']);

        $pdf = Pdf::loadView('reports.probation-pdf', compact('probation'))->setPaper('a4', 'portrait');

        $fileName = Str::slug($probation->employee?->full_name ?? 'probation') . '_probation_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Section B (9 rated factors + per-factor comments) and Section C
     * (employee development questions, free-text) — the manager's sign-off.
     * PRB-02: the total is always summed server-side from the submitted
     * ratings, never trusted from the client.
     */
    public function submitEvaluation(Request $request, Probation $probation)
    {
        $this->authorizeProbation($probation);

        abort_unless($probation->isActive(), 422, 'This probation has already been submitted or decided.');

        $factorRules = [];
        foreach (Probation::FACTORS as $code => $factor) {
            $factorRules["factor_scores.{$code}"] = "required|integer|min:0|max:{$factor['max']}";
            $factorRules["factor_comments.{$code}"] = 'required|string';
        }

        $validated = $request->validate([
            ...$factorRules,
            'evaluation_date' => 'required|date',
            'meets_expectations_comment' => 'required|string',
            'training_planned_comment' => 'required|string',
            'concerns_discussed_comment' => 'required|string',
            'improvement_areas_comment' => 'required|string',
        ]);

        $totalScore = Probation::computeTotalScore($validated['factor_scores']);

        $probation->update([
            'factor_scores' => $validated['factor_scores'],
            'total_score' => $totalScore,
            'factor_comments' => $validated['factor_comments'],
            'evaluation_date' => $validated['evaluation_date'],
            'meets_expectations_comment' => $validated['meets_expectations_comment'],
            'training_planned_comment' => $validated['training_planned_comment'],
            'concerns_discussed_comment' => $validated['concerns_discussed_comment'],
            'improvement_areas_comment' => $validated['improvement_areas_comment'],
            'manager_signed_by' => Auth::id(),
            'manager_submitted_at' => now(),
            'status' => $probation->isEmployeeSubmitted() ? Probation::STATUS_PENDING_DECISION : Probation::STATUS_ACTIVE,
        ]);

        return redirect()
            ->route('manager.probations.show', $probation)
            ->with('success', 'Evaluation submitted.');
    }

    private function authorizeProbation(Probation $probation): void
    {
        abort_if($probation->employee->manager_id !== Auth::id(), 403, 'This probation record does not belong to your team.');
        abort_unless($probation->hasDatesSet(), 404);
    }
}
