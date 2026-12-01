@extends(config('filament-blog.web.layout', 'layouts.main'))

@section('title', $blogTitle)

@section('styles')
    @include('filament-blog::blog._styles')
@endsection

@section('content')
<div class="fb fb-page">
    <header class="fb-header">
        <h1>{{ $blogTitle }}</h1>
        @if ($blogDescription)
            <p>{{ $blogDescription }}</p>
        @endif
    </header>

    <form method="GET" action="{{ route('filament-blog.web.index') }}" class="fb-search">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Buscar artículos…" />
        <button type="submit">Buscar</button>
    </form>

    @if ($categoriesEnabled && count($categories))
        <div class="fb-tags">
            @foreach ($categories as $category)
                <a href="{{ route('filament-blog.web.category', $category->slug) }}" class="fb-badge">{{ $category->name }}</a>
            @endforeach
        </div>
    @endif

    @if ($tagsEnabled && count($tags))
        <div class="fb-tags">
            @foreach ($tags as $tag)
                <a href="{{ route('filament-blog.web.tag', $tag->slug) }}" class="fb-pill">#{{ $tag->name }}</a>
            @endforeach
        </div>
    @endif

    @include('filament-blog::blog._posts', ['posts' => $posts->appends($filters), 'empty' => 'No se encontraron artículos.'])
</div>
@endsection
