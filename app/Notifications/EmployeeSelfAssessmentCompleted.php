<?php

namespace App\Notifications;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EmployeeSelfAssessmentCompleted extends Notification
{
    use Queueable;

    public function __construct(public Employee $employee) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'       => 'Self-Assessment Completed',
            'message'     => "{$this->employee->full_name} has completed their self-assessment and is ready for your review.",
            'employee_id' => $this->employee->id,
            'action_url'  => route('manager.assessments.edit', $this->employee),
            'action_text' => 'Review Assessment',
        ];
    }
}