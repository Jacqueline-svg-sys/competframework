<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriticalityLevel extends Model
{
    protected $fillable = [
        'criticality_dimension_id',
        'score',
        'name',
        'definition',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function dimension()
    {
        return $this->belongsTo(CriticalityDimension::class, 'criticality_dimension_id');
    }
}
