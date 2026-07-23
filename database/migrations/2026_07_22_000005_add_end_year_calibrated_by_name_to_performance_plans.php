<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The committee approver's name is captured manually on the decision
     * form — the logged-in admin account (end_year_calibrated_by) isn't
     * necessarily the actual committee member recording the decision.
     */
    public function up(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->string('end_year_calibrated_by_name')->nullable()->after('end_year_calibrated_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_plans', function (Blueprint $table) {
            $table->dropColumn('end_year_calibrated_by_name');
        });
    }
};
