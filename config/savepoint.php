<?php

return [

    'name' => 'SAVEPOINT',

    /*
    | Supported interface languages. Persian is the default (APP_LOCALE=fa).
    | RTL locales get dir="rtl" on <html>.
    */
    'locales' => ['fa', 'en'],
    'rtl_locales' => ['fa'],

    /*
    | Social links shown in the footer. Replace the placeholders here or
    | override them from .env (SOCIAL_GITHUB=..., etc.).
    */
    'social' => [
        'github' => env('SOCIAL_GITHUB', 'https://github.com/'),
        'instagram' => env('SOCIAL_INSTAGRAM', 'https://instagram.com/'),
        'telegram' => env('SOCIAL_TELEGRAM', 'https://t.me/'),
        'discord' => env('SOCIAL_DISCORD', 'https://discord.com/'),
    ],
];
