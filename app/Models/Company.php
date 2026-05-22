<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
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
        'location',
        'subsidiary_id',
    ];

    // ========================================
    // Relationships
    // ========================================

    /**
     * The subsidiary this company belongs to
     */
    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class);
    }

    /**
     * Departments within this company
     * (We'll define this once we create the Department model next)
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    // ========================================
    // Helper Methods
    // ========================================

    /**
     * Get the main head office through the subsidiary hierarchy
     */
    public function headOffice(): ?Subsidiary
    {
        return $this->subsidiary?->root();
    }
}
