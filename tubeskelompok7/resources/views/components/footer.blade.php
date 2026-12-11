<footer class="mt-10 flex flex-col gap-6 rounded-[28px] bg-soft px-6 py-8 md:mt-10 md:flex-row md:items-center md:justify-between md:rounded-[36px] md:px-10 md:py-10">
    <div>
        <p class="font-serif text-3xl">KemambangGo</p>
        <p class="mt-1 max-w-md text-xs text-muted">{{ \App\Models\Setting::get('alamat_lengkap') }}</p>
    </div>
    <ul class="flex flex-wrap gap-x-7 gap-y-2 text-sm font-medium">
        <li><a class="hover:text-accent" href="{{ route('home') }}#layanan">Layanan</a></li>
        <li><a class="hover:text-accent" href="{{ route('tickets.create') }}">Tiket</a></li>
        <li><a class="hover:text-accent" href="{{ route('info') }}">Informasi</a></li>
        <li><a class="hover:text-accent" href="{{ route('map') }}">Peta</a></li>
        <li><a class="hover:text-accent" href="{{ route('complaints.create') }}">Keluhan</a></li>
    </ul>
</footer>
