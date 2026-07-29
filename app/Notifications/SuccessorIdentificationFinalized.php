<?php

namespace App\Notifications;

use App\Models\SuccessorIdentification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Admin oversight notification — fires whenever a Successor Identification
 * (9-Box) profile is finalized, so other admins know a succession-planning
 * decision was made even if they weren't the one who made it.
 */
class SuccessorIdentificationFinalized extends Notification
{
    use Queueable;

    public function __construct(
        public SuccessorIdentification $identification,
        public bool $addedToPipeline = false,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $employee = $this->identification->employee;
        $box = $this->identification->nineBox();

        $message = "{$employee->full_name}'s Successor Identification (9-Box) profile has been finalized"
            . ($box ? " — classified as \"{$box['classification']}\"." : '.');

        if ($this->addedToPipeline) {
            $message .= ' Added to the Succession Pipeline.';
        }

        return [
            'title' => 'Successor Identification Finalized',
            'message' => $message,
            'identification_id' => $this->identification->id,
            'action_url' => route('admin.successor-identification.show', $this->identification),
            'action_text' => 'View Profile',
        ];
    }
}
