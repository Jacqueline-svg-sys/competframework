<?php

namespace App\Models;

use App\Notifications\PerformanceImprovementPlanCreated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformancePlan extends Model
{
    const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'returned' => 'Returned',
        'approved' => 'Approved',
    ];

    protected $fillable = [
        'performance_cycle_id',
        'employee_id',
        'status',
        'submitted_at',
        'approved_at',
        'supervisor_comments',
        'mid_year_self_submitted_at',
        'mid_year_supervisor_submitted_at',
        'mid_year_self_comment',
        'mid_year_supervisor_comment',
        'calibration_pre_score',
        'calibration_score',
        'calibration_comment',
        'calibrated_by',
        'calibrated_at',
        'end_year_self_submitted_at',
        'end_year_supervisor_submitted_at',
        'end_year_self_comment',
        'end_year_supervisor_comment',
        'end_year_calibration_pre_score',
        'end_year_calibration_score',
        'end_year_calibration_comment',
        'end_year_calibrated_by',
        'end_year_calibrated_by_name',
        'end_year_calibrated_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'mid_year_self_submitted_at' => 'datetime',
        'mid_year_supervisor_submitted_at' => 'datetime',
        'calibration_pre_score' => 'float',
        'calibration_score' => 'float',
        'calibrated_at' => 'datetime',
        'end_year_self_submitted_at' => 'datetime',
        'end_year_supervisor_submitted_at' => 'datetime',
        'end_year_calibration_pre_score' => 'float',
        'end_year_calibration_score' => 'float',
        'end_year_calibrated_at' => 'datetime',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PerformanceCycle::class, 'performance_cycle_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function coreValues(): HasMany
    {
        return $this->hasMany(PerformancePlanCoreValue::class)->orderBy('sort_order');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(PerformancePlanTarget::class)->orderBy('sort_order');
    }

    public function ldObjectives(): HasMany
    {
        return $this->hasMany(PerformancePlanLdObjective::class)->orderBy('sort_order');
    }

    public function calibratedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calibrated_by');
    }

    public function endYearCalibratedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'end_year_calibrated_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(PerformancePlanAttachment::class)->latest();
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    public function targetsWeightTotal(): int
    {
        return (int) $this->targets->sum('weight');
    }

    public function ldWeightTotal(): int
    {
        return (int) $this->ldObjectives->sum('weight');
    }

    /**
     * Per IPT-03/04 and LND-03/04: both sections must total exactly the
     * cycle's configured weighting, and the target count must fall within
     * the cycle's configured min/max (IPT-06).
     */
    public function isReadyToSubmit(): bool
    {
        $cycle = $this->cycle;

        if (! $cycle) {
            return false;
        }

        $weightsValid = $this->targetsWeightTotal() === $cycle->individual_targets_weight
            && $this->ldWeightTotal() === $cycle->ld_weight;

        $count = $this->targets->count();
        $countValid = (! $cycle->min_targets || $count >= $cycle->min_targets)
            && (! $cycle->max_targets || $count <= $cycle->max_targets);

        return $weightsValid && $countValid;
    }

    /**
     * Per TSW-04/TAR-02: an employee may only edit while the plan is in
     * draft/returned status AND the Target Setting phase is open for them
     * (directly, or via a scoped reopening).
     */
    public function isEditableByEmployee(): bool
    {
        $phase = $this->cycle?->phases->firstWhere('type', 'target_setting');

        if (! $phase) {
            return false;
        }

        if (in_array($this->status, ['draft', 'returned'])) {
            return $phase->isOpenFor($this->employee);
        }

        // A Submitted/Approved plan is normally locked once Target Setting
        // moves on — but an HR reopening scoped to this employee (or their
        // subsidiary/department, or the whole org) explicitly unlocks it
        // for revision, regardless of the phase's own status.
        return $phase->hasActiveReopeningFor($this->employee);
    }

    /**
     * A manager may add/edit/delete Individual Targets and L&D (not Core
     * Values, which stay HR-template-only per CVA-02) on a direct report's
     * plan while it awaits their decision — i.e. only in 'submitted' status,
     * before they Approve or Return it.
     */
    public function isEditableByManager(): bool
    {
        return $this->status === 'submitted';
    }

    // =========================================================================
    // Mid-Year Review helpers (FRS Sections 10 & 11)
    // =========================================================================

    public function midYearPhase(): ?PerformanceCyclePhase
    {
        return $this->cycle?->phases->firstWhere('type', 'mid_year');
    }

    public function isMidYearOpenFor(Employee $employee): bool
    {
        $phase = $this->midYearPhase();

        return $phase && $phase->isOpenFor($employee);
    }

    /**
     * Per MYR-01/TSW-style gating: an employee may self-assess only once Target
     * Setting has been approved, the Mid-Year phase is open for them, and they
     * haven't already submitted their self-assessment.
     */
    public function isMidYearSelfEditable(Employee $employee): bool
    {
        return $this->status === 'approved'
            && $this->isMidYearOpenFor($employee)
            && is_null($this->mid_year_self_submitted_at);
    }

    /**
     * Per MYR-03/MYR-04: the supervisor may score/comment only after the
     * employee's self-assessment has been routed to them, while the phase
     * remains open, and until they've submitted their own assessment.
     */
    public function isMidYearSupervisorEditable(): bool
    {
        return $this->status === 'approved'
            && $this->isMidYearOpenFor($this->employee)
            && ! is_null($this->mid_year_self_submitted_at)
            && is_null($this->mid_year_supervisor_submitted_at);
    }

    /**
     * Per TAR-01: amendment rights are restricted to the Supervisor role and
     * only during an open Mid-Year Review phase — independent of self/supervisor
     * assessment submission state.
     */
    public function isTargetAmendableBySupervisor(): bool
    {
        return $this->isMidYearOpenFor($this->employee);
    }

    /**
     * Per MYR-05: mandatory fields (scores) must be complete before submission.
     */
    public function isMidYearSelfReadyToSubmit(): bool
    {
        return $this->coreValues->every(fn ($row) => ! is_null($row->mid_year_self_score) && filled($row->mid_year_self_comment))
            && $this->targets->every(fn ($row) => ! is_null($row->mid_year_self_score) && filled($row->mid_year_self_comment))
            && $this->ldObjectives->every(fn ($row) => ! is_null($row->mid_year_self_score) && filled($row->mid_year_self_comment));
    }

    public function isMidYearSupervisorReadyToSubmit(): bool
    {
        return $this->coreValues->every(fn ($row) => ! is_null($row->mid_year_supervisor_score) && filled($row->mid_year_supervisor_comment))
            && $this->targets->every(fn ($row) => ! is_null($row->mid_year_supervisor_score) && filled($row->mid_year_supervisor_comment))
            && $this->ldObjectives->every(fn ($row) => ! is_null($row->mid_year_supervisor_score) && filled($row->mid_year_supervisor_comment));
    }

    public function midYearSelfOverallScore(): ?float
    {
        return $this->weightedScore('mid_year_self_score', coreValueScoreIsRatio: true);
    }

    public function midYearSupervisorOverallScore(): ?float
    {
        return $this->weightedScore('mid_year_supervisor_score', coreValueScoreIsRatio: true);
    }

    /**
     * Overall score across Core Values + Targets + L&D, or null until every
     * row has the given score column set. Shared by the Mid-Year and
     * End-Year overall-score methods.
     *
     * Individual Targets are NOT weighted — each target's raw score is
     * summed directly, unlike Core Values and L&D which still contribute
     * weight% x score/100 (or weight% x score/2 for Core Values' 0.0-2.0
     * frequency scale, where 2.0 is the ceiling — "Always" fully meets the
     * value, it cannot be exceeded).
     */
    private function weightedScore(string $column, bool $coreValueScoreIsRatio = false): ?float
    {
        return $this->weightedScoreUsing(fn ($row) => $row->{$column}, $coreValueScoreIsRatio);
    }

    /**
     * Same weighting rules as weightedScore(), but the per-row score is
     * resolved via a callback instead of a single fixed column — lets a
     * caller blend columns per row (e.g. the committee's End-Year override
     * falling back to the supervisor's score).
     */
    private function weightedScoreUsing(callable $scoreFor, bool $coreValueScoreIsRatio = false): ?float
    {
        $items = $this->coreValues
            ->concat($this->targets)
            ->concat($this->ldObjectives);

        if ($items->contains(fn ($row) => is_null($scoreFor($row)))) {
            return null;
        }

        return (float) $items->sum(function ($row) use ($scoreFor, $coreValueScoreIsRatio) {
            $score = $scoreFor($row);

            if ($row instanceof PerformancePlanTarget) {
                return $score;
            }

            if ($coreValueScoreIsRatio && $row instanceof PerformancePlanCoreValue) {
                return $row->weight * $score / 2;
            }

            return $row->weight * $score / 100;
        });
    }

    // =========================================================================
    // Calibration helpers (FRS Section 13)
    // =========================================================================

    /**
     * Calibration shares the same open/close window as Mid-Year Appraisal —
     * HR opens/closes "Mid-Year" once, covering both.
     */
    public function calibrationPhase(): ?PerformanceCyclePhase
    {
        return $this->midYearPhase();
    }

    public function isCalibrationOpenFor(Employee $employee): bool
    {
        $phase = $this->calibrationPhase();

        return $phase && $phase->isOpenFor($employee);
    }

    public function isPendingCalibration(): bool
    {
        return ! is_null($this->mid_year_supervisor_submitted_at) && is_null($this->calibrated_at);
    }

    public function isCalibrated(): bool
    {
        return ! is_null($this->calibrated_at);
    }

    /**
     * The score calibration is being performed against. Falls back to a live
     * projection from the Mid-Year supervisor score until the pre-score has
     * actually been snapshotted (which happens the moment HR opens the
     * calibration detail screen for this plan).
     */
    public function calibrationPreScore(): ?float
    {
        return $this->calibration_pre_score ?? $this->midYearSupervisorOverallScore();
    }

    public function calibrationFinalScore(): ?float
    {
        return $this->calibration_score ?? $this->calibrationPreScore();
    }

    // =========================================================================
    // End-Year Review helpers (FRS Section 12)
    // =========================================================================

    public function endYearPhase(): ?PerformanceCyclePhase
    {
        return $this->cycle?->phases->firstWhere('type', 'end_year');
    }

    public function isEndYearOpenFor(Employee $employee): bool
    {
        $phase = $this->endYearPhase();

        return $phase && $phase->isOpenFor($employee);
    }

    /**
     * Whether the Mid-Year prerequisite for End-Year has been satisfied —
     * either the supervisor's Mid-Year review is actually complete, or an
     * HR reopening scoped to this employee (or their subsidiary/department,
     * or the whole org) explicitly waives it. Shared by isEndYearSelfEditable
     * and the manager's End-Year Review link visibility, so both agree on
     * when End-Year is reachable.
     */
    public function isEndYearPrerequisiteMetFor(Employee $employee): bool
    {
        if (! is_null($this->mid_year_supervisor_submitted_at)) {
            return true;
        }

        return (bool) $this->endYearPhase()?->hasActiveReopeningFor($employee);
    }

    /**
     * Per EYR-01: End-Year follows the Mid-Year process, so self-assessment
     * normally can't start until the supervisor's Mid-Year review is
     * complete (Mid-Year Calibration is no longer part of that gate) — but
     * an HR reopening scoped to this employee (or their subsidiary/
     * department, or the whole org) explicitly unlocks End-Year anyway,
     * even if the Mid-Year supervisor review was never completed.
     */
    public function isEndYearSelfEditable(Employee $employee): bool
    {
        return $this->status === 'approved'
            && is_null($this->end_year_self_submitted_at)
            && $this->isEndYearPrerequisiteMetFor($employee)
            && $this->isEndYearOpenFor($employee);
    }

    public function isEndYearSupervisorEditable(): bool
    {
        return $this->status === 'approved'
            && $this->isEndYearOpenFor($this->employee)
            && ! is_null($this->end_year_self_submitted_at)
            && is_null($this->end_year_supervisor_submitted_at);
    }

    /**
     * Per EYR-05: mandatory fields (scores) must be complete before submission.
     */
    public function isEndYearSelfReadyToSubmit(): bool
    {
        return $this->coreValues->every(fn ($row) => ! is_null($row->end_year_self_score) && filled($row->end_year_self_comment))
            && $this->targets->every(fn ($row) => ! is_null($row->end_year_self_score) && filled($row->end_year_self_comment))
            && $this->ldObjectives->every(fn ($row) => ! is_null($row->end_year_self_score) && filled($row->end_year_self_comment));
    }

    public function isEndYearSupervisorReadyToSubmit(): bool
    {
        return $this->coreValues->every(fn ($row) => ! is_null($row->end_year_supervisor_score) && filled($row->end_year_supervisor_comment))
            && $this->targets->every(fn ($row) => ! is_null($row->end_year_supervisor_score) && filled($row->end_year_supervisor_comment))
            && $this->ldObjectives->every(fn ($row) => ! is_null($row->end_year_supervisor_score) && filled($row->end_year_supervisor_comment));
    }

    public function endYearSelfOverallScore(): ?float
    {
        return $this->weightedScore('end_year_self_score', coreValueScoreIsRatio: true);
    }

    public function endYearSupervisorOverallScore(): ?float
    {
        return $this->weightedScore('end_year_supervisor_score', coreValueScoreIsRatio: true);
    }

    // =========================================================================
    // End-Year Calibration helpers (second Calibration pass, FRS Section 13)
    // =========================================================================

    /**
     * End-Year Calibration shares the same open/close window as End-Year
     * Appraisal — HR opens/closes "End of Year" once, covering both.
     */
    public function endYearCalibrationPhase(): ?PerformanceCyclePhase
    {
        return $this->endYearPhase();
    }

    public function isEndYearCalibrationOpenFor(Employee $employee): bool
    {
        $phase = $this->endYearCalibrationPhase();

        return $phase && $phase->isOpenFor($employee);
    }

    public function isPendingEndYearCalibration(): bool
    {
        return ! is_null($this->end_year_supervisor_submitted_at) && is_null($this->end_year_calibrated_at);
    }

    public function isEndYearCalibrated(): bool
    {
        return ! is_null($this->end_year_calibrated_at);
    }

    public function endYearCalibrationPreScore(): ?float
    {
        return $this->end_year_calibration_pre_score ?? $this->endYearSupervisorOverallScore();
    }

    /**
     * The score to actually rate the employee on: the committee's manually
     * entered final score if one was recorded, otherwise the committee's
     * calculated score (row-level Core Value/Target/L&D scores, each
     * falling back to the Manager Score where the committee left it as "No
     * change"), otherwise the Manager Score snapshot as a last resort.
     */
    public function endYearCalibrationFinalScore(): ?float
    {
        return $this->end_year_calibration_score
            ?? $this->endYearCommitteeCalibrationScore()
            ?? $this->endYearCalibrationPreScore();
    }

    /**
     * The committee's effective calibration score — per Core Value/Target/
     * L&D row, the committee's own score if it entered one, otherwise the
     * supervisor's End-Year score for that row ("No change" means "same as
     * the Manager"). Falls back row-by-row rather than requiring every row
     * to be explicitly re-scored, so this is available as soon as the
     * supervisor's own End-Year assessment is complete.
     */
    public function endYearCommitteeCalibrationScore(): ?float
    {
        return $this->weightedScoreUsing(
            fn ($row) => $row->end_year_calibration_score ?? $row->end_year_supervisor_score,
            coreValueScoreIsRatio: true
        );
    }

    // =========================================================================
    // Performance Improvement Plan (PIP) — fully automatic, no form
    // =========================================================================

    /**
     * Called whenever a score feeding the End-Year final calibration score
     * changes (committee row scores, or the final rating itself). If the
     * final score is below 60%, (re)generates this employee's active PIP —
     * refreshing an existing one in place rather than creating duplicates —
     * flagging every Core Value/Target/L&D row whose own final score
     * (calibration score, falling back to the supervisor's — "No change"
     * means "same as the Manager") is also below 60%. Core Values' 0-2
     * frequency scale is converted to a 0-100% equivalent for the
     * threshold comparison. Left alone (not auto-closed) if a later
     * revision raises the score back to 60%+ — closing is a deliberate,
     * separate action.
     */
    public function maybeGenerateImprovementPlan(): void
    {
        $this->loadMissing('coreValues', 'targets', 'ldObjectives', 'employee.user', 'employee.manager');

        $finalScore = $this->endYearCalibrationFinalScore();

        if ($finalScore === null || $finalScore >= 60) {
            return;
        }

        $pip = PerformanceImprovementPlan::where('employee_id', $this->employee_id)
            ->where('status', 'active')
            ->first();

        $isNew = ! $pip;

        if ($isNew) {
            $pip = PerformanceImprovementPlan::create([
                'employee_id' => $this->employee_id,
                'performance_plan_id' => $this->id,
                'final_score' => $finalScore,
                'status' => 'active',
            ]);
        } else {
            $pip->update([
                'performance_plan_id' => $this->id,
                'final_score' => $finalScore,
            ]);
            $pip->items()->delete();
        }

        foreach ($this->coreValues as $cv) {
            $score = $cv->end_year_calibration_score ?? $cv->end_year_supervisor_score;

            if ($score !== null && ($score / 2 * 100) < 60) {
                $pip->items()->create([
                    'section' => 'core_value',
                    'title' => $cv->core_value,
                    'detail' => $cv->target,
                    'weight' => $cv->weight,
                    'score' => $score / 2 * 100,
                ]);
            }
        }

        foreach ($this->targets as $target) {
            $score = $target->end_year_calibration_score ?? $target->end_year_supervisor_score;

            if ($score !== null && $score < 60) {
                $pip->items()->create([
                    'section' => 'target',
                    'title' => $target->key_performance_area,
                    'detail' => $target->objective,
                    'weight' => $target->weight,
                    'score' => $score,
                ]);
            }
        }

        foreach ($this->ldObjectives as $ld) {
            $score = $ld->end_year_calibration_score ?? $ld->end_year_supervisor_score;

            if ($score !== null && $score < 60) {
                $pip->items()->create([
                    'section' => 'ld',
                    'title' => $ld->learning_need,
                    'detail' => $ld->development_activity,
                    'weight' => $ld->weight,
                    'score' => $score,
                ]);
            }
        }

        if ($isNew) {
            $this->employee->user?->notify(new PerformanceImprovementPlanCreated($pip));
            $this->employee->manager?->notify(new PerformanceImprovementPlanCreated($pip));
            User::notifyAdmins(new PerformanceImprovementPlanCreated($pip), auth()->id());
        }
    }
}
