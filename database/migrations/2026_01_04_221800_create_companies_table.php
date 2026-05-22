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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Lagos Main Branch", "Accra Operations Ltd"
            $table->string('code')->unique()->nullable(); // Optional: e.g., "LAG01", "ACC01"
            $table->text('description')->nullable();
            $table->string('location')->nullable(); // City, address summary, etc.

            // Foreign key to subsidiaries table
            // Every company must belong to one subsidiary
            $table->foreignId('subsidiary_id')
                  ->constrained('subsidiaries')
                  ->onDelete('cascade'); // If subsidiary is deleted, delete its companies too

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
