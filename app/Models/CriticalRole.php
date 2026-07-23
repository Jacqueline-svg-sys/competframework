<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CriticalRole extends Model
{
    /**
     * Weighted score at or above this threshold is flagged as critical in the report.
     */
    public const CRITICAL_THRESHOLD = 4;

    protected $fillable = [
        'job_title',
        'subsidiary_id',
        'company_id',
        'department_id',
        'job_grade',
        'criticality_score',
        'notes',
    ];

    protected $casts = [
        'criticality_score' => 'decimal:2',
    ];

    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function successors(): HasMany
    {
        return $this->hasMany(Successor::class);
    }

    public function developmentPlans(): HasMany
    {
        return $this->hasMany(DevelopmentPlan::class);
    }

    public function dimensionScores(): HasMany
    {
        return $this->hasMany(CriticalRoleDimensionScore::class);
    }

    public function getIsCriticalAttribute(): bool
    {
        return (float) $this->criticality_score >= self::CRITICAL_THRESHOLD;
    }

    public function getRiskLabelAttribute(): string
    {
        if ((float) $this->criticality_score <= 0) {
            return 'Not Scored';
        }

        return $this->is_critical ? 'Critical' : 'Not Critical';
    }

    /**
     * Scarce/Not Scarce, derived from this role's score on whichever dimension
     * is flagged as the "Talent Scarcity" indicator (same >= threshold as overall
     * criticality). Pass the flagged dimension's id to avoid an extra query per role.
     */
    public function scarcityLabel(?int $scarcityDimensionId): ?string
    {
        if (! $scarcityDimensionId) {
            return null;
        }

        $score = $this->dimensionScores->firstWhere('criticality_dimension_id', $scarcityDimensionId);

        if (! $score) {
            return null;
        }

        return $score->score >= self::CRITICAL_THRESHOLD ? 'Scarce' : 'Not Scarce';
    }
}
