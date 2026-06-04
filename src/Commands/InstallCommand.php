<?php

namespace YourVendor\FilamentBlog\Commands;

use Illuminate\Console\Command;

/**
 * php artisan filament-blog:install
 *
 * One-shot install command. Publishes config + migrations, runs them,
 * and prints next-steps for models, resources, and settings.
 */
class InstallCommand extends Command
{
    protected $signature   = 'filament-blog:install
                                {--force : Overwrite already-published files}
                                {--skip-migrations : Do not run migrations automatically}';

    protected $description = 'Install the Filament Blog package';

    public function handle(): int
    {
        $this->info('');
        $this->info('  ██████╗ ██╗      ██████╗  ██████╗ ');
        $this->info('  ██╔══██╗██║     ██╔═══██╗██╔════╝ ');
        $this->info('  ██████╔╝██║     ██║   ██║██║  ███╗');
        $this->info('  ██╔══██╗██║     ██║   ██║██║   ██║');
        $this->info('  ██████╔╝███████╗╚██████╔╝╚██████╔╝');
        $this->info('  ╚═════╝ ╚══════╝ ╚═════╝  ╚═════╝ ');
        $this->info('  Filament Blog — installer');
        $this->info('');

        // 1. Publish config
        $this->step('Publishing config…');
        $this->callSilently('vendor:publish', [
            '--tag'   => 'filament-blog-config',
            '--force' => $this->option('force'),
        ]);

        // 2. Publish migrations
        $this->step('Publishing migrations…');
        $this->callSilently('vendor:publish', [
            '--tag'   => 'filament-blog-migrations',
            '--force' => $this->option('force'),
        ]);

        // 3. Publish Inertia pages
        $this->step('Publishing Inertia pages & components…');
        $this->callSilently('vendor:publish', [
            '--tag'   => 'filament-blog-pages',
            '--force' => $this->option('force'),
        ]);

        // 4. Run migrations
        if (!$this->option('skip-migrations')) {
            $this->step('Running migrations…');
            $this->call('migrate');
        }

        // 5. Scaffold models + resources
        $this->step('Generating models…');
        $this->call('filament-blog:make-models');

        $this->step('Generating Filament resources…');
        $this->call('filament-blog:make-resources');

        // 6. Next steps
        $this->newLine();
        $this->info('✅  Installation complete!');
        $this->newLine();
        $this->comment('Next steps:');
        $this->line('  1. Register resources and the settings page in your Filament panel provider:');
        $this->line('');
        $this->line('       ->resources([');
        $this->line('           \App\Filament\Resources\PostResource::class,');
        $this->line('           \App\Filament\Resources\TagResource::class,');
        $this->line('           \App\Filament\Resources\CategoryResource::class,');
        $this->line('       ])');
        $this->line('       ->pages([');
        $this->line('           \App\Filament\Pages\BlogSettingsPage::class,');
        $this->line('       ])');
        $this->newLine();
        $this->line('  2. Add BlogSettings to your settings.php discovered classes:');
        $this->line('');
        $this->line("       'settings' => [\\YourVendor\\FilamentBlog\\Settings\\BlogSettings::class],");
        $this->newLine();
        $this->line('  3. Configure the blog in config/filament-blog.php');
        $this->newLine();

        return self::SUCCESS;
    }

    protected function step(string $message): void
    {
        $this->line("  <fg=cyan>→</> {$message}");
    }
}
