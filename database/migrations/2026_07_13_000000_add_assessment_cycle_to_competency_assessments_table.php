<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            // e.g. '2026-Q3'. Nullable so existing rows don't break.
            $table->string('assessment_cycle')->nullable()->after('assessed_at');
            $table->index(
                ['employee_id', 'competency_id', 'assessor_type', 'assessment_cycle'],
                'comp_assess_history_idx'
            );
        });

        // Backfill existing rows with a best-guess cycle based on assessed_at,
        // so old data still shows up as one point on the timeline instead of
        // being excluded.
        $rows = \DB::table('competency_assessments')->whereNull('assessment_cycle')->get();

        foreach ($rows as $row) {
            if (!$row->assessed_at) {
                continue;
            }
            $date  = \Carbon\Carbon::parse($row->assessed_at);
            $cycle = $date->year . '-Q' . (int) ceil($date->month / 3);

            \DB::table('competency_assessments')
                ->where('id', $row->id)
                ->update(['assessment_cycle' => $cycle]);
        }
    }

    public function down(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->dropIndex('comp_assess_history_idx');
            $table->dropColumn('assessment_cycle');
        });
    }
};
