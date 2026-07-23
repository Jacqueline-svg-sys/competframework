<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The calibration committee's per-row adjustment is its own field,
     * separate from the supervisor's original End-Year score/comment — the
     * committee must be able to record its own view without overwriting
     * what the supervisor actually assessed.
     */
    public function up(): void
    {
        Schema::table('performance_plan_targets', function (Blueprint $table) {
            $table->unsignedSmallInteger('end_year_calibration_score')->nullable()->after('end_year_supervisor_comment');
            $table->text('end_year_calibration_comment')->nullable()->after('end_year_calibration_score');
        });

        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->unsignedSmallInteger('end_year_calibration_score')->nullable()->after('end_year_supervisor_comment');
            $table->text('end_year_calibration_comment')->nullable()->after('end_year_calibration_score');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plan_targets', function (Blueprint $table) {
            $table->dropColumn(['end_year_calibration_score', 'end_year_calibration_comment']);
        });

        Schema::table('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->dropColumn(['end_year_calibration_score', 'end_year_calibration_comment']);
        });
    }
};
