<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    /*
    |--------------------------------------------------------------------------
    | API Path
    |--------------------------------------------------------------------------
    |
    | This is the path where your API routes are registered.
    | Scramble will only document routes starting with this path.
    |
    */
    'api_path' => 'api',

    /*
    |--------------------------------------------------------------------------
    | API Domain
    |--------------------------------------------------------------------------
    |
    | Specify the domain for your API, or set to null to use any domain.
    |
    */
    'api_domain' => null,

    /*
    |--------------------------------------------------------------------------
    | Info
    |--------------------------------------------------------------------------
    |
    | Information about the API included in the OpenAPI document.
    |
    */
    'info' => [
        'version' => env('API_VERSION', '1.0.0'),
        'description' => 'RESTful API untuk manajemen produk. Mendukung operasi CRUD lengkap dengan pagination dan filtering.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Servers
    |--------------------------------------------------------------------------
    |
    | Specify the server URLs for your API.
    |
    */
    'servers' => null,

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware applied to the Scramble documentation routes.
    |
    */
    'middleware' => [
        'web',
        // RestrictedDocsAccess::class, // Uncomment to restrict access in production
    ],

    /*
    |--------------------------------------------------------------------------
    | Route Names
    |--------------------------------------------------------------------------
    */
    'ui_route_path'    => 'docs/api',
    'document_route_path' => 'docs/api.json',

    /*
    |--------------------------------------------------------------------------
    | Extensions
    |--------------------------------------------------------------------------
    */
    'extensions' => [],
];
