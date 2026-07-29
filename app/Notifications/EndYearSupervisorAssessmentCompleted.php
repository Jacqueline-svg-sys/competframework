<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EndYearSupervisorAssessmentCompleted extends Notification
{
    use Queueable;

    public function __construct(public PerformancePlan $plan) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'End-Year Review Completed',
            'message' => 'Your supervisor has completed your End-Year review. It is now pending calibration.',
            'plan_id' => $this->plan->id,
            'action_url' => route('employee.performance.end-year'),
            'action_text' => 'View End-Year Review',
        ];
    }
}
