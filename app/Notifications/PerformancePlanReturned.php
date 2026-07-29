<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PerformancePlanReturned extends Notification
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
            'title' => 'Performance Plan Returned',
            'message' => 'Your supervisor has returned your performance plan for amendment: ' . $this->plan->supervisor_comments,
            'plan_id' => $this->plan->id,
            'action_url' => route('employee.performance.plan'),
            'action_text' => 'View Performance Plan',
        ];
    }
}
