<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceCycle extends Model
{
    const TYPES = [
        'annual' => 'Annual',
        'mid_year' => 'Mid-Year',
        'quarterly' => 'Quarterly',
        'probation' => 'Probation',
        'custom' => 'Custom',
    ];

    const STATUSES = [
        'draft' => 'Draft',
        'active' => 'Active',
        'archived' => 'Archived',
    ];

    /**
     * Default section weighting per FRS Section 4 (10% Core Values / 80% Individual
     * Targets / 10% Learning & Development). Sections must total exactly 100%.
     */
    const DEFAULT_WEIGHTS = [
        'core_values' => 10,
        'individual_targets' => 80,
        'ld' => 10,
    ];

    /**
     * Default rating scale per FRS Section 14.
     */
    const DEFAULT_RATING_BANDS = [
        ['rating_value' => 5, 'label' => 'Exceptional', 'min_score' => 100, 'max_score' => null],
        ['rating_value' => 4, 'label' => 'Exceeds Expectations', 'min_score' => 90, 'max_score' => 99],
        ['rating_value' => 3, 'label' => 'Meets Expectations', 'min_score' => 80, 'max_score' => 89],
        ['rating_value' => 2, 'label' => 'Partially Meets Expectations', 'min_score' => 60, 'max_score' => 79],
        ['rating_value' => 1, 'label' => 'Does Not Meet Expectations', 'min_score' => null, 'max_score' => 59],
    ];

    protected $fillable = [
        'name',
        'type',
        'description',
        'start_date',
        'end_date',
        'status',
        'core_values_weight',
        'individual_targets_weight',
        'ld_weight',
        'min_targets',
        'max_targets',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'core_values_weight' => 'integer',
        'individual_targets_weight' => 'integer',
        'ld_weight' => 'integer',
        'min_targets' => 'integer',
        'max_targets' => 'integer',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    public function phases(): HasMany
    {
        return $this->hasMany(PerformanceCyclePhase::class)->orderBy('sort_order');
    }

    public function ratingBands(): HasMany
    {
        return $this->hasMany(PerformanceRatingBand::class)->orderBy('sort_order');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(PerformancePlan::class);
    }

    // =========================================================================
    // Seeding helpers (called once, right after create())
    // =========================================================================

    /**
     * Each phase needs a start/end date before it can be opened, so seed a
     * sensible default window for each — the cycle's own span split into
     * three sequential, non-overlapping thirds (Beginning/Mid/End of Year).
     * HR can adjust these on the cycle edit screen before opening a phase.
     */
    public function seedDefaultPhases(): void
    {
        $totalDays = $this->start_date->diffInDays($this->end_date);
        $third = intdiv($totalDays, 3);

        $windows = [
            'target_setting' => [$this->start_date->copy(), $this->start_date->copy()->addDays($third)],
            'mid_year' => [$this->start_date->copy()->addDays($third + 1), $this->start_date->copy()->addDays($third * 2)],
            'end_year' => [$this->start_date->copy()->addDays($third * 2 + 1), $this->end_date->copy()],
        ];

        $order = 0;

        foreach (PerformanceCyclePhase::PHASE_TYPES as $type => $label) {
            [$start, $end] = $windows[$type];

            $this->phases()->create([
                'type' => $type,
                'sort_order' => $order++,
                'status' => 'not_started',
                'start_date' => $start,
                'end_date' => $end,
            ]);
        }
    }

    public function seedDefaultRatingBands(): void
    {
        foreach (self::DEFAULT_RATING_BANDS as $order => $band) {
            $this->ratingBands()->create($band + ['sort_order' => $order]);
        }
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    public function totalWeight(): int
    {
        return $this->core_values_weight + $this->individual_targets_weight + $this->ld_weight;
    }

    public function isWeightValid(): bool
    {
        return $this->totalWeight() === 100;
    }
}
