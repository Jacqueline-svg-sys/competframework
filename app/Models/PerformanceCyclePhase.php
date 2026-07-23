<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceCyclePhase extends Model
{
    /**
     * Ordered map of phase type -> default label. Order also drives sort_order
     * when a cycle's default phases are seeded (PerformanceCycle::seedDefaultPhases()).
     */
    /**
     * Each key is a single open/close window covering everything within it —
     * e.g. 'end_year' covers both the End-Year Appraisal (self/supervisor
     * scoring) and End-Year Calibration; HR opens/closes it once, not once
     * per sub-step.
     */
    const PHASE_TYPES = [
        'target_setting' => 'Beginning of Year',
        'mid_year' => 'Mid-Year',
        'end_year' => 'End of Year',
    ];

    const STATUSES = [
        'not_started' => 'Not Started',
        'open' => 'Open',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'performance_cycle_id',
        'type',
        'name',
        'start_date',
        'end_date',
        'status',
        'sort_order',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PerformanceCycle::class, 'performance_cycle_id');
    }

    public function reopenings(): HasMany
    {
        return $this->hasMany(PerformanceCyclePhaseReopening::class)->latest();
    }

    public function activeReopenings(): HasMany
    {
        return $this->reopenings()->whereNull('revoked_at');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    public function label(): string
    {
        return $this->name ?: (self::PHASE_TYPES[$this->type] ?? $this->type);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    /**
     * True if this phase is open for the given employee — either because
     * the phase itself is open, or because HR has granted a scoped
     * reopening (organization-wide, or matching this employee's
     * subsidiary/department, or the employee directly) that hasn't been
     * revoked or expired. Shared choke point for Target Setting and, later,
     * the Mid-Year/End-Year Review modules.
     */
    public function isOpenFor(Employee $employee): bool
    {
        if ($this->isOpen()) {
            return true;
        }

        return $this->hasActiveReopeningFor($employee);
    }

    public function hasActiveReopeningFor(Employee $employee): bool
    {
        return $this->activeReopenings
            ->filter(fn ($r) => is_null($r->reopened_until) || $r->reopened_until->isFuture() || $r->reopened_until->isToday())
            ->contains(function ($reopening) use ($employee) {
                return match ($reopening->scope_type) {
                    'organization' => true,
                    'subsidiary' => $reopening->subsidiary_id === $employee->subsidiary_id,
                    'department' => $reopening->department_id === $employee->department_id,
                    'employee' => $reopening->employee_id === $employee->id,
                    default => false,
                };
            });
    }
}
