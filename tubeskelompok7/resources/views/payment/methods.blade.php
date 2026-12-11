<x-layouts.app title="Pilih Metode Pembayaran">
    <x-slot:hero>
        <x-hero image="gerbang.jpg" title="Pembayaran" subtitle="Pilih metode pembayaran: QRIS, e-wallet, atau virtual account bank." />
    </x-slot:hero>

    <form method="POST" action="{{ route('payment.choose', $order) }}"
          x-data="{ method: @js(old('method', $order->payment_method ?? 'qris')), names: @js(collect($groups)->flatMap(fn ($g) => collect($g)->map(fn ($m) => $m['name']))), sending: false }"
          @submit="sending = true" class="grid gap-6 lg:grid-cols-[1fr_400px]">
        @csrf
        <div class="card reveal space-y-7">
            <div>
                <p class="eyebrow">Langkah 4</p>
                <h2 class="h-step">Pilih metode pembayaran</h2>
            </div>
            @include('payment.partials.countdown', ['label' => 'Selesaikan pembayaran dalam', 'tone' => 'mint'])
            @error('method')<p class="error rounded-2xl bg-rose-bg px-4 py-3">{{ $message }}</p>@enderror

            @foreach (\App\Services\Payment\PaymentMethods::GROUPS as $gkey => $gname)
                <fieldset>
                    <legend class="mb-3 text-xs font-bold tracking-wider text-muted uppercase">{{ $gname }}</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($groups[$gkey] as $key => $m)
                            <label class="group flex cursor-pointer items-center gap-3.5 rounded-[18px] border-2 border-transparent bg-soft p-3.5 pr-4 transition hover:bg-mint has-[:checked]:border-leaf has-[:checked]:bg-white has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-leaf/25">
                                <input type="radio" name="method" value="{{ $key }}" x-model="method" class="peer sr-only">
                                <span class="grid h-10 w-14 shrink-0 place-items-center rounded-[10px] text-[11px] font-bold text-white" style="background: {{ $m['color'] }}">{{ $m['logo'] }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[15px] font-semibold">{{ $m['name'] }}</span>
                                    <span class="block truncate text-xs text-muted">{{ $m['desc'] }}</span>
                                </span>
                                <span class="size-5 shrink-0 rounded-full border-2 border-line bg-white transition peer-checked:border-[6px] peer-checked:border-leaf"></span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <x-summary :order="$order">
            <p class="mt-5 text-sm text-white/75">Metode dipilih</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3.5 py-2 text-sm font-semibold" x-text="names[method] ?? 'Belum dipilih'"></span>
            <button type="submit" class="btn-light mt-6 w-full" :disabled="!method || sending">
                <span x-show="!sending">Bayar Sekarang</span><span x-cloak x-show="sending">Membuat tagihan…</span>
            </button>
            <a href="{{ route('tickets.create') }}" class="mt-4 block text-center text-xs text-white/70 underline underline-offset-4 hover:text-white">Ubah pesanan</a>
        </x-summary>
    </form>
</x-layouts.app>
