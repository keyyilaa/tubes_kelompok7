<footer class="mt-10 flex flex-col gap-6 rounded-[28px] bg-soft px-6 py-8 md:mt-10 md:flex-row md:items-center md:justify-between md:rounded-[36px] md:px-10 md:py-10">
    <div>
        <p class="font-serif text-3xl">KemambangGo</p>
        <p class="mt-1 max-w-md text-xs text-muted">{{ \App\Models\Setting::get('alamat_lengkap') }}</p>
    </div>
    <ul class="flex flex-wrap gap-x-7 gap-y-2 text-sm font-medium">
        <li><a class="hover:text-accent" href="{{ route('home') }}">Beranda</a></li>
        @foreach (['Tiket' => 'tickets.create', 'Informasi' => 'info', 'Peta' => 'map', 'Keluhan' => 'complaints.create'] as $label => $name)
            @if (Route::has($name))
                <li><a class="hover:text-accent" href="{{ route($name) }}">{{ $label }}</a></li>
            @endif
        @endforeach
    </ul>
</footer>
