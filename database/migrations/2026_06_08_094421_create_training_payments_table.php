<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('training_id')
                  ->nullable()
                  ->constrained('trainings')
                  ->nullOnDelete();

            $table->foreignId('company_id')
                  ->nullable()
                  ->constrained('companies')
                  ->nullOnDelete();

            $table->foreignId('subsidiary_id')
                  ->constrained('subsidiaries')
                  ->cascadeOnDelete();

            $table->string('fiscal_year');
            $table->string('month');

            $table->decimal('amount_due',  15, 2)->default(0);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('outstanding', 15, 2)->default(0);

            $table->date('payment_date')->nullable();
            $table->text('notes')->nullable();

            $table->enum('status', ['Pending', 'Partial', 'Paid'])->default('Pending');

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_payments');
    }
};