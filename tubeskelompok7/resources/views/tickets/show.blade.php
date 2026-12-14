<x-layouts.app title="Kode Tiket {{ $order->ticket_code }}">
    <x-slot:hero><x-hero image="perahu-bebek.jpg" title="Kode Tiket Saya" subtitle="Pembayaran berhasil. Tunjukkan kode ini ke petugas di gerbang taman." /></x-slot:hero>
    @php [$label, $tone] = $order->statusLabel(); @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="card reveal">
            <div class="flex flex-wrap items-center gap-3">
                <span class="badge-green">Pembayaran berhasil</span>
                <span class="text-sm text-muted">Pesanan #{{ $order->order_code }}</span>
            </div>
            <p class="mt-7 text-sm font-semibold text-accent">Kode tiket kamu</p>
            <div class="mt-4 grid items-center gap-6 rounded-3xl bg-gradient-to-r from-[#c9efd5] to-[#e6f7ec] px-6 py-8 md:grid-cols-[1fr_170px] md:px-12">
                <div class="text-center md:text-left">
                    <p class="font-serif text-6xl tracking-tight text-accent md:text-8xl">{{ $order->ticket_code }}</p>
                    <p class="mt-2 text-sm text-muted">Satu kode hanya berlaku untuk satu kali masuk</p>
                </div>
                <div class="mx-auto w-36 rounded-2xl bg-white p-3 md:w-full">{!! \App\Support\Qr::svg($order->ticket_code) !!}</div>
            </div>
            <dl class="mt-6 space-y-3 text-sm">
                <div class="row"><dt class="text-muted">Nama pemesan</dt><dd class="font-semibold">{{ $order->name }}</dd></div>
                <div class="row"><dt class="text-muted">Tanggal kunjungan</dt><dd class="font-semibold">{{ $order->visit_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</dd></div>
                <div class="row"><dt class="text-muted">Jumlah tiket</dt><dd class="font-semibold">{{ $order->quantity() }} orang</dd></div>
                <div class="row"><dt class="text-muted">Total dibayar</dt><dd class="font-semibold">{{ \App\Support\Format::rupiah($order->total) }} · {{ $order->methodInfo()['name'] ?? '' }}</dd></div>
                <div class="row"><dt class="text-muted">Status tiket</dt><dd><span class="badge-{{ $order->checked_in_at ? 'gray' : 'amber' }}">{{ $order->checked_in_at ? 'Sudah dipakai' : 'Belum dipakai' }}</span></dd></div>
            </dl>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <button type="button" class="btn-dark" onclick="copyText(@js($order->ticket_code), 'Kode tiket disalin')"><x-icon name="copy" class="size-4" /> Salin Kode</button>
                <a href="{{ route('home') }}" class="btn-outline">Kembali ke Beranda</a>
            </div>
            <p class="mt-4 text-center text-xs text-muted">Simpan alamat halaman ini (bookmark) untuk membuka tiketmu lagi.</p>
        </div>
        <aside class="card-dark reveal reveal-2 h-fit">
            <h2 class="font-serif text-3xl">Cara masuk taman</h2>
            <ol class="mt-5 space-y-3">
                @foreach (['Datang ke gerbang Taman Mas Kemambang', 'Sebutkan atau tunjukkan kode / QR tiketmu ke petugas', 'Petugas check-in, lalu kamu bisa masuk'] as $i => $s)
                    <li class="flex items-center gap-4 rounded-2xl bg-white/10 p-4 text-sm"><span class="icon-badge size-9 text-sm font-bold">{{ $i + 1 }}</span>{{ $s }}</li>
                @endforeach
            </ol>
            <p class="mt-5 text-xs text-white/75">Jam buka {{ \App\Models\Setting::get('jam_buka') }} – {{ \App\Models\Setting::get('jam_tutup') }} WIB.</p>
        </aside>
    </div>

    @if (session('just_paid'))
        <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 2200)" x-show="open" x-transition.opacity.duration.300ms
             class="fixed inset-0 z-50 grid place-items-center bg-ink/55 p-6 backdrop-blur-sm" @click="open = false">
            <div class="pop w-full max-w-sm rounded-[32px] bg-white p-8 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-leaf text-white"><x-icon name="check" class="size-8" /></span>
                <p class="mt-5 font-serif text-3xl">Pembayaran berhasil!</p>
                <p class="mt-1 text-sm text-muted">Kode tiket kamu sudah terbit</p>
            </div>
        </div>
    @endif
</x-layouts.app>
