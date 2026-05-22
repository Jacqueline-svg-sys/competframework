<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'employee_id',
        'email',
        'phone',
        'date_of_birth',
        'hire_date',
        'employment_status',
        'job_title',
        'job_grade',
        'notes',
        'subsidiary_id',
        'company_id',
        'department_id',
        'user_id',
        'manager_id', // ✅ ADDED
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date'     => 'date',
    ];

    // ========================================
    // Relationships
    // ========================================

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class, 'subsidiary_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ✅ ADDED: Manager relationship
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // ========================================
    // Accessors & Helpers
    // ========================================

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getJobGradeLabelAttribute(): string
    {
        return $this->job_grade ? 'Grade: ' . $this->job_grade : 'Not Assigned';
    }

    public function isActive(): bool
    {
        return $this->employment_status === 'active';
    }

    public function hasJobGrade(): bool
    {
        return !is_null($this->job_grade);
    }

    /**
     * Get organizational path: Subsidiary → Company → Department → Employee
     */
    public function fullPath(): string
    {
        $parts = [
            $this->subsidiary?->name,
            $this->company?->name,
            $this->department?->name,
            $this->full_name,
        ];

        return implode(' → ', array_filter($parts));
    }
}