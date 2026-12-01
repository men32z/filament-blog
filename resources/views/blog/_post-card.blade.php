<article class="fb-card">
    <a href="{{ route('filament-blog.web.show', $post->slug) }}">
        @if ($post->featured_image)
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" loading="lazy" />
        @endif
        <div class="fb-card-body">
            <div class="fb-meta">
                @if ($post->category)
                    <span class="fb-badge">{{ $post->category->name }}</span>
                @endif
                @if ($showPublishedDate && $post->published_at)
                    <span class="fb-muted">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                @endif
            </div>
            <h2>{{ $post->title }}</h2>
            @if ($post->excerpt)
                <p>{{ $post->excerpt }}</p>
            @endif
            @if ($showAuthor && $post->author)
                <span class="fb-muted">{{ $post->author->name }}</span>
            @endif
        </div>
    </a>
</article>
