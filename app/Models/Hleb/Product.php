<?php

namespace App\Models\Hleb;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'hleb_products';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'name', 'category', 'weight', 'price', 'image'];

    protected $casts = ['price' => 'integer'];
}
