<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class SuccessorIdentification extends Model
{
    /**
     * 9-Box Talent Grid, keyed by [potential_rating][performance_rating].
     * Source: Successor Identification 9-Box functional spec.
     */
    public const NINE_BOX_GRID = [
        'High Potential' => [
            'Low Performance' => [
                'classification' => 'Emerging Talent',
                'description' => 'High future potential but currently underperforming; requires coaching and targeted development.',
                'action' => 'Performance coaching, mentoring, capability-building, closer performance monitoring.',
            ],
            'Moderate Performance' => [
                'classification' => 'Growth Employee',
                'description' => 'Strong potential with consistent performance; suitable for accelerated development and stretch assignments.',
                'action' => 'Individual Development Plan (IDP), stretch assignments, cross-functional exposure, leadership coaching.',
            ],
            'High Performance' => [
                'classification' => 'Future Leader (Star Performer)',
                'description' => 'High-performing, high-potential employee ready for succession into critical leadership roles.',
                'action' => 'Include in succession pipeline, executive mentoring, strategic projects, leadership programmes, and ready-now succession planning.',
            ],
        ],
        'Moderate Potential' => [
            'Low Performance' => [
                'classification' => 'Inconsistent Contributor',
                'description' => 'Demonstrates some capability but requires performance improvement and focused development.',
                'action' => 'Performance improvement plan, coaching, regular feedback, and skills enhancement.',
            ],
            'Moderate Performance' => [
                'classification' => 'Core Contributor',
                'description' => 'Dependable performer with moderate potential; suitable for lateral growth and capability enhancement.',
                'action' => 'Continue professional development, broaden functional experience, maintain engagement.',
            ],
            'High Performance' => [
                'classification' => 'High Performer',
                'description' => 'Delivers excellent results but has moderate leadership potential; ideal for specialist, technical, or key operational roles.',
                'action' => 'Recognize and retain, deepen technical expertise, provide selective leadership exposure where appropriate.',
            ],
        ],
        'Low Potential' => [
            'Low Performance' => [
                'classification' => 'Performance Concern',
                'description' => 'Low performance and limited potential; requires performance management or role reassessment.',
                'action' => 'Immediate performance improvement interventions, reassignment consideration, or capability review.',
            ],
            'Moderate Performance' => [
                'classification' => 'Reliable Professional',
                'description' => 'Meets expectations but demonstrates limited potential for broader responsibilities; valuable in current role.',
                'action' => 'Maintain capability through targeted learning and role-specific development.',
            ],
            'High Performance' => [
                'classification' => 'Key Specialist',
                'description' => 'High-performing employee with limited leadership potential; should be retained as a subject matter expert or individual contributor.',
                'action' => 'Invest in technical mastery, knowledge-sharing, succession as a technical expert rather than a people leader.',
            ],
        ],
    ];

    /**
     * Competency types considered for succession potential. Functional
     * competencies are intentionally excluded per the 9-box spec.
     */
    private const POTENTIAL_COMPETENCY_TYPES = ['Core Competency', 'Leadership Competency'];

    public const STATUS_DRAFT = 'draft';

    public const STATUS_FINALIZED = 'finalized';

    /**
     * 9-box classification that qualifies an employee for automatic
     * inclusion in the Succession Pipeline once finalized.
     */
    public const FUTURE_LEADER_CLASSIFICATION = 'Future Leader (Star Performer)';

    protected $fillable = [
        'employee_id',
        'performance_year_1',
        'performance_year_2',
        'performance_year_3',
        'performance_year_4',
        'average_performance_score',
        'performance_rating',
        'core_competency_score',
        'leadership_competency_score',
        'overall_potential_score',
        'potential_rating',
        'succession_readiness_status',
        'status',
    ];

    protected $casts = [
        'average_performance_score' => 'decimal:2',
        'core_competency_score' => 'decimal:2',
        'leadership_competency_score' => 'decimal:2',
        'overall_potential_score' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function getReadinessLabelAttribute(): string
    {
        return $this->succession_readiness_status ?? 'Not Assessed';
    }

    /**
     * The 9-box cell for this record's current ratings, or null if either
     * rating hasn't been computed yet.
     */
    public function nineBox(): ?array
    {
        if (! $this->potential_rating || ! $this->performance_rating) {
            return null;
        }

        return self::NINE_BOX_GRID[$this->potential_rating][$this->performance_rating] ?? null;
    }

    public function isFinalized(): bool
    {
        return $this->status === self::STATUS_FINALIZED;
    }

    /**
     * Whether this record's current 9-box classification is "Future Leader
     * (Star Performer)" — the only classification that qualifies an employee
     * for automatic inclusion in the Succession Pipeline.
     */
    public function isFutureLeader(): bool
    {
        return ($this->nineBox()['classification'] ?? null) === self::FUTURE_LEADER_CLASSIFICATION;
    }

    /**
     * Recompute average performance score, performance rating, potential
     * scores, and potential rating from this record's inputs and the
     * employee's manager-assessed competency scores. Does not save.
     */
    public function recalculate(): void
    {
        $this->average_performance_score = self::averagePerformanceScore(
            $this->performance_year_1,
            $this->performance_year_2,
            $this->performance_year_3,
            $this->performance_year_4,
        );

        $this->performance_rating = $this->average_performance_score !== null
            ? self::performanceRatingForScore((float) $this->average_performance_score)
            : null;

        // Succession readiness is derived from the same performance bands,
        // never entered manually.
        $this->succession_readiness_status = $this->performance_rating;

        $potential = self::computePotential($this->employee);
        $this->core_competency_score = $potential['core'];
        $this->leadership_competency_score = $potential['leadership'];
        $this->overall_potential_score = $potential['overall'];
        $this->potential_rating = $potential['rating'];
    }

    /**
     * Average performance score from up to 4 yearly scores. Prefers the
     * standard 3-year average (Year 2-4, excluding the oldest year) when all
     * three are filled in; otherwise falls back to averaging whichever years
     * (including Year 1) actually have a score, so employees with less than
     * 3 years of history still get a rating instead of a blank one.
     */
    public static function averagePerformanceScore(
        ?int $year1,
        ?int $year2,
        ?int $year3,
        ?int $year4
    ): ?float {
        $recentYears = [$year2, $year3, $year4];

        if (collect($recentYears)->every(fn ($year) => $year !== null)) {
            return round(array_sum($recentYears) / 3, 2);
        }

        $filled = collect([$year1, $year2, $year3, $year4])->filter(fn ($year) => $year !== null);

        return $filled->isNotEmpty() ? round($filled->avg(), 2) : null;
    }

    public static function performanceRatingForScore(float $score): string
    {
        return self::bandForScore($score, 'Performance');
    }

    public static function potentialRatingForScore(float $score): string
    {
        return self::bandForScore($score, 'Potential');
    }

    private static function bandForScore(float $score, string $label): string
    {
        if ($score >= 80) {
            return "High {$label}";
        }

        if ($score >= 60) {
            return "Moderate {$label}";
        }

        return "Low {$label}";
    }

    /**
     * Average Core and Leadership competency scores for an employee, derived
     * from their latest manager-assessed CompetencyAssessment per competency.
     * Each score is measured against that competency's required_score for the
     * employee's job grade (score / required * 100, capped at 100) rather than
     * a flat 1-5 scale, so meeting the grade's expectation reads as 100%.
     * Competencies with no required_score set for the employee's grade are
     * excluded, since there's nothing to measure against.
     *
     * @return array{core: ?float, leadership: ?float, overall: ?float, rating: ?string}
     */
    public static function computePotential(?Employee $employee): array
    {
        if (! $employee) {
            return ['core' => null, 'leadership' => null, 'overall' => null, 'rating' => null];
        }

        $requiredScores = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $latestByCompetency = CompetencyAssessment::query()
            ->where('employee_id', $employee->id)
            ->manager()
            ->join('competencies', 'competencies.id', '=', 'competency_assessments.competency_id')
            ->whereIn('competencies.competency_type', self::POTENTIAL_COMPETENCY_TYPES)
            ->orderByDesc('competency_assessments.assessed_at')
            ->get([
                'competency_assessments.competency_id',
                'competency_assessments.assessment_score',
                'competencies.competency_type',
            ])
            ->unique('competency_id');

        $byType = $latestByCompetency->groupBy('competency_type');

        $core = self::averageScoreToPercent($byType->get('Core Competency'), $requiredScores);
        $leadership = self::averageScoreToPercent($byType->get('Leadership Competency'), $requiredScores);

        $overall = ($core !== null && $leadership !== null)
            ? round(($core + $leadership) / 2, 2)
            : null;

        return [
            'core' => $core,
            'leadership' => $leadership,
            'overall' => $overall,
            'rating' => $overall !== null ? self::potentialRatingForScore($overall) : null,
        ];
    }

    private static function averageScoreToPercent(?Collection $rows, Collection $requiredScores): ?float
    {
        if (! $rows || $rows->isEmpty()) {
            return null;
        }

        $percentages = $rows
            ->map(function ($row) use ($requiredScores) {
                $required = $requiredScores->get($row->competency_id);

                if (! $required) {
                    return null;
                }

                return min(100, ($row->assessment_score / $required) * 100);
            })
            ->filter(fn ($percent) => $percent !== null);

        if ($percentages->isEmpty()) {
            return null;
        }

        return round($percentages->avg(), 2);
    }
}
