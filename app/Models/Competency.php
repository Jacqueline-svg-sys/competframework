<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competency extends Model
{
    protected $fillable = [
        'competency_type',
        'broad_competency',
        'sub_competency',
        'definition',
        'awareness_lmi_1_4',
        'knowledge_lmi_5_6',
        'skill_lmi_7_9',
        'advanced_lmi_10_11',
        'expert_lmi_12_15',
        'order',
    ];

    public function profiles()
    {
        return $this->hasMany(CompetencyProfile::class);
    }

    public function assessments()
    {
        return $this->hasMany(CompetencyAssessment::class);
    }
}