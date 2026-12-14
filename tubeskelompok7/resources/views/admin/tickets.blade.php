<x-layouts.admin title="Tiket" subtitle="Check-in tiket pengunjung dengan kode, dan atur harga serta kuota harian.">
    <div class="grid gap-6 xl:grid-cols-[1fr_1.15fr]">
        <section class="card-dark text-center">
            <h2 class="font-serif text-4xl">Check-in Tiket</h2>
            <form action="{{ route('admin.tickets') }}" class="mx-auto mt-6 max-w-md rounded-3xl border border-white/20 bg-white/5 p-6">
                <label for="kode" class="text-xs text-white/75">Kode tiket</label>
                <input id="kode" name="kode" value="{{ $code }}" autofocus autocomplete="off" placeholder="KMB-4821"
                       class="mt-2 w-full bg-transparent text-center font-serif text-5xl tracking-wide text-white uppercase outline-none placeholder:text-white/30 md:text-6xl">
                <p class="mt-2 text-xs text-white/60">Format: KMB-0000 (atau ketik angkanya saja)</p>
            </form>
            <p class="mt-5 text-xs text-white/75">Minta pengunjung menyebutkan kode tiketnya, lalu tekan Enter.</p>
        </section>

        <section class="card">
            <div class="flex items-center justify-between gap-3"><h2 class="h-card">Hasil Validasi</h2>
                @if ($found)
                    @php [$label, $tone] = $found->statusLabel(); @endphp
                    <span class="badge-{{ $found->isPaid() && ! $found->checked_in_at && $found->visit_date->isToday() ? 'green' : 'red' }}">{{ $found->isPaid() && ! $found->checked_in_at && $found->visit_date->isToday() ? 'Valid' : $label }}</span>
                @endif
            </div>
            @if ($found)
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="row"><dt class="text-muted">Kode tiket</dt><dd class="font-bold">{{ $found->ticket_code }}</dd></div>
                    <div class="row"><dt class="text-muted">Nama</dt><dd class="font-semibold">{{ $found->name }}</dd></div>
                    <div class="row"><dt class="text-muted">Tanggal kunjungan</dt><dd class="font-semibold">{{ $found->visit_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</dd></div>
                    <div class="row"><dt class="text-muted">Jumlah tiket</dt><dd class="font-semibold">{{ $found->quantity() }} orang</dd></div>
                    <div class="row"><dt class="text-muted">Total dibayar</dt><dd class="font-semibold">{{ \App\Support\Format::rupiah($found->total) }}</dd></div>
                    @if ($found->checked_in_at)<div class="row"><dt class="text-muted">Masuk pada</dt><dd class="font-semibold">{{ $found->checked_in_at->format('H.i') }}</dd></div>@endif
                </dl>
                <form method="POST" action="{{ route('admin.tickets.checkin', $found->id) }}" class="mt-5">
                    @csrf
                    <button class="btn-dark w-full" @disabled($found->checked_in_at || ! $found->isPaid())>{{ $found->checked_in_at ? 'Sudah check-in' : 'Konfirmasi Masuk' }}</button>
                </form>
            @elseif ($searched)
                <p class="mt-5 rounded-2xl bg-rose-bg p-5 text-sm text-rose-ink">Kode <b>{{ $code }}</b> tidak ditemukan. Periksa lagi kodenya.</p>
            @else
                <p class="mt-5 rounded-2xl bg-soft p-5 text-sm text-muted">Masukkan kode tiket di sebelah kiri untuk melihat detail dan mengonfirmasi masuk.</p>
            @endif
        </section>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_2fr]">
        <form method="POST" action="{{ route('admin.tickets.settings') }}" class="rounded-[28px] bg-white p-7 md:rounded-[36px]">
            @csrf
            <h2 class="h-card">Pengaturan Tiket</h2>
            <label class="label mt-5" for="harga_tiket">Harga tiket per orang (Rp)</label>
            <input id="harga_tiket" name="harga_tiket" type="number" min="0" value="{{ old('harga_tiket', $price) }}" class="input">
            @error('harga_tiket')<p class="error">{{ $message }}</p>@enderror
            <label class="label mt-4" for="kuota_harian">Kuota harian (pengunjung)</label>
            <input id="kuota_harian" name="kuota_harian" type="number" min="1" value="{{ old('kuota_harian', $quota) }}" class="input">
            @error('kuota_harian')<p class="error">{{ $message }}</p>@enderror
            <button class="btn-dark mt-5 w-full">Simpan Pengaturan</button>
        </form>
        <section class="card overflow-x-auto">
            <h2 class="h-card">Riwayat Check-in Hari Ini</h2>
            <table class="mt-5 w-full min-w-[480px] text-left text-sm">
                <thead><tr class="bg-soft text-muted"><th class="rounded-l-2xl px-4 py-3 font-semibold">Waktu</th><th class="px-4 font-semibold">Kode tiket</th><th class="px-4 font-semibold">Nama</th><th class="px-4 font-semibold">Jumlah</th><th class="rounded-r-2xl px-4 font-semibold">Hasil</th></tr></thead>
                <tbody>
                    @forelse ($history as $h)
                        <tr class="border-b border-line last:border-0"><td class="px-4 py-4">{{ $h->checked_in_at->format('H.i') }}</td><td class="px-4">{{ $h->ticket_code }}</td><td class="px-4">{{ $h->name }}</td><td class="px-4">{{ $h->quantity() }} orang</td><td class="px-4"><span class="badge-green">Valid</span></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-muted">Belum ada check-in hari ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.admin>
