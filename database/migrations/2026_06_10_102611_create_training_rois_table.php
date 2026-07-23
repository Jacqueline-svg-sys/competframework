<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_rois', function (Blueprint $table) {
            $table->id();

            $table->foreignId('training_id')
                  ->nullable()
                  ->constrained('trainings')
                  ->nullOnDelete();

            $table->foreignId('subsidiary_id')
                  ->nullable()
                  ->constrained('subsidiaries')
                  ->nullOnDelete();

            $table->foreignId('company_id')
                  ->nullable()
                  ->constrained('companies')
                  ->nullOnDelete();

            $table->decimal('total_training_cost', 15, 2)->default(0);
            $table->decimal('benefit_value', 15, 2)->default(0);

            $table->enum('benefit_type', [
                'Productivity',
                'Revenue',
                'Error Reduction',
                'Performance Score',
                'Skill Score',
            ]);

            $table->text('benefit_description')->nullable();
            $table->decimal('roi_percentage', 10, 2)->default(0);

            $table->string('month')->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->tinyInteger('quarter')->nullable()->comment('1=Jan-Mar, 2=Apr-Jun, 3=Jul-Sep, 4=Oct-Dec');
            $table->date('measurement_date')->nullable();

            $table->foreignId('assessed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_rois');
    }
};