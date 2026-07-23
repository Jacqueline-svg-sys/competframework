<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_cycles', function (Blueprint $table) {
            $table->unsignedTinyInteger('min_targets')->nullable()->default(3)->after('ld_weight');
            $table->unsignedTinyInteger('max_targets')->nullable()->default(8)->after('min_targets');
        });
    }

    public function down(): void
    {
        Schema::table('performance_cycles', function (Blueprint $table) {
            $table->dropColumn(['min_targets', 'max_targets']);
        });
    }
};
