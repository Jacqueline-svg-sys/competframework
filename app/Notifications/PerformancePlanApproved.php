<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PerformancePlanApproved extends Notification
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
            'title' => 'Performance Plan Approved',
            'message' => 'Your performance plan has been approved.',
            'plan_id' => $this->plan->id,
            'action_url' => route('employee.performance.plan'),
            'action_text' => 'View Performance Plan',
        ];
    }
}
