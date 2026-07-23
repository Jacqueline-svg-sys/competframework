<?php

namespace App\Models;

use App\Models\Training\Training;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingReport extends Model
{
    protected $fillable = [
        'training_id',
        'participant_name',
        'subsidiary',
        'department',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(TrainingReportLesson::class)
                    ->orderBy('sort_order');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(TrainingReportAction::class)
                    ->orderBy('sort_order');
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(TrainingReportSupportRequest::class)
                    ->orderBy('sort_order');
    }

    public function signature(): HasOne
    {
        return $this->hasOne(TrainingReportSignature::class);
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(TrainingEvaluation::class);
    }
}