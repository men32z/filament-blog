@extends('layouts.main')

@section('title', $category->name . ' — ' . $blogTitle)

@section('styles')
<style>
    .blog-page { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }
    .blog-header { margin-bottom: 2rem; }
    .breadcrumb { display: flex; align-items: center; gap: .5rem; font-size: .82rem; color: #999; margin-bottom: .75rem; }
    .breadcrumb a { color: var(--obl-gold); text-decoration: none; }
    .breadcrumb a:hover { text-decoration: underline; }
    .blog-header h1 { color: var(--obl-blue); font-size: 2rem; font-weight: 700; margin: 0 0 .5rem; }
    .blog-header p { color: #666; margin: 0; }
    .posts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.75rem; }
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
    .empty-state { text-align: center; padding: 4rem 0; color: #aaa; }
    .pagination-wrapper { margin-top: 2.5rem; display: flex; justify-content: center; }
    .pagination-wrapper nav { display: flex; gap: .35rem; }
    .pagination-wrapper span, .pagination-wrapper a { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 .6rem; border-radius: 6px; font-size: .875rem; font-weight: 600; text-decoration: none; transition: background .2s, color .2s; }
    .pagination-wrapper a { color: var(--obl-blue); background: #f4f4f4; }
    .pagination-wrapper a:hover { background: var(--obl-gold); color: #fff; }
    .pagination-wrapper span[aria-current="page"] { background: var(--obl-gold); color: #fff; }
    .pagination-wrapper span:not([aria-current]) { color: #bbb; background: transparent; }
</style>
@endsection

@section('content')
<div class="blog-page">
    <header class="blog-header">
        <nav class="breadcrumb">
            <a href="{{ route('filament-blog.web.index') }}">{{ $blogTitle }}</a>
            <span>&rsaquo;</span>
            <span>{{ $category->name }}</span>
        </nav>
        <h1>{{ $category->name }}</h1>
        @if ($category->description)
            <p>{{ $category->description }}</p>
        @endif
    </header>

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
        <p class="empty-state">No hay artículos en esta categoría todavía.</p>
    @endif

    <div class="pagination-wrapper">
        {{ $posts->links() }}
    </div>
</div>
@endsection
