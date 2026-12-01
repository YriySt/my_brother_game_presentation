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
    | External links
    |--------------------------------------------------------------------------
    |
    | Public URLs shown on the landing page. Links that are left empty are
    | hidden. These are not secrets, but they live in .env so every
    | deployment can point to its own store pages.
    |
    */

    'links' => [
        'store' => env('GAME_STORE_URL'),
        'discord' => env('GAME_DISCORD_URL'),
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

];
