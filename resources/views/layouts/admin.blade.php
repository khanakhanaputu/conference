@php
    $nav = [
        ['label' => null, 'items' => [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ]],
        ['label' => 'Konten Situs', 'items' => [
            ['Halaman', 'admin.pages.index', 'admin.pages.*'],
            ['Berita & Pengumuman', 'admin.posts.index', 'admin.posts.*'],
            ['Menu Navigasi', 'admin.menu-items.index', 'admin.menu-items.*'],
        ]],
        ['label' => 'Data Konferensi', 'items' => [
            ['Pembicara', 'admin.speakers.index', 'admin.speakers.*'],
            ['Tanggal Penting', 'admin.important-dates.index', 'admin.important-dates.*'],
            ['Biaya Registrasi', 'admin.registration-fees.index', 'admin.registration-fees.*'],
            ['Agenda Acara', 'admin.agenda-items.index', 'admin.agenda-items.*'],
            ['Topik / Tema', 'admin.topics.index', 'admin.topics.*'],
            ['Sponsor & Mitra', 'admin.partners.index', 'admin.partners.*'],
        ]],
        ['label' => 'Komunikasi', 'items' => [
            ['Pesan Masuk', 'admin.messages.index', 'admin.messages.*', $unreadMessages ?? 0],
        ]],
        ['label' => 'Sistem', 'items' => [
            ['Pengaturan Situs', 'admin.settings.edit', 'admin.settings.*'],
            ['Pengguna Admin', 'admin.users.index', 'admin.users.*'],
            ['Akun Saya', 'admin.account.edit', 'admin.account.*'],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · CMS {{ setting('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden"></div>

    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform lg:translate-x-0">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-teal-500 text-sm font-extrabold text-white">CMS</span>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-bold text-white">{{ setting('site_name') }}</p>
                <p class="text-xs text-slate-400">Panel Admin</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Menu admin">
            @foreach ($nav as $group)
                @if ($group['label'])
                    <p class="mb-1 mt-5 px-3 text-[0.68rem] font-bold uppercase tracking-widest text-slate-500">{{ $group['label'] }}</p>
                @endif
                <ul class="space-y-0.5">
                    @foreach ($group['items'] as $item)
                        @php $active = request()->routeIs($item[2]); @endphp
                        <li>
                            <a href="{{ route($item[1]) }}" @if ($active) aria-current="page" @endif
                               class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-teal-600 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                                <span>{{ $item[0] }}</span>
                                @if (! empty($item[3]))
                                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[0.65rem] font-bold text-slate-900">{{ $item[3] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="shrink-0 border-t border-white/10 p-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block rounded-lg bg-white/10 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-white/20">Lihat Situs ↗</a>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <button id="sidebar-open" type="button" class="grid h-10 w-10 place-items-center rounded-md hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <p class="hidden text-sm text-slate-500 lg:block">@yield('title', 'Admin')</p>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.account.edit') }}" class="hidden text-sm font-semibold text-slate-700 hover:text-teal-700 sm:block">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-admin btn-admin-ghost !py-1.5">Keluar</button>
                </form>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
            @if (session('success'))
                <div role="status" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Ada isian yang perlu diperbaiki:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
