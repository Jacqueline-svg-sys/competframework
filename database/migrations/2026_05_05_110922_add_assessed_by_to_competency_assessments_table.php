<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->unsignedBigInteger('assessed_by')->nullable()->after('recommended_activity');
            $table->foreign('assessed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('competency_assessments', function (Blueprint $table) {
            $table->dropForeign(['assessed_by']);
            $table->dropColumn('assessed_by');
        });
    }
};