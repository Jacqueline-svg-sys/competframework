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

        return [
            'title' => 'End-Year Calibration Completed',
            'message' => "{$employee->full_name}'s End-Year rating has been calibrated. Final score: {$this->plan->end_year_calibration_score}%.",
            'plan_id' => $this->plan->id,
            'url' => route('employee.performance.end-year'),
        ];
    }
}
