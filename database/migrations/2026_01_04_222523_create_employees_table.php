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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('full_name')->virtualAs("concat(first_name, ' ', last_name)");
            $table->string('employee_id')->unique()->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('hire_date')->nullable();
            $table->enum('employment_status', ['active', 'inactive', 'terminated', 'on_leave'])->default('active');
            $table->string('job_title')->nullable();
            $table->string('job_grade')->nullable();
            $table->text('notes')->nullable();

            // Core required relationship
            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->onDelete('cascade');

            // Optional: link to system user (for managers/admins)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // === NEW COLUMNS: Denormalized hierarchy for faster queries ===
            $table->foreignId('company_id')
                  ->nullable()
                  ->constrained('companies')
                  ->nullOnDelete();   // if company deleted → set to null

            $table->foreignId('subsidiary_id')
                  ->nullable()
                  ->constrained('subsidiaries')
                  ->nullOnDelete();   // if subsidiary deleted → set to null

            $table->timestamps();

            // Optional indexes for frequent filtering
            $table->index('company_id');
            $table->index('subsidiary_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
