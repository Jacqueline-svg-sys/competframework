<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetencyAssessment extends Model
{
    protected $fillable = [
        'employee_id',
        'competency_id',
        'assessment_score',
        'recommended_activity',
        'assessed_by',
        'assessor_type',
        'assessed_at',
    ];

    protected $casts = [
        'assessed_at' => 'date',
    ];

    public function competency()
    {
        return $this->belongsTo(Competency::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function assessor()
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }

    public function scopeSelf($query)
    {
        return $query->where('assessor_type', 'self');
    }

    public function scopeManager($query)
    {
        return $query->where('assessor_type', 'manager');
    }

    public function isSelfAssessment(): bool
    {
        return $this->assessor_type === 'self';
    }

    public function isManagerAssessment(): bool
    {
        return $this->assessor_type === 'manager';
    }
}