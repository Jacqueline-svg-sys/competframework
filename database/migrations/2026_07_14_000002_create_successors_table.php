<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('successors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('critical_role_id')
                  ->constrained('critical_roles')
                  ->cascadeOnDelete();

            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->cascadeOnDelete();

            $table->enum('readiness', ['Ready Now', '1-2 Years', '3-5 Years', 'Long Term'])->default('3-5 Years');
            $table->unsignedTinyInteger('potential_rating')->nullable();
            $table->unsignedTinyInteger('ranking')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('successors');
    }
};
