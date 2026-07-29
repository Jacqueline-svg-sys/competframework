<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PerformanceCycle;
use App\Models\PerformancePlan;
use App\Models\Subsidiary;
use App\Models\User;
use App\Notifications\EndYearCalibrationCompleted;
use Illuminate\Http\Request;

class PerformanceEndYearCalibrationController extends Controller
{
    public function index(PerformanceCycle $performance_cycle, Request $request)
    {
        $performance_cycle->load('ratingBands');

        $filters = $request->only(['subsidiary_id', 'department_id', 'job_grade']);

        $plans = PerformancePlan::with(['employee.subsidiary', 'employee.department', 'coreValues', 'targets', 'ldObjectives'])
            ->where('performance_cycle_id', $performance_cycle->id)
            ->whereNotNull('end_year_supervisor_submitted_at')
            ->when($filters['subsidiary_id'] ?? null, fn ($q, $v) => $q->whereHas('employee', fn ($eq) => $eq->where('subsidiary_id', $v)))
            ->when($filters['department_id'] ?? null, fn ($q, $v) => $q->whereHas('employee', fn ($eq) => $eq->where('department_id', $v)))
            ->when($filters['job_grade'] ?? null, fn ($q, $v) => $q->whereHas('employee', fn ($eq) => $eq->where('job_grade', $v)))
            ->get()
            ->sortByDesc(fn (PerformancePlan $plan) => $plan->endYearCalibrationFinalScore())
            ->values();

        return view('admin.performance-cycles.end-year-calibration.index', [
            'cycle' => $performance_cycle,
            'plans' => $plans,
            'subsidiaries' => Subsidiary::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'jobGrades' => Employee::whereNotNull('job_grade')->distinct()->orderBy('job_grade')->pluck('job_grade'),
            'filters' => $filters,
        ]);
    }

    public function show(PerformanceCycle $performance_cycle, PerformancePlan $plan)
    {
        $this->assertBelongsToCycle($performance_cycle, $plan);

        $plan->load('coreValues', 'targets', 'ldObjectives', 'employee', 'endYearCalibratedBy', 'attachments');
        $performance_cycle->load('ratingBands');

        if (is_null($plan->end_year_calibration_pre_score)) {
            $plan->update(['end_year_calibration_pre_score' => $plan->endYearSupervisorOverallScore()]);
        }

        return view('admin.performance-cycles.end-year-calibration.show', [
            'cycle' => $performance_cycle,
            'plan' => $plan,
        ]);
    }

    public function update(Request $request, PerformanceCycle $performance_cycle, PerformancePlan $plan)
    {
        $this->assertBelongsToCycle($performance_cycle, $plan);

        abort_unless($plan->isEndYearCalibrationOpenFor($plan->employee), 403, 'End-Year Calibration is not currently open for this employee.');

        $validated = $request->validate([
            'calibration_score' => 'required|numeric|min:0|max:1000',
            'calibration_comment' => 'nullable|string',
            'calibrated_by_name' => 'required|string|max:255',
        ]);

        $scoreChanged = round((float) $validated['calibration_score'], 1) !== round((float) $plan->end_year_calibration_pre_score, 1);

        if ($scoreChanged && empty($validated['calibration_comment'])) {
            return back()
                ->withErrors(['calibration_comment' => 'A justification comment is required when adjusting the score.'])
                ->withInput();
        }

        $plan->update([
            'end_year_calibration_score' => $validated['calibration_score'],
            'end_year_calibration_comment' => $validated['calibration_comment'] ?? null,
            'end_year_calibrated_by' => auth()->id(),
            'end_year_calibrated_by_name' => $validated['calibrated_by_name'],
            'end_year_calibrated_at' => now(),
        ]);

        $plan->employee->user?->notify(new EndYearCalibrationCompleted($plan));
        $plan->employee->manager?->notify(new EndYearCalibrationCompleted($plan));
        User::notifyAdmins(new EndYearCalibrationCompleted($plan), auth()->id());

        $plan->maybeGenerateImprovementPlan();

        return redirect()
            ->route('admin.performance-cycles.end-year-calibration.index', $performance_cycle)
            ->with('success', "End-Year Calibration approved for {$plan->employee->full_name}.");
    }

    /**
     * Same as updateTargets, for Core Value rows — the frequency scale
     * (0/0.5/1/1.5/2), not the free 0-200% input used by Targets/L&D.
     */
    public function updateCoreValues(Request $request, PerformanceCycle $performance_cycle, PerformancePlan $plan)
    {
        $this->assertBelongsToCycle($performance_cycle, $plan);

        abort_unless($plan->isEndYearCalibrationOpenFor($plan->employee), 403, 'End-Year Calibration is not currently open for this employee.');

        $validated = $request->validate([
            'core_values' => 'nullable|array',
            'core_values.*.id' => 'required|integer|exists:performance_plan_core_values,id',
            'core_values.*.score' => 'nullable|numeric|in:0,0.5,1,1.5,2',
            'core_values.*.comment' => 'nullable|string',
        ]);

        foreach ($validated['core_values'] ?? [] as $row) {
            $plan->coreValues()->whereKey($row['id'])->update([
                'end_year_calibration_score' => $row['score'] ?? null,
                'end_year_calibration_comment' => $row['comment'] ?? null,
            ]);
        }

        $plan->maybeGenerateImprovementPlan();

        return redirect()
            ->route('admin.performance-cycles.end-year-calibration.show', [$performance_cycle, $plan])
            ->with('success', 'Core Value scores updated.');
    }

    /**
     * The calibration committee records its own score/comment per Target,
     * kept separate from the supervisor's original End-Year assessment —
     * none of the fields are required, so the committee can leave any
     * target untouched and just save the rest.
     */
    public function updateTargets(Request $request, PerformanceCycle $performance_cycle, PerformancePlan $plan)
    {
        $this->assertBelongsToCycle($performance_cycle, $plan);

        abort_unless($plan->isEndYearCalibrationOpenFor($plan->employee), 403, 'End-Year Calibration is not currently open for this employee.');

        $validated = $request->validate([
            'targets' => 'nullable|array',
            'targets.*.id' => 'required|integer|exists:performance_plan_targets,id',
            'targets.*.score' => 'nullable|integer|min:0|max:200',
            'targets.*.comment' => 'nullable|string',
        ]);

        foreach ($validated['targets'] ?? [] as $row) {
            $plan->targets()->whereKey($row['id'])->update([
                'end_year_calibration_score' => $row['score'] ?? null,
                'end_year_calibration_comment' => $row['comment'] ?? null,
            ]);
        }

        $plan->maybeGenerateImprovementPlan();

        return redirect()
            ->route('admin.performance-cycles.end-year-calibration.show', [$performance_cycle, $plan])
            ->with('success', 'Target scores updated.');
    }

    /**
     * Same as updateTargets, for Learning & Development rows — none of the
     * fields are required.
     */
    public function updateLd(Request $request, PerformanceCycle $performance_cycle, PerformancePlan $plan)
    {
        $this->assertBelongsToCycle($performance_cycle, $plan);

        abort_unless($plan->isEndYearCalibrationOpenFor($plan->employee), 403, 'End-Year Calibration is not currently open for this employee.');

        $validated = $request->validate([
            'ld' => 'nullable|array',
            'ld.*.id' => 'required|integer|exists:performance_plan_ld_objectives,id',
            'ld.*.score' => 'nullable|integer|min:0|max:200',
            'ld.*.comment' => 'nullable|string',
        ]);

        foreach ($validated['ld'] ?? [] as $row) {
            $plan->ldObjectives()->whereKey($row['id'])->update([
                'end_year_calibration_score' => $row['score'] ?? null,
                'end_year_calibration_comment' => $row['comment'] ?? null,
            ]);
        }

        $plan->maybeGenerateImprovementPlan();

        return redirect()
            ->route('admin.performance-cycles.end-year-calibration.show', [$performance_cycle, $plan])
            ->with('success', 'Learning & Development scores updated.');
    }

    private function assertBelongsToCycle(PerformanceCycle $performance_cycle, PerformancePlan $plan): void
    {
        if ($plan->performance_cycle_id !== $performance_cycle->id) {
            abort(404);
        }
    }
}
