{{-- Kartu "Ringkasan Pesanan" hijau tua di sisi kanan halaman tiket & pembayaran --}}
@props(['order' => null, 'method' => null])
<aside {{ $attributes->merge(['class' => 'card-dark reveal reveal-2 h-fit lg:sticky lg:top-6']) }}>
    <h2 class="font-serif text-3xl">Ringkasan Pesanan</h2>
    @if ($order)
        <dl class="mt-5 space-y-3 text-sm">
            @if ($order->adult_qty)<div class="flex justify-between"><dt class="text-white/75">Dewasa × {{ $order->adult_qty }}</dt><dd class="font-semibold">{{ \App\Support\Format::rupiah($order->adult_qty * $order->unit_price) }}</dd></div>@endif
            @if ($order->child_qty)<div class="flex justify-between"><dt class="text-white/75">Anak-anak × {{ $order->child_qty }}</dt><dd class="font-semibold">{{ \App\Support\Format::rupiah($order->child_qty * $order->unit_price) }}</dd></div>@endif
            <div class="flex justify-between"><dt class="text-white/75">Tanggal</dt><dd class="font-semibold">{{ $order->visit_date->locale('id')->isoFormat('ddd, D MMM Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-white/75">Kode pesanan</dt><dd class="font-semibold">{{ $order->order_code }}</dd></div>
        </dl>
        <div class="mt-5 flex items-center justify-between rounded-2xl bg-white/10 px-5 py-4">
            <span class="text-sm">Total</span><span class="font-serif text-3xl">{{ \App\Support\Format::rupiah($order->total) }}</span>
        </div>
    @endif
    {{ $slot }}
</aside>
