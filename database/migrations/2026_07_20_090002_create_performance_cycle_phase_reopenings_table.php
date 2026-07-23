<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_cycle_phase_reopenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_cycle_phase_id')
                ->constrained('performance_cycle_phases', 'id', 'pcp_reopenings_phase_id_fk')
                ->cascadeOnDelete();
            $table->string('scope_type');
            $table->foreignId('subsidiary_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->text('reason')->nullable();
            $table->date('reopened_until')->nullable();
            $table->foreignId('reopened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_cycle_phase_reopenings');
    }
};
