<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            // Safely drop only if the unique index exists
            $indexes = DB::select("SHOW INDEX FROM departments WHERE Key_name = 'departments_code_unique'");
            if (!empty($indexes)) {
                $table->dropUnique('departments_code_unique');
            }

            // Add the correct composite unique index (code + company_id)
            $indexes = DB::select("SHOW INDEX FROM departments WHERE Key_name = 'departments_code_company_id_unique'");
            if (empty($indexes)) {
                $table->unique(['code', 'company_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $indexes = DB::select("SHOW INDEX FROM departments WHERE Key_name = 'departments_code_company_id_unique'");
            if (!empty($indexes)) {
                $table->dropUnique(['code', 'company_id']);
            }

            $indexes = DB::select("SHOW INDEX FROM departments WHERE Key_name = 'departments_code_unique'");
            if (empty($indexes)) {
                $table->unique('code');
            }
        });
    }
};