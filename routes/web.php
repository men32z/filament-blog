<?php

use Illuminate\Support\Facades\Route;
use YourVendor\FilamentBlog\Http\Controllers\BlogController;

/*
|--------------------------------------------------------------------------
| Blog Web Routes (Inertia)
|--------------------------------------------------------------------------
| Prefix:  /blog  (configurable in config/filament-blog.php)
| All routes render Inertia pages under resources/js/Pages/Blog/.
*/

Route::get('/',                    [BlogController::class, 'index'])->name('index');
Route::get('/category/{slug}',     [BlogController::class, 'category'])->name('category');
Route::get('/tag/{slug}',          [BlogController::class, 'tag'])->name('tag');

// Keep {slug} last so it doesn't swallow /category/* and /tag/*
Route::get('/{slug}',              [BlogController::class, 'show'])->name('show');
