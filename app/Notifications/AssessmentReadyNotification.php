<?php

namespace App\Notifications;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssessmentReadyNotification extends Notification
{
    use Queueable;

    public Employee $employee;
    public string $managerName;

    public function __construct(Employee $employee, string $managerName)
    {
        $this->employee    = $employee;
        $this->managerName = $managerName;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Competency Assessment Results Are Ready')
            ->greeting('Hello ' . $this->employee->first_name . ',')
            ->line('Your competency assessment scores have been submitted by ' . $this->managerName . '.')
            ->line('You can now log in to view your full results, gap analysis, and recommended development activities.')
            ->action('View My Assessment', url('/employee/assessments'))
            ->line('If you have any questions about your results, please reach out to your manager.')
            ->salutation('Regards,');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'       => 'Assessment Results Ready',
            'message'     => 'Your competency assessment scores have been submitted by ' . $this->managerName . '.',
            'action_url'  => '/employee/assessments',
            'action_text' => 'View Results',
            'employee_id' => $this->employee->id,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
