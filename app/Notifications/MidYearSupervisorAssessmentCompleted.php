<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MidYearSupervisorAssessmentCompleted extends Notification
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
            'title' => 'Mid-Year Review Completed',
            'message' => 'Your supervisor has completed your Mid-Year review. It is now pending calibration.',
            'plan_id' => $this->plan->id,
            'action_url' => route('employee.performance.mid-year'),
            'action_text' => 'View Mid-Year Review',
        ];
    }
}
