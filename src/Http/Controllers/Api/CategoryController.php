<?php

namespace YourVendor\FilamentBlog\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use YourVendor\FilamentBlog\Services\CategoryService;
use YourVendor\FilamentBlog\Settings\BlogSettings;

/**
 * REST API controller for blog categories (read-only).
 */
class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categories,
        protected BlogSettings $settings,
    ) {}

    /**
     * GET /api/blog/categories
     *
     * Returns all categories with their published-post count.
     */
    public function index(): JsonResponse
    {
        if (!$this->settings->api_enabled || !$this->settings->categories_enabled) {
            return response()->json(['message' => 'Categories API is disabled.'], 503);
        }

        return response()->json($this->categories->all(withPostsCount: true));
    }

    /**
     * GET /api/blog/categories/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        if (!$this->settings->api_enabled || !$this->settings->categories_enabled) {
            return response()->json(['message' => 'Categories API is disabled.'], 503);
        }

        $category = $this->categories->findBySlug($slug);

        if (!$category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }

        return response()->json($category);
    }
}
