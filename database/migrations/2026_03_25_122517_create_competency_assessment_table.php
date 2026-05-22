<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competency_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('competency_id')->constrained('competencies')->onDelete('cascade');
            $table->unsignedTinyInteger('assessment_score')->nullable(); // 1–5
            $table->text('notes')->nullable();
            $table->date('assessed_at')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'competency_id']); // one assessment per employee per competency
            $table->index('employee_id');
            $table->index('competency_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competency_assessments');
    }
};