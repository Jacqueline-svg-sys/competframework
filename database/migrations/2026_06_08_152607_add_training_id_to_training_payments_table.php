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
    Schema::table('training_payments', function (Blueprint $table) {
        $table->foreignId('training_id')
              ->after('id')
              ->constrained('trainings')
              ->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('training_payments', function (Blueprint $table) {
        $table->dropForeign(['training_id']);
        $table->dropColumn('training_id');
    });
}

};
