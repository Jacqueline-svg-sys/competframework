<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingReportSupportRequest extends Model
{
    protected $fillable = ['training_report_id', 'sort_order', 'support_needed'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(TrainingReport::class, 'training_report_id');
    }
}