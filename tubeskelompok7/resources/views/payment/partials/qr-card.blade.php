@php $qr = $order->payment_data['qr_string'] ?? null; @endphp
<div class="flex flex-col items-center gap-3.5 rounded-3xl border-[1.5px] border-line bg-white p-6">
    <div class="flex items-center gap-2.5">
        <span class="rounded-lg bg-ink px-2.5 py-1.5 text-[11px] font-bold text-white">QRIS</span>
        <span class="text-sm font-semibold">Taman Mas Kemambang</span>
    </div>
    @if ($qr)
        <div class="w-full max-w-[232px]">{!! \App\Support\Qr::svg($qr) !!}</div>
    @elseif (! empty($order->payment_data['qr_url']))
        <img src="{{ $order->payment_data['qr_url'] }}" alt="Kode QRIS" class="w-full max-w-[232px]">
    @endif
    <p class="text-xs text-muted">Pesanan {{ $order->order_code }}</p>
    @if ($qr)
        <button type="button" class="btn-outline w-full py-2.5" onclick="downloadQr(this)">
            <x-icon name="download" class="size-4" /> Unduh Kode QR
        </button>
    @endif
</div>
@once
    @push('scripts')
        <script>
            function downloadQr(btn) {
                const svg = btn.closest('div').querySelector('svg:not([aria-hidden])');
                const blob = new Blob([new XMLSerializer().serializeToString(svg)], { type: 'image/svg+xml' });
                const a = Object.assign(document.createElement('a'), { href: URL.createObjectURL(blob), download: 'qris-{{ $order->order_code }}.svg' });
                a.click(); URL.revokeObjectURL(a.href);
                window.dispatchEvent(new CustomEvent('toast', { detail: 'Kode QR diunduh' }));
            }
        </script>
    @endpush
@endonce
