{{-- Dua tombol ajakan dari Pengaturan > Hero. $dark = true bila diletakkan di latar gelap. --}}
@php
    $buttons = array_filter([
        ['label' => setting('cta1_label'), 'url' => setting('cta1_url'), 'class' => 'btn-accent', 'spark' => true],
        ['label' => setting('cta2_label'), 'url' => setting('cta2_url'), 'class' => ($dark ?? false) ? 'btn-outline-light' : 'btn-outline', 'spark' => false],
    ], fn ($b) => filled($b['label']));
@endphp
@if ($buttons)
    <div class="{{ $class ?? 'flex flex-wrap items-center justify-center gap-3' }}">
        @foreach ($buttons as $b)
            <a href="{{ menu_href($b['url']) }}" class="btn {{ $b['class'] }}"
               @if (preg_match('#^https?://#i', (string) $b['url'])) target="_blank" rel="noopener" @endif>
                {{ $b['label'] }}
                @if ($b['spark'])
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0l1.15 9.2 6.33-5.68-5.68 6.33L24 12l-10.2 1.15 5.68 6.33-6.33-5.68L12 24l-1.15-10.2-6.33 5.68 5.68-6.33L0 12l10.2-1.15-5.68-6.33 6.33 5.68z"/></svg>
                @endif
            </a>
        @endforeach
    </div>
@endif
