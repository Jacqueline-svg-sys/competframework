<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceCyclePhaseReopening extends Model
{
    const SCOPE_TYPES = [
        'organization' => 'Entire Organization',
        'subsidiary' => 'Subsidiary',
        'department' => 'Department',
        'employee' => 'Employee',
    ];

    protected $fillable = [
        'performance_cycle_phase_id',
        'scope_type',
        'subsidiary_id',
        'department_id',
        'employee_id',
        'reason',
        'reopened_until',
        'reopened_by',
        'revoked_at',
        'revoked_by',
    ];

    protected $casts = [
        'reopened_until' => 'date',
        'revoked_at' => 'datetime',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    public function phase(): BelongsTo
    {
        return $this->belongsTo(PerformanceCyclePhase::class, 'performance_cycle_phase_id');
    }

    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reopenedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    public function revokedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    public function isActive(): bool
    {
        return is_null($this->revoked_at);
    }

    public function scopeLabel(): string
    {
        return match ($this->scope_type) {
            'subsidiary' => 'Subsidiary: ' . ($this->subsidiary?->name ?? '—'),
            'department' => 'Department: ' . ($this->department?->name ?? '—'),
            'employee' => 'Employee: ' . ($this->employee?->full_name ?? '—'),
            default => 'Entire Organization',
        };
    }
}
