<?php
namespace App\Models\Training;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class TrainingEnrolment extends Model
{
    protected $fillable = ['employee_id', 'training_program_id', 'session_id', 'status', 'enrolled_at', 'completed_at'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function program()
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function session()
    {
        return $this->belongsTo(TrainingSession::class);
    }
}