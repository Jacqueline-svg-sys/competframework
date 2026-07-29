<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Free-text name of who approved the plan, typed by admin at approval
     * time — separate from closed_by (the logged-in user, kept for audit)
     * since the person approving isn't always the one signed in.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->string('approved_by_name')->nullable()->after('closed_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->dropColumn('approved_by_name');
        });
    }
};
