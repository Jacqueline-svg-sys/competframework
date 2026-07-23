<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_rating_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_cycle_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating_value');
            $table->string('label');
            $table->unsignedSmallInteger('min_score')->nullable();
            $table->unsignedSmallInteger('max_score')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['performance_cycle_id', 'rating_value'], 'perf_rating_bands_cycle_rating_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_rating_bands');
    }
};
