@extends('layouts.admin')

@section('title', $meta['title'])

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $meta['title'] }}</h1>
            <p class="text-sm text-slate-500">{{ $items->total() }} data</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($searchable)
                <form method="GET" class="flex gap-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari…" class="form-input !w-48">
                    <button class="btn-admin btn-admin-ghost" type="submit">Cari</button>
                </form>
            @endif
            <a href="{{ route('admin.'.$meta['route'].'.create') }}" class="btn-admin btn-admin-primary">+ Tambah {{ $meta['singular'] }}</a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-xs ring-1 ring-slate-200">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    @foreach ($columns as $col)
                        <th scope="col" class="px-4 py-3">{{ $col['label'] }}</th>
                    @endforeach
                    <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    <tr class="hover:bg-slate-50/70">
                        @foreach ($columns as $col)
                            @php
                                $type = $col['type'] ?? 'text';
                                $val = isset($col['value']) ? ($col['value'])($item) : (isset($col['key']) ? $item->{$col['key']} : null);
                            @endphp
                            <td class="px-4 py-3 align-middle">
                                @switch($type)
                                    @case('image')
                                        @if ($val)
                                            <img src="{{ upload_url($val) }}" alt="" class="h-10 w-10 rounded-lg border border-slate-200 bg-white object-cover">
                                        @else
                                            <span class="grid h-10 w-10 place-items-center rounded-lg bg-slate-100 text-xs text-slate-400">—</span>
                                        @endif
                                        @break
                                    @case('bool')
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $val ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $val ? 'Ya' : 'Tidak' }}</span>
                                        @break
                                    @case('badge')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-700">{{ $col['options'][$val] ?? $val }}</span>
                                        @break
                                    @case('mono')
                                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">{{ $val }}</code>
                                        @break
                                    @case('muted')
                                        <span class="text-slate-500">{{ \Illuminate\Support\Str::limit((string) $val, 70) }}</span>
                                        @break
                                    @default
                                        <span class="font-medium text-slate-800">{{ $val }}</span>
                                @endswitch
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.'.$meta['route'].'.edit', $item->getKey()) }}" class="btn-admin btn-admin-ghost !px-3 !py-1.5">Edit</a>
                            @if ($deletable($item))
                                <form method="POST" action="{{ route('admin.'.$meta['route'].'.destroy', $item->getKey()) }}" class="ml-1 inline"
                                      data-confirm="Hapus {{ strtolower($meta['singular']) }} ini? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-admin btn-admin-danger !px-3 !py-1.5">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="px-4 py-12 text-center text-slate-400">
                            Belum ada data. <a href="{{ route('admin.'.$meta['route'].'.create') }}" class="font-semibold text-teal-700 hover:underline">Tambah sekarang</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
@endsection
