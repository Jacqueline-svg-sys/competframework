<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
    Schema::table('training_report_signatures', function (Blueprint $table) {
        if (!Schema::hasColumn('training_report_signatures', 'signature_name')) {
            $table->string('signature_name')->nullable()->after('training_report_id');
        }
    });
}

    public function down(): void
    {
        Schema::table('training_report_signatures', function (Blueprint $table) {
            $table->string('signature_path')->nullable()->after('training_report_id');
            $table->dropColumn('signature_name');
        });
    }
};