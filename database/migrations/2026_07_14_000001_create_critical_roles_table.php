<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('critical_roles', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');

            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->foreignId('incumbent_id')
                  ->nullable()
                  ->constrained('employees')
                  ->nullOnDelete();

            $table->string('job_grade')->nullable();
            $table->decimal('criticality_score', 5, 2)->default(0);
            $table->enum('risk_level', ['Critical', 'Non-Critical'])->default('Critical');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('critical_roles');
    }
};
