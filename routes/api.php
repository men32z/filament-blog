<?php

use Illuminate\Support\Facades\Route;
use YourVendor\FilamentBlog\Http\Controllers\Api\CategoryController;
use YourVendor\FilamentBlog\Http\Controllers\Api\PostController;
use YourVendor\FilamentBlog\Http\Controllers\Api\TagController;
use YourVendor\FilamentBlog\Http\Middleware\BlogApiEnabled;

/*
|--------------------------------------------------------------------------
| Blog API Routes
|--------------------------------------------------------------------------
| Prefix:     /api/blog  (configurable in config/filament-blog.php)
| Middleware: api + BlogApiEnabled
|
| All routes are READ-ONLY. Content is managed through Filament.
*/

Route::middleware(BlogApiEnabled::class)->group(function () {

    // Posts
    Route::get('posts',        [PostController::class, 'index'])->name('posts.index');
    Route::get('posts/{slug}', [PostController::class, 'show'])->name('posts.show');

    // Tags
    Route::get('tags',        [TagController::class, 'index'])->name('tags.index');
    Route::get('tags/{slug}', [TagController::class, 'show'])->name('tags.show');

    // Categories
    Route::get('categories',        [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

});
