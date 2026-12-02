@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Akun Saya</h1>
        <p class="text-sm text-slate-500">Ubah nama, email dan password login Anda.</p>
    </div>

    <form method="POST" action="{{ route('admin.account.update') }}" class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 sm:p-8">
        @csrf
        @method('PUT')

        @include('admin.partials.field', ['name' => 'name', 'f' => ['label' => 'Nama', 'type' => 'text', 'required' => true, 'width' => 'full'], 'value' => $user->name])
        @include('admin.partials.field', ['name' => 'email', 'f' => ['label' => 'Email', 'type' => 'email', 'required' => true, 'width' => 'full'], 'value' => $user->email])

        <div class="border-t border-slate-100 pt-5">
            <h2 class="mb-4 font-bold text-slate-900">Ganti Password <span class="text-sm font-normal text-slate-500">(opsional)</span></h2>
            <div class="space-y-5">
                @include('admin.partials.field', ['name' => 'current_password', 'f' => ['label' => 'Password saat ini', 'type' => 'password', 'width' => 'full'], 'value' => null])
                @include('admin.partials.field', ['name' => 'password', 'f' => ['label' => 'Password baru', 'type' => 'password', 'width' => 'full', 'help' => 'Minimal 8 karakter.'], 'value' => null])
                @include('admin.partials.field', ['name' => 'password_confirmation', 'f' => ['label' => 'Ulangi password baru', 'type' => 'password', 'width' => 'full'], 'value' => null])
            </div>
        </div>

        <button type="submit" class="btn-admin btn-admin-primary !px-6 !py-2.5">Simpan Perubahan</button>
    </form>
@endsection
