<?php
// app/Notifications/AssessmentCompletedNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssessmentCompletedNotification extends Notification
{
    use Queueable;

    public function __construct(protected $assessment) {}

    public function via(object $notifiable): array
    {
        return ['database']; // stores in the notifications table
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'       => 'Your Assessment Has Been Completed',
            'message'     => 'Your manager has completed your performance assessment.',
            'action_url'  => route('assessments.show', $this->assessment->id),
            'action_text' => 'View Assessment',
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}