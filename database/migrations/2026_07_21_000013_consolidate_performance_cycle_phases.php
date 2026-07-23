<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Collapses the old 7-phase-per-cycle structure (target_setting,
     * supervisor_review, mid_year_appraisal, calibration, end_year_appraisal,
     * end_year_calibration, final_approval) into 4 real open/close windows:
     * target_setting (now covering Target Setting + Supervisor Review),
     * mid_year (Mid-Year Appraisal + Calibration), end_year (End-Year
     * Appraisal + Calibration), and final_approval (unchanged). New cycles
     * going forward seed exactly 4 phases via the updated PHASE_TYPES map.
     */
    public function up(): void
    {
        $cycles = DB::table('performance_cycles')->pluck('id');

        foreach ($cycles as $cycleId) {
            $this->mergeIntoOne($cycleId, 'target_setting', 'supervisor_review', 'target_setting');
            $this->mergeIntoOne($cycleId, 'mid_year_appraisal', 'calibration', 'mid_year');
            $this->mergeIntoOne($cycleId, 'end_year_appraisal', 'end_year_calibration', 'end_year');
            $this->renumberSortOrder($cycleId);
        }
    }

    private function mergeIntoOne(int $cycleId, string $surviveType, string $mergeType, string $newType): void
    {
        $survivor = DB::table('performance_cycle_phases')
            ->where('performance_cycle_id', $cycleId)
            ->where('type', $surviveType)
            ->first();

        if (! $survivor) {
            return; // already consolidated (re-run), or never seeded — nothing to do
        }

        $toMerge = DB::table('performance_cycle_phases')
            ->where('performance_cycle_id', $cycleId)
            ->where('type', $mergeType)
            ->first();

        $mergedStatus = $survivor->status;

        if ($toMerge) {
            DB::table('performance_cycle_phase_reopenings')
                ->where('performance_cycle_phase_id', $toMerge->id)
                ->update(['performance_cycle_phase_id' => $survivor->id]);

            $statusRank = ['not_started' => 0, 'closed' => 1, 'open' => 2];
            if ($statusRank[$toMerge->status] > $statusRank[$survivor->status]) {
                $mergedStatus = $toMerge->status;
            }

            DB::table('performance_cycle_phases')->where('id', $toMerge->id)->delete();
        }

        DB::table('performance_cycle_phases')
            ->where('id', $survivor->id)
            ->update(['type' => $newType, 'status' => $mergedStatus]);
    }

    private function renumberSortOrder(int $cycleId): void
    {
        foreach (['target_setting', 'mid_year', 'end_year', 'final_approval'] as $order => $type) {
            DB::table('performance_cycle_phases')
                ->where('performance_cycle_id', $cycleId)
                ->where('type', $type)
                ->update(['sort_order' => $order]);
        }
    }

    /**
     * Not reversible — the original 7-phase structure can't be reconstructed
     * from the merged 4-phase one.
     */
    public function down(): void
    {
        //
    }
};
