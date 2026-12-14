<x-layouts.app title="Pembayaran Kedaluwarsa">
    <x-slot:hero><x-hero image="gerbang.jpg" title="Pembayaran" subtitle="Pesanan ini sudah tidak bisa dibayar." /></x-slot:hero>
    @php $cancelled = $order->payment_status === 'cancelled'; @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="card reveal flex flex-col items-center py-16 text-center">
            <span class="pop grid size-24 place-items-center rounded-full bg-amber-bg text-amber-ink"><x-icon name="{{ $cancelled ? 'x' : 'clock' }}" class="size-11" /></span>
            <h2 class="mt-6 font-serif text-4xl">{{ $cancelled ? 'Pembayaran dibatalkan' : 'Waktu pembayaran habis' }}</h2>
            <p class="mt-3 max-w-lg text-[15px] text-muted">
                {{ $cancelled ? 'Kamu membatalkan pembayaran ini.' : 'Pembayaran belum kami terima dalam '.\App\Models\TicketOrder::PAYMENT_MINUTES.' menit, jadi pesanan dibatalkan otomatis.' }}
                Tenang, saldo kamu tidak terpotong. Silakan pesan ulang tiketnya.
            </p>
            <dl class="mt-6 w-full max-w-lg space-y-2.5 rounded-3xl bg-soft p-6 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Kode pesanan</dt><dd class="font-semibold">{{ $order->order_code }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Metode</dt><dd class="font-semibold">{{ $order->methodInfo()['name'] ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Total</dt><dd class="font-semibold">{{ \App\Support\Format::rupiah($order->total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Status</dt><dd class="font-semibold text-amber-ink">{{ $order->statusLabel()[0] }}</dd></div>
            </dl>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <form method="POST" action="{{ route('payment.retry', $order) }}">@csrf<button class="btn-dark">Bayar Ulang</button></form>
                <a href="{{ route('home') }}" class="btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
        <x-summary :order="$order">
            <p class="mt-5 text-sm text-white/75">Status</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3.5 py-2 text-sm font-semibold">{{ $order->methodInfo()['name'] ?? 'Pembayaran' }} · {{ $order->statusLabel()[0] }}</span>
            <form method="POST" action="{{ route('payment.retry', $order) }}">@csrf<button class="btn-light mt-6 w-full">Bayar Ulang</button></form>
        </x-summary>
    </div>
</x-layouts.app>
