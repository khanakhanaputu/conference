<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · CMS {{ setting('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700">
    @vite(['resources/css/admin.css'])
</head>
<body class="grid min-h-screen place-items-center bg-linear-to-br from-slate-900 via-slate-800 to-teal-900 px-4 py-10">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center text-white">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-teal-500 text-lg font-extrabold">CMS</span>
            <h1 class="mt-4 text-2xl font-bold">{{ setting('site_name') }}</h1>
            <p class="text-sm text-slate-300">Masuk ke panel admin</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5 rounded-2xl bg-white p-7 shadow-2xl">
            @csrf

            @if (session('success'))
                <div role="status" class="rounded-lg bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
            @endif

            <div>
                <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input @error('email') has-error @enderror">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="form-input">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 accent-teal-600"> Ingat saya
            </label>

            <button type="submit" class="btn-admin btn-admin-primary w-full !py-2.5">Masuk</button>
        </form>

        <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-slate-300 hover:text-white">← Kembali ke situs</a></p>
    </div>
</body>
</html>
