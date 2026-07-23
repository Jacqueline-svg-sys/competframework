<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformancePlanLdObjective extends Model
{
    protected $fillable = [
        'performance_plan_id',
        'learning_need',
        'development_activity',
        'success_measure',
        'timeline',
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
        'mid_year_self_score' => 'integer',
        'mid_year_supervisor_score' => 'integer',
        'end_year_self_score' => 'integer',
        'end_year_supervisor_score' => 'integer',
        'end_year_calibration_score' => 'integer',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PerformancePlan::class, 'performance_plan_id');
    }
}
