<?php
namespace App\Models\Training;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class TrainingCertification extends Model
{
    protected $fillable = ['employee_id', 'training_program_id', 'certificate_number', 'issued_at', 'expires_at'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function program()
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }
}