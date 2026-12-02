@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x">
            <article class="prose-site max-w-3xl">
                {!! $page->content !!}
            </article>
        </div>
    </section>
@endsection
