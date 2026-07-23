<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CriticalRoleDimensionScore extends Model
{
    protected $fillable = [
        'critical_role_id',
        'criticality_dimension_id',
        'score',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function criticalRole(): BelongsTo
    {
        return $this->belongsTo(CriticalRole::class);
    }

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(CriticalityDimension::class, 'criticality_dimension_id');
    }
}
