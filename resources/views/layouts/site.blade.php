@php
    $siteName = setting('site_name');
    $primary = safe_color(setting('color_primary'), '#111111');
    $accent = safe_color(setting('color_accent'), '#ff4f00');
    $logo = upload_url(setting('logo'));
    $logoFooter = upload_url(setting('logo_footer')) ?: $logo;
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: setting('meta_description');
    $socials = [
        'Instagram' => setting('social_instagram'),
        'Facebook' => setting('social_facebook'),
        'X' => setting('social_x'),
        'YouTube' => setting('social_youtube'),
        'LinkedIn' => setting('social_linkedin'),
    ];
    $chevron = '<svg class="h-3.5 w-3.5 transition" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | {{ $siteName }}@else{{ $siteName }} – {{ setting('site_title') }}@endif</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@hasSection('title')@yield('title') | {{ $siteName }}@else{{ $siteName }}@endif">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if (setting('hero_image'))
        <meta property="og:image" content="{{ upload_url(setting('hero_image')) }}">
    @endif
    @if (setting('favicon'))
        <link rel="icon" href="{{ upload_url(setting('favicon')) }}">
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=outfit:200,300,400,500,600,700,800">

    <style>:root{--c-primary:{{ $primary }};--c-accent:{{ $accent }};}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-ink bg-white">
        <div class="container-x flex h-16 items-center justify-between gap-6 lg:h-[4.5rem]">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="{{ $siteName }} – Home">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-9 w-auto lg:h-10">
                @else
                    @include('site.partials.spark', ['class' => 'h-6 w-6'])
                    <span class="text-2xl font-extrabold tracking-tight text-ink">{{ $siteName }}</span>
                @endif
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main navigation">
                @foreach ($menu as $item)
                    @php
                        $active = menu_is_active($item->url) || $item->children->contains(fn ($c) => menu_is_active($c->url));
                        $linkClass = 'inline-flex items-center gap-1 px-3 py-2 text-[0.9rem] transition hover:text-accent '.($active ? 'font-semibold text-ink' : 'font-normal text-ink/80');
                    @endphp

                    @if ($item->children->isNotEmpty())
                        <div class="group relative" data-dropdown>
                            <a href="{{ menu_href($item->url) }}" data-dropdown-trigger aria-haspopup="true" aria-expanded="false" class="{{ $linkClass }}">
                                {{ $item->label }} {!! $chevron !!}
                            </a>
                            <div class="invisible absolute left-0 top-full z-50 min-w-56 pt-3 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100 group-[.is-open]:visible group-[.is-open]:opacity-100">
                                <ul class="rounded-md border border-ink bg-white py-1">
                                    @foreach ($item->children as $child)
                                        <li>
                                            <a href="{{ menu_href($child->url) }}" @if ($child->new_tab) target="_blank" rel="noopener" @endif
                                               class="block px-4 py-2.5 text-sm hover:bg-surface hover:text-accent {{ menu_is_active($child->url) ? 'font-semibold text-ink' : 'text-ink/80' }}">{{ $child->label }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @else
                        <a href="{{ menu_href($item->url) }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif class="{{ $linkClass }}"
                           @if ($active) aria-current="page" @endif>{{ $item->label }}</a>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @if (setting('header_cta_label'))
                    <a href="{{ menu_href(setting('header_cta_url')) }}" class="btn btn-accent hidden !py-2.5 text-sm sm:inline-flex">
                        {{ setting('header_cta_label') }}
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0l1.15 9.2 6.33-5.68-5.68 6.33L24 12l-10.2 1.15 5.68 6.33-6.33-5.68L12 24l-1.15-10.2-6.33 5.68 5.68-6.33L0 12l10.2-1.15-5.68-6.33 6.33 5.68z"/></svg>
                    </a>
                @endif
                <button id="menu-toggle" type="button" class="grid h-10 w-10 place-items-center rounded-md border border-line text-ink hover:border-ink lg:hidden" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden border-t border-line bg-white lg:hidden">
            <ul class="container-x divide-y divide-line py-2">
                @foreach ($menu as $item)
                    <li>
                        @if ($item->children->isNotEmpty())
                            <button type="button" data-submenu-toggle="sub-{{ $item->id }}" aria-expanded="false" class="flex w-full items-center justify-between py-3 text-left font-medium text-ink">
                                {{ $item->label }} {!! $chevron !!}
                            </button>
                            <ul id="sub-{{ $item->id }}" class="mb-2 hidden space-y-1 border-l-2 border-accent pl-4">
                                @foreach ($item->children as $child)
                                    <li><a href="{{ menu_href($child->url) }}" class="block py-2 text-ink/80 hover:text-accent">{{ $child->label }}</a></li>
                                @endforeach
                            </ul>
                        @else
                            <a href="{{ menu_href($item->url) }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif
                               class="block py-3 font-medium hover:text-accent {{ menu_is_active($item->url) ? 'text-accent' : 'text-ink' }}">{{ $item->label }}</a>
                        @endif
                    </li>
                @endforeach
                @if (setting('header_cta_label'))
                    <li class="py-3 sm:hidden"><a href="{{ menu_href(setting('header_cta_url')) }}" class="btn btn-accent w-full">{{ setting('header_cta_label') }}</a></li>
                @endif
            </ul>
        </div>
    </header>

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-ink text-white/70">
        <div class="container-x border-b border-white/15 py-14">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                @if ($logoFooter)
                    <img src="{{ $logoFooter }}" alt="{{ $siteName }}" class="h-12 w-auto">
                @else
                    @include('site.partials.spark', ['class' => 'h-9 w-9'])
                    <span class="text-4xl font-extrabold uppercase tracking-tight text-white sm:text-5xl">{{ $siteName }}</span>
                @endif
            </a>
            <p class="mt-4 max-w-xl text-base font-light">{{ setting('footer_description') }}</p>
        </div>

        <div class="container-x grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-accent">{{ setting('footer_menu_title') }}</h2>
                <ul class="space-y-2 text-sm">
                    @foreach ($footerMenu as $item)
                        <li><a href="{{ menu_href($item->url) }}" class="hover:text-white">{{ $item->label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-accent">Contact Us</h2>
                <ul class="space-y-2 text-sm">
                    @if (setting('contact_email'))
                        <li><a href="mailto:{{ setting('contact_email') }}" class="text-white hover:text-accent">{{ setting('contact_email') }}</a></li>
                    @endif
                    @if (setting('contact_phone'))
                        <li>{{ setting('contact_phone') }}</li>
                    @endif
                    @if (setting('contact_address'))
                        <li class="whitespace-pre-line">{{ setting('contact_address') }}</li>
                    @endif
                    <li class="pt-2"><a href="{{ route('contact') }}" class="btn btn-outline-light !px-4 !py-2 text-sm">Send a Message</a></li>
                </ul>
            </div>

            <div>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-accent">When &amp; Where</h2>
                <ul class="space-y-2 text-sm">
                    <li class="text-white">{{ setting('event_date_text') }}</li>
                    <li>{{ setting('event_location') }}</li>
                </ul>
                @if (array_filter($socials))
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($socials as $label => $url)
                            @if ($url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener" class="inline-block rounded-md border border-white/25 px-3 py-1 text-xs text-white hover:border-accent hover:text-accent">{{ $label }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                @endif
            </div>

            <div>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-accent">{{ setting('footer_partners_title') }}</h2>
                <ul class="flex flex-wrap items-center gap-2">
                    @foreach ($footerPartners as $partner)
                        <li>
                            @php $tag = $partner->url ? 'a' : 'span'; @endphp
                            <{{ $tag }} @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif title="{{ $partner->name }}"
                                class="flex items-center rounded-md bg-white px-3 py-2 text-xs font-medium text-ink">
                                @if ($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="h-9 w-auto max-w-32 object-contain">
                                @else
                                    {{ $partner->name }}
                                @endif
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t border-white/15">
            <p class="container-x py-5 text-xs text-white/50">{{ setting('copyright') }}</p>
        </div>
    </footer>
</body>
</html>
