<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * factor_comments/self_factor_comments move from a single free-text
     * comment for the whole Section B to one comment per rated factor,
     * keyed the same way factor_scores/self_factor_scores already are.
     * Any pre-existing free-text comment is preserved under the first
     * factor (quality_of_work) rather than discarded.
     */
    public function up(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->renameColumn('factor_comments', 'factor_comments_legacy');
            $table->renameColumn('self_factor_comments', 'self_factor_comments_legacy');
        });

        Schema::table('probations', function (Blueprint $table) {
            $table->json('factor_comments')->nullable()->after('factor_comments_legacy');
            $table->json('self_factor_comments')->nullable()->after('self_factor_comments_legacy');
        });

        foreach (DB::table('probations')->select('id', 'factor_comments_legacy', 'self_factor_comments_legacy')->get() as $row) {
            DB::table('probations')->where('id', $row->id)->update([
                'factor_comments' => $row->factor_comments_legacy !== null
                    ? json_encode(['quality_of_work' => $row->factor_comments_legacy])
                    : null,
                'self_factor_comments' => $row->self_factor_comments_legacy !== null
                    ? json_encode(['quality_of_work' => $row->self_factor_comments_legacy])
                    : null,
            ]);
        }

        Schema::table('probations', function (Blueprint $table) {
            $table->dropColumn(['factor_comments_legacy', 'self_factor_comments_legacy']);
        });
    }

    public function down(): void
    {
        Schema::table('probations', function (Blueprint $table) {
            $table->text('factor_comments_legacy')->nullable();
            $table->text('self_factor_comments_legacy')->nullable();
        });

        foreach (DB::table('probations')->select('id', 'factor_comments', 'self_factor_comments')->get() as $row) {
            $factorComments = $row->factor_comments ? json_decode($row->factor_comments, true) : null;
            $selfFactorComments = $row->self_factor_comments ? json_decode($row->self_factor_comments, true) : null;

            DB::table('probations')->where('id', $row->id)->update([
                'factor_comments_legacy' => $factorComments['quality_of_work'] ?? null,
                'self_factor_comments_legacy' => $selfFactorComments['quality_of_work'] ?? null,
            ]);
        }

        Schema::table('probations', function (Blueprint $table) {
            $table->dropColumn(['factor_comments', 'self_factor_comments']);
        });

        Schema::table('probations', function (Blueprint $table) {
            $table->renameColumn('factor_comments_legacy', 'factor_comments');
            $table->renameColumn('self_factor_comments_legacy', 'self_factor_comments');
        });
    }
};
