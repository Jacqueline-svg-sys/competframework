<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Progress notes on a PIP — employee, manager, and admin can all post
     * here; every note is visible to all parties on that plan.
     */
    public function up(): void
    {
        Schema::create('performance_improvement_plan_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pip_id')->constrained('performance_improvement_plans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('note');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_improvement_plan_notes');
    }
};
