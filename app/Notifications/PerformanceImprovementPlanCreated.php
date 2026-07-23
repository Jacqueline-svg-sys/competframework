<?php

namespace App\Notifications;

use App\Models\PerformanceImprovementPlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PerformanceImprovementPlanCreated extends Notification
{
    use Queueable;

    public function __construct(public PerformanceImprovementPlan $pip) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $employee = $this->pip->employee;
        $isManager = $notifiable->id === $employee->manager_id;
        $score = number_format($this->pip->final_score, 1);

        return [
            'title' => 'Performance Improvement Plan Created',
            'message' => $isManager
                ? "{$employee->full_name} has been placed on a Performance Improvement Plan following an End-Year Calibration score of {$score}%."
                : "You have been placed on a Performance Improvement Plan following your End-Year Calibration score of {$score}%.",
            'pip_id' => $this->pip->id,
            'url' => $isManager
                ? route('manager.performance-improvement-plans.show', $this->pip)
                : route('employee.performance-improvement-plans.show', $this->pip),
        ];
    }
}
