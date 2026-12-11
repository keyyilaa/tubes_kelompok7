<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk Admin · KemambangGo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="mx-auto grid min-h-screen max-w-[1440px] gap-6 p-3 md:p-6 lg:grid-cols-[740px_1fr]">
        <div class="relative hidden overflow-hidden rounded-[32px] lg:block">
            <img src="{{ asset('images/gazebo-lampu.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/30 to-ink/10"></div>
            <div class="absolute right-14 bottom-14 left-14 text-white">
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs backdrop-blur">Admin Panel</span>
                <h1 class="reveal mt-5 font-serif text-6xl leading-[1.05]">Kelola Taman Mas Kemambang dengan mudah</h1>
                <p class="reveal reveal-2 mt-5 text-sm text-white/90">Pantau tiket, informasi, keluhan, dan peta denah dalam satu dashboard.</p>
            </div>
        </div>
        <div class="grid place-items-center py-10">
            <form method="POST" action="{{ route('admin.login.store') }}" x-data="{ show: false, sending: false }" @submit="sending = true"
                  class="reveal w-full max-w-md rounded-[36px] bg-white p-8 md:p-11">
                @csrf
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="icon-badge"><x-icon name="pin" /></span><span class="font-serif text-2xl">KemambangGo</span>
                </a>
                <h2 class="mt-5 font-serif text-5xl">Masuk Admin</h2>
                <p class="mt-3 text-sm text-muted">Gunakan akun pengelola untuk melanjutkan.</p>
                @error('email')<p class="mt-5 rounded-2xl bg-rose-bg px-4 py-3 text-sm font-medium text-rose-ink" role="alert">{{ $message }}</p>@enderror
                <label for="email" class="label mt-6">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@kemambang.id" class="input">
                <label for="password" class="label mt-5">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password" placeholder="Tulis di sini…" class="input pr-20">
                    <button type="button" @click="show = !show" class="absolute top-1/2 right-4 -translate-y-1/2 text-xs font-semibold text-accent" x-text="show ? 'Sembunyikan' : 'Lihat'"></button>
                </div>
                @error('password')<p class="error">{{ $message }}</p>@enderror
                <div class="mt-5 flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-muted"><input type="checkbox" name="remember" class="size-4 accent-leaf"> Ingat saya</label>
                    <span class="text-xs text-muted" title="Hubungi admin utama untuk reset kata sandi">Lupa kata sandi? Hubungi admin utama</span>
                </div>
                <button class="btn-dark mt-6 w-full" :disabled="sending"><span x-show="!sending">Masuk</span><span x-cloak x-show="sending">Memeriksa…</span></button>
            </form>
        </div>
    </div>
</body>
</html>
