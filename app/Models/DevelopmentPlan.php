<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevelopmentPlan extends Model
{
    protected $fillable = [
        'employee_id',
        'critical_role_id',
        'focus_area',
        'development_actions',
        'target_date',
        'status',
        'progress_notes',
    ];

    protected $casts = [
        'target_date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function criticalRole(): BelongsTo
    {
        return $this->belongsTo(CriticalRole::class);
    }
}
