<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin-set start/end dates for the plan. end_date_reminder_sent_at
     * guards the week-before-end-date manager reminder against being sent
     * twice. Reopening a closed plan reuses these same two columns (see
     * Admin\PerformanceImprovementPlanController::reopen) rather than a
     * separate "reopen date" field.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('final_score');
            $table->date('end_date')->nullable()->after('start_date');
            $table->timestamp('end_date_reminder_sent_at')->nullable()->after('end_date');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date', 'end_date_reminder_sent_at']);
        });
    }
};
