<x-layouts.app title="Bayar dengan QRIS">
    <x-slot:hero><x-hero image="gerbang.jpg" title="Pembayaran" subtitle="Scan kode QRIS dengan aplikasi e-wallet atau m-banking apa pun." /></x-slot:hero>

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="card reveal space-y-8">
            <div><p class="eyebrow">Langkah 5</p><h2 class="h-step">Scan QRIS untuk membayar</h2></div>
            <div class="grid items-start gap-8 md:grid-cols-[280px_1fr]">
                @include('payment.partials.qr-card')
                <div class="space-y-5">
                    <div><p class="text-[13px] text-muted">Total bayar</p><p class="font-serif text-4xl">{{ \App\Support\Format::rupiah($order->total) }}</p></div>
                    @include('payment.partials.countdown', ['label' => 'Berlaku', 'tone' => 'amber'])
                    @include('payment.partials.steps', ['steps' => [
                        'Buka aplikasi e-wallet atau m-banking apa pun (GoPay, OVO, DANA, BCA, dll).',
                        'Pilih menu <b>Scan / Bayar</b>, lalu arahkan kamera ke kode QR.',
                        'Pastikan nama merchant <b>Taman Mas Kemambang</b> dan nominal '.\App\Support\Format::rupiah($order->total).'.',
                        'Konfirmasi dengan PIN. Status akan terbarui otomatis.',
                    ]])
                </div>
            </div>
            @include('payment.partials.actions')
        </div>
        <x-summary :order="$order">
            <p class="mt-5 text-sm text-white/75">Metode dipilih</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3.5 py-2 text-sm font-semibold">QRIS</span>
            @include('payment.partials.check')
        </x-summary>
    </div>
</x-layouts.app>
