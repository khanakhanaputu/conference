@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                @if (filled($page->content))
                    <div class="prose-site mb-8">{!! $page->content !!}</div>
                @endif

                @if (session('success'))
                    <div role="status" class="mb-6 border-l-2 border-accent bg-surface px-5 py-4 text-sm font-medium text-ink">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                    @csrf

                    {{-- Honeypot: disembunyikan dari manusia, diisi oleh bot. --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @php
                        $input = 'mt-2 block w-full rounded-md border border-line bg-white px-4 py-3 text-base text-ink focus:border-ink focus:outline-none';
                        $label = 'text-sm font-medium text-ink';
                    @endphp

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $label }}">Full name <span class="text-accent">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" class="{{ $input }}">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="{{ $label }}">Email <span class="text-accent">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" class="{{ $input }}">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="{{ $label }}">Subject</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="190" class="{{ $input }}">
                        @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="body" class="{{ $label }}">Message <span class="text-accent">*</span></label>
                        <textarea id="body" name="body" rows="6" required maxlength="5000" class="{{ $input }}">{{ old('body') }}</textarea>
                        @error('body')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-accent">Send Message</button>
                </form>
            </div>

            <aside class="lg:col-span-5">
                <div class="hairline-grid rounded-lg bg-ink p-8 text-white">
                    <h2 class="text-2xl font-extrabold uppercase leading-none tracking-tight">Conference Secretariat</h2>
                    <dl class="mt-6 divide-y divide-white/15 text-sm">
                        @foreach ([
                            'When' => setting('event_date_text'),
                            'Where' => setting('event_location'),
                            'Phone' => setting('contact_phone'),
                            'Address' => setting('contact_address'),
                        ] as $term => $value)
                            @if (filled($value))
                                <div class="py-4">
                                    <dt class="text-xs font-medium uppercase tracking-[0.14em] text-accent">{{ $term }}</dt>
                                    <dd class="mt-1 whitespace-pre-line font-light">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                        @if (setting('contact_email'))
                            <div class="py-4">
                                <dt class="text-xs font-medium uppercase tracking-[0.14em] text-accent">Email</dt>
                                <dd class="mt-1"><a href="mailto:{{ setting('contact_email') }}" class="underline decoration-accent underline-offset-4">{{ setting('contact_email') }}</a></dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </section>
@endsection
