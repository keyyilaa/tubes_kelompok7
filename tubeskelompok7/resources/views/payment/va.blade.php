<x-layouts.app title="Bayar dengan {{ $method['name'] }}">
    <x-slot:hero><x-hero image="gerbang.jpg" title="Pembayaran" subtitle="Transfer ke nomor virtual account, pembayaran terkonfirmasi otomatis." /></x-slot:hero>
    @php
        $va = $order->payment_data['va_number'] ?? '';
        $vaPretty = trim(chunk_split($va, 4, ' '));
        $biller = $order->payment_data['biller_code'] ?? null;
        $channels = $method['channels'];
    @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="card reveal space-y-6" x-data="{ tab: 0 }">
            <div><p class="eyebrow">Langkah 5</p><h2 class="h-step">Transfer ke {{ $method['name'] }}</h2></div>
            <div class="flex items-center gap-3">
                <span class="rounded-[10px] px-3 py-2 text-[13px] font-bold text-white" style="background: {{ $method['color'] }}">{{ $method['logo'] }}</span>
                <span class="text-sm text-muted">{{ $method['bank_name'] }} · konfirmasi otomatis</span>
            </div>

            @if ($biller)
                <div class="row rounded-3xl p-6">
                    <div><p class="text-[13px] text-muted">Kode perusahaan (biller code)</p><p class="text-2xl font-bold tracking-wide">{{ $biller }}</p></div>
                    <button type="button" class="btn-outline py-2.5" onclick="copyText(@js($biller), 'Kode perusahaan disalin')"><x-icon name="copy" class="size-4" /> Salin</button>
                </div>
            @endif
            <div class="row rounded-3xl p-6">
                <div class="min-w-0"><p class="text-[13px] text-muted">{{ $biller ? 'Kode bayar' : 'Nomor Virtual Account' }}</p><p class="text-2xl font-bold tracking-wide break-all md:text-[28px]">{{ $vaPretty }}</p></div>
                <button type="button" class="btn-outline shrink-0 py-2.5" onclick="copyText(@js($va), 'Nomor VA disalin')"><x-icon name="copy" class="size-4" /> Salin</button>
            </div>
            <div class="row rounded-3xl p-6">
                <div><p class="text-[13px] text-muted">Total tagihan</p><p class="font-serif text-3xl">{{ \App\Support\Format::rupiah($order->total) }}</p></div>
                <button type="button" class="btn-outline py-2.5" onclick="copyText('{{ $order->total }}', 'Nominal disalin')"><x-icon name="copy" class="size-4" /> Salin</button>
            </div>
            @include('payment.partials.countdown', ['label' => 'Bayar sebelum '.$order->expires_at->locale('id')->isoFormat('HH.mm').' WIB · sisa', 'tone' => 'amber'])

            <div class="flex flex-wrap gap-2" role="tablist">
                @foreach (array_keys($channels) as $i => $name)
                    <button type="button" role="tab" @click="tab = {{ $i }}" :aria-selected="tab === {{ $i }}" class="chip px-4.5 py-2.5 text-[13px]" :class="tab === {{ $i }} && 'chip-on'">{{ $name }}</button>
                @endforeach
            </div>
            @foreach ($channels as $name => $menu)
                <div x-show="tab === {{ $loop->index }}" x-transition.opacity @if (! $loop->first) x-cloak @endif>
                    @include('payment.partials.steps', ['title' => 'Cara bayar lewat '.$name, 'steps' => [
                        str_starts_with($name, 'ATM') ? 'Masukkan kartu ATM dan PIN kamu.' : 'Login ke aplikasi / situs '.$name.'.',
                        'Pilih <b>'.$menu.'</b>.',
                        ($biller ? 'Masukkan kode perusahaan <b>'.$biller.'</b>, lalu kode bayar <b>'.$vaPretty.'</b>.' : 'Masukkan nomor <b>'.$vaPretty.'</b>, lalu lanjutkan.'),
                        'Periksa nama <b>Taman Mas Kemambang</b> dan total '.\App\Support\Format::rupiah($order->total).', lalu konfirmasi.',
                        'Simpan bukti bayar. Pembayaran terkonfirmasi otomatis dalam ±1 menit.',
                    ]])
                </div>
            @endforeach
            @include('payment.partials.actions')
        </div>
        <x-summary :order="$order">
            <p class="mt-5 text-sm text-white/75">Metode dipilih</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3.5 py-2 text-sm font-semibold">{{ $method['name'] }}</span>
            @include('payment.partials.check')
        </x-summary>
    </div>
</x-layouts.app>
