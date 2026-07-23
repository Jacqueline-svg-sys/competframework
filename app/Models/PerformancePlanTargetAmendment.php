<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformancePlanTargetAmendment extends Model
{
    protected $fillable = [
        'performance_plan_target_id',
        'field',
        'old_value',
        'new_value',
        'changed_by',
    ];

    public function target(): BelongsTo
    {
        return $this->belongsTo(PerformancePlanTarget::class, 'performance_plan_target_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
