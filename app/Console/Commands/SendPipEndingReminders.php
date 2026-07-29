<?php

namespace App\Console\Commands;

use App\Models\PerformanceImprovementPlan;
use App\Notifications\PerformanceImprovementPlanEndingSoon;
use Illuminate\Console\Command;

/**
 * Notifies each manager once, a week before their team member's PIP end
 * date, so it's scheduled to run daily (see bootstrap/app.php). Guards
 * against double-sending via end_date_reminder_sent_at.
 */
class SendPipEndingReminders extends Command
{
    protected $signature = 'pip:send-ending-reminders';

    protected $description = "Notify managers whose team member's Performance Improvement Plan ends in a week";

    public function handle(): int
    {
        $targetDate = now()->addWeek()->toDateString();

        $plans = PerformanceImprovementPlan::query()
            ->whereIn('status', [PerformanceImprovementPlan::STATUS_ACTIVE, PerformanceImprovementPlan::STATUS_PENDING_APPROVAL])
            ->whereDate('end_date', $targetDate)
            ->whereNull('end_date_reminder_sent_at')
            ->with('employee.manager')
            ->get();

        $sent = 0;

        foreach ($plans as $plan) {
            $manager = $plan->employee?->manager;

            if ($manager) {
                $manager->notify(new PerformanceImprovementPlanEndingSoon($plan));
                $sent++;
            }

            $plan->update(['end_date_reminder_sent_at' => now()]);
        }

        $this->info("Done. Sent {$sent} reminder(s) for PIP(s) ending on {$targetDate}.");

        return self::SUCCESS;
    }
}
