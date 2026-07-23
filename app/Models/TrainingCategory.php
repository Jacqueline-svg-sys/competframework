<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scope: only active categories (for dropdowns across the app)
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Future: training programmes that belong to this category
    // public function programmes()
    // {
    //     return $this->hasMany(TrainingProgramme::class);
    // }
}