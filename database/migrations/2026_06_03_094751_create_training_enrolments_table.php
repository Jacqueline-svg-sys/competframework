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
    Schema::create('training_enrolments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
        $table->foreignId('training_program_id')->constrained()->cascadeOnDelete();
        $table->foreignId('session_id')->nullable()->constrained('training_sessions')->nullOnDelete();
        $table->string('status')->default('enrolled');
        $table->date('enrolled_at')->nullable();
        $table->date('completed_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_enrolments');
    }
};
