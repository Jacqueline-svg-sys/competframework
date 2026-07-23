<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('criticality_dimensions')) {
            Schema::create('criticality_dimensions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->text('definition')->nullable();
                $table->unsignedTinyInteger('weight');
                $table->unsignedTinyInteger('rating_scale_max');
                $table->timestamps();
            });

            return;
        }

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
        Schema::dropIfExists('criticality_dimensions');
    }
};
