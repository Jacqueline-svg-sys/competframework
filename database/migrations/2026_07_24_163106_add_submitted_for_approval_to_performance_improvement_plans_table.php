<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A manager can no longer close a plan directly — they submit it for
     * admin approval instead (status becomes 'pending_approval'). Only
     * admin can then approve (close) or reopen it.
     */
    public function up(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->foreignId('submitted_for_approval_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_for_approval_at')->nullable()->after('submitted_for_approval_by');
        });
    }

    public function down(): void
    {
        Schema::table('performance_improvement_plans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('submitted_for_approval_by');
            $table->dropColumn('submitted_for_approval_at');
        });
    }
};
