<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->string('target_job_grade')->nullable()->after('employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('successors', function (Blueprint $table) {
            $table->dropColumn('target_job_grade');
        });
    }
};
