<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetencyAssessment extends Model
{
    public const MONTHS = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];

    protected $fillable = [
        'employee_id',
        'competency_id',
        'assessment_score',
        'recommended_activity',
        'target_year',
        'target_month',
        'assessed_by',
        'assessor_type',
        'assessed_at',
        'assessment_cycle',
    ];

    protected $casts = [
        'assessed_at' => 'date',
        'target_year' => 'integer',
        'target_month' => 'integer',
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

    public function getTargetDateLabelAttribute(): ?string
    {
        if (! $this->target_year && ! $this->target_month) {
            return null;
        }

        $monthName = $this->target_month ? (self::MONTHS[$this->target_month] ?? null) : null;

        return trim(($monthName ? $monthName . ' ' : '') . ($this->target_year ?? ''));
    }
}
