<?php

namespace YourVendor\FilamentBlog\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * php artisan filament-blog:make-resources
 *
 * Copies Filament Resource stubs into app/Filament/Resources/ and
 * the BlogSettingsPage stub into app/Filament/Pages/.
 */
class MakeFilamentResourcesCommand extends Command
{
    protected $signature   = 'filament-blog:make-resources
                                {--force : Overwrite existing files}';

    protected $description = 'Scaffold PostResource, TagResource, CategoryResource, and BlogSettingsPage into your app';

    public function handle(): int
    {
        $this->scaffoldResources();
        $this->scaffoldResourcePages();
        $this->scaffoldSettingsPage();

        $this->newLine();
        $this->info('Filament resources scaffolded successfully.');
        $this->newLine();
        $this->comment('Register them in your Filament panel provider (app/Providers/Filament/*PanelProvider.php):');
        $this->newLine();
        $this->line('  ->resources([');
        $this->line('      \App\Filament\Resources\PostResource::class,');
        $this->line('      \App\Filament\Resources\TagResource::class,');
        $this->line('      \App\Filament\Resources\CategoryResource::class,');
        $this->line('  ])');
        $this->line('  ->pages([');
        $this->line('      \App\Filament\Pages\BlogSettingsPage::class,');
        $this->line('  ])');
        $this->newLine();
        $this->comment('Also add BlogSettings to your config/settings.php discovered_settings array:');
        $this->line("  \\YourVendor\\FilamentBlog\\Settings\\BlogSettings::class,");

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function stubDir(): string
    {
        $published = base_path('stubs/filament-blog/Filament');
        return File::isDirectory($published) ? $published : __DIR__ . '/../../stubs/Filament';
    }

    protected function scaffoldResources(): void
    {
        $resources = ['PostResource', 'TagResource', 'CategoryResource'];
        $targetDir = app_path('Filament/Resources');
        File::ensureDirectoryExists($targetDir);

        foreach ($resources as $resource) {
            $stub   = $this->stubDir() . "/Resources/{$resource}.php";
            $target = "{$targetDir}/{$resource}.php";
            $this->copyStub($stub, $target, "app/Filament/Resources/{$resource}.php");
        }
    }

    protected function scaffoldResourcePages(): void
    {
        $pages = [
            'PostResource/Pages/ListPosts.php',
            'PostResource/Pages/CreatePost.php',
            'PostResource/Pages/EditPost.php',
            'TagResource/Pages/ListTags.php',
            'TagResource/Pages/CreateTag.php',
            'TagResource/Pages/EditTag.php',
            'CategoryResource/Pages/ListCategories.php',
            'CategoryResource/Pages/CreateCategory.php',
            'CategoryResource/Pages/EditCategory.php',
        ];

        foreach ($pages as $stubRelative) {
            $stub      = $this->stubDir() . "/Resources/{$stubRelative}";
            $targetDir = app_path('Filament/Resources/' . dirname($stubRelative));
            File::ensureDirectoryExists($targetDir);

            $filename = basename($stubRelative);
            $target   = "{$targetDir}/{$filename}";
            $this->copyStub($stub, $target, "app/Filament/Resources/{$stubRelative}");
        }
    }

    protected function scaffoldSettingsPage(): void
    {
        $stub      = $this->stubDir() . '/Pages/BlogSettingsPage.php';
        $targetDir = app_path('Filament/Pages');
        File::ensureDirectoryExists($targetDir);
        $target = "{$targetDir}/BlogSettingsPage.php";
        $this->copyStub($stub, $target, 'app/Filament/Pages/BlogSettingsPage.php');
    }

    protected function copyStub(string $stub, string $target, string $label): void
    {
        if (!File::exists($stub)) {
            $this->warn("  Stub not found: {$stub}");
            return;
        }

        if (File::exists($target) && !$this->option('force')) {
            $this->line("  <fg=yellow>SKIP</>  {$label} (use --force to overwrite)");
            return;
        }

        File::copy($stub, $target);
        $this->line("  <fg=green>CREATE</> {$label}");
    }
}
