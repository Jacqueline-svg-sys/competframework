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
        Schema::create('subsidiaries', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Head Office", "East Region Subsidiary"
            $table->string('code')->unique()->nullable(); // Optional: short code like "HO", "ER01"
            $table->text('description')->nullable();

            // Self-referential foreign key for hierarchy
            // parent_id = null means it's the root (Main Head Office)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('subsidiaries')
                  ->nullOnDelete(); // If a parent is deleted, set children's parent_id to null (or cascade, depending on needs)

            // Optional: Flag to easily identify the main head office
            // We'll enforce only one record has this as true (via code or DB constraint later if needed)
            $table->boolean('is_main')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subsidiaries');
    }
};
