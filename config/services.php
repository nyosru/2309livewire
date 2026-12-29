<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'vkontakte' => [
        'client_id' => env('VKONTAKTE_CLIENT_ID'),
        'client_secret' => env('VKONTAKTE_CLIENT_SECRET'),
        'redirect' => env('VKONTAKTE_REDIRECT_URI'),
    ],

    'vk' => [
        'client_id' => env('VK_CLIENT_ID'),
        'client_secret' => env('VK_CLIENT_SECRET'),
        'redirect' => env('VK_REDIRECT_URI'),

        'api_version' => env('VK_API_VERSION', '5.199'),
        'token_order' => env('VK_BOT_TOKEN_ORDER'),
        'vk_admin_id' => env('VK_ADMIN_ID'),

        'bot_token' => env('VK_BOT_TOKEN'),
        'confirmation_code' => env('VK_CONFIRMATION_CODE', ''),
        'group_tokens' => (static function (): array {
            $raw = env('VK_GROUP_TOKENS', '{}');
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        })(),

    ],

    'vk_author_stats' => [
        'access_token' => env('VK_AUTHOR_STATS_ACCESS_TOKEN'),
        'owner_id' => (int) env('VK_AUTHOR_STATS_OWNER_ID', '-226660164'),
        'api_version' => env('VK_AUTHOR_STATS_API_VERSION', '5.199'),
        'refresh_interval_minutes' => 240,
    ],

    // Внешняя авторизация через Процесс Мастер. Секрет хранится только на серверах.
    'vk_external_auth' => [
        'base_url' => env('VK_EXTERNAL_AUTH_URL', 'https://xn--80ajb0aifhffacm9b.xn--p1ai'),
        'secret' => env('VK_EXTERNAL_AUTH_SECRET'),
    ],

    'vk_manager' => [
        'secret_to_enter' => env('SECRET_TO_ENTER_VK'),
    ],

    'raal' => [
        'admin_password' => env('PASS_FOR_RAAL'),
    ],

    'boba' => [
        'admin_password' => env('BOBA_ADMIN_PASSWORD'),
    ],

    'gigachat' => [
        'client_id' => env('GIGACHAT_CLIENT_ID'),
        'client_secret' => env('GIGACHAT_CLIENT_SECRET'),
        'auth_url' => 'https://ngw.devices.sberbank.ru:9443/api/v2/oauth',
        //        'api_url' => 'https://gigachat.devices.sberbank.ru/api/v1/chat/completions',
        'api_url' => 'https://gigachat.devices.sberbank.ru/api/v1/models',
    ],

    'nominatim' => [
        'url' => env('NOMINATIM_URL', 'https://nominatim.openstreetmap.org'),
    ],

    'checko' => [
        'api_key' => env('KEY_API_CHECKO'),
        'vk_token' => env('VK_CHECKO_TOKEN'),
        'vk_user_id' => env('VK_CHECKO_USER_ID', '5903492'),
    ],

];
