<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EndYearSelfAssessmentSubmitted extends Notification
{
    use Queueable;

    public function __construct(public PerformancePlan $plan) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $employee = $this->plan->employee;

        return [
            'title' => 'End-Year Self-Assessment Submitted',
            'message' => "{$employee->full_name} has submitted their End-Year self-assessment for your review.",
            'employee_id' => $employee->id,
            'action_url' => route('manager.performance.plans.end-year', $this->plan),
            'action_text' => 'Review Submission',
        ];
    }
}
