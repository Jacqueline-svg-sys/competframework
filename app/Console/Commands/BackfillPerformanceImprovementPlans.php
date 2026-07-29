<?php

namespace App\Console\Commands;

use App\Models\PerformanceImprovementPlan;
use App\Models\PerformancePlan;
use Illuminate\Console\Command;

/**
 * PIPs are normally generated automatically by
 * PerformancePlan::maybeGenerateImprovementPlan() whenever an End-Year
 * Calibration score is saved. Plans calibrated before that logic existed
 * (or restored from a backup/another environment) never triggered it, so
 * this re-runs it for every already-calibrated plan to catch anyone
 * scoring below 60% who is still missing a PIP.
 */
class BackfillPerformanceImprovementPlans extends Command
{
    protected $signature = 'pip:backfill';

    protected $description = 'Generate missing Performance Improvement Plans for already-calibrated employees scoring below 60%';

    public function handle(): int
    {
        $plans = PerformancePlan::whereNotNull('end_year_calibrated_at')
            ->with('employee.user', 'employee.manager')
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($plans as $plan) {
            $finalScore = $plan->endYearCalibrationFinalScore();

            if ($finalScore === null || $finalScore >= 60) {
                $skipped++;

                continue;
            }

            $hadPip = PerformanceImprovementPlan::where('employee_id', $plan->employee_id)
                ->where('status', 'active')
                ->exists();

            $plan->maybeGenerateImprovementPlan();

            if (! $hadPip) {
                $created++;
                $this->line("Created PIP for {$plan->employee->full_name} (employee #{$plan->employee_id}, plan #{$plan->id}, score {$finalScore}%)");
            }
        }

        $this->info("Done. Created {$created} missing PIP(s); {$skipped} plan(s) scored 60% or above and were left alone.");

        return self::SUCCESS;
    }
}
