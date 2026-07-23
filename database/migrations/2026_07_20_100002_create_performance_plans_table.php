<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_cycle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('supervisor_comments')->nullable();
            $table->timestamps();

            $table->unique(['performance_cycle_id', 'employee_id'], 'performance_plans_cycle_employee_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_plans');
    }
};
