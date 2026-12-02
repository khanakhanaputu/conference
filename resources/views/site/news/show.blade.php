@extends('layouts.site')

@section('title', $post->title)
@section('meta_description', $post->excerpt)

@section('content')
    @include('site.partials.banner', ['title' => $post->title, 'subtitle' => $post->published_at?->format('j F Y'), 'image' => null])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x">
            <article class="max-w-3xl">
                @if ($post->image_url)
                    <img src="{{ $post->image_url }}" alt="" class="mb-10 w-full rounded-lg object-cover">
                @endif
                <div class="prose-site">{!! $post->content !!}</div>
                <a href="{{ route('news.index') }}" class="btn btn-outline mt-12">Back to all news</a>
            </article>

            @if ($related->isNotEmpty())
                <div class="mt-20">
                    @include('site.partials.section-head', ['title' => 'More News'])
                    <div class="grid gap-6 md:grid-cols-3">
                        @foreach ($related as $item)
                            @include('site.partials.post-card', ['post' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
