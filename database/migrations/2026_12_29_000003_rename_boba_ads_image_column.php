<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boba_ads', function (Blueprint $table) {
            $table->renameColumn('ad_image', 'ad_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('boba_ads', function (Blueprint $table) {
            $table->renameColumn('ad_image_path', 'ad_image');
        });
    }
};
