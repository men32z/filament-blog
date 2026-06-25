@extends('layouts.main')

@section('title', $post->title)

@section('styles')
<style>
    /* Targets CMS-generated HTML inside post body — can't use utility classes */
    .post-content h2 { color: var(--obl-blue); font-size: 1.4rem; margin-top: 2rem; }
    .post-content h3 { color: var(--obl-blue); font-size: 1.15rem; margin-top: 1.5rem; }
    .post-content a { color: var(--obl-gold); }
    .post-content img { max-width: 100%; border-radius: 8px; }
    .post-content blockquote {
        border-left: 3px solid var(--obl-gold);
        margin: 1.5rem 0;
        padding: .75rem 1.25rem;
        background: #fafaf7;
        color: #555;
        font-style: italic;
    }
</style>
@endsection

@section('content')
@if ($post->featured_image)
    <img
        src="{{ asset('storage/' . $post->featured_image) }}"
        alt="{{ $post->title }}"
        class="w-full max-h-[480px] object-cover block"
    />
@endif

<div class="max-w-[860px] mx-auto py-10 px-6">
    <header>
        <div class="flex flex-wrap gap-3 items-center mb-4">
            @if ($post->category)
                <a href="{{ route('filament-blog.web.category', $post->category->slug) }}"
                   class="bg-[#e8f0f8] text-[var(--obl-blue)] rounded px-2.5 py-0.5 text-xs font-bold uppercase tracking-[.04em] no-underline hover:bg-[var(--obl-gold)] hover:text-white transition-colors duration-200">
                    {{ $post->category->name }}
                </a>
            @endif
            @if ($showPublishedDate && $post->published_at)
                <span class="text-[#999] text-sm">
                    {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d \d\e F \d\e Y') }}
                </span>
            @endif
            @if ($showAuthor && $post->author)
                <span class="text-[#999] text-sm">por {{ $post->author->name }}</span>
            @endif
        </div>

        <h1 class="text-[var(--obl-blue)] text-[2rem] font-bold mb-4 leading-[1.3]">{{ $post->title }}</h1>

        @if ($post->excerpt)
            <p class="text-[#666] text-[1.05rem] mb-8 leading-[1.7] border-l-[3px] border-[var(--obl-gold)] pl-4">{{ $post->excerpt }}</p>
        @endif
    </header>

    <div class="post-content max-w-[720px] mx-auto text-[.975rem] leading-[1.8]">
        {!! $post->content !!}
    </div>

    @if ($post->tags && $post->tags->count())
        <footer class="mt-10 pt-6 border-t border-[#eee] flex flex-wrap gap-2 items-center">
            <span class="text-[#999] text-sm font-semibold">Tags:</span>
            @foreach ($post->tags as $tag)
                <a href="{{ route('filament-blog.web.tag', $tag->slug) }}"
                   class="bg-[#f4f1e8] text-[var(--obl-blue)] rounded-full py-1 px-3.5 text-xs font-semibold no-underline hover:bg-[var(--obl-gold)] hover:text-white transition-colors duration-200">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </footer>
    @endif
</div>

@if (count($related))
    <section class="max-w-[1100px] mt-12 mx-auto px-6 pb-12">
        <h2 class="text-[var(--obl-blue)] text-2xl font-bold mb-6">Más artículos</h2>
        <div class="grid grid-cols-[repeat(auto-fill,minmax(280px,1fr))] gap-6">
            @foreach ($related as $relPost)
                @include('filament-blog::blog._post-card', [
                    'post' => $relPost,
                    'showAuthor' => $showAuthor,
                    'showPublishedDate' => $showPublishedDate,
                ])
            @endforeach
        </div>
    </section>
@endif
@endsection
