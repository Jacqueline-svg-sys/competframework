<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceRatingBand extends Model
{
    protected $fillable = [
        'performance_cycle_id',
        'rating_value',
        'label',
        'min_score',
        'max_score',
        'sort_order',
    ];

    protected $casts = [
        'rating_value' => 'integer',
        'min_score' => 'integer',
        'max_score' => 'integer',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PerformanceCycle::class, 'performance_cycle_id');
    }

    /**
     * "4 - Exceeds Expectations" — the numeric rating (1-5) alongside its
     * description, so a score is never shown with just one or the other.
     */
    public function ratingLabel(): string
    {
        return "{$this->rating_value} - {$this->label}";
    }

    public function rangeLabel(): string
    {
        if (is_null($this->max_score)) {
            return "{$this->min_score}%+";
        }

        if (is_null($this->min_score)) {
            return "Below " . ($this->max_score + 1) . '%';
        }

        return "{$this->min_score}–{$this->max_score}%";
    }

    /**
     * Look up the band a given weighted score falls into for a cycle, per the
     * rating scale in FRS Section 14. Bands with a null min/max are treated as
     * open-ended on that side.
     */
    public static function bandFor(PerformanceCycle $cycle, float $score): ?self
    {
        return $cycle->ratingBands->first(fn (self $band) => ($band->min_score === null || $score >= $band->min_score)
            && ($band->max_score === null || $score <= $band->max_score));
    }
}
