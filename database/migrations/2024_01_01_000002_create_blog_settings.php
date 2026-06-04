<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Creates the default spatie/laravel-settings entries for the blog.
 *
 * Run AFTER publishing the settings migration from the package:
 *   php artisan vendor:publish --tag=filament-blog-migrations
 *   php artisan migrate
 */
return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('blog.api_enabled',         true);
        $this->migrator->add('blog.posts_enabled',       true);
        $this->migrator->add('blog.posts_per_page',      10);
        $this->migrator->add('blog.show_author',         true);
        $this->migrator->add('blog.show_published_date', true);
        $this->migrator->add('blog.categories_enabled',  true);
        $this->migrator->add('blog.tags_enabled',        true);
        $this->migrator->add('blog.blog_title',          'Blog');
        $this->migrator->add('blog.blog_description',    '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('blog.api_enabled');
        $this->migrator->deleteIfExists('blog.posts_enabled');
        $this->migrator->deleteIfExists('blog.posts_per_page');
        $this->migrator->deleteIfExists('blog.show_author');
        $this->migrator->deleteIfExists('blog.show_published_date');
        $this->migrator->deleteIfExists('blog.categories_enabled');
        $this->migrator->deleteIfExists('blog.tags_enabled');
        $this->migrator->deleteIfExists('blog.blog_title');
        $this->migrator->deleteIfExists('blog.blog_description');
    }
};
