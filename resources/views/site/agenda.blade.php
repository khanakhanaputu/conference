@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x">
            @if (filled($page->content))
                <div class="prose-site mb-14 max-w-3xl">{!! $page->content !!}</div>
            @endif

            @forelse ($days as $date => $items)
                @php $day = \Illuminate\Support\Carbon::parse($date); @endphp
                <section class="mb-16 grid gap-6 border-t border-ink pt-6 lg:grid-cols-12" aria-labelledby="day-{{ $loop->iteration }}">
                    <header class="lg:col-span-4">
                        <p class="text-sm font-medium uppercase tracking-[0.14em] text-accent">Day {{ $loop->iteration }}</p>
                        <h2 id="day-{{ $loop->iteration }}" class="mt-2 flex items-baseline gap-3">
                            <span class="text-7xl font-extrabold leading-none tracking-tight text-ink">{{ $day->format('d') }}</span>
                            <span class="text-xl font-light uppercase leading-tight text-ink">{{ $day->format('F') }}<br>{{ $day->format('l') }}</span>
                        </h2>
                    </header>

                    <ol class="lg:col-span-8">
                        @foreach ($items as $item)
                            <li class="grid gap-1 border-b border-line py-5 first:pt-0 sm:grid-cols-[11rem_1fr] sm:gap-6">
                                <p class="text-sm font-medium tabular-nums text-ink">{{ $item->time_label }}</p>
                                <div>
                                    <h3 class="text-lg font-bold text-ink">{{ $item->title }}</h3>
                                    @if ($item->description)
                                        <p class="mt-1 text-sm font-light leading-relaxed text-muted">{{ $item->description }}</p>
                                    @endif
                                    @if ($item->location)
                                        <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium uppercase tracking-[0.1em] text-accent">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                            {{ $item->location }}
                                        </p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @empty
                <p class="border-y border-line py-10 text-muted">The agenda will be announced soon.</p>
            @endforelse
        </div>
    </section>
@endsection
