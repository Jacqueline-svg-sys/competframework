<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subsidiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'parent_id',
        'is_main',
        'is_group_wide', // ← added
    ];

    protected $casts = [
        'is_main'       => 'boolean',
        'is_group_wide' => 'boolean', // ← added
    ];

    // ========================================
    // Relationships
    // ========================================

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Subsidiary::class, 'parent_id');
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    /**
     * All subsidiaries that belong under this group-wide entity.
     * Only meaningful when called on the group-wide record itself.
     */
    public function subsidiaries(): HasMany
    {
        return $this->hasMany(Subsidiary::class, 'parent_id');
    }

    // ========================================
    // Scopes
    // ========================================

    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }

    /**
     * Fetch the single group-wide (parent) entity.
     */
    public function scopeGroupWide($query)
    {
        return $query->where('is_group_wide', true);
    }

    // ========================================
    // Helper methods
    // ========================================

    public function isMain(): bool
    {
        return $this->is_main === true;
    }

    /**
     * True when this record is the group-wide parent entity.
     */
    public function isGroupWide(): bool
    {
        return $this->is_group_wide === true;
    }

    /**
     * Retrieve the group-wide entity from anywhere in the hierarchy.
     */
    public static function groupWide(): ?static
    {
        return static::where('is_group_wide', true)->first();
    }

    public function root(): ?Subsidiary
    {
        $node = $this;

        while ($node->parent) {
            $node = $node->parent;
        }

        return $node->isMain() ? $node : null;
    }
}