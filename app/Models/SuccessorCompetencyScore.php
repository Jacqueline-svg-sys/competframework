<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuccessorCompetencyScore extends Model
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
        'successor_id',
        'competency_id',
        'score',
        'intervention',
        'target_year',
        'target_month',
    ];

    protected $casts = [
        'score' => 'integer',
        'target_year' => 'integer',
        'target_month' => 'integer',
    ];

    public function successor(): BelongsTo
    {
        return $this->belongsTo(Successor::class);
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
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
