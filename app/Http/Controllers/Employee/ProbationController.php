<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Probation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProbationController extends Controller
{
    public function index()
    {
        $employee = $this->employeeOrFail();

        $probations = Probation::where('employee_id', $employee->id)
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

        return view('employee.probations.index', compact('employee', 'probations', 'stats'));
    }

    public function show(Probation $probation)
    {
        $employee = $this->employeeOrFail();

        abort_if($probation->employee_id !== $employee->id, 403);
        abort_unless($probation->hasDatesSet(), 404);

        $employeeProbations = Probation::where('employee_id', $employee->id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->latest()
            ->get();

        return view('employee.probations.show', compact('probation', 'employeeProbations'));
    }

    /**
     * Section D — the employee's own feedback and sign-off — plus a
     * self-rating for Section B, kept in its own columns (self_factor_scores
     * etc.) so it never overwrites the manager's evaluator ratings.
     */
    public function submitFeedback(Request $request, Probation $probation)
    {
        $employee = $this->employeeOrFail();

        abort_if($probation->employee_id !== $employee->id, 403);
        abort_unless($probation->hasDatesSet(), 404);
        abort_unless($probation->isActive(), 422, 'This probation has already been submitted or decided.');
        abort_if($probation->isEmployeeSubmitted(), 422, 'You have already submitted your feedback for this review.');

        $factorRules = [];
        foreach (Probation::FACTORS as $code => $factor) {
            $factorRules["self_factor_scores.{$code}"] = "required|integer|min:0|max:{$factor['max']}";
            $factorRules["self_factor_comments.{$code}"] = 'required|string';
        }

        $validated = $request->validate([
            ...$factorRules,
            'self_meets_expectations_comment' => 'required|string',
            'self_training_planned_comment' => 'required|string',
            'self_concerns_discussed_comment' => 'required|string',
            'self_improvement_areas_comment' => 'required|string',
            'hr_orientation_comment' => 'required|string',
            'dept_orientation_comment' => 'required|string',
            'job_description_differs_comment' => 'required|string',
            'additional_support_comment' => 'required|string',
        ]);

        $probation->update([
            ...$validated,
            'self_total_score' => Probation::computeTotalScore($validated['self_factor_scores']),
            'employee_submitted_at' => now(),
            'status' => $probation->isManagerSubmitted() ? Probation::STATUS_PENDING_DECISION : Probation::STATUS_ACTIVE,
        ]);

        return redirect()
            ->route('employee.probations.show', $probation)
            ->with('success', 'Your feedback and self-rating have been submitted.');
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
