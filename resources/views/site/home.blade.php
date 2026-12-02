@extends('layouts.site')

@section('content')
    @php
        $heroImage = upload_url(setting('hero_image'));
        $eventStart = setting('event_start');
        $startsAt = $eventStart ? \Illuminate\Support\Carbon::parse($eventStart) : null;
        $showCountdown = setting('show_countdown') === '1' && $startsAt && $startsAt->isFuture();
        $stats = collect(range(1, 4))
            ->map(fn ($i) => ['value' => setting("stat{$i}_value"), 'label' => setting("stat{$i}_label")])
            ->filter(fn ($s) => filled($s['value']));

        // Judul besar; kata di "hero_highlight" diberi warna aksen.
        $headline = e(setting('hero_subtitle'));
        $highlight = trim((string) setting('hero_highlight'));
        if ($highlight !== '') {
            $headline = str_replace(e($highlight), '<span class="text-accent">'.e($highlight).'</span>', $headline);
        }
    @endphp

    {{-- Hero --}}
    <section class="bg-surface pb-16 pt-14 sm:pb-24 sm:pt-20">
        <div class="container-x text-center">
            @if (setting('hero_title'))
                <p class="flex items-center justify-center gap-3 text-4xl font-extralight uppercase leading-none tracking-tight text-ink sm:gap-4 sm:text-6xl lg:text-7xl">
                    @include('site.partials.spark', ['class' => 'h-10 w-10 sm:h-16 sm:w-16'])
                    <span>{{ setting('hero_title') }}</span>
                </p>
            @endif
            <h1 class="mx-auto mt-3 max-w-5xl text-4xl font-extrabold uppercase leading-[0.95] tracking-tight text-ink sm:mt-4 sm:text-6xl lg:text-7xl">{!! $headline !!}</h1>

            @if (setting('hero_tagline'))
                <p class="mx-auto mt-6 max-w-2xl text-lg font-light leading-relaxed text-muted sm:text-xl">{{ setting('hero_tagline') }}</p>
            @endif

            <div class="mt-8">
                @include('site.partials.cta')
            </div>
        </div>

        <div class="container-x mt-12 sm:mt-14">
            @if ($heroImage)
                <img src="{{ $heroImage }}" alt="{{ setting('site_title') }}" class="aspect-[2/1] w-full rounded-lg object-cover">
            @else
                {{-- Tanpa foto: tanggal & lokasi acara sebagai komposisi tipografi di atas grid. --}}
                <div class="hairline-grid relative flex min-h-80 flex-col justify-between gap-10 overflow-hidden rounded-lg bg-ink p-6 text-white sm:aspect-[2/1] sm:min-h-0 sm:p-10">
                    <p class="flex items-start gap-2 text-xs font-medium uppercase tracking-[0.14em] text-white/60 sm:text-sm">
                        @include('site.partials.spark', ['class' => 'h-4 w-4'])
                        {{ setting('site_title') }}
                    </p>
                    <div>
                        <p class="text-5xl font-extrabold uppercase leading-[0.9] tracking-tight sm:text-8xl lg:text-9xl">{{ setting('event_date_text') }}</p>
                        <p class="mt-4 text-lg font-light text-accent sm:text-2xl">{{ setting('event_location') }}</p>
                    </div>
                </div>
            @endif

            @if ($showCountdown)
                <div data-countdown="{{ $startsAt->format('Y-m-d\TH:i:s') }}" class="mt-4 grid grid-cols-4 divide-x divide-line rounded-lg border border-line bg-white" aria-label="Countdown to the conference">
                    @foreach (['days' => 'Days', 'hours' => 'Hours', 'minutes' => 'Minutes', 'seconds' => 'Seconds'] as $unit => $label)
                        <div class="px-2 py-5 text-center sm:py-7">
                            <div data-unit="{{ $unit }}" class="text-3xl font-extrabold tabular-nums tracking-tight text-ink sm:text-6xl">–</div>
                            <div class="mt-1 text-[0.7rem] font-medium uppercase tracking-[0.14em] text-muted sm:text-xs">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- About --}}
    @if (setting('show_about') === '1')
        <section class="border-t border-line bg-white py-16 sm:py-24" id="about">
            <div class="container-x">
                @include('site.partials.section-head', ['title' => setting('about_title')])
                <div class="grid gap-10 lg:grid-cols-12">
                    <p class="text-2xl font-light leading-snug text-ink lg:col-span-5 lg:text-3xl">{{ setting('about_subtitle') }}</p>
                    <div class="lg:col-span-7">
                        <div class="prose-site">{!! setting('about_content') !!}</div>
                        @if (setting('about_button_label'))
                            <a href="{{ menu_href(setting('about_button_url')) }}" class="btn btn-primary mt-8">{{ setting('about_button_label') }}</a>
                        @endif
                    </div>
                </div>

                @if ($stats->isNotEmpty())
                    <dl class="mt-16 grid grid-cols-2 border-t border-ink lg:grid-cols-4">
                        @foreach ($stats as $stat)
                            <div class="flex flex-col-reverse border-b border-line py-6 pr-4 even:pl-4 lg:border-b-0 lg:border-r lg:px-6 lg:even:pl-6 lg:first:pl-0 lg:last:border-r-0">
                                <dt class="mt-1 text-sm text-muted">{{ $stat['label'] }}</dt>
                                <dd class="text-5xl font-extrabold tracking-tight text-ink sm:text-6xl">{{ $stat['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </section>
    @endif

    {{-- Venue --}}
    @if (setting('show_venue') === '1')
        <section class="border-t border-line bg-surface py-16 sm:py-24" id="venue">
            <div class="container-x">
                @include('site.partials.section-head', ['title' => setting('venue_title')])
                <div class="grid items-start gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        @if (setting('venue_image'))
                            <img src="{{ upload_url(setting('venue_image')) }}" alt="{{ setting('venue_name') }}" loading="lazy" class="aspect-[4/3] w-full rounded-lg object-cover">
                        @else
                            <div class="hairline-grid flex aspect-[4/3] flex-col justify-end rounded-lg bg-ink p-8 text-white">
                                <p class="text-4xl font-extrabold uppercase leading-none tracking-tight sm:text-5xl">{{ setting('venue_name') }}</p>
                                <p class="mt-3 text-lg font-light text-accent">{{ setting('venue_subtitle') }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="lg:col-span-5">
                        <p class="text-3xl font-extrabold uppercase leading-none tracking-tight">{{ setting('venue_subtitle') }}</p>
                        @if (setting('venue_name'))
                            <p class="mt-2 text-lg font-light text-muted">{{ setting('venue_name') }}</p>
                        @endif
                        <div class="prose-site mt-6">{!! setting('venue_description') !!}</div>
                        @if (setting('venue_map_url'))
                            <a href="{{ setting('venue_map_url') }}" target="_blank" rel="noopener" class="btn btn-outline mt-8">Open in Google Maps</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Keynote speakers --}}
    @if (setting('show_speakers') === '1' && $speakers->isNotEmpty())
        <section class="border-t border-line bg-white py-16 sm:py-24" id="speakers">
            <div class="container-x">
                @include('site.partials.section-head', ['title' => 'Keynote Speakers', 'link' => route('speakers'), 'linkLabel' => 'All speakers'])
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($speakers as $speaker)
                        @include('site.partials.speaker-card', ['speaker' => $speaker])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Important dates --}}
    @if (setting('show_dates') === '1' && $dates->isNotEmpty())
        <section class="border-t border-line bg-surface py-16 sm:py-24" id="dates">
            <div class="container-x">
                @include('site.partials.section-head', ['title' => 'Important Dates', 'link' => route('registration'), 'linkLabel' => 'Registration fees'])
                @include('site.partials.dates-list', ['dates' => $dates])
            </div>
        </section>
    @endif

    {{-- Latest news --}}
    @if (setting('show_news') === '1' && $posts->isNotEmpty())
        <section class="border-t border-line bg-white py-16 sm:py-24" id="news">
            <div class="container-x">
                @include('site.partials.section-head', ['title' => 'Latest News', 'link' => route('news.index'), 'linkLabel' => 'All news'])
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($posts as $post)
                        @include('site.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Sponsors & partners --}}
    @if (setting('show_partners') === '1' && $partners->isNotEmpty())
        <section class="border-t border-line bg-surface py-16" id="partners">
            <div class="container-x space-y-10">
                @foreach (['sponsor', 'partner'] as $type)
                    @if (isset($partners[$type]))
                        <div class="grid gap-4 lg:grid-cols-12 lg:items-center">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-muted lg:col-span-2">{{ \App\Models\Partner::TYPES[$type] }}</h2>
                            <ul class="flex flex-wrap items-center gap-3 lg:col-span-10">
                                @foreach ($partners[$type] as $partner)
                                    <li>
                                        @php $tag = $partner->url ? 'a' : 'span'; @endphp
                                        <{{ $tag }} @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif
                                            class="flex h-20 min-w-44 items-center justify-center rounded-md border border-line bg-white px-6 text-center text-sm font-semibold text-ink transition hover:border-ink">
                                            @if ($partner->logo_url)
                                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" loading="lazy" class="max-h-12 w-auto max-w-40 object-contain">
                                            @else
                                                {{ $partner->name }}
                                            @endif
                                        </{{ $tag }}>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- Closing --}}
    @if (setting('closing_text'))
        <section class="hairline-grid bg-ink py-20 text-white sm:py-28">
            <div class="container-x text-center">
                @include('site.partials.spark', ['class' => 'mx-auto h-10 w-10'])
                <blockquote class="mx-auto mt-8 max-w-4xl text-2xl font-light leading-snug sm:text-4xl">{{ setting('closing_text') }}</blockquote>
                <div class="mt-10">
                    @include('site.partials.cta', ['dark' => true])
                </div>
            </div>
        </section>
    @endif
@endsection
