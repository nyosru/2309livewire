<?php

namespace App\Services\Hleb;

use Illuminate\Support\Facades\File;

class ProductCatalog
{
    public function all(): array
    {
        $path = storage_path('app/hleb-products.json');
        if (! File::exists($path)) {
            return config('hleb.products', []);
        }

        $products = json_decode(File::get($path), true);

        return is_array($products) ? $products : config('hleb.products', []);
    }

    public function save(array $products): void
    {
        File::ensureDirectoryExists(storage_path('app'));
        File::put(storage_path('app/hleb-products.json'), json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
