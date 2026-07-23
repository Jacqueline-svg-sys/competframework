<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Auto-generated whenever an employee's End-Year Calibration final score
 * drops below 60% (see PerformancePlan::maybeGenerateImprovementPlan) —
 * never created via a form. Standalone: not gated to any cycle's phases;
 * performance_plan_id is kept only so the triggering End-Year plan can be
 * traced back to.
 */
class PerformanceImprovementPlan extends Model
{
    protected $fillable = [
        'employee_id',
        'performance_plan_id',
        'final_score',
        'status',
        'closed_at',
        'closed_by',
        'closure_notes',
    ];

    protected $casts = [
        'final_score' => 'float',
        'closed_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function performancePlan(): BelongsTo
    {
        return $this->belongsTo(PerformancePlan::class);
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PerformanceImprovementPlanItem::class, 'pip_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(PerformanceImprovementPlanNote::class, 'pip_id')->latest();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
