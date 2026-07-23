<?php
// app/Models/TrainingBudget.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingBudget extends Model
{
    protected $fillable = [
        'subsidiary_id',
        'company_id',          // ← new
        'fiscal_year',
        'budget_code',
        'opening_balance',
        'outstanding_balance',
        'current_year_budget',
        'total_budget',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'opening_balance'     => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
        'current_year_budget' => 'decimal:2',
        'total_budget'        => 'decimal:2',
    ];

    // ── Relationships ─────────────────────────────────────────────────

    public function subsidiary(): BelongsTo
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function company(): BelongsTo  // ← new
    {
        return $this->belongsTo(Company::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Computed helpers ──────────────────────────────────────────────

    /**
     * Recompute total_budget from its three components and save.
     * Call this after updating opening_balance, current_year_budget,
     * or outstanding_balance.
     */
    public function recalculate(): void
    {
        $this->total_budget = ($this->opening_balance     ?? 0)
                            + ($this->current_year_budget ?? 0)
                            + ($this->outstanding_balance ?? 0);
        $this->save();
    }

    /**
     * Utilisation: outstanding_balance as a share of total_budget.
     */
    public function getUtilisationPercentAttribute(): float
    {
        if (empty($this->total_budget) || $this->total_budget == 0) {
            return 0.0;
        }

        return min(100, round(
            ($this->outstanding_balance / $this->total_budget) * 100,
            1
        ));
    }
}