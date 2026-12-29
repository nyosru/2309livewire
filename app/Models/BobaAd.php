<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BobaAd extends Model
{
    protected $fillable = [
        'ad_name',
        'ad_description',
        'ad_image_path',
        'ad_link',
        'ad_show_link',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'ad_show_link' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
