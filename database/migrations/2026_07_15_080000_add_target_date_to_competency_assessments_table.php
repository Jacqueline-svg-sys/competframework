<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            // Target completion date for the recommended activity (calendar year + month).
            $table->unsignedSmallInteger('target_year')->nullable()->after('recommended_activity');
            $table->unsignedTinyInteger('target_month')->nullable()->after('target_year');
        });
    }

    public function down(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->dropColumn(['target_year', 'target_month']);
        });
    }
};
