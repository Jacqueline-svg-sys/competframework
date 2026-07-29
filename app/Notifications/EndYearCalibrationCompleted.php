<?php

namespace App\Notifications;

use App\Models\PerformancePlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EndYearCalibrationCompleted extends Notification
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
        $isAdmin = $notifiable->role === 'admin';
        $isManager = ! $isAdmin && $notifiable->id === $employee->manager_id;

        $actionUrl = match (true) {
            $isAdmin => route('admin.performance-cycles.end-year-calibration.show', [$this->plan->performance_cycle_id, $this->plan]),
            $isManager => route('manager.performance.plans.end-year', $this->plan),
            default => route('employee.performance.end-year'),
        };

        return [
            'title' => 'End-Year Calibration Completed',
            'message' => "{$employee->full_name}'s End-Year rating has been calibrated. Final score: {$this->plan->end_year_calibration_score}%.",
            'plan_id' => $this->plan->id,
            'action_url' => $actionUrl,
            'action_text' => 'View End-Year Review',
        ];
    }
}
