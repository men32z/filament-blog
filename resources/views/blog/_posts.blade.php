@if ($posts->count())
    <div class="fb-grid">
        @foreach ($posts as $post)
            @include('filament-blog::blog._post-card')
        @endforeach
    </div>
@else
    <p class="fb-empty">{{ $empty }}</p>
@endif

<div class="fb-pagination">
    {{ $posts->links() }}
</div>
