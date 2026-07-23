<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Cycles seeded before the `end_year_calibration` phase type existed only
     * have 6 phases. Insert the missing phase for each of them, positioned
     * right after `end_year_appraisal` and before `final_approval`. New
     * cycles going forward get all 7 phases correctly ordered automatically
     * via PerformanceCycle::seedDefaultPhases().
     */
    public function up(): void
    {
        $cycles = DB::table('performance_cycles')->pluck('id');

        foreach ($cycles as $cycleId) {
            $alreadyHasIt = DB::table('performance_cycle_phases')
                ->where('performance_cycle_id', $cycleId)
                ->where('type', 'end_year_calibration')
                ->exists();

            if ($alreadyHasIt) {
                continue;
            }

            $endYearAppraisal = DB::table('performance_cycle_phases')
                ->where('performance_cycle_id', $cycleId)
                ->where('type', 'end_year_appraisal')
                ->first();

            if (! $endYearAppraisal) {
                continue;
            }

            $insertOrder = $endYearAppraisal->sort_order + 1;

            DB::table('performance_cycle_phases')
                ->where('performance_cycle_id', $cycleId)
                ->where('sort_order', '>=', $insertOrder)
                ->increment('sort_order');

            DB::table('performance_cycle_phases')->insert([
                'performance_cycle_id' => $cycleId,
                'type' => 'end_year_calibration',
                'name' => null,
                'start_date' => null,
                'end_date' => null,
                'status' => 'not_started',
                'sort_order' => $insertOrder,
                'opened_at' => null,
                'closed_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('performance_cycle_phases')->where('type', 'end_year_calibration')->delete();
    }
};
