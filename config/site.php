<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site locales
    |--------------------------------------------------------------------------
    |
    | Every locale listed here gets its own URL prefix (/en, /ru) and its own
    | input fields in the admin panel. The fallback locale (APP_FALLBACK_LOCALE)
    | is required in the admin forms; the others fall back to it when empty.
    |
    */

    'locales' => [
        'en' => 'English',
        'ru' => 'Русский',
    ],

    /*
    |--------------------------------------------------------------------------
    | Platforms
    |--------------------------------------------------------------------------
    |
    | Ticked in the admin panel (Game info) and shown under the title.
    |
    */

    'platforms' => [
        'windows' => 'Windows',
        'macos' => 'macOS',
        'linux' => 'Linux',
        'steam_deck' => 'Steam Deck',
        'playstation' => 'PlayStation',
        'xbox' => 'Xbox',
        'switch' => 'Nintendo Switch',
        'ios' => 'iOS',
        'android' => 'Android',
    ],

    /*
    |--------------------------------------------------------------------------
    | External links
    |--------------------------------------------------------------------------
    |
    | Filled in the admin panel (Links). Empty links are hidden on the site.
    | The first filled store is the main "Wishlist" button.
    |
    */

    'links' => [
        'stores' => [
            'steam' => 'Steam',
            'epic' => 'Epic Games Store',
            'gog' => 'GOG',
            'itch' => 'itch.io',
        ],
        'community' => [
            'discord' => 'Discord',
            'youtube' => 'YouTube',
            'telegram' => 'Telegram',
            'x' => 'X (Twitter)',
            'vk' => 'VK',
            'tiktok' => 'TikTok',
            'reddit' => 'Reddit',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Screenshot uploads
    |--------------------------------------------------------------------------
    */

    'screenshots' => [
        'disk' => 'public',
        'directory' => 'screenshots',
        'max_kilobytes' => 5120,
        'max_files_per_upload' => 10,
        'min_width' => 640,
        'min_height' => 360,
    ],

    /*
    |--------------------------------------------------------------------------
    | News
    |--------------------------------------------------------------------------
    */

    'news' => [
        'per_page' => 9,
        'on_landing' => 3,
        'covers_directory' => 'news',
    ],

];
