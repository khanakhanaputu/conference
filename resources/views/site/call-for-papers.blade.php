@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                @if (filled($page->content))
                    <div class="prose-site">{!! $page->content !!}</div>
                @endif

                @if ($topics->isNotEmpty())
                    <div class="mt-16">
                        @include('site.partials.section-head', ['title' => 'Conference Themes'])
                        <ol>
                            @foreach ($topics as $topic)
                                <li class="grid grid-cols-[3rem_1fr] gap-4 border-b border-line py-4">
                                    <span class="text-2xl font-extrabold tabular-nums leading-none text-accent">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <p class="text-lg leading-snug text-ink">{{ $topic->title }}</p>
                                        @if ($topic->description)
                                            <p class="mt-1 text-sm font-light text-muted">{{ $topic->description }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4 lg:self-start">
                <div class="rounded-lg bg-ink p-6 text-white">
                    <h2 class="text-2xl font-extrabold uppercase leading-none tracking-tight">Ready to submit?</h2>
                    <p class="mt-3 text-sm font-light text-white/70">Send your abstract before the deadline below.</p>
                    <div class="mt-6 flex flex-col gap-3">
                        @if (setting('cfp_submit_label'))
                            <a href="{{ menu_href(setting('cfp_submit_url')) }}" class="btn btn-accent">{{ setting('cfp_submit_label') }}</a>
                        @endif
                        @if (filled(setting('cfp_guidelines_url')))
                            <a href="{{ menu_href(setting('cfp_guidelines_url')) }}" target="_blank" rel="noopener" class="btn btn-outline-light">{{ setting('cfp_guidelines_label') }}</a>
                        @endif
                    </div>
                </div>

                @if ($dates->isNotEmpty())
                    <div class="rounded-lg border border-line p-6">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.14em] text-accent">Important Dates</h2>
                        <dl class="mt-4 divide-y divide-line text-sm">
                            @foreach ($dates as $date)
                                <div class="py-3 first:pt-0">
                                    <dt class="{{ $date->is_highlight ? 'font-bold text-ink' : 'text-ink' }}">{{ $date->label }}</dt>
                                    <dd class="font-light {{ $date->is_highlight ? 'text-accent' : 'text-muted' }}">{{ $date->date_label }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
