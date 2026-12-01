<?php

namespace Men32z\FilamentBlog\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Men32z\FilamentBlog\Services\CategoryService;
use Men32z\FilamentBlog\Services\PostService;
use Men32z\FilamentBlog\Services\TagService;
use Men32z\FilamentBlog\Settings\BlogSettings;

class BlogController extends Controller
{
    public function __construct(
        protected PostService     $posts,
        protected TagService      $tags,
        protected CategoryService $categories,
        protected BlogSettings    $settings,
    ) {}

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

    public function index(Request $request): View
    {
        $filters = $request->only(['category', 'tag', 'search', 'per_page']);
        $posts   = $this->posts->paginate($filters);

        return view('filament-blog::blog.index', array_merge($this->sharedProps(), [
            'posts'      => $posts,
            'categories' => $this->settings->categories_enabled
                ? $this->categories->all(withPostsCount: true)
                : collect(),
            'tags'       => $this->settings->tags_enabled
                ? $this->tags->popular(20)
                : collect(),
            'filters'    => $request->only(['category', 'tag', 'search']),
        ]));
    }

    public function show(string $slug): View
    {
        $post = $this->posts->findBySlug($slug);

        if (!$post) {
            throw new NotFoundHttpException('Post not found.');
        }

        return view('filament-blog::blog.show', array_merge($this->sharedProps(), [
            'post'    => $post,
            'related' => $this->posts->latest(4)->except($post->id)->take(3),
        ]));
    }

    public function category(Request $request, string $slug): View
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

        return view('filament-blog::blog.category', array_merge($this->sharedProps(), [
            'category'   => $category,
            'posts'      => $posts,
            'categories' => $this->categories->all(withPostsCount: true),
            'tags'       => $this->tags->popular(20),
        ]));
    }

    public function tag(Request $request, string $slug): View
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

        return view('filament-blog::blog.tag', array_merge($this->sharedProps(), [
            'tag'        => $tag,
            'posts'      => $posts,
            'categories' => $this->categories->all(withPostsCount: true),
            'tags'       => $this->tags->popular(20),
        ]));
    }
}
