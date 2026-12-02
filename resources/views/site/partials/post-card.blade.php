<article class="group flex h-full flex-col overflow-hidden rounded-lg border border-line bg-white transition hover:border-ink">
    @if ($post->image_url)
        <a href="{{ route('news.show', $post->slug) }}" class="block aspect-16/9 overflow-hidden bg-surface" tabindex="-1" aria-hidden="true">
            <img src="{{ $post->image_url }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        </a>
    @endif
    <div class="flex flex-1 flex-col p-6">
        <time class="text-xs font-medium uppercase tracking-[0.14em] text-accent" datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j F Y') }}</time>
        <h3 class="mt-3 text-xl font-bold leading-snug text-ink">
            <a href="{{ route('news.show', $post->slug) }}" class="hover:text-accent">{{ $post->title }}</a>
        </h3>
        @if ($post->excerpt)
            <p class="mt-2 flex-1 text-sm font-light leading-relaxed text-muted">{{ $post->excerpt }}</p>
        @endif
        <a href="{{ route('news.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-2 border-t border-line pt-4 text-sm font-medium text-ink hover:text-accent">
            Read more
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</article>
