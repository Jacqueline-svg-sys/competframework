<?php

namespace App\Models;

use App\Models\Training\Training;
use Illuminate\Database\Eloquent\Model;

class TrainingRoi extends Model
{
    protected $table = 'training_rois';

    protected $fillable = [
        'training_id',
        'subsidiary_id',
        'company_id',
        'total_training_cost',
        'benefit_value',
        'benefit_type',
        'benefit_description',
        'roi_percentage',
        'month',
        'period_start',
        'period_end',
        'quarter',
        'measurement_date',
        'assessed_by',
        'notes',
    ];

    protected $casts = [
        'total_training_cost' => 'decimal:2',
        'benefit_value'       => 'decimal:2',
        'roi_percentage'      => 'decimal:2',
        'period_start'        => 'date',
        'period_end'          => 'date',
        'measurement_date'    => 'date',
        'quarter'             => 'integer',
    ];

    public static array $benefitTypes = [
        'Productivity',
        'Revenue',
        'Error Reduction',
        'Performance Score',
        'Skill Score',
    ];

    public static array $quarterLabels = [
        1 => 'Q1 (Jan–Mar)',
        2 => 'Q2 (Apr–Jun)',
        3 => 'Q3 (Jul–Sep)',
        4 => 'Q4 (Oct–Dec)',
    ];

    public static array $monthQuarterMap = [
        'January'   => 1, 'February' => 1, 'March'     => 1,
        'April'     => 2, 'May'      => 2, 'June'      => 2,
        'July'      => 3, 'August'   => 3, 'September' => 3,
        'October'   => 4, 'November' => 4, 'December'  => 4,
    ];

    // ─────────────────────────────────────────────────────────────────────────
    // Accessors
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Human-readable quarter label derived from the stored integer.
     * e.g. 1 → "Q1 (Jan–Mar)"
     */
    public function getQuarterLabelAttribute(): ?string
    {
        return $this->quarter ? (self::$quarterLabels[$this->quarter] ?? null) : null;
    }

    /**
     * Number of days in the measurement period (period_start → period_end).
     */
    public function getPeriodDaysAttribute(): ?int
    {
        if ($this->period_start && $this->period_end) {
            return $this->period_start->diffInDays($this->period_end);
        }

        return null;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────────────────────────────

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function subsidiary()
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function assessedBy()
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Static helpers
    // ─────────────────────────────────────────────────────────────────────────

    public static function computeRoi(float $benefit, float $cost): float
    {
        return $cost > 0 ? round((($benefit - $cost) / $cost) * 100, 2) : 0;
    }

    /**
     * Derive the quarter integer from a month name.
     * e.g. "March" → 1
     */
    public static function quarterFromMonth(string $month): ?int
    {
        return self::$monthQuarterMap[$month] ?? null;
    }
}