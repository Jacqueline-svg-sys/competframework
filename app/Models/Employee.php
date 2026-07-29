<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Employee extends Model
{
    use HasFactory;

    const DEV_PLAN_STATUS_ACTIVE = 'active';

    const DEV_PLAN_STATUS_PENDING_APPROVAL = 'pending_approval';

    const DEV_PLAN_STATUS_APPROVED = 'approved';

    /**
     * Atomic user categories — these are the actual values stored in the DB.
     * Virtual/composite options (All Users, All Udemy Users, etc.) are
     * handled in the controller, not stored here.
     */
    const USER_CATEGORIES = [
        'L&D Group 1' => 'L&D Group 1',
        'L&D Group 2' => 'L&D Group 2',
        'GIP Group 1' => 'GIP Group 1',
        'GIP Group 2' => 'GIP Group 2',
    ];

    /**
     * Categories considered "active" Udemy users.
     * Used by isUdemyActive() and bulk-add filtering.
     */
    const USER_CATEGORY_ACTIVE = [
        'L&D Group 1',
        'L&D Group 2',
        'GIP Group 1',
        'GIP Group 2',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'employee_id',
        'email',
        'phone',
        'date_of_birth',
        'hire_date',
        'employment_status',
        'employment_type',
        'job_title',
        'job_grade',
        'notes',
        'development_plan_notes',
        'development_plan_status',
        'development_plan_submitted_by',
        'development_plan_submitted_at',
        'development_plan_approved_by',
        'development_plan_approved_at',
        'subsidiary_id',
        'company_id',
        'department_id',
        'user_id',
        'manager_id',
        'user_category',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date'     => 'date',
        'development_plan_submitted_at' => 'datetime',
        'development_plan_approved_at' => 'datetime',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function improvementPlans(): HasMany
    {
        return $this->hasMany(PerformanceImprovementPlan::class)->latest();
    }

    public function probations(): HasMany
    {
        return $this->hasMany(Probation::class)->latest();
    }

    public function latestProbation(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Probation::class)->latestOfMany();
    }

    public function successorIdentification(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SuccessorIdentification::class);
    }

    public function competencyAssessments(): HasMany
    {
        return $this->hasMany(CompetencyAssessment::class);
    }

    public function successors(): HasMany
    {
        return $this->hasMany(Successor::class);
    }

    public function performancePlans(): HasMany
    {
        return $this->hasMany(PerformancePlan::class);
    }

    public function developmentPlanSubmittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'development_plan_submitted_by');
    }

    public function developmentPlanApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'development_plan_approved_by');
    }

    // =========================================================================
    // Accessors & Helpers
    // =========================================================================

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getJobGradeLabelAttribute(): string
    {
        return $this->job_grade ? 'Grade: ' . $this->job_grade : 'Not Assigned';
    }

    public function getUserCategoryLabel(): string
    {
        return self::USER_CATEGORIES[$this->user_category] ?? $this->user_category ?? 'N/A';
    }

    public function isUdemyActive(): bool
    {
        return in_array($this->user_category, self::USER_CATEGORY_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->employment_status === 'active';
    }

    public function isDevelopmentPlanActive(): bool
    {
        return $this->development_plan_status === self::DEV_PLAN_STATUS_ACTIVE;
    }

    public function isDevelopmentPlanPendingApproval(): bool
    {
        return $this->development_plan_status === self::DEV_PLAN_STATUS_PENDING_APPROVAL;
    }

    public function isDevelopmentPlanApproved(): bool
    {
        return $this->development_plan_status === self::DEV_PLAN_STATUS_APPROVED;
    }

    /**
     * Full years between hire date and today. Null if no hire date is set.
     */
    public function getYearsOfServiceAttribute(): ?int
    {
        return $this->hire_date ? (int) $this->hire_date->diffInYears(now()) : null;
    }

    public function hasJobGrade(): bool
    {
        return !is_null($this->job_grade);
    }

    public function fullPath(): string
    {
        return implode(' → ', array_filter([
            $this->subsidiary?->name,
            $this->company?->name,
            $this->department?->name,
            $this->full_name,
        ]));
    }

    public function managedEmployees(): HasMany
{
    return $this->hasMany(Employee::class, 'manager_id');
}

    public function managerChanges(): HasMany
    {
        return $this->hasMany(EmployeeManagerChange::class)->latest();
    }
}