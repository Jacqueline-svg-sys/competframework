<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The auto-generated "areas of improvement" — one row per Core Value/
     * Target/L&D item that scored below 60%. Snapshotted (title/detail) so
     * the record still reads correctly even if the source row is later
     * edited or removed.
     */
    public function up(): void
    {
        Schema::create('performance_improvement_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pip_id')->constrained('performance_improvement_plans')->cascadeOnDelete();
            $table->string('section');
            $table->string('title');
            $table->text('detail')->nullable();
            $table->unsignedInteger('weight');
            $table->decimal('score', 5, 1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_improvement_plan_items');
    }
};
