<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Auto-generated whenever an employee's End-Year Calibration final
     * score drops below 60% — not a form anyone fills in. Standalone
     * (not gated to a cycle's phases); performance_plan_id is kept only
     * for traceability back to the End-Year plan that triggered it.
     */
    public function up(): void
    {
        Schema::create('performance_improvement_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('performance_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('final_score', 5, 1);
            $table->string('status')->default('active');
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('closure_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_improvement_plans');
    }
};
