<article class="group flex h-full flex-col overflow-hidden rounded-lg border border-line bg-white transition hover:border-ink">
    <div class="relative aspect-4/5 overflow-hidden bg-surface">
        @if ($speaker->photo_url)
            <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}" loading="lazy" class="h-full w-full object-cover grayscale transition duration-500 group-hover:grayscale-0">
        @else
            <div class="flex h-full w-full items-end p-5">
                <span class="text-8xl font-extrabold leading-none tracking-tight text-ink/10 transition group-hover:text-accent">{{ initials($speaker->name) }}</span>
            </div>
        @endif
        <span class="absolute left-3 top-3 rounded-md bg-white px-2.5 py-1 text-[0.7rem] font-medium uppercase tracking-[0.1em] text-ink">{{ \App\Models\Speaker::TYPES[$speaker->type] ?? $speaker->type }}</span>
    </div>
    <div class="flex flex-1 flex-col border-t border-line p-5">
        <h3 class="text-xl font-bold leading-snug text-ink">{{ $speaker->name }}</h3>
        @if ($speaker->title)
            <p class="mt-1 text-sm text-ink/80">{{ $speaker->title }}</p>
        @endif
        @if ($speaker->affiliation)
            <p class="mt-0.5 text-sm font-light text-muted">{{ $speaker->affiliation }}</p>
        @endif
        @if ($speaker->bio)
            <p class="mt-3 line-clamp-4 text-sm font-light leading-relaxed text-muted">{{ $speaker->bio }}</p>
        @endif
    </div>
</article>
