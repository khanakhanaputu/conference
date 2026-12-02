@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x">
            @if (filled($page->content))
                <div class="prose-site mb-10 max-w-3xl">{!! $page->content !!}</div>
            @endif

            @if ($posts->isEmpty())
                <p class="border-y border-line py-10 text-muted">No news yet. Please check back soon.</p>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @include('site.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
