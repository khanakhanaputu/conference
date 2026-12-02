{{-- Judul bagian: bintang + judul besar, tautan opsional di kanan. Variabel: $title, $link, $linkLabel --}}
<div class="mb-10 flex flex-wrap items-end justify-between gap-4 border-b border-ink pb-5">
    <h2 class="section-title flex items-center gap-3">
        @include('site.partials.spark', ['class' => 'h-7 w-7 sm:h-9 sm:w-9'])
        <span>{{ $title }}</span>
    </h2>
    @if (!empty($link))
        <a href="{{ $link }}" class="group inline-flex items-center gap-2 text-sm font-medium text-ink hover:text-accent">
            {{ $linkLabel }}
            <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    @endif
</div>
