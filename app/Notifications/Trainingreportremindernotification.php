<?php

namespace App\Notifications;

use App\Models\Training\Training;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TrainingReportReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Training $training,
        public string   $type = 'both' // 'report', 'evaluation', or 'both'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = match($this->type) {
            'report'     => "Action Required: Training Report for {$this->training->training_title}",
            'evaluation' => "Action Required: Training Evaluation for {$this->training->training_title}",
            default      => "Action Required: Training Report & Evaluation for {$this->training->training_title}",
        };

        $body = match($this->type) {
            'report'     => "You are required to submit a training report for the training: **{$this->training->training_title}**.",
            'evaluation' => "You are required to complete a training evaluation for: **{$this->training->training_title}**.",
            default      => "You are required to submit both a training report and evaluation for: **{$this->training->training_title}**.",
        };

        return (new MailMessage)
            ->subject($subject)
            ->greeting("Hello {$notifiable->name},")
            ->line($body)
            ->line("Training: {$this->training->training_title}")
            ->line("Please complete this at your earliest convenience.")
            ->action('Go to Training', route('admin.trainings.show', $this->training->id))
            ->line('Thank you.');
    }

    public function toArray(object $notifiable): array
    {
        $title = match($this->type) {
            'report'     => "Training Report Required",
            'evaluation' => "Training Evaluation Required",
            default      => "Training Report & Evaluation Required",
        };

        $message = match($this->type) {
            'report'     => "Please submit your training report for: {$this->training->training_title}",
            'evaluation' => "Please complete your training evaluation for: {$this->training->training_title}",
            default      => "Please submit your training report and evaluation for: {$this->training->training_title}",
        };

        return [
            'title'       => $title,
            'message'     => $message,
            'training_id' => $this->training->id,
            'type'        => $this->type,
            'action_url'  => route('admin.trainings.show', $this->training->id),
            'action_text' => 'View Training',
        ];
    }
}