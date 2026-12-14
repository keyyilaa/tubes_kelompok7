<x-layouts.app title="Pemesanan Tiket">
    <x-slot:hero>
        <x-hero image="gerbang.jpg" title="Pemesanan Tiket" subtitle="Pilih tanggal, jenis tiket, lalu bayar dengan QRIS, e-wallet, atau virtual account bank." />
    </x-slot:hero>

    <form method="POST" action="{{ route('tickets.store') }}" novalidate
          x-data="{
              date: @js(old('visit_date', $dates->first()->toDateString())),
              adult: {{ (int) old('adult_qty', 2) }}, child: {{ (int) old('child_qty', 0) }}, price: {{ $price }},
              labels: @js($dates->mapWithKeys(fn ($d) => [$d->toDateString() => $d->locale('id')->isoFormat('ddd, D MMM Y')])),
              rp(n) { return 'Rp ' + n.toLocaleString('id-ID') },
              get qty() { return this.adult + this.child },
              sending: false,
          }" @submit="sending = true"
          class="grid gap-6 lg:grid-cols-[1fr_400px]">
        @csrf
        <div class="card reveal space-y-10">
            {{-- Langkah 1 --}}
            <section>
                <p class="eyebrow">Langkah 1</p>
                <h2 class="h-step">Pilih tanggal kunjungan</h2>
                <div class="mt-5 grid grid-cols-4 gap-2.5 sm:grid-cols-7">
                    @foreach ($dates as $d)
                        <label class="cursor-pointer">
                            <input type="radio" name="visit_date" value="{{ $d->toDateString() }}" x-model="date" class="peer sr-only">
                            <span class="flex flex-col items-center gap-1 rounded-[20px] bg-soft py-3.5 transition peer-checked:bg-ink peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-leaf/30 hover:bg-mint peer-checked:hover:bg-ink">
                                <span class="text-xs opacity-80">{{ $d->locale('id')->isoFormat('ddd') }}</span>
                                <span class="font-serif text-2xl">{{ $d->day }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('visit_date')<p class="error">{{ $message }}</p>@enderror
            </section>

            {{-- Langkah 2 --}}
            <section>
                <p class="eyebrow">Langkah 2</p>
                <h2 class="h-step">Jenis tiket</h2>
                <div class="mt-5 space-y-4">
                    @foreach (['adult' => 'Dewasa', 'child' => 'Anak-anak'] as $key => $label)
                        <div class="row py-4">
                            <div>
                                <p class="font-semibold">{{ $label }}</p>
                                <p class="text-muted">{{ \App\Support\Format::rupiah($price) }} / orang</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <button type="button" @click="{{ $key }} = Math.max(0, {{ $key }} - 1)" :disabled="{{ $key }} === 0" class="grid size-8 place-items-center rounded-full bg-mint text-accent transition hover:bg-leaf-2/40 disabled:opacity-40" aria-label="Kurangi tiket {{ strtolower($label) }}">–</button>
                                <span class="w-5 text-center font-semibold" x-text="{{ $key }}"></span>
                                <button type="button" @click="{{ $key }} = Math.min(20, {{ $key }} + 1)" class="grid size-8 place-items-center rounded-full bg-gradient-to-b from-leaf to-accent text-white transition hover:brightness-110" aria-label="Tambah tiket {{ strtolower($label) }}">+</button>
                            </div>
                        </div>
                    @endforeach
                    <input type="hidden" name="adult_qty" :value="adult">
                    <input type="hidden" name="child_qty" :value="child">
                    @error('adult_qty')<p class="error">{{ $message }}</p>@enderror
                </div>
            </section>

            {{-- Langkah 3 --}}
            <section>
                <p class="eyebrow">Langkah 3</p>
                <h2 class="h-step">Data pemesan</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Nama lengkap</label>
                        <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Tulis di sini…" @class(['input', 'input-error' => $errors->has('name')])>
                        @error('name')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="contact" class="label">Email / No. WhatsApp</label>
                        <input id="contact" name="contact" value="{{ old('contact') }}" required placeholder="Tulis di sini…" @class(['input', 'input-error' => $errors->has('contact')])>
                        @error('contact')<p class="error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="card-dark reveal reveal-2 h-fit lg:sticky lg:top-6">
            <h2 class="font-serif text-3xl">Ringkasan Pesanan</h2>
            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between" x-show="adult"><dt class="text-white/75">Dewasa × <span x-text="adult"></span></dt><dd class="font-semibold" x-text="rp(adult * price)"></dd></div>
                <div class="flex justify-between" x-show="child"><dt class="text-white/75">Anak-anak × <span x-text="child"></span></dt><dd class="font-semibold" x-text="rp(child * price)"></dd></div>
                <div class="flex justify-between"><dt class="text-white/75">Tanggal</dt><dd class="font-semibold" x-text="labels[date]"></dd></div>
            </dl>
            <div class="mt-5 flex items-center justify-between rounded-2xl bg-white/10 px-5 py-4">
                <span class="text-sm">Total</span><span class="font-serif text-3xl" x-text="rp(qty * price)"></span>
            </div>
            <p class="mt-5 text-xs text-white/70">Bayar dengan QRIS, GoPay, OVO, DANA, ShopeePay, LinkAja, atau virtual account BCA, BNI, BRI, Mandiri, Permata, BSI.</p>
            <button type="submit" class="btn-light mt-5 w-full" :disabled="qty === 0 || sending">
                <span x-show="!sending">Lanjut ke Pembayaran</span><span x-cloak x-show="sending">Memproses…</span>
            </button>
            <p x-cloak x-show="qty === 0" class="mt-2 text-center text-xs text-white/70">Pilih minimal 1 tiket.</p>
        </aside>
    </form>
</x-layouts.app>
