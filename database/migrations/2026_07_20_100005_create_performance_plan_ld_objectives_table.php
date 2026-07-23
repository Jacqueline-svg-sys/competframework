<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_plan_ld_objectives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_plan_id')->constrained()->cascadeOnDelete();
            $table->string('learning_need');
            $table->text('development_activity')->nullable();
            $table->text('success_measure')->nullable();
            $table->string('timeline')->nullable();
            $table->unsignedTinyInteger('weight')->default(0);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_plan_ld_objectives');
    }
};
