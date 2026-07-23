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
    Schema::table('training_evaluations', function (Blueprint $table) {
        $table->foreignId('training_provider_id')->nullable()->after('training_id')
              ->constrained('training_providers')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('training_evaluations', function (Blueprint $table) {
        $table->dropForeignIdFor(\App\Models\TrainingProvider::class);
        $table->dropColumn('training_provider_id');
    });
}
};
