<?php

namespace YourVendor\FilamentBlog;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use YourVendor\FilamentBlog\Commands\InstallCommand;
use YourVendor\FilamentBlog\Commands\MakeModelsCommand;
use YourVendor\FilamentBlog\Commands\MakeMigrationsCommand;
use YourVendor\FilamentBlog\Commands\MakeFilamentResourcesCommand;

class FilamentBlogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/filament-blog.php', 'filament-blog');
    }

    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerCommands();
        $this->registerRoutes();
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'filament-blog');
    }

    protected function registerPublishing(): void
    {
        if ($this->app->runningInConsole()) {
            // Config
            $this->publishes([
                __DIR__ . '/../config/filament-blog.php' => config_path('filament-blog.php'),
            ], 'filament-blog-config');

            // Migrations
            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'filament-blog-migrations');

            // Views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/filament-blog'),
            ], 'filament-blog-views');

            // Inertia Pages
            $this->publishes([
                __DIR__ . '/../resources/js' => resource_path('js'),
            ], 'filament-blog-pages');

            // Stubs
            $this->publishes([
                __DIR__ . '/../stubs' => base_path('stubs/filament-blog'),
            ], 'filament-blog-stubs');
        }
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                MakeModelsCommand::class,
                MakeMigrationsCommand::class,
                MakeFilamentResourcesCommand::class,
            ]);
        }
    }

    protected function registerRoutes(): void
    {
        $config = $this->app['config']->get('filament-blog');

        if ($config['api']['enabled'] ?? true) {
            Route::prefix($config['api']['prefix'] ?? 'api/blog')
                ->middleware($config['api']['middleware'] ?? ['api'])
                ->name('filament-blog.api.')
                ->group(__DIR__ . '/../routes/api.php');
        }

        if ($config['web']['enabled'] ?? true) {
            Route::prefix($config['web']['prefix'] ?? 'blog')
                ->middleware($config['web']['middleware'] ?? ['web'])
                ->name('filament-blog.web.')
                ->group(__DIR__ . '/../routes/web.php');
        }
    }
}
