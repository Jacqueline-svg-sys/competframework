<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Trainings (parent record) ────────────────────────────────────
        // Already exists in the database — do not recreate it.
        if (!Schema::hasTable('trainings')) {
            Schema::create('trainings', function (Blueprint $table) {
                $table->id();
                $table->string('training_program');
                $table->string('facilitator')->nullable();
                $table->date('training_date')->nullable();
                $table->string('training_place')->nullable();
                $table->timestamps();
            });
        }

        // ── 2. Training Reports (one per participant per training) ──────────
        if (!Schema::hasTable('training_reports')) {
            Schema::create('training_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_id')
                      ->constrained('trainings')
                      ->cascadeOnDelete();

                // Header details (Table 1)
                $table->string('participant_name');
                $table->string('subsidiary')->nullable();
                $table->string('department')->nullable();

                $table->timestamps();
            });
        }

        // ── 3. Key Lessons Learnt (Table 2 — up to 5 rows, row 1 required) ──
        if (!Schema::hasTable('training_report_lessons')) {
            Schema::create('training_report_lessons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_report_id')
                      ->constrained('training_reports')
                      ->cascadeOnDelete();
                $table->unsignedTinyInteger('sort_order')->default(0); // 1–5
                $table->text('lesson');
                $table->timestamps();
            });
        }

        // ── 4. Actions to Undertake (Table 3 — up to 5 rows, row 1 required) ─
        if (!Schema::hasTable('training_report_actions')) {
            Schema::create('training_report_actions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_report_id')
                      ->constrained('training_reports')
                      ->cascadeOnDelete();
                $table->unsignedTinyInteger('sort_order')->default(0); // 1–5
                $table->text('action');
                $table->timestamps();
            });
        }

        // ── 5. Support Required from Line Manager (Table 4 — up to 5 rows) ──
        if (!Schema::hasTable('training_report_support_requests')) {
            Schema::create('training_report_support_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_report_id')
                      ->constrained('training_reports')
                      ->cascadeOnDelete();
                $table->unsignedTinyInteger('sort_order')->default(0); // 1–5
                $table->text('support_needed');
                $table->timestamps();
            });
        }

        // ── 6. Signature (Table 5) ───────────────────────────────────────────
        if (!Schema::hasTable('training_report_signatures')) {
            Schema::create('training_report_signatures', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_report_id')
                      ->constrained('training_reports')
                      ->cascadeOnDelete();
                $table->string('signature_name')->nullable(); // participant's full name
                $table->date('signed_date')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_report_signatures');
        Schema::dropIfExists('training_report_support_requests');
        Schema::dropIfExists('training_report_actions');
        Schema::dropIfExists('training_report_lessons');
        Schema::dropIfExists('training_reports');
        // Do not drop 'trainings' — it existed before this migration and is
        // owned by another migration.
    }
};