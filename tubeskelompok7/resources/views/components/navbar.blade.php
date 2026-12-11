@php
$links = [
    ['Layanan', route('home').'#layanan', false],
    ['Tiket', route('tickets.create'), request()->routeIs('tickets.*', 'payment.*')],
    ['Informasi', route('info'), request()->routeIs('info')],
    ['Peta', route('map'), request()->routeIs('map')],
    ['Keluhan', route('complaints.create'), request()->routeIs('complaints.*')],
];
@endphp
<nav x-data="{ open: false }" class="relative z-20 flex items-center justify-between gap-4 rounded-full bg-white py-2 pr-2 pl-5 shadow-sm md:pl-6">
    <button type="button" @click="open = !open" class="flex items-center gap-2 text-sm font-medium" :aria-expanded="open">
        <x-icon name="menu" class="size-5" /> <span>Menu</span>
    </button>
    <ul class="hidden items-center gap-9 text-sm font-medium md:flex">
        @foreach ($links as [$label, $href, $active])
            <li><a href="{{ $href }}" @class(['relative py-2 transition hover:text-accent', 'text-accent after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-leaf' => $active])>{{ $label }}</a></li>
        @endforeach
    </ul>
    <div class="flex items-center gap-4">
        <a href="{{ route('info') }}" class="hidden items-center gap-2 text-sm font-medium sm:flex"><x-icon name="search" class="size-4.5" /> Cari</a>
        <a href="{{ route('tickets.create') }}" class="btn-dark py-3 text-sm">Pesan Tiket</a>
    </div>

    <div x-cloak x-show="open" x-transition.origin.top.left @click.outside="open = false"
         class="absolute top-full left-0 mt-3 w-64 rounded-3xl bg-white p-3 shadow-xl shadow-ink/10">
        @foreach ($links as [$label, $href, $active])
            <a href="{{ $href }}" @class(['flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium hover:bg-soft', 'bg-soft text-accent' => $active])>{{ $label }} <x-icon name="chevron-right" class="size-4 text-muted" /></a>
        @endforeach
        <a href="{{ route('admin.login') }}" class="mt-1 flex items-center justify-between rounded-2xl px-4 py-3 text-xs font-medium text-muted hover:bg-soft">Masuk sebagai pengelola <x-icon name="user" class="size-4" /></a>
    </div>
</nav>
