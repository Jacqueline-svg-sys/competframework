<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per CAL-04 (Calibration Workflow spec): calibration reviewers must be
     * able to view supporting evidence attached to an employee's appraisal.
     * Scoped to the whole plan (not per Core Value/Target/L&D row) — the
     * employee attaches evidence during Mid-Year/End-Year self-assessment,
     * visible from there through to Calibration.
     */
    public function up(): void
    {
        Schema::create('performance_plan_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('original_filename');
            $table->string('path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_plan_attachments');
    }
};
