<?php

namespace YourVendor\FilamentBlog\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * TagService
 *
 * Read-only service for querying blog tags.
 */
class TagService
{
    protected function model(): string
    {
        return config('filament-blog.models.tag');
    }

    /**
     * Return all tags, optionally with a count of their published posts.
     */
    public function all(bool $withPostsCount = false): Collection
    {
        $query = $this->model()::query()->orderBy('name');

        if ($withPostsCount) {
            $query->withCount([
                'posts' => fn ($q) => $q->published(),
            ]);
        }

        return $query->get();
    }

    /**
     * Find a single tag by slug.
     */
    public function findBySlug(string $slug): ?Model
    {
        return $this->model()::query()->where('slug', $slug)->first();
    }

    /**
     * Return the most-used tags (by published posts count).
     */
    public function popular(int $limit = 10): Collection
    {
        return $this->model()::query()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderByDesc('posts_count')
            ->limit($limit)
            ->get();
    }
}
