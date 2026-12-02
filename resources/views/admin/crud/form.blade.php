@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit ' : 'Tambah ').$meta['singular'])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.'.$meta['route'].'.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">← {{ $meta['title'] }}</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $meta['singular'] }}</h1>
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 sm:p-8">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($fields as $name => $field)
                @include('admin.partials.field', [
                    'name' => $name,
                    'f' => $field,
                    'value' => ($field['type'] ?? 'text') === 'password'
                        ? null
                        : ($item->exists ? $item->{$name} : ($field['default'] ?? null)),
                ])
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">
            <button type="submit" class="btn-admin btn-admin-primary !px-6 !py-2.5">Simpan</button>
            <a href="{{ route('admin.'.$meta['route'].'.index') }}" class="btn-admin btn-admin-ghost !py-2.5">Batal</a>
        </div>
    </form>
@endsection
