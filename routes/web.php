<?php

use Illuminate\Support\Facades\Route;
use Men32z\FilamentBlog\Http\Controllers\BlogController;

/*
|--------------------------------------------------------------------------
| Blog Web Routes (Blade)
|--------------------------------------------------------------------------
| Prefix:  /blog  (configurable in config/filament-blog.php)
| All routes render the Blade views in resources/views/blog, inside config('filament-blog.web.layout').
*/

Route::get('/',                    [BlogController::class, 'index'])->name('index');
Route::get('/category/{slug}',     [BlogController::class, 'category'])->name('category');
Route::get('/tag/{slug}',          [BlogController::class, 'tag'])->name('tag');

// Keep {slug} last so it doesn't swallow /category/* and /tag/*
Route::get('/{slug}',              [BlogController::class, 'show'])->name('show');
