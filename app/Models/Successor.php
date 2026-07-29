<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Successor extends Model
{
    public const READINESS_LABELS = [
        'Ready Now' => 'Ready Now (0-12 months)',
        'Medium Term' => 'Medium Term (2-4 Years)',
        'Long Term' => 'Long Term (5+ Years)',
    ];

    /**
     * Percentage of required competencies met/exceeded, mapped to a readiness
     * band. Shown as the "percentage range descriptions" legend next to the
     * readiness gauge, and used to derive suggestedReadiness below.
     */
    public const READINESS_PCT_BANDS = [
        ['min' => 80, 'max' => 100, 'readiness' => 'Ready Now'],
        ['min' => 60, 'max' => 79, 'readiness' => 'Medium Term'],
        ['min' => 0, 'max' => 59, 'readiness' => 'Long Term'],
    ];

    const STATUS_ACTIVE = 'active';

    const STATUS_PENDING_APPROVAL = 'pending_approval';

    const STATUS_APPROVED = 'approved';

    protected $fillable = [
        'critical_role_id',
        'employee_id',
        'target_job_title',
        'target_job_grade',
        'readiness',
        'notes',
        'status',
        'submitted_for_approval_by',
        'submitted_for_approval_at',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'submitted_for_approval_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function criticalRole(): BelongsTo
    {
        return $this->belongsTo(CriticalRole::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function competencyScores(): HasMany
    {
        return $this->hasMany(SuccessorCompetencyScore::class);
    }

    public function submittedForApprovalBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_for_approval_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getReadinessLabelAttribute(): string
    {
        return self::READINESS_LABELS[$this->readiness] ?? 'Not Assessed';
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isPendingApproval(): bool
    {
        return $this->status === self::STATUS_PENDING_APPROVAL;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Competencies required for the target job grade, i.e. what the Assess
     * page needs to score. Empty if no target grade is set.
     */
    public function requiredCompetencies()
    {
        if (! $this->target_job_grade) {
            return collect();
        }

        return DB::table('competency_profiles as cp')
            ->join('competencies as c', 'cp.competency_id', '=', 'c.id')
            ->where('cp.job_grade', $this->target_job_grade)
            ->orderBy('c.competency_type')
            ->orderBy('c.order')
            ->get([
                'c.id as competency_id',
                'c.competency_type',
                'c.broad_competency',
                'c.sub_competency',
                'c.definition',
                'c.awareness_lmi_1_4',
                'c.knowledge_lmi_5_6',
                'c.skill_lmi_7_9',
                'c.advanced_lmi_10_11',
                'c.expert_lmi_12_15',
                'cp.required_score',
            ]);
    }

    /**
     * Readiness assessment: compares this successor's dedicated readiness
     * scores (entered via the Assess page, one per required competency)
     * against what's required for the target job grade. This is a distinct
     * assessment from the main competency_assessments feature — it reuses the
     * Competency/CompetencyProfile data but never reads or writes
     * competency_assessments.
     *
     * @return array{rows: \Illuminate\Support\Collection, readinessPct: ?int, scoredCount: int, totalRequired: int, metCount: int, suggestedReadiness: ?string, reason: string}
     */
    public function readinessAssessment(): array
    {
        if (! $this->target_job_grade) {
            return [
                'rows' => collect(),
                'readinessPct' => null,
                'scoredCount' => 0,
                'totalRequired' => 0,
                'metCount' => 0,
                'suggestedReadiness' => null,
                'reason' => 'No target job grade set for this successor.',
            ];
        }

        $scores = $this->competencyScores->pluck('score', 'competency_id');
        $competencyScoresById = $this->competencyScores->keyBy('competency_id');

        $rows = $this->requiredCompetencies()->map(function ($row) use ($scores, $competencyScoresById) {
            $required = $row->required_score !== null ? (int) $row->required_score : null;
            $actual = $scores->get($row->competency_id);
            $scoreRow = $competencyScoresById->get($row->competency_id);
            $row->assessment_score = $actual;
            $row->gap = ($required !== null) ? $required - ($actual ?? 0) : null;
            $row->intervention = $scoreRow?->intervention;
            $row->target_date_label = $scoreRow?->target_date_label;

            return $row;
        });

        $scored = $rows->filter(fn ($row) => $row->gap !== null);
        $totalRequired = $scored->count();
        $scoredCount = $rows->filter(fn ($row) => $row->assessment_score !== null)->count();
        $metCount = $scored->filter(fn ($row) => $row->gap <= 0)->count();

        if ($totalRequired === 0) {
            return [
                'rows' => $rows,
                'readinessPct' => null,
                'scoredCount' => $scoredCount,
                'totalRequired' => 0,
                'metCount' => 0,
                'suggestedReadiness' => null,
                'reason' => 'No competency profile is defined for this target job grade yet.',
            ];
        }

        if ($scoredCount === 0) {
            return [
                'rows' => $rows,
                'readinessPct' => null,
                'scoredCount' => 0,
                'totalRequired' => $totalRequired,
                'metCount' => 0,
                'suggestedReadiness' => null,
                'reason' => 'Not yet assessed — score at least one competency to generate a readiness level.',
            ];
        }

        $readinessPct = (int) round(($metCount / $totalRequired) * 100);
        $suggestedReadiness = self::readinessForPct($readinessPct);

        $belowCount = $totalRequired - $metCount;
        $unscoredCount = $totalRequired - $scoredCount;

        $reason = "{$metCount} of {$totalRequired} required competencies ({$readinessPct}%) are met or exceeded; "
            . "{$belowCount} fall short";
        $reason .= $unscoredCount > 0
            ? " ({$unscoredCount} not yet scored, counted as not met)."
            : '.';

        return [
            'rows' => $rows,
            'readinessPct' => $readinessPct,
            'scoredCount' => $scoredCount,
            'totalRequired' => $totalRequired,
            'metCount' => $metCount,
            'suggestedReadiness' => $suggestedReadiness,
            'reason' => $reason,
        ];
    }

    public static function readinessForPct(int $pct): string
    {
        foreach (self::READINESS_PCT_BANDS as $band) {
            if ($pct >= $band['min'] && $pct <= $band['max']) {
                return $band['readiness'];
            }
        }

        return 'Long Term';
    }
}
