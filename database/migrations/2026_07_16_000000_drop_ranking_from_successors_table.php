<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->dropColumn('ranking');
        });
    }

    public function down(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->unsignedTinyInteger('ranking')->nullable();
        });
    }
};
