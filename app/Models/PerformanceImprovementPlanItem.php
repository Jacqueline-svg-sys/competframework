<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One flagged "area of improvement" — a Core Value/Target/L&D row whose
 * final score was below 60% at the time the PIP was (re)generated.
 * Snapshotted (title/detail) so it still reads correctly even if the
 * source row is later edited or removed.
 */
class PerformanceImprovementPlanItem extends Model
{
    const SECTIONS = [
        'core_value' => 'Core Value',
        'target' => 'Individual Target',
        'ld' => 'Learning & Development',
    ];

    protected $fillable = [
        'pip_id',
        'section',
        'title',
        'detail',
        'weight',
        'score',
    ];

    protected $casts = [
        'weight' => 'integer',
        'score' => 'float',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PerformanceImprovementPlan::class, 'pip_id');
    }

    public function sectionLabel(): string
    {
        return self::SECTIONS[$this->section] ?? $this->section;
    }
}
