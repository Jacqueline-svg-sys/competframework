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
        $isAdmin = $notifiable->role === 'admin';
        $isManager = ! $isAdmin && $notifiable->id === $employee->manager_id;
        $score = number_format($this->pip->final_score, 1);

        return [
            'title' => 'Performance Improvement Plan Created',
            'message' => match (true) {
                $isAdmin => "{$employee->full_name} has been placed on a Performance Improvement Plan following an End-Year Calibration score of {$score}%.",
                $isManager => "{$employee->full_name} has been placed on a Performance Improvement Plan following an End-Year Calibration score of {$score}%.",
                default => "You have been placed on a Performance Improvement Plan following your End-Year Calibration score of {$score}%.",
            },
            'pip_id' => $this->pip->id,
            'action_url' => match (true) {
                $isAdmin => route('admin.performance-improvement-plans.show', $this->pip),
                $isManager => route('manager.performance-improvement-plans.show', $this->pip),
                default => route('employee.performance-improvement-plans.show', $this->pip),
            },
            'action_text' => 'View Improvement Plan',
        ];
    }
}
