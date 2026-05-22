<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAccountCreated extends Notification
{
    use Queueable;

    public function __construct(
        public string $temporaryPassword
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Account Has Been Created')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('An account has been created for you.')
            ->line('*Email:* ' . $notifiable->email)
            ->line('*Temporary Password:* ' . $this->temporaryPassword . '')
            ->line('Please log in and change your password immediately.')
            ->action('Login Now', url('/login'))
            ->line('For security reasons, this password will only be shown once.');
    }
}