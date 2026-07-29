<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Digitizes the LMI Probationary Employee Performance Evaluation Form.
 * One row per review cycle — extending spawns a new row (see
 * previous_probation_id) rather than overwriting the prior cycle's scores,
 * so the full history of a re-probation survives.
 */
class Probation extends Model
{
    const STATUS_ACTIVE = 'active';

    const STATUS_PENDING_DECISION = 'pending_decision';

    const STATUS_CLOSED = 'closed';

    const DECISION_CONFIRMED = 'confirmed';

    const DECISION_EXTENDED = 'extended';

    const DECISION_TERMINATED = 'terminated';

    /**
     * Section B — fixed evaluator rating factors. Order matches the paper
     * form; every factor is out of 5 except Achievement of KPIs (out of 10),
     * for a total of 50.
     */
    const FACTORS = [
        'quality_of_work' => [
            'label' => 'Quality of Work',
            'description' => 'The extent to which the employee accomplishes assigned work of a specified quality within a specified period.',
            'max' => 5,
        ],
        'knowledge_of_job' => [
            'label' => 'Knowledge of Job',
            'description' => "The extent to which the employee knows and demonstrates why the work is done, given the employee's length of time in the current position.",
            'max' => 5,
        ],
        'relations_with_supervisor' => [
            'label' => 'Relations with Supervisor',
            'description' => 'The manner in which the employee responds to supervisory directives from their supervisor and other senior management across the group.',
            'max' => 5,
        ],
        'cooperation_with_colleagues' => [
            'label' => 'Cooperation with Colleagues – Interpersonal Skills',
            'description' => "The extent to which the employee gets along with other individuals. Consider the employee's tact, courtesy, and effectiveness dealing with co-workers, supervisors, and customers.",
            'max' => 5,
        ],
        'communications' => [
            'label' => 'Communications',
            'description' => 'The extent to which the employee understands verbal and written communication in English. Consider listening, writing, verbal and presentation skills.',
            'max' => 5,
        ],
        'attendance_and_reliability' => [
            'label' => 'Attendance and Reliability',
            'description' => 'The extent to which the employee arrives on time and demonstrates consistent attendance, and contacts their supervisor on a timely basis when late or absent.',
            'max' => 5,
        ],
        'achievement_of_kpis' => [
            'label' => "Achievement of KPI's / Adherence to Job Description",
            'description' => "Ability of the employee to successfully meet work targets set (KPI's) or adherence to the tasks outlined in the assigned job description.",
            'max' => 10,
        ],
        'capacity_to_develop' => [
            'label' => 'Capacity to Develop',
            'description' => 'The extent to which the employee demonstrates the ability and willingness to accept new or more complex duties and responsibilities.',
            'max' => 5,
        ],
        'initiative_and_creativity' => [
            'label' => 'Initiative and Creativity',
            'description' => 'The extent to which the employee is self-directed, resourceful, and creative in meeting job objectives.',
            'max' => 5,
        ],
    ];

    /** Section E — rating scale legend shown alongside the factor inputs. */
    const RATING_SCALE = [
        5 => 'Consistently exceeds the required standard of performance',
        4 => 'Significantly higher than the required standard of performance',
        3 => 'Fully meets the required standard of performance',
        2 => 'Partly meets the required standard of performance',
        1 => 'Below the required standard of performance',
    ];

    const MAX_TOTAL_SCORE = 50;

    /** Section E — decision matrix; PRB-03: applied automatically from total_score. */
    const DECISION_MATRIX = [
        ['min' => 30, 'max' => 50, 'decision' => self::DECISION_CONFIRMED],
        ['min' => 20, 'max' => 29, 'decision' => self::DECISION_EXTENDED],
        ['min' => 0, 'max' => 19, 'decision' => self::DECISION_TERMINATED],
    ];

    const DECISION_LABELS = [
        self::DECISION_CONFIRMED => 'Probation Successful – Employment Confirmed',
        self::DECISION_EXTENDED => 'Probation Extended',
        self::DECISION_TERMINATED => 'Employment Terminated',
    ];

    protected $fillable = [
        'employee_id',
        'previous_probation_id',
        'start_date',
        'end_date',
        'end_date_reminder_sent_at',
        'evaluation_date',
        'status',
        'factor_scores',
        'total_score',
        'factor_comments',
        'self_factor_scores',
        'self_total_score',
        'self_factor_comments',
        'meets_expectations',
        'meets_expectations_comment',
        'training_planned',
        'training_planned_comment',
        'concerns_discussed',
        'concerns_discussed_comment',
        'improvement_areas_identified',
        'improvement_areas_comment',
        'self_meets_expectations',
        'self_meets_expectations_comment',
        'self_training_planned',
        'self_training_planned_comment',
        'self_concerns_discussed',
        'self_concerns_discussed_comment',
        'self_improvement_areas_identified',
        'self_improvement_areas_comment',
        'manager_signed_by',
        'manager_submitted_at',
        'hr_orientation_comment',
        'dept_orientation_comment',
        'received_job_description',
        'job_description_differs_comment',
        'feels_proficient',
        'additional_support_comment',
        'employee_submitted_at',
        'decision',
        'business_head_name',
        'hr_name',
        'approved_by_name',
        'group_hr_comment',
        'decision_notes',
        'decided_by',
        'decided_at',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'end_date_reminder_sent_at' => 'datetime',
        'evaluation_date' => 'date',
        'factor_scores' => 'array',
        'factor_comments' => 'array',
        'self_factor_scores' => 'array',
        'self_factor_comments' => 'array',
        'meets_expectations' => 'boolean',
        'training_planned' => 'boolean',
        'concerns_discussed' => 'boolean',
        'improvement_areas_identified' => 'boolean',
        'self_meets_expectations' => 'boolean',
        'self_training_planned' => 'boolean',
        'self_concerns_discussed' => 'boolean',
        'self_improvement_areas_identified' => 'boolean',
        'received_job_description' => 'boolean',
        'feels_proficient' => 'boolean',
        'manager_submitted_at' => 'datetime',
        'employee_submitted_at' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function previousProbation(): BelongsTo
    {
        return $this->belongsTo(Probation::class, 'previous_probation_id');
    }

    public function nextProbation(): HasOne
    {
        return $this->hasOne(Probation::class, 'previous_probation_id');
    }

    public function managerSignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_signed_by');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isPendingDecision(): bool
    {
        return $this->status === self::STATUS_PENDING_DECISION;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * Defensive mirror of PerformanceImprovementPlan::hasDatesSet() — a
     * probation record shouldn't be visible to the employee/manager unless
     * Admin has set its start/end window.
     */
    public function hasDatesSet(): bool
    {
        return ! is_null($this->start_date) && ! is_null($this->end_date);
    }

    public function isManagerSubmitted(): bool
    {
        return ! is_null($this->manager_submitted_at);
    }

    public function isEmployeeSubmitted(): bool
    {
        return ! is_null($this->employee_submitted_at);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_PENDING_DECISION => 'Pending Decision',
            self::STATUS_CLOSED => $this->decisionLabel() ?? 'Closed',
            default => ucfirst($this->status),
        };
    }

    public function decisionLabel(): ?string
    {
        return self::DECISION_LABELS[$this->decision] ?? null;
    }

    /**
     * Maps a rating onto the 1-5 scale legend, proportionally scaling for
     * factors whose max isn't 5 (Achievement of KPIs is out of 10).
     */
    public static function ratingScaleDescription(int $value, int $max): string
    {
        $tier = (int) ceil($value / ($max / 5));
        $tier = max(1, min(5, $tier));

        return self::RATING_SCALE[$tier];
    }

    /** PRB-02: sums the 9 Section B ratings against their max, ignoring anything not on the fixed factor list. */
    public static function computeTotalScore(array $factorScores): int
    {
        $total = 0;
        foreach (self::FACTORS as $code => $factor) {
            $rating = (int) ($factorScores[$code] ?? 0);
            $total += max(0, min($factor['max'], $rating));
        }

        return $total;
    }

    /** PRB-03: derives the outcome from the Decision Matrix — never chosen by hand. */
    public static function computeDecision(int $totalScore): string
    {
        foreach (self::DECISION_MATRIX as $band) {
            if ($totalScore >= $band['min'] && $totalScore <= $band['max']) {
                return $band['decision'];
            }
        }

        return self::DECISION_TERMINATED;
    }
}
