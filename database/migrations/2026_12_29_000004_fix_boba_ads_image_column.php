<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('boba_ads')) {
            return;
        }

        if (Schema::hasColumn('boba_ads', 'ad_image') && ! Schema::hasColumn('boba_ads', 'ad_image_path')) {
            Schema::table('boba_ads', function (Blueprint $table) {
                $table->renameColumn('ad_image', 'ad_image_path');
            });

            return;
        }

        if (! Schema::hasColumn('boba_ads', 'ad_image_path')) {
            Schema::table('boba_ads', function (Blueprint $table) {
                $table->string('ad_image_path')->nullable();
            });
        } elseif (Schema::hasColumn('boba_ads', 'ad_image')) {
            DB::table('boba_ads')
                ->whereNull('ad_image_path')
                ->whereNotNull('ad_image')
                ->update(['ad_image_path' => DB::raw('ad_image')]);

            Schema::table('boba_ads', function (Blueprint $table) {
                $table->dropColumn('ad_image');
            });
        }
    }

    public function down(): void
    {
        // Восстановление старого имени колонки не требуется.
    }
};
