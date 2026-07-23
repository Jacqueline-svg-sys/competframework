<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criticality_dimensions', function (Blueprint $table) {
            if (Schema::hasColumn('criticality_dimensions', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (! Schema::hasColumn('criticality_dimensions', 'definition')) {
                $table->text('definition')->nullable()->after('code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('criticality_dimensions', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->dropColumn('definition');
        });
    }
};
