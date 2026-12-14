{{--
    FONDASI: kerangka dashboard.
    Isinya diambil dari tiap fitur:
    - admin/dashboard/statistik/*.blade.php  -> kartu angka (baris atas)
    - admin/dashboard/panel/*.blade.php      -> panel di bawahnya
    Kolom kiri lebar, kolom kanan sempit; tiap panel menentukan posisinya sendiri.
--}}
<x-layouts.admin title="Dashboard" subtitle="Ringkasan aktivitas Taman Mas Kemambang hari ini.">
    @if ($stats)
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $view)
                @include($view)
            @endforeach
        </div>
    @endif

    @if ($panels)
        <div class="grid gap-6 xl:grid-cols-[1.75fr_1fr]">
            @foreach ($panels as $view)
                @include($view)
            @endforeach
        </div>
    @else
        <section class="card">
            <h2 class="h-card">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 text-sm text-muted">Belum ada fitur yang terpasang. Ringkasan tiket, keluhan, dan lainnya akan muncul di sini setelah fiturnya ditambahkan.</p>
        </section>
    @endif
</x-layouts.admin>
