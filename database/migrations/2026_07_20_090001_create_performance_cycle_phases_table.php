<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_cycle_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_cycle_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('name')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status')->default('not_started');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['performance_cycle_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_cycle_phases');
    }
};
