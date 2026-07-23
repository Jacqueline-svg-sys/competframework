<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same committee-owned field as Targets/L&D, on Core Values — kept
     * separate from the supervisor's original End-Year score/comment.
     * Decimal(2,1) to match the 0.0-2.0 frequency scale, same as the
     * self/supervisor score columns on this table.
     */
    public function up(): void
    {
        Schema::table('performance_plan_core_values', function (Blueprint $table) {
            $table->decimal('end_year_calibration_score', 2, 1)->unsigned()->nullable()->after('end_year_supervisor_comment');
            $table->text('end_year_calibration_comment')->nullable()->after('end_year_calibration_score');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plan_core_values', function (Blueprint $table) {
            $table->dropColumn(['end_year_calibration_score', 'end_year_calibration_comment']);
        });
    }
};
