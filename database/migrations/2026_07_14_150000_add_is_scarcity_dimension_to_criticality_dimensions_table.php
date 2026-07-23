<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criticality_dimensions', function (Blueprint $table) {
            $table->boolean('is_scarcity_dimension')->default(false)->after('rating_scale_max');
        });
    }

    public function down(): void
    {
        Schema::table('criticality_dimensions', function (Blueprint $table) {
            $table->dropColumn('is_scarcity_dimension');
        });
    }
};
