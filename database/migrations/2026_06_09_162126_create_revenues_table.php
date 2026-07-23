<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('revenues', function (Blueprint $table) {
            $table->foreignId('company_id')
                  ->nullable()
                  ->after('subsidiary_id')
                  ->constrained('companies')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('revenues', function (Blueprint $table) {
            $table->dropForeignIfExists(['company_id']);
            $table->dropColumn('company_id');
        });
    }
};