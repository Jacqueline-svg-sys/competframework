<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformancePlanCoreValue extends Model
{
    /**
     * Scoring scale for Core Values (self and supervisor, Mid-Year and
     * End-Year alike) — a fixed frequency scale rather than the free 0-200%
     * input used for Targets/L&D.
     *
     * Keys are strings (matching PHP's (string) cast of the float score,
     * e.g. (string) 1.5 === '1.5') rather than float literals — PHP silently
     * truncates float array keys to int, which would collapse 1.5/1.0 to the
     * same key 1 (and 0.5/0.0 to 0), destroying two of the five labels.
     */
    const FREQUENCY_SCALE = [
        '2' => 'Always',
        '1.5' => 'Usually',
        '1' => 'Sometimes',
        '0.5' => 'Rarely',
        '0' => 'Never',
    ];

    protected $fillable = [
        'performance_plan_id',
        'core_value',
        'target',
        'weight',
        'sort_order',
        'mid_year_self_score',
        'mid_year_self_comment',
        'mid_year_supervisor_score',
        'mid_year_supervisor_comment',
        'end_year_self_score',
        'end_year_self_comment',
        'end_year_supervisor_score',
        'end_year_supervisor_comment',
        'end_year_calibration_score',
        'end_year_calibration_comment',
    ];

    protected $casts = [
        'weight' => 'integer',
        'mid_year_self_score' => 'float',
        'mid_year_supervisor_score' => 'float',
        'end_year_self_score' => 'float',
        'end_year_supervisor_score' => 'float',
        'end_year_calibration_score' => 'float',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PerformancePlan::class, 'performance_plan_id');
    }

    public static function frequencyLabel(?float $score): ?string
    {
        return $score === null ? null : (self::FREQUENCY_SCALE[(string) $score] ?? null);
    }
}
