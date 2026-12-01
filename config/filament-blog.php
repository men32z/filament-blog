<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Blog API Settings
    |--------------------------------------------------------------------------
    | Control the REST API that serves posts, tags, and categories to frontends.
    */

    'api' => [
        'enabled'    => env('BLOG_API_ENABLED', true),
        'prefix'     => 'api/blog',
        'middleware' => ['api'],
        'per_page'   => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Blog Web (Blade) Settings
    |--------------------------------------------------------------------------
    */

    'web' => [
        'enabled'    => true,
        'prefix'     => 'blog',
        'middleware' => ['web'],
        // Blade layout the pages extend. It must @yield('title'), @yield('styles') and @yield('content').
        'layout'     => 'layouts.main',
    ],

    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    | You can override the default models with your own by extending them.
    */

    'models' => [
        'post'     => \App\Models\Blog\Post::class,
        'tag'      => \App\Models\Blog\Tag::class,
        'category' => \App\Models\Blog\Category::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Filament Panel
    |--------------------------------------------------------------------------
    | The Filament panel ID where the blog resources will be registered.
    */

    'filament' => [
        'panel' => 'admin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Media / Featured Images
    |--------------------------------------------------------------------------
    | Disk and directory used for featured images (requires spatie/laravel-medialibrary
    | if you want full media management — optional).
    */

    'media' => [
        'disk'      => 'public',
        'directory' => 'blog/featured-images',
    ],

];
