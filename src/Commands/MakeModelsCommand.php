<?php

namespace YourVendor\FilamentBlog\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * php artisan filament-blog:make-models
 *
 * Copies the package's model stubs into app/Models/Blog/.
 * Safe to run standalone — will not overwrite without --force.
 */
class MakeModelsCommand extends Command
{
    protected $signature   = 'filament-blog:make-models
                                {--force : Overwrite existing model files}';

    protected $description = 'Scaffold the Blog Post, Tag, and Category models into app/Models/Blog/';

    /** @var array<string, string> stub => destination */
    private array $models = [
        'Post'     => 'Post.php',
        'Tag'      => 'Tag.php',
        'Category' => 'Category.php',
    ];

    public function handle(): int
    {
        $targetDir = app_path('Models/Blog');

        File::ensureDirectoryExists($targetDir);

        $stubDir = base_path('stubs/filament-blog/Models');

        // Fall back to the package's own stubs when the user hasn't published them
        if (!File::isDirectory($stubDir)) {
            $stubDir = __DIR__ . '/../../stubs/Models';
        }

        foreach ($this->models as $model => $filename) {
            $target = "{$targetDir}/{$filename}";
            $stub   = "{$stubDir}/{$filename}";

            if (!File::exists($stub)) {
                $this->warn("  Stub not found for {$model}: {$stub}");
                continue;
            }

            if (File::exists($target) && !$this->option('force')) {
                $this->line("  <fg=yellow>SKIP</>  {$model} already exists — use --force to overwrite");
                continue;
            }

            File::copy($stub, $target);
            $this->line("  <fg=green>CREATE</> app/Models/Blog/{$filename}");
        }

        $this->newLine();
        $this->info('Models scaffolded into app/Models/Blog/');
        $this->line('Run <fg=cyan>php artisan filament-blog:make-migrations</> to create the database tables.');

        return self::SUCCESS;
    }
}
