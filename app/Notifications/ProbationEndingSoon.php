<?php

namespace App\Notifications;

use App\Models\Probation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to the employee one week before their own probation review ends,
 * per Requirements PRB-05.
 */
class ProbationEndingSoon extends Notification
{
    use Queueable;

    public function __construct(public Probation $probation) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $endDate = $this->probation->end_date->format('d M Y');

        return (new MailMessage)
            ->subject('Your Probation Review Is Coming Up')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your probation review is due on {$endDate} — one week from today.")
            ->line('If you have not already done so, please complete your feedback in Section D of your probation record.')
            ->action('View My Probation', route('employee.probations.show', $this->probation))
            ->line('Thank you.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Probation Review Ending Soon',
            'message' => "Your probation review is due on {$this->probation->end_date->format('d M Y')} — one week from today.",
            'probation_id' => $this->probation->id,
            'action_url' => route('employee.probations.show', $this->probation),
            'action_text' => 'View My Probation',
        ];
    }
}
