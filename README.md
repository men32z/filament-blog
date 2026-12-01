# Filament Blog

A simple but complete blog package for **Laravel 12+** with:

- 🗄️  Database migrations for Posts, Categories, Tags
- 🧩  Eloquent models with scopes & slugs (`spatie/laravel-sluggable`)
- 🖥️  Filament 4/5 admin resources (PostResource, TagResource, CategoryResource)
- ⚙️  Filament settings page backed by `spatie/laravel-settings`
- 🔌  Read-only REST API (`/api/blog/*`) served via service classes
- 🌐  Blade frontend pages (plain CSS, any layout) served via the same service classes
- 🔒  API can be disabled from the Filament settings panel at runtime

---

## Requirements

| Dependency | Version |
|---|---|
| PHP | ^8.2 |
| Laravel | ^12.0 |
| Filament | ^4.0 \|\| ^5.0 |
| spatie/laravel-settings | ^3.3 |
| spatie/laravel-sluggable | ^3.6 |

---

## Installation

### 1 — Install via Composer

```bash
composer config repositories.filament-blog vcs git@github.com:men32z/filament-blog.git
composer require men32z/filament-blog:dev-master
```

The repository is not on Packagist, so the server that deploys the app needs read
access to it (an SSH deploy key, or a GitHub token in `auth.json`).

### 2 — Run the one-shot installer

```bash
php artisan filament-blog:install
```

This single command:
1. Publishes `config/filament-blog.php`
2. Publishes migrations to `database/migrations/`
4. Runs `php artisan migrate`
5. Scaffolds models into `app/Models/Blog/`
6. Scaffolds Filament resources and settings page

> **Tip:** pass `--force` to overwrite already-published files, or `--skip-migrations`
> if you want to review the migrations before running them.

---

## Step-by-Step Commands

If you prefer to run each step manually instead of using `filament-blog:install`:

### Publish & run migrations

```bash
# Publish migrations to database/migrations/
php artisan filament-blog:make-migrations

# Run immediately
php artisan filament-blog:make-migrations --run

# Or the standard Laravel way
php artisan vendor:publish --tag=filament-blog-migrations
php artisan migrate
```

**Tables created:**

| Table | Description |
|---|---|
| `blog_categories` | Post categories |
| `blog_tags` | Post tags |
| `blog_posts` | Posts (title, slug, excerpt, content, status, featured_image, published_at) |
| `blog_post_tag` | Pivot table (many-to-many posts ↔ tags) |

A second migration registers the **blog settings** entries via `spatie/laravel-settings`:

```
blog.api_enabled         → true
blog.posts_enabled       → true
blog.posts_per_page      → 10
blog.show_author         → true
blog.show_published_date → true
blog.categories_enabled  → true
blog.tags_enabled        → true
blog.blog_title          → "Blog"
blog.blog_description    → ""
```

### Scaffold models

```bash
php artisan filament-blog:make-models
# use --force to overwrite existing files
```

Creates:
```
app/Models/Blog/Post.php
app/Models/Blog/Tag.php
app/Models/Blog/Category.php
```

**Post model highlights:**

```php
// Scopes
Post::published()              // status=published AND published_at <= now()
Post::draft()
Post::byCategory('laravel')    // by slug or ID
Post::byTag('beginner')        // by slug or ID
```

### Scaffold Filament resources

```bash
php artisan filament-blog:make-resources
# use --force to overwrite existing files
```

Creates:
```
app/Filament/Resources/PostResource.php
app/Filament/Resources/PostResource/Pages/PostPages.php
app/Filament/Resources/TagResource.php
app/Filament/Resources/TagResource/Pages/TagPages.php
app/Filament/Resources/CategoryResource.php
app/Filament/Resources/CategoryResource/Pages/CategoryPages.php
app/Filament/Pages/BlogSettingsPage.php
```

### Register in your Filament Panel Provider

Open `app/Providers/Filament/AdminPanelProvider.php` (or whichever panel you use)
and add:

```php
use App\Filament\Resources\PostResource;
use App\Filament\Resources\TagResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Pages\BlogSettingsPage;

->resources([
    PostResource::class,
    TagResource::class,
    CategoryResource::class,
])
->pages([
    BlogSettingsPage::class,
])
```

### Register BlogSettings

In `config/settings.php` (published by `spatie/laravel-settings`), add the class to
the `discovered_settings` array:

```php
'discovered_settings' => [
    \Men32z\FilamentBlog\Settings\BlogSettings::class,
],
```

---

## REST API

All endpoints are **read-only** and served under `/api/blog` by default.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/blog/posts` | Paginated list of published posts |
| GET | `/api/blog/posts/{slug}` | Single post |
| GET | `/api/blog/tags` | All tags with post count |
| GET | `/api/blog/tags/{slug}` | Single tag |
| GET | `/api/blog/categories` | All categories with post count |
| GET | `/api/blog/categories/{slug}` | Single category |

### Query parameters for `/api/blog/posts`

| Param | Type | Description |
|---|---|---|
| `category` | string | Filter by category slug |
| `tag` | string | Filter by tag slug |
| `search` | string | Full-text search (title, excerpt, content) |
| `per_page` | int | Override pagination size |

### Disabling the API

Toggle **Blog Settings → Enable API** in the Filament admin panel, or set in `.env`:

```env
BLOG_API_ENABLED=false
```

When disabled, all `/api/blog/*` routes return:
```json
{ "message": "The Blog API is currently disabled." }
```
with HTTP status `503`.

---

## Blade Frontend

Pages live in the package (`filament-blog::blog.*`) and extend the layout set in
`config('filament-blog.web.layout')` (default `layouts.main`). The layout must
`@yield('title')`, `@yield('styles')` and `@yield('content')`.

| View | Route | Description |
|---|---|---|
| `blog.index` | `/blog` | Post listing with search, categories and tags |
| `blog.show` | `/blog/{slug}` | Single post |
| `blog.category` | `/blog/category/{slug}` | Posts by category |
| `blog.tag` | `/blog/tag/{slug}` | Posts by tag |

The styles are plain CSS in `blog._styles` (no Tailwind needed). Brand colors come
from two CSS variables your layout can define:

```css
:root { --blog-primary: #1d3557; --blog-accent: #b8922e; }
```

To change the markup, publish the views with `--tag=filament-blog-views`.

All data is **read-only** on the frontend. Writes only happen through Filament.
The API only exposes the author's `id` and `name`.

### Routes

Named routes registered by the package:

```
filament-blog.web.index            GET /blog
filament-blog.web.show             GET /blog/{slug}
filament-blog.web.category         GET /blog/category/{slug}
filament-blog.web.tag              GET /blog/tag/{slug}

filament-blog.api.posts.index      GET /api/blog/posts
filament-blog.api.posts.show       GET /api/blog/posts/{slug}
filament-blog.api.tags.index       GET /api/blog/tags
filament-blog.api.tags.show        GET /api/blog/tags/{slug}
filament-blog.api.categories.index GET /api/blog/categories
filament-blog.api.categories.show  GET /api/blog/categories/{slug}
```

---

## Service Classes

The package exposes three read-only services that you can inject anywhere:

```php
use Men32z\FilamentBlog\Services\PostService;
use Men32z\FilamentBlog\Services\TagService;
use Men32z\FilamentBlog\Services\CategoryService;
```

### PostService

```php
// Paginated published posts (with optional filters)
$service->paginate(['category' => 'laravel', 'search' => 'tips']);

// Single published post by slug
$service->findBySlug('my-first-post');

// Latest N posts (e.g. for a sidebar widget)
$service->latest(5);
```

### TagService

```php
$service->all(withPostsCount: true);   // all tags
$service->findBySlug('beginner');
$service->popular(10);                 // top 10 by post count
```

### CategoryService

```php
$service->all(withPostsCount: true);
$service->findBySlug('tutorials');
```

---

## Blog Settings

Managed via `Men32z\FilamentBlog\Settings\BlogSettings` and the Filament
**Blog Settings** admin page.

| Setting | Type | Default | Description |
|---|---|---|---|
| `api_enabled` | bool | `true` | Enable/disable the REST API |
| `posts_enabled` | bool | `true` | Show posts on the frontend |
| `posts_per_page` | int | `10` | Pagination size |
| `show_author` | bool | `true` | Show author name on posts |
| `show_published_date` | bool | `true` | Show publish date on posts |
| `categories_enabled` | bool | `true` | Enable category browsing |
| `tags_enabled` | bool | `true` | Enable tag browsing |
| `blog_title` | string | `"Blog"` | Blog title in `<head>` |
| `blog_description` | string | `""` | Meta description |

Inject the settings class anywhere:

```php
public function __construct(
    protected \Men32z\FilamentBlog\Settings\BlogSettings $settings
) {}

// Usage
if ($this->settings->api_enabled) { ... }
$this->settings->blog_title; // "My Awesome Blog"
```

---

## Customising Models

Override any model in `config/filament-blog.php`:

```php
'models' => [
    'post'     => \App\Models\Blog\Post::class,     // default
    'tag'      => \App\Models\Blog\Tag::class,
    'category' => \App\Models\Blog\Category::class,
],
```

Extend the provided model and the package will use yours:

```php
namespace App\Models\Blog;

use Men32z\FilamentBlog\Models\Post as BasePost;

class Post extends BasePost
{
    // add relationships, scopes, etc.
}
```

---

## Configuration Reference

```php
// config/filament-blog.php

return [
    'api' => [
        'enabled'    => env('BLOG_API_ENABLED', true),
        'prefix'     => 'api/blog',
        'middleware' => ['api'],
        'per_page'   => 15,
    ],

    'web' => [
        'enabled'    => true,
        'prefix'     => 'blog',
        'middleware' => ['web'],
        'layout'     => 'layouts.main',
    ],

    'models' => [
        'post'     => \App\Models\Blog\Post::class,
        'tag'      => \App\Models\Blog\Tag::class,
        'category' => \App\Models\Blog\Category::class,
    ],

    'filament' => [
        'panel' => 'admin',
    ],

    'media' => [
        'disk'      => 'public',
        'directory' => 'blog/featured-images',
    ],
];
```

---

## Publishing Assets Individually

```bash
# Config only
php artisan vendor:publish --tag=filament-blog-config

# Migrations only
php artisan vendor:publish --tag=filament-blog-migrations

# Blade views (if used)
php artisan vendor:publish --tag=filament-blog-views

# Model / resource stubs
php artisan vendor:publish --tag=filament-blog-stubs
```

---

## License

MIT — see [LICENSE](LICENSE.md).
