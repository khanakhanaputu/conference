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

            @foreach (\App\Models\Speaker::TYPES as $type => $label)
                @if (isset($groups[$type]))
                    <div class="mb-16">
                        @include('site.partials.section-head', ['title' => $label.'s'])
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($groups[$type] as $speaker)
                                @include('site.partials.speaker-card', ['speaker' => $speaker])
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if ($groups->isEmpty())
                <p class="border-y border-line py-10 text-muted">Speakers will be announced soon.</p>
            @endif
        </div>
    </section>

    @if (setting('closing_text'))
        <section class="hairline-grid bg-ink py-16 text-center text-white sm:py-20">
            <div class="container-x">
                <p class="mx-auto max-w-3xl text-2xl font-light leading-snug sm:text-3xl">{{ setting('closing_text') }}</p>
                <div class="mt-8">@include('site.partials.cta', ['dark' => true])</div>
            </div>
        </section>
    @endif
@endsection
