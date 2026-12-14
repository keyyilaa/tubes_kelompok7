@props(['title', 'subtitle' => null])
@php
// Menu fitur hanya tampil bila fiturnya sudah terpasang (route-nya ada).
$menu = array_values(array_filter([
    ['Dashboard', 'grid', 'admin.dashboard', 'admin.dashboard'],
    ['Tiket', 'ticket', 'admin.tickets', 'admin.tickets*'],
    ['Kelola Informasi', 'info', 'admin.info', 'admin.info*'],
    ['Kelola Keluhan', 'chat', 'admin.complaints', 'admin.complaints*'],
    ['Kelola Peta Denah', 'pin', 'admin.map', 'admin.map*'],
], fn ($m) => Route::has($m[2])));
$newComplaints = Route::has('admin.complaints') ? \App\Models\Complaint::where('status', 'baru')->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Admin KemambangGo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen" x-data="{ nav: false }">
    <div class="mx-auto flex max-w-[1440px] gap-6 p-3 md:p-6">
        <aside :class="nav ? 'translate-x-0' : '-translate-x-[120%] lg:translate-x-0'"
               class="fixed inset-y-3 left-3 z-40 flex w-[260px] flex-col rounded-[32px] bg-gradient-to-b from-[#0b3a29] to-[#167a4f] p-7 text-white transition lg:sticky lg:top-6 lg:h-[calc(100vh-48px)] lg:shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-full bg-white text-accent"><x-icon name="pin" /></span>
                <span class="font-serif text-2xl">KemambangGo</span>
            </a>
            <span class="mt-2 w-fit rounded-full bg-white/15 px-3 py-1 text-[11px]">Admin Panel</span>
            <nav class="mt-9 space-y-1.5">
                @foreach ($menu as [$label, $icon, $route, $pattern])
                    <a href="{{ route($route) }}" @class(['flex items-center gap-3 rounded-full px-4 py-3 text-sm transition hover:bg-white/10', 'bg-white/15 font-semibold' => request()->routeIs($pattern)])>
                        <x-icon :name="$icon" class="size-5" /> <span class="flex-1">{{ $label }}</span>
                        @if ($route === 'admin.complaints' && $newComplaints)<span class="rounded-full bg-rose-ink px-2 py-0.5 text-[10px] font-bold">{{ $newComplaints }}</span>@endif
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto space-y-2">
                <a href="{{ route('home') }}" target="_blank" class="block rounded-full px-4 py-2 text-xs text-white/70 hover:text-white">Lihat website pengunjung ↗</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="flex items-center gap-3 rounded-3xl bg-white/10 p-3.5">
                    @csrf
                    <span class="grid size-10 place-items-center rounded-full bg-white text-accent"><x-icon name="user" /></span>
                    <span class="flex-1 leading-tight"><span class="block text-sm font-semibold">{{ auth()->user()->name }}</span><span class="text-xs text-white/70">Pengelola</span></span>
                    <button class="grid size-9 place-items-center rounded-full hover:bg-white/15" title="Keluar" aria-label="Keluar"><x-icon name="logout" class="size-4.5" /></button>
                </form>
            </div>
        </aside>
        <div x-cloak x-show="nav" @click="nav = false" class="fixed inset-0 z-30 bg-ink/40 lg:hidden"></div>

        <div class="min-w-0 flex-1 space-y-6">
            <header class="relative overflow-hidden rounded-[32px] bg-gradient-to-r from-[#138a57] via-[#23a466] to-[#6fd08f] px-6 py-8 text-white md:px-10 md:py-10">
                <x-wave class="opacity-80" />
                <div class="relative flex items-start justify-between gap-4">
                    <div>
                        <button type="button" @click="nav = true" class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1.5 text-xs lg:hidden"><x-icon name="menu" class="size-4" /> Menu</button>
                        <h1 class="reveal font-serif text-4xl leading-tight md:text-6xl">{{ $title }}</h1>
                        @if ($subtitle)<p class="reveal reveal-2 mt-2 text-sm text-white/90">{{ $subtitle }}</p>@endif
                    </div>
                    <div class="hidden items-center gap-3 md:flex">
                        @if (Route::has('admin.tickets'))
                        <form action="{{ route('admin.tickets') }}" class="relative">
                            <x-icon name="search" class="absolute top-1/2 left-4 size-4 -translate-y-1/2 text-muted" />
                            <input name="kode" placeholder="Cari kode tiket…" class="w-48 rounded-full bg-white py-3 pr-4 pl-10 text-sm text-ink outline-none placeholder:text-muted focus:ring-4 focus:ring-white/40" aria-label="Cari kode tiket">
                        </form>
                        @endif
                        @if (Route::has('admin.complaints'))
                        <a href="{{ route('admin.complaints', ['status' => 'baru']) }}" class="relative grid size-11 place-items-center rounded-full bg-white/20 hover:bg-white/30" aria-label="Keluhan baru">
                            <x-icon name="bell" />
                            @if ($newComplaints)<span class="absolute top-2 right-2.5 size-2.5 rounded-full bg-rose-ink ring-2 ring-white"></span>@endif
                        </a>
                        @endif
                    </div>
                </div>
            </header>
            @if (session('error'))
                <p class="rounded-2xl bg-rose-bg px-5 py-4 text-sm font-medium text-rose-ink" role="alert">{{ session('error') }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
    <x-toast />
    @stack('scripts')
</body>
</html>
