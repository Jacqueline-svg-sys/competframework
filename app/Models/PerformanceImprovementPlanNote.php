<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceImprovementPlanNote extends Model
{
    const STATUSES = [
        'pass' => 'Meets Requirements',
        'fail' => 'Does Not Meet Requirements',
    ];

    const ROLE_LABELS = [
        'admin' => 'Admin Comment',
        'manager' => 'Manager Comment',
        'employee' => 'Employee Comment',
    ];

    protected $fillable = [
        'pip_id',
        'user_id',
        'role',
        'status',
        'note',
    ];

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? 'Comment';
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PerformanceImprovementPlan::class, 'pip_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): ?string
    {
        return self::STATUSES[$this->status] ?? null;
    }
}
