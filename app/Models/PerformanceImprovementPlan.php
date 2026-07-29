<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Auto-generated whenever an employee's End-Year Calibration final score
 * drops below 60% (see PerformancePlan::maybeGenerateImprovementPlan) —
 * never created via a form. Standalone: not gated to any cycle's phases;
 * performance_plan_id is kept only so the triggering End-Year plan can be
 * traced back to.
 */
class PerformanceImprovementPlan extends Model
{
    const STATUS_ACTIVE = 'active';

    const STATUS_PENDING_APPROVAL = 'pending_approval';

    const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'employee_id',
        'performance_plan_id',
        'final_score',
        'start_date',
        'end_date',
        'end_date_reminder_sent_at',
        'status',
        'submitted_for_approval_by',
        'submitted_for_approval_at',
        'closed_at',
        'closed_by',
        'approved_by_name',
        'closure_notes',
    ];

    protected $casts = [
        'final_score' => 'float',
        'start_date' => 'date',
        'end_date' => 'date',
        'submitted_for_approval_at' => 'datetime',
        'closed_at' => 'datetime',
        'end_date_reminder_sent_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function performancePlan(): BelongsTo
    {
        return $this->belongsTo(PerformancePlan::class);
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function submittedForApprovalBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_for_approval_by');
    }

    /**
     * Ordered Core Value, then Target, then L&D — regardless of the order
     * rows happened to be inserted in.
     */
    public function items(): HasMany
    {
        return $this->hasMany(PerformanceImprovementPlanItem::class, 'pip_id')
            ->orderByRaw("FIELD(section, 'core_value', 'target', 'ld')");
    }

    /**
     * A PIP carries one overall comment per role (admin, manager) —
     * enforced by a unique constraint on (pip_id, role) — so submitting
     * one never overwrites the other's. Employees don't comment.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(PerformanceImprovementPlanNote::class, 'pip_id');
    }

    public function adminNote(): HasOne
    {
        return $this->hasOne(PerformanceImprovementPlanNote::class, 'pip_id')->where('role', 'admin');
    }

    public function managerNote(): HasOne
    {
        return $this->hasOne(PerformanceImprovementPlanNote::class, 'pip_id')->where('role', 'manager');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isPendingApproval(): bool
    {
        return $this->status === self::STATUS_PENDING_APPROVAL;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * A PIP is auto-generated with no start/end date (see
     * PerformancePlan::maybeGenerateImprovementPlan) — Admin sets the
     * window via updateDates() before it should be visible to the
     * employee or their manager.
     */
    public function hasDatesSet(): bool
    {
        return ! is_null($this->start_date) && ! is_null($this->end_date);
    }

    /**
     * Manager/employee edits are only allowed while the plan is active —
     * once submitted for approval or closed, only admin can touch it
     * (admin can still edit while pending approval, or after reopening).
     */
    public function editableBy(User $user): bool
    {
        if ($this->isActive()) {
            return true;
        }

        return $user->role === 'admin' && ! $this->isClosed();
    }
}
