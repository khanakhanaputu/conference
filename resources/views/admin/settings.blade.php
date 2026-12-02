@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pengaturan Situs</h1>
        <p class="text-sm text-slate-500">Identitas, tampilan beranda, kontak dan footer. Perubahan langsung tampil di situs setelah disimpan.</p>
    </div>

    <nav class="mb-6 flex flex-wrap gap-2" aria-label="Lompat ke bagian">
        @foreach ($groups as $key => $group)
            <a href="#group-{{ $key }}" class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-teal-50 hover:text-teal-700">{{ $group['title'] }}</a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $key => $group)
            <section id="group-{{ $key }}" class="scroll-mt-24 rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 sm:p-8">
                <h2 class="text-lg font-bold text-slate-900">{{ $group['title'] }}</h2>
                <p class="mb-5 text-sm text-slate-500">{{ $group['description'] }}</p>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($group['fields'] as $name => $field)
                        @include('admin.partials.field', ['name' => $name, 'f' => $field, 'value' => $values[$name] ?? null])
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="sticky bottom-0 -mx-4 flex items-center justify-between gap-3 border-t border-slate-200 bg-white/95 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6">
            <p class="text-sm text-slate-500">Jangan lupa simpan setelah mengubah.</p>
            <button type="submit" class="btn-admin btn-admin-primary !px-6 !py-2.5">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
