<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'IblisLookup'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'UTC'),

    'locale' => env('APP_LOCALE', 'fr'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'fr_FR'),

    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Branding & links (personnalisation)
    |--------------------------------------------------------------------------
    */

    'theme_color' => env('APP_THEME_COLOR', '#5865F2'),
    'tagline' => env('APP_TAGLINE'),
    'discord_url' => env('DISCORD_URL'),
    'github_url' => env('GITHUB_URL'),
    'twitter_url' => env('TWITTER_URL'),

    'plausible_url' => env('PLAUSIBLE_URL'),
    'plausible_website_domain' => env('PLAUSIBLE_WEBSITE_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Legal Notice
    |--------------------------------------------------------------------------
    */

    'legal_firstname' => env('LEGAL_FIRSTNAME'),
    'legal_lastname' => env('LEGAL_LASTNAME'),
    'legal_address' => env('LEGAL_ADDRESS'),
    'legal_address_additional' => env('LEGAL_ADDRESS_ADDITIONAL'),
    'legal_zipcode' => env('LEGAL_ZIPCODE'),
    'legal_city' => env('LEGAL_CITY'),
    'legal_country' => env('LEGAL_COUNTRY'),
    'legal_phone' => env('LEGAL_PHONE'),
    'legal_email' => env('LEGAL_EMAIL'),

];
