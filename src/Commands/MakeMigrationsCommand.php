<?php

namespace YourVendor\FilamentBlog\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * php artisan filament-blog:make-migrations
 *
 * Publishes the blog migrations to database/migrations/ (same as
 * `vendor:publish --tag=filament-blog-migrations`) but with friendlier output
 * and an optional --run flag.
 */
class MakeMigrationsCommand extends Command
{
    protected $signature   = 'filament-blog:make-migrations
                                {--run  : Run the migrations immediately after publishing}
                                {--force : Overwrite existing migration files}';

    protected $description = 'Publish the blog database migrations (tables + settings)';

    public function handle(): int
    {
        $this->info('Publishing blog migrations…');

        $this->callSilently('vendor:publish', [
            '--tag'   => 'filament-blog-migrations',
            '--force' => $this->option('force'),
        ]);

        // List what was published
        $migrationPath = database_path('migrations');
        $published = collect(File::files($migrationPath))
            ->filter(fn ($f) => str_contains($f->getFilename(), 'blog'))
            ->map(fn ($f) => $f->getFilename());

        if ($published->isEmpty()) {
            $this->warn('No blog migrations found — they may already exist (use --force to overwrite).');
        } else {
            foreach ($published as $file) {
                $this->line("  <fg=green>PUBLISHED</> database/migrations/{$file}");
            }
        }

        $this->newLine();
        $this->comment('Migrations published:');
        $this->line('  • create_blog_tables          — blog_posts, blog_categories, blog_tags, blog_post_tag');
        $this->line('  • create_blog_settings        — spatie/laravel-settings entries');

        if ($this->option('run')) {
            $this->newLine();
            $this->info('Running migrations…');
            $this->call('migrate');
        } else {
            $this->newLine();
            $this->line('Run <fg=cyan>php artisan migrate</> to apply the migrations.');
            $this->line('Or re-run this command with <fg=cyan>--run</> to publish + migrate in one step.');
        }

        return self::SUCCESS;
    }
}
