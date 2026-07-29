<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Several Notification classes used to store the click-through link under a
 * 'url' key instead of the 'action_url'/'action_text' keys the bell dropdown
 * and notifications page actually read (see feedback memory on this fix).
 * Notifications already persisted before that fix keep whatever key they
 * were created with — this copies 'url' into 'action_url' (and adds a
 * generic 'action_text') on existing rows so their "View" link doesn't
 * silently disappear under the corrected views.
 */
class BackfillNotificationActionUrls extends Command
{
    protected $signature = 'notifications:backfill-action-url';

    protected $description = "Copy the legacy 'url' key to 'action_url'/'action_text' on existing notifications";

    public function handle(): int
    {
        $updated = 0;

        DatabaseNotification::all()->each(function (DatabaseNotification $notification) use (&$updated) {
            $data = $notification->data;

            if (! isset($data['url']) || isset($data['action_url'])) {
                return;
            }

            $data['action_url'] = $data['url'];
            $data['action_text'] ??= 'View';

            $notification->forceFill(['data' => $data])->save();
            $updated++;
        });

        $this->info("Done. Backfilled action_url on {$updated} notification(s).");

        return self::SUCCESS;
    }
}
