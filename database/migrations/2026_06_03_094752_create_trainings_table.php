<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('training_title');
            $table->foreignId('training_category_id')->nullable()->constrained('training_categories')->nullOnDelete();
            $table->foreignId('training_provider_id')->nullable()->constrained('training_providers')->nullOnDelete();
            $table->string('training_place')->nullable();
            $table->string('type')->nullable();
            $table->string('mode_of_training')->nullable();
            $table->string('sponsorship')->nullable();
            $table->string('status')->nullable();
            $table->date('training_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('month')->nullable();
            $table->string('fiscal_year')->nullable();
            $table->string('duration')->nullable();
            $table->decimal('hours', 8, 2)->nullable();
            $table->integer('no_of_participants')->nullable();
            // Single cost field — the actual cost of the whole training session.
            // cost_per_participant is derived / stored for display convenience.
            $table->decimal('training_cost', 15, 2)->nullable();
            $table->decimal('cost_per_participant', 15, 2)->nullable();
            $table->string('budget_code')->nullable();
            $table->text('purpose_objectives')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};