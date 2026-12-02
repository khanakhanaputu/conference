@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pesan Masuk</h1>
        <p class="text-sm text-slate-500">Pesan dari formulir Contact di situs publik.</p>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-xs ring-1 ring-slate-200">
        <ul class="divide-y divide-slate-100">
            @forelse ($messages as $message)
                <li>
                    <a href="{{ route('admin.messages.show', $message->id) }}" class="flex items-start gap-4 px-5 py-4 hover:bg-slate-50">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $message->read_at ? 'bg-slate-200' : 'bg-amber-400' }}" title="{{ $message->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm {{ $message->read_at ? 'text-slate-700' : 'font-bold text-slate-900' }}">{{ $message->subject ?: '(Tanpa subjek)' }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $message->name }} · {{ $message->email }}</p>
                            <p class="mt-1 line-clamp-1 text-sm text-slate-500">{{ $message->body }}</p>
                        </div>
                        <time class="shrink-0 text-xs text-slate-400">{{ $message->created_at->format('j M Y H:i') }}</time>
                    </a>
                </li>
            @empty
                <li class="px-5 py-12 text-center text-slate-400">Belum ada pesan.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
