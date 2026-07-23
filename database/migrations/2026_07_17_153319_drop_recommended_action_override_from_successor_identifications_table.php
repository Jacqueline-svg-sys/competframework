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
        Schema::table('successor_identifications', function (Blueprint $table) {
            $table->dropColumn('recommended_action_override');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('successor_identifications', function (Blueprint $table) {
            $table->text('recommended_action_override')->nullable()->after('succession_readiness_status');
        });
    }
};
