<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criticality_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criticality_dimension_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->string('name');
            // Shown as a tooltip / hover description wherever this score can be chosen.
            $table->text('definition')->nullable();
            $table->timestamps();

            $table->unique(['criticality_dimension_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criticality_levels');
    }
};