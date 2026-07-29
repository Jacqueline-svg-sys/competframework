<?php

namespace App\Notifications;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ManagerAssessmentCompleted extends Notification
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
            'title'   => 'Manager Assessment Completed',
            'message' => "Your manager has completed your competency assessment. You can now view your results.",
            'action_url'  => route('employee.assessments.results'),
            'action_text' => 'View Results',
        ];
    }
}