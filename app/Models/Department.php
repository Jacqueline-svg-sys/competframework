<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'company_id',
    ];

    // ========================================
    // Relationships
    // ========================================

    /**
     * The company this department belongs to
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Replace with accessor
    public function getSubsidiaryAttribute()
    {
        return $this->company?->subsidiary;
    }
    /**
     * Employees in this department
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get the main head office (through company → subsidiary)
     */
    public function headOffice(): ?Subsidiary
    {
        return $this->company?->headOffice();
    }

    // ========================================
    // Helper Methods
    // ========================================

    /**
     * Get full location path: Head Office → Subsidiary → Company → Department
     */
    public function fullPath(): string
    {
        $parts = [
            $this->headOffice()?->name ?? 'Unknown',
            $this->company->subsidiary?->name,
            $this->company->name,
            $this->name,
        ];

        return implode(' → ', array_filter($parts));
    }
}
