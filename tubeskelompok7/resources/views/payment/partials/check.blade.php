{{-- Tombol "Cek Status Pembayaran" + overlay animasi "Memproses pembayaran…" --}}
<form method="POST" action="{{ route('payment.check', $order) }}" x-data="{ busy: false }" @submit="busy = true">
    @csrf
    <button class="{{ $class ?? 'btn-light mt-6 w-full' }}">{{ $label ?? 'Cek Status Pembayaran' }}</button>
    <template x-teleport="body">
        <div x-cloak x-show="busy" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-ink/55 p-6 backdrop-blur-sm">
            <div class="pop w-full max-w-sm rounded-[32px] bg-white p-8 text-center">
                <div class="mx-auto grid size-16 place-items-center rounded-full bg-mint text-accent"><x-icon name="clock" class="size-8 animate-spin [animation-duration:2.4s]" /></div>
                <p class="mt-5 font-serif text-2xl">Memeriksa pembayaran…</p>
                <p class="mt-1 text-sm text-muted">Mohon tunggu sebentar</p>
                <div class="mt-6 h-2 overflow-hidden rounded-full bg-soft"><div class="h-full rounded-full bg-gradient-to-r from-leaf to-leaf-2" style="animation: bar 1.6s ease-out both"></div></div>
            </div>
        </div>
    </template>
</form>
@if (session('notice'))
    <p class="mt-3 rounded-2xl bg-white/10 px-4 py-3 text-xs text-white/90" role="alert">{{ session('notice') }}</p>
@endif
