<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_plan_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_plan_id')->constrained()->cascadeOnDelete();
            $table->string('key_performance_area');
            $table->text('objective')->nullable();
            $table->text('kpi')->nullable();
            $table->unsignedTinyInteger('weight')->default(0);
            $table->text('success_measure')->nullable();
            $table->date('due_date')->nullable();
            $table->text('means_of_verification')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_plan_targets');
    }
};
