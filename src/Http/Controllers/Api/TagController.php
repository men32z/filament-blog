<?php

namespace YourVendor\FilamentBlog\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use YourVendor\FilamentBlog\Services\TagService;
use YourVendor\FilamentBlog\Settings\BlogSettings;

/**
 * REST API controller for blog tags (read-only).
 */
class TagController extends Controller
{
    public function __construct(
        protected TagService $tags,
        protected BlogSettings $settings,
    ) {}

    /**
     * GET /api/blog/tags
     *
     * Returns all tags with their published-post count.
     */
    public function index(): JsonResponse
    {
        if (!$this->settings->api_enabled || !$this->settings->tags_enabled) {
            return response()->json(['message' => 'Tags API is disabled.'], 503);
        }

        return response()->json($this->tags->all(withPostsCount: true));
    }

    /**
     * GET /api/blog/tags/{slug}
     *
     * Returns a single tag.
     */
    public function show(string $slug): JsonResponse
    {
        if (!$this->settings->api_enabled || !$this->settings->tags_enabled) {
            return response()->json(['message' => 'Tags API is disabled.'], 503);
        }

        $tag = $this->tags->findBySlug($slug);

        if (!$tag) {
            return response()->json(['message' => 'Tag not found.'], 404);
        }

        return response()->json($tag);
    }
}
