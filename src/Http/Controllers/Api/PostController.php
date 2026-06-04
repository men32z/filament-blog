<?php

namespace YourVendor\FilamentBlog\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use YourVendor\FilamentBlog\Services\PostService;
use YourVendor\FilamentBlog\Settings\BlogSettings;

/**
 * REST API controller for blog posts (read-only).
 *
 * All routes are registered under the prefix defined in config('filament-blog.api.prefix').
 * The API can be disabled from the Filament settings page or by setting
 * BLOG_API_ENABLED=false in your .env file.
 */
class PostController extends Controller
{
    public function __construct(
        protected PostService $posts,
        protected BlogSettings $settings,
    ) {}

    /**
     * GET /api/blog/posts
     *
     * Query params:
     *   category  (string) - filter by category slug
     *   tag       (string) - filter by tag slug
     *   search    (string) - full-text search
     *   per_page  (int)    - override pagination size
     */
    public function index(Request $request): JsonResponse
    {
        if (!$this->settings->api_enabled) {
            return response()->json(['message' => 'API is disabled.'], 503);
        }

        $paginator = $this->posts->paginate($request->only([
            'category', 'tag', 'search', 'per_page',
        ]));

        return response()->json($paginator);
    }

    /**
     * GET /api/blog/posts/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        if (!$this->settings->api_enabled) {
            return response()->json(['message' => 'API is disabled.'], 503);
        }

        $post = $this->posts->findBySlug($slug);

        if (!$post) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        return response()->json($post->load(['category', 'tags', 'author']));
    }
}
