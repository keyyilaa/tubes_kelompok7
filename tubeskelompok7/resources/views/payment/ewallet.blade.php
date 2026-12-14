<x-layouts.app title="Bayar dengan {{ $method['name'] }}">
    <x-slot:hero><x-hero image="gerbang.jpg" title="Pembayaran" subtitle="Selesaikan pembayaran di aplikasi {{ $method['name'] }}." /></x-slot:hero>
    @php $deeplink = $order->payment_data['deeplink'] ?? null; @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="card reveal space-y-7">
            <div><p class="eyebrow">Langkah 5</p><h2 class="h-step">Bayar dengan {{ $method['name'] }}</h2></div>
            <div class="flex items-center gap-4 rounded-3xl bg-soft p-5">
                <span class="grid h-13 w-18 shrink-0 place-items-center rounded-2xl text-sm font-bold text-white" style="background: {{ $method['color'] }}">{{ $method['logo'] }}</span>
                <div>
                    <p class="font-semibold">{{ $method['name'] }}</p>
                    <p class="text-[13px] text-muted">{{ $deeplink ? 'Kamu akan diarahkan ke aplikasi '.$method['app'].' untuk konfirmasi.' : 'Buka aplikasi '.$method['name'].', lalu scan kode QR di bawah.' }}</p>
                </div>
            </div>
            <div><p class="text-[13px] text-muted">Total bayar</p><p class="font-serif text-4xl">{{ \App\Support\Format::rupiah($order->total) }}</p></div>

            @if ($deeplink)
                <a href="{{ $deeplink }}" class="btn-dark w-full"><x-icon name="phone" class="size-4" /> Lanjutkan ke Aplikasi {{ $method['name'] }}</a>
                <p class="-mt-3 text-center text-xs text-muted">Membuka dari komputer? Scan kode QR di bawah pakai HP.</p>
            @endif
            @if (! empty($order->payment_data['qr_string']) || ! empty($order->payment_data['qr_url']))
                <div class="max-w-[280px]">@include('payment.partials.qr-card')</div>
            @endif

            @include('payment.partials.countdown', ['label' => 'Selesaikan dalam', 'tone' => 'amber'])
            @include('payment.partials.steps', ['steps' => $deeplink ? [
                'Tekan <b>Lanjutkan ke Aplikasi '.$method['name'].'</b>, aplikasi '.$method['app'].' akan terbuka otomatis.',
                'Periksa detail pembayaran: Taman Mas Kemambang · '.\App\Support\Format::rupiah($order->total).'.',
                'Tekan <b>Bayar</b> dan masukkan PIN '.$method['name'].'.',
                'Kembali ke halaman ini, kode tiket muncul otomatis.',
            ] : [
                'Buka aplikasi <b>'.$method['name'].'</b> di HP kamu.',
                'Pilih menu <b>Scan / Bayar</b>, lalu scan kode QR di atas.',
                'Periksa nama Taman Mas Kemambang dan nominal '.\App\Support\Format::rupiah($order->total).', lalu konfirmasi dengan PIN.',
                'Kembali ke halaman ini, kode tiket muncul otomatis.',
            ]])
            @include('payment.partials.actions')
        </div>
        <x-summary :order="$order">
            <p class="mt-5 text-sm text-white/75">Metode dipilih</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3.5 py-2 text-sm font-semibold">{{ $method['name'] }}</span>
            @include('payment.partials.check')
        </x-summary>
    </div>
</x-layouts.app>
