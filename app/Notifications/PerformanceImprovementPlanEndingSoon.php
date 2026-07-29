<?php

namespace App\Notifications;

use App\Models\PerformanceImprovementPlan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to a manager one week before their team member's PIP end date, so
 * they have time to prepare the closing assessment before it's due.
 */
class PerformanceImprovementPlanEndingSoon extends Notification
{
    use Queueable;

    public function __construct(public PerformanceImprovementPlan $pip) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $employee = $this->pip->employee;
        $endDate = $this->pip->end_date->format('d M Y');

        return (new MailMessage)
            ->subject("Action Required: {$employee->full_name}'s Improvement Plan Ends Soon")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$employee->full_name}'s Performance Improvement Plan ends on {$endDate} — one week from today.")
            ->line('Please review their progress and prepare your closing assessment before the end date.')
            ->action('View Improvement Plan', route('manager.performance-improvement-plans.show', $this->pip))
            ->line('Thank you.');
    }

    public function toArray(object $notifiable): array
    {
        $employee = $this->pip->employee;

        return [
            'title' => 'Improvement Plan Ending Soon',
            'message' => "{$employee->full_name}'s Performance Improvement Plan ends on {$this->pip->end_date->format('d M Y')} — one week from today.",
            'pip_id' => $this->pip->id,
            'action_url' => route('manager.performance-improvement-plans.show', $this->pip),
            'action_text' => 'View Improvement Plan',
        ];
    }
}
