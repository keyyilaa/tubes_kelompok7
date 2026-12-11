{{-- Hitung mundur batas waktu bayar; halaman pindah ke "kedaluwarsa" saat habis. --}}
@php $tone = $tone ?? 'amber'; @endphp
<div x-data="{ left: {{ max(0, (int) now()->diffInSeconds($order->expires_at, false)) }},
        get text() { const m = Math.floor(this.left / 60), s = this.left % 60; return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0') } }"
     x-init="const t = setInterval(() => { if (left > 0) left--; else { clearInterval(t); window.location = @js(route('payment.expired', $order)) } }, 1000)"
     @class(['inline-flex items-center gap-2.5 rounded-full py-2.5 pr-5 pl-4 text-[13px] font-semibold',
             'bg-mint text-accent' => $tone === 'mint', 'bg-amber-bg text-amber-ink' => $tone === 'amber'])>
    <x-icon name="clock" class="size-4.5" />
    <span>{{ $label }} <span x-text="text" class="tabular-nums"></span></span>
</div>
