<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('training_payments', 'training_id')) {
                $table->foreignId('training_id')
                      ->after('id')
                      ->constrained('trainings')
                      ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('training_payments', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('training_payments', function (Blueprint $table) {
            $table->dropForeign(['training_id']);
            $table->dropColumn(['training_id', 'notes']);
        });
    }
};