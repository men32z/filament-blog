@extends('layouts.main')

@section('title', $blogTitle . ' — Blog')

@section('styles')
<style>
    .blog-page { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }
    .blog-header { margin-bottom: 2rem; }
    .blog-header h1 { color: var(--obl-blue); font-size: 2rem; font-weight: 700; margin: 0 0 .5rem; }
    .blog-header p { color: #666; margin: 0; }

    .blog-search { display: flex; gap: .75rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
    .blog-search input {
        flex: 1; min-width: 200px;
        border: 1px solid #ddd; border-radius: 6px;
        padding: .55rem 1rem; font-size: .9rem; font-family: inherit;
        outline: none; transition: border-color .2s;
    }
    .blog-search input:focus { border-color: var(--obl-gold); }
    .blog-search button {
        background: var(--obl-gold); color: #fff; border: none;
        border-radius: 6px; padding: .55rem 1.4rem;
        font-size: .9rem; font-family: inherit; font-weight: 600; cursor: pointer;
    }
    .blog-search button:hover { background: #a48228; }

    .blog-tags { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 2rem; }
    .tag-pill {
        background: #f4f1e8;
        color: var(--obl-blue);
        border-radius: 999px;
        padding: .3rem .9rem;
        font-size: .8rem;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s, color .2s;
    }
    .tag-pill:hover, .tag-pill.active { background: var(--obl-gold); color: #fff; }

    .posts-grid { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.75rem; }
    .post-card { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.07); transition: transform .2s, box-shadow .2s; }
    .post-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
    .post-card a { text-decoration: none; color: inherit; display: block; }
    .post-card-image { width: 100%; height: 190px; object-fit: cover; display: block; }
    .post-card-body { padding: 1.1rem 1.2rem 1.3rem; }
    .post-card-meta { display: flex; gap: .75rem; align-items: center; margin-bottom: .5rem; }
    .post-card-category { background: #e8f0f8; color: var(--obl-blue); border-radius: 4px; padding: .2rem .6rem; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .post-card-date { color: #999; font-size: .78rem; }
    .post-card-title { color: var(--obl-blue); font-size: 1.05rem; font-weight: 700; margin: 0 0 .5rem; line-height: 1.4; }
    .post-card-excerpt { color: #666; font-size: .875rem; margin: 0 0 .75rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .post-card-author { color: #999; font-size: .78rem; }

    .empty-state { text-align: center; padding: 4rem 0; color: #aaa; font-size: 1rem; }

    /* Pagination */
    .pagination-wrapper { margin-top: 2.5rem; display: flex; justify-content: center; }
    .pagination-wrapper nav { display: flex; gap: .35rem; }
    .pagination-wrapper span, .pagination-wrapper a {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 36px; height: 36px; padding: 0 .6rem;
        border-radius: 6px; font-size: .875rem; font-weight: 600;
        text-decoration: none; transition: background .2s, color .2s;
    }
    .pagination-wrapper a { color: var(--obl-blue); background: #f4f4f4; }
    .pagination-wrapper a:hover { background: var(--obl-gold); color: #fff; }
    .pagination-wrapper span[aria-current="page"] { background: var(--obl-gold); color: #fff; }
    .pagination-wrapper span.disabled, .pagination-wrapper span:not([aria-current]) { color: #bbb; background: transparent; }
</style>
@endsection

@section('content')
<div class="blog-page">
    <header class="blog-header">
        <h1>{{ $blogTitle }}</h1>
        @if ($blogDescription)
            <p>{{ $blogDescription }}</p>
        @endif
    </header>

    <form method="GET" action="{{ route('filament-blog.web.index') }}" class="blog-search">
        <input
            type="search"
            name="search"
            value="{{ $filters['search'] ?? '' }}"
            placeholder="Buscar artículos…"
        />
        <button type="submit">Buscar</button>
    </form>

    @if ($tagsEnabled && count($tags))
        <div class="blog-tags">
            @foreach ($tags as $tag)
                <a
                    href="{{ route('filament-blog.web.tag', $tag->slug) }}"
                    class="tag-pill {{ ($filters['tag'] ?? '') === $tag->slug ? 'active' : '' }}"
                >
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if ($posts->count())
        <div class="posts-grid">
            @foreach ($posts as $post)
                @include('filament-blog::blog._post-card', [
                    'post' => $post,
                    'showAuthor' => $showAuthor,
                    'showPublishedDate' => $showPublishedDate,
                ])
            @endforeach
        </div>
    @else
        <p class="empty-state">No se encontraron artículos.</p>
    @endif

    <div class="pagination-wrapper">
        {{ $posts->appends($filters)->links() }}
    </div>
</div>
@endsection
