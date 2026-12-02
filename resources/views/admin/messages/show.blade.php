@extends('layouts.admin')

@section('title', 'Pesan dari '.$message->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">← Pesan Masuk</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $message->subject ?: '(Tanpa subjek)' }}</h1>
    </div>

    <article class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 sm:p-8">
        <dl class="grid gap-4 border-b border-slate-100 pb-6 text-sm sm:grid-cols-3">
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengirim</dt><dd class="mt-1 font-semibold text-slate-800">{{ $message->name }}</dd></div>
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</dt><dd class="mt-1"><a href="mailto:{{ $message->email }}" class="font-semibold text-teal-700 hover:underline">{{ $message->email }}</a></dd></div>
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-400">Diterima</dt><dd class="mt-1 text-slate-700">{{ $message->created_at->format('j F Y, H:i') }}</dd></div>
        </dl>

        <div class="whitespace-pre-line pt-6 text-[0.95rem] leading-relaxed text-slate-800">{{ $message->body }}</div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'Your message')) }}" class="btn-admin btn-admin-primary">Balas lewat Email</a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" data-confirm="Hapus pesan ini?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-admin btn-admin-danger">Hapus</button>
            </form>
        </div>
    </article>
@endsection
