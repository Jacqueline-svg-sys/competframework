<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin submits an employee's Development Plan (current-role recommendations
     * are read-only there; succession-pipeline interventions + notes are
     * editable) for the manager's approval — same shape as the Successors
     * workflow: active -> pending_approval -> approved, with admin able to
     * edit while pending and the manager able to reopen an approved plan
     * back to active.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('development_plan_status')->default('active')->after('development_plan_notes');
            $table->foreignId('development_plan_submitted_by')->nullable()->after('development_plan_status')->constrained('users')->nullOnDelete();
            $table->timestamp('development_plan_submitted_at')->nullable()->after('development_plan_submitted_by');
            $table->foreignId('development_plan_approved_by')->nullable()->after('development_plan_submitted_at')->constrained('users')->nullOnDelete();
            $table->timestamp('development_plan_approved_at')->nullable()->after('development_plan_approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('development_plan_submitted_by');
            $table->dropConstrainedForeignId('development_plan_approved_by');
            $table->dropColumn(['development_plan_status', 'development_plan_submitted_at', 'development_plan_approved_at']);
        });
    }
};
