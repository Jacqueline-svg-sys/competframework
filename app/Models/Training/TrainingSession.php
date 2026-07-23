<?php
namespace App\Models\Training;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $fillable = ['training_program_id', 'scheduled_at', 'location', 'duration_hours', 'status', 'max_attendees'];
    protected $casts = ['scheduled_at' => 'datetime'];

    public function program()
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function enrolments()
    {
        return $this->hasMany(TrainingEnrolment::class, 'session_id');
    }
}