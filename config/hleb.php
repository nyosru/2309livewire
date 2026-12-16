<?php

return [
    'admin_password' => env('SECRET_TO_ENTER_HLEB'),
    'source' => 'https://hlebnichnaya.ru',
    'products' => [
        ['id' => 'karavay', 'name' => 'Каравай', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 700],
        ['id' => 'meat-cabbage', 'name' => 'Пирог мясо-капустный', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 850],
        ['id' => 'meat-potato', 'name' => 'Пирог мясо-картофельный', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 850],
        ['id' => 'salmon', 'name' => 'Пирог с горбушей', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 1300],
        ['id' => 'onion-egg', 'name' => 'Пирог с зеленым луком и яйцом', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 790],
        ['id' => 'potato-mushroom', 'name' => 'Пирог с картофелем и грибами', 'category' => 'Сытные пироги', 'weight' => '1000 г', 'price' => 690],
        ['id' => 'apple', 'name' => 'Пирог с яблоком', 'category' => 'Сладкие пироги', 'weight' => '1000 г', 'price' => 690],
        ['id' => 'cherry', 'name' => 'Пирог с вишней', 'category' => 'Сладкие пироги', 'weight' => '1000 г', 'price' => 990],
        ['id' => 'curd', 'name' => 'Пирог с творогом', 'category' => 'Сладкие пироги', 'weight' => '1000 г', 'price' => 750],
        ['id' => 'ham-pizza', 'name' => 'Пицца с ветчиной', 'category' => 'Пиццы', 'weight' => '1000 г', 'price' => 780],
        ['id' => 'mini-cherry', 'name' => 'Пирожок с вишней', 'category' => 'Банкетные пирожки', 'weight' => '40 г', 'price' => 37],
        ['id' => 'mini-chicken', 'name' => 'Пирожок с курицей', 'category' => 'Банкетные пирожки', 'weight' => '40 г', 'price' => 37],
        ['id' => 'sea-buckthorn', 'name' => 'Морс из облепихи', 'category' => 'Напитки', 'weight' => '500 мл', 'price' => 99],
    ],
];
