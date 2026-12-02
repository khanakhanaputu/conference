@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->name }} 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan situs {{ setting('site_title') }}.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="flex items-center justify-between rounded-xl bg-white p-5 shadow-xs ring-1 ring-slate-200 transition hover:shadow-md">
                <div>
                    <p class="text-sm font-semibold text-slate-500">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900">{{ $stat['count'] }}</p>
                </div>
                <span class="grid h-12 w-12 place-items-center rounded-xl text-lg font-extrabold {{ $stat['color'] }}">{{ mb_substr($stat['label'], 0, 1) }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pesan Terbaru
                    @if ($unread)<span class="ml-2 rounded-full bg-amber-400 px-2 py-0.5 text-xs font-bold text-slate-900">{{ $unread }} baru</span>@endif
                </h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recentMessages as $message)
                    <li>
                        <a href="{{ route('admin.messages.show', $message->id) }}" class="flex items-start justify-between gap-4 py-3 hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="truncate text-sm {{ $message->read_at ? 'text-slate-600' : 'font-bold text-slate-900' }}">{{ $message->subject ?: '(Tanpa subjek)' }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $message->name }} · {{ $message->email }}</p>
                            </div>
                            <time class="shrink-0 text-xs text-slate-400">{{ $message->created_at->diffForHumans() }}</time>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-400">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Tanggal Penting Berikutnya</h2>
                <a href="{{ route('admin.important-dates.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">Kelola</a>
            </div>
            <ul class="space-y-3">
                @forelse ($nextDates as $date)
                    <li class="text-sm">
                        <p class="font-semibold text-slate-800">{{ $date->label }}</p>
                        <p class="text-xs text-slate-500">{{ $date->date_label }}</p>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-slate-400">Tidak ada tanggal mendatang.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="mt-8 rounded-xl bg-teal-50 p-6 ring-1 ring-teal-100">
        <h2 class="font-bold text-teal-900">Mulai dari mana?</h2>
        <ul class="mt-3 grid gap-2 text-sm text-teal-900 sm:grid-cols-2">
            <li>1. <a class="font-semibold underline" href="{{ route('admin.settings.edit') }}">Pengaturan Situs</a>: nama, tanggal, logo, hero, warna.</li>
            <li>2. <a class="font-semibold underline" href="{{ route('admin.speakers.index') }}">Pembicara</a>, <a class="font-semibold underline" href="{{ route('admin.agenda-items.index') }}">Agenda</a> dan <a class="font-semibold underline" href="{{ route('admin.registration-fees.index') }}">Biaya Registrasi</a>.</li>
            <li>3. <a class="font-semibold underline" href="{{ route('admin.pages.index') }}">Halaman</a>: ubah teks About, Why Attend, dll.</li>
            <li>4. <a class="font-semibold underline" href="{{ route('admin.menu-items.index') }}">Menu Navigasi</a>: atur susunan menu.</li>
        </ul>
    </section>
@endsection
