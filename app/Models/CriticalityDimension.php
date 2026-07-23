<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriticalityDimension extends Model
{
    protected $fillable = [
        'name',
        'code',
        'definition',
        'weight',
        'rating_scale_max',
        'is_scarcity_dimension',
    ];

    protected $casts = [
        'weight' => 'integer',
        'rating_scale_max' => 'integer',
        'is_scarcity_dimension' => 'boolean',
    ];

    public function levels()
    {
        return $this->hasMany(CriticalityLevel::class)->orderBy('score', 'desc');
    }
}