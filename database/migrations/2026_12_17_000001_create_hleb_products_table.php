<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hleb_products', function (Blueprint $table) {
            $table->string('id', 80)->primary();
            $table->string('name', 120);
            $table->string('category', 80);
            $table->string('weight', 40);
            $table->unsignedInteger('price');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hleb_products');
    }
};
