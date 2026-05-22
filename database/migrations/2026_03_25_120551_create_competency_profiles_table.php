<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competency_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('job_grade');
            $table->foreignId('competency_id')->constrained('competencies')->onDelete('cascade');
            $table->unsignedTinyInteger('required_score')->nullable(); // 1–5
            $table->timestamps();

            $table->unique(['job_grade', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competency_profiles');
    }
};