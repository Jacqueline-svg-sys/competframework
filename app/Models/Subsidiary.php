<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subsidiary extends Model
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
        'parent_id',
        'is_main',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_main' => 'boolean',
    ];

    // ========================================
    // Relationships
    // ========================================

    /**
     * Parent subsidiary (for hierarchy)
     * The main head office will return null here.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class, 'parent_id');
    }

    /**
     * Child subsidiaries (direct children only)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Subsidiary::class, 'parent_id');
    }

    /**
     * All descendant subsidiaries (recursive – useful later)
     * We'll implement this when needed, or use a package like baum/baum or kalnoy/nestedset
     */
    // public function descendants() { ... }

    /**
     * Companies that belong to this subsidiary
     * (We'll define this relationship once we create the Company model)
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class); // assuming Company model will exist later
    }

    // ========================================
    // Helper Scopes & Methods
    // ========================================

    /**
     * Scope to get the main head office
     */
    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }

    /**
     * Check if this is the main head office
     */
    public function isMain(): bool
    {
        return $this->is_main === true;
    }

    /**
     * Get the root (main head office) for this subsidiary
     * Traverses up the parent chain until it finds the root
     */
    public function root(): ?Subsidiary
    {
        $node = $this;

        while ($node->parent) {
            $node = $node->parent;
        }

        return $node->isMain() ? $node : null;
    }
}
