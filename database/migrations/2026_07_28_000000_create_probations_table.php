<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Digitizes the LMI Probationary Employee Performance Evaluation Form.
     * Each row is one review cycle; an extension closes the row (decision =
     * extended) and spawns a new row via previous_probation_id, so the full
     * history of a re-probation stays intact instead of being overwritten.
     */
    public function up(): void
    {
        Schema::create('probations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('previous_probation_id')->nullable()->constrained('probations')->nullOnDelete();

            // ── Section A: Personal Details ──
            $table->date('start_date');
            $table->date('end_date');
            $table->date('evaluation_date')->nullable();

            $table->string('status')->default('active'); // active, pending_decision, closed

            // ── Section B: Evaluator ratings (9 fixed factors, see Probation::FACTORS) ──
            $table->json('factor_scores')->nullable();
            $table->unsignedTinyInteger('total_score')->nullable();
            $table->text('factor_comments')->nullable();

            // ── Section C: Employee Development (evaluator's Yes/No + notes) ──
            $table->boolean('meets_expectations')->nullable();
            $table->text('meets_expectations_comment')->nullable();
            $table->boolean('training_planned')->nullable();
            $table->text('training_planned_comment')->nullable();
            $table->boolean('concerns_discussed')->nullable();
            $table->text('concerns_discussed_comment')->nullable();
            $table->boolean('improvement_areas_identified')->nullable();
            $table->text('improvement_areas_comment')->nullable();

            $table->foreignId('manager_signed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('manager_submitted_at')->nullable();

            // ── Section D: Employee's own feedback ──
            $table->text('hr_orientation_comment')->nullable();
            $table->text('dept_orientation_comment')->nullable();
            $table->boolean('received_job_description')->nullable();
            $table->text('job_description_differs_comment')->nullable();
            $table->boolean('feels_proficient')->nullable();
            $table->text('additional_support_comment')->nullable();

            $table->timestamp('employee_submitted_at')->nullable();

            // ── Section E: Final decision — auto-derived from total_score ──
            $table->string('decision')->nullable(); // confirmed, extended, terminated
            $table->string('business_head_name')->nullable();
            $table->string('hr_name')->nullable();
            $table->text('group_hr_comment')->nullable();
            $table->text('decision_notes')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('probations');
    }
};
