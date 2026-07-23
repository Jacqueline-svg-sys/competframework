<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('training_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('training_program_id')->constrained()->cascadeOnDelete();
        $table->dateTime('scheduled_at');
        $table->string('location')->nullable();
        $table->decimal('duration_hours', 5, 2)->nullable();
        $table->string('status')->default('scheduled');
        $table->integer('max_attendees')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_sessions');
    }
};
