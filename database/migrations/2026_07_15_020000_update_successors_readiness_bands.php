<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Widen first so existing values can be nulled out before narrowing the enum set.
        DB::statement("ALTER TABLE successors MODIFY readiness ENUM('Ready Now','1-2 Years','3-5 Years','Long Term') NULL DEFAULT NULL");
        DB::statement('UPDATE successors SET readiness = NULL');
        DB::statement("ALTER TABLE successors MODIFY readiness ENUM('Ready Now','Medium Term','Long Term') NULL DEFAULT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE successors MODIFY readiness ENUM('Ready Now','1-2 Years','3-5 Years','Long Term') NULL DEFAULT NULL");
        DB::statement("UPDATE successors SET readiness = '3-5 Years' WHERE readiness IS NULL");
        DB::statement("ALTER TABLE successors MODIFY readiness ENUM('Ready Now','1-2 Years','3-5 Years','Long Term') NOT NULL DEFAULT '3-5 Years'");
    }
};
