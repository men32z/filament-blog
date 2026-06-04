<?php

namespace YourVendor\FilamentBlog\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use YourVendor\FilamentBlog\Services\CategoryService;
use YourVendor\FilamentBlog\Services\PostService;
use YourVendor\FilamentBlog\Services\TagService;
use YourVendor\FilamentBlog\Settings\BlogSettings;

/**
 * Inertia (web) controller — read-only frontend for the blog.
 *
 * All actions pass data to Vue/React components located in
 * resources/js/Pages/Blog/.
 */
class BlogController extends Controller
{
    public function __construct(
        protected PostService     $posts,
        protected TagService      $tags,
        protected CategoryService $categories,
        protected BlogSettings    $settings,
    ) {}

    // -------------------------------------------------------------------------
    // Shared props injected into every blog page
    // -------------------------------------------------------------------------

    protected function sharedProps(): array
    {
        return [
            'blogTitle'         => $this->settings->blog_title,
            'blogDescription'   => $this->settings->blog_description,
            'categoriesEnabled' => $this->settings->categories_enabled,
            'tagsEnabled'       => $this->settings->tags_enabled,
            'showAuthor'        => $this->settings->show_author,
            'showPublishedDate' => $this->settings->show_published_date,
        ];
    }

    // -------------------------------------------------------------------------
    // Routes
    // -------------------------------------------------------------------------

    /**
     * GET /blog
     * List all published posts with optional filters.
     */
    public function index(Request $request): Response
    {
        $posts = $this->posts->paginate($request->only([
            'category', 'tag', 'search', 'per_page',
        ]));

        return Inertia::render('Blog/Index', array_merge($this->sharedProps(), [
            'posts'      => $posts,
            'categories' => $this->settings->categories_enabled
                ? $this->categories->all(withPostsCount: true)
                : [],
            'tags'       => $this->settings->tags_enabled
                ? $this->tags->popular(20)
                : [],
            'filters'    => $request->only(['category', 'tag', 'search']),
        ]));
    }

    /**
     * GET /blog/{slug}
     * Show a single post.
     */
    public function show(string $slug): Response
    {
        $post = $this->posts->findBySlug($slug);

        if (!$post) {
            throw new NotFoundHttpException('Post not found.');
        }

        return Inertia::render('Blog/Show', array_merge($this->sharedProps(), [
            'post'    => $post,
            'related' => $this->posts->latest(3),
        ]));
    }

    /**
     * GET /blog/category/{slug}
     * List posts filtered by category.
     */
    public function category(Request $request, string $slug): Response
    {
        if (!$this->settings->categories_enabled) {
            throw new NotFoundHttpException();
        }

        $category = $this->categories->findBySlug($slug);

        if (!$category) {
            throw new NotFoundHttpException('Category not found.');
        }

        $posts = $this->posts->paginate(array_merge(
            $request->only(['search', 'per_page']),
            ['category' => $slug],
        ));

        return Inertia::render('Blog/Category', array_merge($this->sharedProps(), [
            'category'   => $category,
            'posts'      => $posts,
            'categories' => $this->categories->all(withPostsCount: true),
            'tags'       => $this->tags->popular(20),
        ]));
    }

    /**
     * GET /blog/tag/{slug}
     * List posts filtered by tag.
     */
    public function tag(Request $request, string $slug): Response
    {
        if (!$this->settings->tags_enabled) {
            throw new NotFoundHttpException();
        }

        $tag = $this->tags->findBySlug($slug);

        if (!$tag) {
            throw new NotFoundHttpException('Tag not found.');
        }

        $posts = $this->posts->paginate(array_merge(
            $request->only(['search', 'per_page']),
            ['tag' => $slug],
        ));

        return Inertia::render('Blog/Tag', array_merge($this->sharedProps(), [
            'tag'        => $tag,
            'posts'      => $posts,
            'categories' => $this->categories->all(withPostsCount: true),
            'tags'       => $this->tags->popular(20),
        ]));
    }
}
