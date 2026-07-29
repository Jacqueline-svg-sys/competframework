<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Every progress note is now tagged pass/fail before the comment —
     * nullable so existing notes (posted before this column existed)
     * still display without a status.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->string('status')->nullable()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
