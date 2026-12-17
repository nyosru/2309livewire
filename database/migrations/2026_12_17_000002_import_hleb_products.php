<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $jsonPath = storage_path('app/hleb-products.json');
        $products = File::exists($jsonPath) ? json_decode(File::get($jsonPath), true) : null;
        if (! is_array($products)) {
            $products = config('hleb.products', []);
        }

        foreach ($products as $product) {
            if (! isset($product['id'], $product['name'], $product['category'], $product['weight'], $product['price'])) {
                continue;
            }
            DB::table('hleb_products')->updateOrInsert(
                ['id' => $product['id']],
                [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'weight' => $product['weight'],
                    'price' => $product['price'],
                    'image' => $product['image'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        // Keep product records if this data import is rolled back.
    }
};
