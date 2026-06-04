<?php

namespace YourVendor\FilamentBlog\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * CategoryService
 *
 * Read-only service for querying blog categories.
 */
class CategoryService
{
    protected function model(): string
    {
        return config('filament-blog.models.category');
    }

    /**
     * Return all categories, optionally with a count of their published posts.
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
     * Find a single category by slug.
     */
    public function findBySlug(string $slug): ?Model
    {
        return $this->model()::query()->where('slug', $slug)->first();
    }
}
