<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('successor_identifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->unique()
                  ->constrained('employees')
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('performance_year_1')->nullable();
            $table->unsignedTinyInteger('performance_year_2')->nullable();
            $table->unsignedTinyInteger('performance_year_3')->nullable();
            $table->unsignedTinyInteger('performance_year_4')->nullable();
            $table->decimal('average_performance_score', 5, 2)->nullable();
            $table->string('performance_rating')->nullable();

            $table->decimal('core_competency_score', 5, 2)->nullable();
            $table->decimal('leadership_competency_score', 5, 2)->nullable();
            $table->decimal('overall_potential_score', 5, 2)->nullable();
            $table->string('potential_rating')->nullable();

            $table->string('succession_readiness_status')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('successor_identifications');
    }
};
