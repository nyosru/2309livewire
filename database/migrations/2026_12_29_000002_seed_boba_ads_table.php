<?php

use App\Models\BobaAd;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        BobaAd::create([
            'ad_name' => 'Ощущение нехватки энергии',
            'ad_description' => 'Довольно много внутренней энергии забирают мысли когда они нас от чего то защищают в голове (а это только там) а энергия уходит .... поправлю.',
            'ad_image_path' => '/boba/services/fears.webp',
            'ad_link' => '',
            'ad_show_link' => false,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        BobaAd::create([
            'ad_name' => 'Страхи и фобии',
            'ad_description' => 'Общение, публичные выступления, поездки, темнота и другие ситуации, которые вызывают сильное напряжение.',
            'ad_image_path' => '/boba/services/confidence.webp',
            'ad_link' => '',
            'ad_show_link' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        BobaAd::create([
            'ad_name' => 'Тревога и стресс',
            'ad_description' => 'Внутреннее беспокойство, напряжение и трудности с расслаблением. Обсудим, что именно запускает тревогу и мешает вам.',
            'ad_image_path' => '/boba/services/stress.webp',
            'ad_link' => '',
            'ad_show_link' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        BobaAd::create([
            'ad_name' => 'Эмоции и напряжение',
            'ad_description' => 'Скованность, раздражение, злость и чувства, которым трудно найти выход. Работаем с тем, как они проявляются в жизни.',
            'ad_image_path' => '/boba/services/emotions.webp',
            'ad_link' => '',
            'ad_show_link' => false,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        BobaAd::create([
            'ad_name' => 'Уверенность и самооценка',
            'ad_description' => 'Неуверенность, самокритика и привычные способы действовать, которые мешают в отношениях с собой и окружающими.',
            'ad_image_path' => '/boba/services/confidence.webp',
            'ad_link' => '',
            'ad_show_link' => false,
            'is_active' => true,
            'sort_order' => 4,
        ]);
    }

    public function down(): void
    {
        BobaAd::truncate();
    }
};
