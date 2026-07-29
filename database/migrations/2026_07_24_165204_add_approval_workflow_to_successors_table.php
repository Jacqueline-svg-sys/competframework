<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Managers can now assess a successor's readiness (scores, interventions,
     * notes) and submit for admin approval — same shape as the PIP workflow:
     * active -> pending_approval -> approved, with admin able to edit while
     * pending and reopen an approved record back to active.
     */
    public function up(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->string('status')->default('active')->after('notes');
            $table->foreignId('submitted_for_approval_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_for_approval_at')->nullable()->after('submitted_for_approval_by');
            $table->foreignId('approved_by')->nullable()->after('submitted_for_approval_at')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('submitted_for_approval_by');
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn(['status', 'submitted_for_approval_at', 'approved_at']);
        });
    }
};
