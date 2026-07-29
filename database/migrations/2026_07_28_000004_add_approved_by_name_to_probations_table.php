<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->string('approved_by_name')->nullable()->after('hr_name');
        });
    }

    public function down(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->dropColumn('approved_by_name');
        });
    }
};
