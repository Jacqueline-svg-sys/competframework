<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetencyProfile extends Model
{
    protected $fillable = [
        'job_grade',
        'competency_id',
        'required_score',
    ];

    public function competency()
    {
        return $this->belongsTo(Competency::class);
    }
}