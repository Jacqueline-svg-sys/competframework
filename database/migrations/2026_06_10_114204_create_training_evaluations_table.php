<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->nullable()->constrained('trainings')->nullOnDelete();
            $table->date('evaluation_date')->nullable();
            $table->string('training_location')->nullable();
            $table->string('trainer_name')->nullable();
            $table->string('evaluator_name')->nullable();

            // 10 scored questions (1–10)
            $table->unsignedTinyInteger('q1_objective_clarity')->nullable();
            $table->text('q1_comment')->nullable();

            $table->unsignedTinyInteger('q2_topic_relevance')->nullable();
            $table->text('q2_comment')->nullable();

            $table->unsignedTinyInteger('q3_content_organization')->nullable();
            $table->text('q3_comment')->nullable();

            $table->unsignedTinyInteger('q4_usefulness')->nullable();
            $table->text('q4_comment')->nullable();

            $table->unsignedTinyInteger('q5_trainer_knowledge')->nullable();
            $table->text('q5_comment')->nullable();

            $table->unsignedTinyInteger('q6_trainer_preparation')->nullable();
            $table->text('q6_comment')->nullable();

            $table->unsignedTinyInteger('q7_time_sufficiency')->nullable();
            $table->text('q7_comment')->nullable();

            $table->unsignedTinyInteger('q8_room_comfort')->nullable();
            $table->text('q8_comment')->nullable();

            $table->unsignedTinyInteger('q9_recommendation')->nullable();
            $table->text('q9_comment')->nullable();

            $table->unsignedTinyInteger('q10_implementation_pledge')->nullable();
            $table->text('q10_comment')->nullable();

            // Auto-computed average score
            $table->decimal('average_score', 4, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_evaluations');
    }
};