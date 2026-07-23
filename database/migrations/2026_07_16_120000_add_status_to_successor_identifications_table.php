<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('successor_identifications', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('succession_readiness_status');
        });
    }

    public function down(): void
    {
        Schema::table('successor_identifications', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
