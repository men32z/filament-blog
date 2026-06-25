<article class="bg-white rounded-[10px] overflow-hidden shadow-[0_2px_10px_rgba(0,0,0,.07)] hover:-translate-y-[3px] hover:shadow-[0_6px_20px_rgba(0,0,0,.12)] transition-all duration-200">
    <a href="{{ route('filament-blog.web.show', $post->slug) }}" class="block text-inherit no-underline">
        @if ($post->featured_image)
            <img
                src="{{ asset('storage/' . $post->featured_image) }}"
                alt="{{ $post->title }}"
                class="w-full h-[185px] object-cover block"
                loading="lazy"
            />
        @endif
        <div class="p-4">
            <div class="flex gap-3 items-center mb-2">
                @if ($post->category)
                    <span class="bg-[#e8f0f8] text-[var(--obl-blue)] rounded px-2 py-0.5 text-xs font-bold uppercase tracking-[.04em]">
                        {{ $post->category->name }}
                    </span>
                @endif
                @if ($showPublishedDate && $post->published_at)
                    <span class="text-[#999] text-xs">
                        {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d M Y') }}
                    </span>
                @endif
            </div>
            <h2 class="text-[var(--obl-blue)] text-[1.05rem] font-bold mb-2 leading-[1.4]">{{ $post->title }}</h2>
            @if ($post->excerpt)
                <p class="text-[#666] text-sm mb-3 leading-relaxed line-clamp-3">{{ $post->excerpt }}</p>
            @endif
            @if ($showAuthor && $post->author)
                <span class="text-[#999] text-xs">{{ $post->author->name }}</span>
            @endif
        </div>
    </a>
</article>
