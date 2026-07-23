<?php

namespace App\Models\Training;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use Illuminate\Database\Eloquent\Model;

class TrainingParticipant extends Model
{
    protected $table = 'training_participants';

    protected $fillable = [
        'training_id',
        'employee_id',
        'company_id',
        'subsidiary_id',
        'department_id',
        'attendance_status',
        'completion_status',
        'certificate_issued',
    ];

    protected $casts = [
        'certificate_issued' => 'boolean',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class, 'training_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function subsidiary()
    {
        return $this->belongsTo(Subsidiary::class, 'subsidiary_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
