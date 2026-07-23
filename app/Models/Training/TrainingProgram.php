<?php
namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingProgram extends Model
{
    protected $fillable = ['title', 'type', 'status', 'description', 'provider_id', 'category_id', 'cost', 'duration_hours'];

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class, 'training_program_id');
    }

    public function enrolments()
    {
        return $this->hasMany(TrainingEnrolment::class, 'training_program_id');
    }
}