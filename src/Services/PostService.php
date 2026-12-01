<?php

namespace Men32z\FilamentBlog\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Men32z\FilamentBlog\Settings\BlogSettings;

/**
 * PostService
 *
 * Read-only service used by both the API and the Blade (web) controllers
 * to query published blog posts. All writes happen through Filament resources.
 */
class PostService
{
    public function __construct(protected BlogSettings $settings) {}

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    protected function model(): string
    {
        return config('filament-blog.models.post');
    }

    // -------------------------------------------------------------------------
    // Queries
    // -------------------------------------------------------------------------

    /**
     * Return a paginated list of published posts with optional filters.
     *
     * @param  array{category?: string, tag?: string, search?: string, per_page?: int}  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page']
            ?? $this->settings->posts_per_page
            ?? config('filament-blog.api.per_page', 15);

        $query = $this->model()::query()
            ->published()
            ->with(['category', 'tags', 'author:id,name'])
            ->orderByDesc('published_at');

        if (!empty($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (!empty($filters['tag'])) {
            $query->byTag($filters['tag']);
        }

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Find a single published post by slug.
     */
    public function findBySlug(string $slug): ?Model
    {
        return $this->model()::query()
            ->published()
            ->with(['category', 'tags', 'author:id,name'])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Return the N most recent published posts (useful for widgets/sidebars).
     */
    public function latest(int $limit = 5): Collection
    {
        return $this->model()::query()
            ->published()
            ->with(['category', 'tags'])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }
}
