<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boba_ads', function (Blueprint $table) {
            $table->id();
            $table->string('ad_name')->nullable();
            $table->text('ad_description')->nullable();
            $table->string('ad_image')->nullable();
            $table->string('ad_link')->nullable();
            $table->boolean('ad_show_link')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boba_ads');
    }
};
