@extends(config('filament-blog.web.layout', 'layouts.main'))

@section('title', $post->title)

@section('styles')
    @include('filament-blog::blog._styles')
@endsection

@section('content')
<div class="fb">
    @if ($post->featured_image)
        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="fb-cover" />
    @endif

    <article class="fb-article">
        <header>
            <nav class="fb-breadcrumb">
                <a href="{{ route('filament-blog.web.index') }}">{{ $blogTitle }}</a>
                @if ($post->category)
                    <span>&rsaquo;</span>
                    <a href="{{ route('filament-blog.web.category', $post->category->slug) }}">{{ $post->category->name }}</a>
                @endif
            </nav>

            <h1>{{ $post->title }}</h1>

            <div class="fb-meta">
                @if ($showPublishedDate && $post->published_at)
                    <span class="fb-muted">{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}</span>
                @endif
                @if ($showAuthor && $post->author)
                    <span class="fb-muted">por {{ $post->author->name }}</span>
                @endif
            </div>

            @if ($post->excerpt)
                <p class="fb-excerpt">{{ $post->excerpt }}</p>
            @endif
        </header>

        {{-- HTML del editor de Filament: solo lo escriben usuarios del panel --}}
        <div class="fb-content">
            {!! $post->content !!}
        </div>

        @if ($tagsEnabled && $post->tags->count())
            <footer class="fb-tags">
                <span class="fb-muted">Tags:</span>
                @foreach ($post->tags as $tag)
                    <a href="{{ route('filament-blog.web.tag', $tag->slug) }}" class="fb-pill">#{{ $tag->name }}</a>
                @endforeach
            </footer>
        @endif
    </article>

    @if (count($related))
        <section class="fb-related">
            <h2>Más artículos</h2>
            <div class="fb-grid">
                @foreach ($related as $relatedPost)
                    @include('filament-blog::blog._post-card', ['post' => $relatedPost])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
