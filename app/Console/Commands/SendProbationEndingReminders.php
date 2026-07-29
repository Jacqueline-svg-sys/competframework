<?php

namespace App\Console\Commands;

use App\Models\Probation;
use App\Notifications\ProbationEndingSoon;
use Illuminate\Console\Command;

/**
 * Notifies each employee once, a week before their own probation review
 * end date, so it's scheduled to run daily (see bootstrap/app.php). Guards
 * against double-sending via end_date_reminder_sent_at.
 */
class SendProbationEndingReminders extends Command
{
    protected $signature = 'probation:send-ending-reminders';

    protected $description = 'Notify employees whose probation review ends in a week';

    public function handle(): int
    {
        $targetDate = now()->addWeek()->toDateString();

        $probations = Probation::query()
            ->whereIn('status', [Probation::STATUS_ACTIVE, Probation::STATUS_PENDING_DECISION])
            ->whereDate('end_date', $targetDate)
            ->whereNull('end_date_reminder_sent_at')
            ->with('employee.user')
            ->get();

        $sent = 0;

        foreach ($probations as $probation) {
            $user = $probation->employee?->user;

            if ($user) {
                $user->notify(new ProbationEndingSoon($probation));
                $sent++;
            }

            $probation->update(['end_date_reminder_sent_at' => now()]);
        }

        $this->info("Done. Sent {$sent} reminder(s) for probation(s) ending on {$targetDate}.");

        return self::SUCCESS;
    }
}
