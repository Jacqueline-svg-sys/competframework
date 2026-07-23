<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingReportSignature extends Model
{
    protected $fillable = [
        'training_report_id',
        'signature_name',
        'signed_date',
    ];

    protected $casts = [
        'signed_date' => 'date',
    ];

    public function trainingReport(): BelongsTo
    {
        return $this->belongsTo(TrainingReport::class);
    }
}