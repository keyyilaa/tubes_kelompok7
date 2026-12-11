{{-- Tautan "Ganti metode" & "Batalkan", tombol simulasi (mode demo), dan polling status otomatis. --}}
<div class="flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
    <a href="{{ route('payment.methods', $order) }}" class="link inline-flex items-center gap-1.5"><x-icon name="arrow-left" class="size-4" /> Ganti metode pembayaran</a>
    <form method="POST" action="{{ route('payment.cancel', $order) }}" onsubmit="return confirm('Batalkan pembayaran ini?')">
        @csrf
        <button class="text-sm font-semibold text-rose-ink underline underline-offset-4 hover:text-ink">Batalkan pembayaran</button>
    </form>
</div>
@if ($simulator)
    <form method="POST" action="{{ route('payment.simulate', $order) }}" class="rounded-2xl border border-dashed border-amber-ink/40 bg-amber-bg/60 p-4 text-xs text-amber-ink">
        @csrf
        <p><strong>Mode demo:</strong> belum ada kunci Midtrans, jadi tidak ada uang sungguhan yang berpindah. Tekan tombol ini untuk pura-pura membayar.</p>
        <button class="mt-3 rounded-full bg-amber-ink px-4 py-2 font-semibold text-white hover:brightness-110">Simulasikan pembayaran berhasil</button>
    </form>
@endif
<div x-data x-init="setInterval(async () => {
        try { const r = await fetch(@js(route('payment.status', $order)), { headers: { Accept: 'application/json' } }); const j = await r.json(); if (j.redirect) window.location = j.redirect; } catch (e) {}
    }, 5000)"></div>
