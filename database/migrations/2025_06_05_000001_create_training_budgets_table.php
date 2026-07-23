<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('training_budgets');

        Schema::create('training_budgets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                  ->nullable()
                  ->constrained('companies')
                  ->nullOnDelete();

            $table->foreignId('subsidiary_id')
                  ->constrained('subsidiaries')
                  ->cascadeOnDelete();

            $table->string('fiscal_year');
            $table->string('budget_code')->nullable();

            $table->decimal('opening_balance',     15, 2)->default(0); // brought forward from prior year
            $table->decimal('current_year_budget', 15, 2)->default(0); // newly allocated this year
            $table->decimal('outstanding_balance', 15, 2)->default(0); // total_budget - amounts spent
            $table->decimal('total_budget',        15, 2)->default(0); // opening_balance + current_year_budget + outstanding_balance (computed)

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

           $table->unique(['company_id', 'fiscal_year']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_budgets');
    }
};