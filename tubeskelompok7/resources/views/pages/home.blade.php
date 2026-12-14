<x-layouts.app>
    <x-slot:hero>
        <x-hero image="danau-senja.jpg" title="Taman Mas<br>Kemambang" :tall="true"
                subtitle="Nikmati keindahan Taman Apung di jantung Purwokerto. Pesan tiket online, cek informasi, dan temukan lokasi favoritmu dengan mudah.">
            <div class="reveal reveal-3 mt-6 flex flex-col items-start gap-4">
                @if (Route::has('tickets.create'))
                    <a href="{{ route('tickets.create') }}" class="btn-dark">Pesan Tiket</a>
                @endif
                <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-medium text-white backdrop-blur">
                    <x-icon name="pin" class="size-4" /> {{ \App\Models\Setting::get('alamat') }}
                </span>
            </div>
        </x-hero>
    </x-slot:hero>

    {{-- Layanan --}}
    @php
        $services = [
            ['Pemesanan Tiket', 'Pesan dan bayar online, kode tiket langsung terbit.', 'ticket', 'bg-[#dcefe3] text-[#0a6b4b]', 'tickets.create', 'Tiket'],
            ['Pelayanan Informasi', 'Jam buka, harga, fasilitas, dan pengumuman terbaru.', 'info', 'bg-amber-bg text-amber-ink', 'info', 'Informasi'],
            ['Keluhan Pelanggan', 'Sampaikan keluhan dan pantau statusnya.', 'chat', 'bg-rose-bg text-rose-ink', 'complaints.create', 'Keluhan'],
            ['Peta Denah', 'Temukan wahana dan fasilitas dengan mudah.', 'pin', 'bg-[#dde9f3] text-[#2b5f86]', 'map', 'Peta'],
        ];
        // Kartu layanan hanya tampil untuk fitur yang sudah terpasang.
        $services = array_values(array_filter($services, fn ($s) => Route::has($s[4])));
    @endphp
    @if ($services)
    <section id="layanan" class="card scroll-mt-6">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="font-serif text-4xl leading-tight md:text-5xl">Temukan layanan<br>kami</h2>
                <p class="mt-3 max-w-sm text-xs text-muted">Empat layanan digital untuk wisatawan dan pengelola Taman Mas Kemambang.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach ($services as $i => $s)
                    <a href="{{ route($s[4]) }}" @class(['chip', 'chip-on' => $i === 0])>{{ $s[5] }}</a>
                @endforeach
            </div>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($services as $i => [$name, $desc, $icon, $tone, $href])
                <a href="{{ route($href) }}" class="group reveal reveal-{{ $i + 1 }}">
                    <div class="relative grid aspect-[16/11] place-items-center overflow-hidden rounded-3xl {{ $tone }}">
                        <span class="absolute top-4 right-4 grid size-9 place-items-center rounded-full bg-white transition duration-300 group-hover:rotate-45">
                            <x-icon name="arrow-up-right" class="size-4" />
                        </span>
                        <span class="absolute bottom-3 left-5 font-serif text-sm opacity-60">0{{ $i + 1 }}</span>
                        <span class="grid size-28 place-items-center rounded-full bg-white/65 transition duration-500 group-hover:scale-110">
                            <x-icon :name="$icon" class="size-12" />
                        </span>
                    </div>
                    <h3 class="mt-4 font-serif text-2xl group-hover:text-accent">{{ $name }}</h3>
                    <p class="mt-1 text-xs text-muted">{{ $desc }}</p>
                </a>
            @endforeach
        </div>
    </section>

    @endif

    {{-- Keindahan --}}
    <section class="card mt-6 md:mt-10">
        <div class="grid gap-6 md:grid-cols-[1fr_2fr_1.2fr]">
            <p class="text-xs text-muted">Taman Mas Kemambang</p>
            <h2 class="font-serif text-4xl leading-tight md:text-5xl">Keindahan Taman Apung di Jantung Purwokerto</h2>
            <p class="text-xs text-muted">Taman Mas Kemambang menghadirkan suasana asri dengan gazebo di atas air, kolam luas, dan spot foto yang nyaman untuk seluruh keluarga.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_2.7fr]">
            <a href="{{ Route::has('map') ? route('map') : 'https://maps.google.com/?q=Taman+Mas+Kemambang+Purwokerto' }}" class="group relative flex min-h-[250px] flex-col justify-end overflow-hidden rounded-3xl bg-ink-2 p-5 text-white">
                <span class="absolute top-4 right-4 grid size-8 place-items-center rounded-full bg-white/15"><x-icon name="expand" class="size-4" /></span>
                <span class="absolute top-1/2 left-1/2 grid size-28 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-white/10 transition group-hover:scale-110">
                    <span class="grid size-11 place-items-center rounded-full bg-leaf-2 text-ink"><x-icon name="pin" class="size-5" /></span>
                </span>
                <span class="font-serif text-2xl">Lihat lokasi</span>
            </a>
            <div class="relative min-h-[250px] overflow-hidden rounded-3xl">
                <img src="{{ asset('images/jalan-lampu.jpg') }}" alt="Jalan taman" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-ink/70 to-transparent"></div>
                <div class="absolute bottom-5 left-5 text-white">
                    <p class="font-serif text-4xl">{{ \App\Models\Setting::get('jam_buka') }}</p>
                    <p class="text-xs">Buka setiap hari</p>
                </div>
            </div>
            <div class="flex min-h-[250px] flex-col justify-between rounded-3xl bg-soft p-5">
                <div class="flex -space-x-2">
                    @foreach (['#2a9961', '#0a6b4b', '#6fd08f', '#1f8a55'] as $c)
                        <span class="size-8 rounded-full border-2 border-soft" style="background: {{ $c }}"></span>
                    @endforeach
                </div>
                <div>
                    <x-icon name="star" class="size-6 text-amber-400" />
                    <p class="mt-3 font-serif text-4xl">{{ \App\Support\Format::rupiah($price) }}</p>
                    <p class="mt-1 text-xs text-muted">Tiket masuk per orang,<br>dewasa dan anak sama</p>
                </div>
            </div>
            <div x-data="{ i: 0, imgs: ['gazebo-lampu.jpg', 'danau-gazebo.jpg', 'perahu-bebek.jpg'] }" class="relative min-h-[250px] overflow-hidden rounded-3xl sm:col-span-2 lg:col-span-1">
                <template x-for="(img, n) in imgs" :key="img">
                    <img :src="'{{ asset('images') }}/' + img" alt="Spot foto Taman Apung" loading="lazy" x-show="i === n" x-transition.opacity.duration.500ms class="absolute inset-0 h-full w-full object-cover">
                </template>
                <div class="absolute inset-0 bg-gradient-to-t from-ink/60 to-transparent"></div>
                <p class="absolute bottom-5 left-5 max-w-xs font-serif text-2xl leading-tight text-white">Spot foto terbaik di Taman Apung</p>
                <div class="absolute right-5 bottom-5 flex gap-2">
                    <button type="button" @click="i = (i + imgs.length - 1) % imgs.length" class="grid size-9 place-items-center rounded-full bg-white/30 text-white backdrop-blur hover:bg-white/50" aria-label="Foto sebelumnya"><x-icon name="chevron-left" class="size-4" /></button>
                    <button type="button" @click="i = (i + 1) % imgs.length" class="grid size-9 place-items-center rounded-full bg-white text-ink hover:bg-mint" aria-label="Foto berikutnya"><x-icon name="chevron-right" class="size-4" /></button>
                </div>
            </div>
        </div>
    </section>

    {{-- Kunjungi --}}
    <section class="relative mt-6 overflow-hidden rounded-[28px] bg-gradient-to-b from-[#06281c] to-[#0f4230] px-6 pt-12 text-center text-white md:mt-10 md:rounded-[36px] md:pt-16">
        <h2 class="mx-auto max-w-3xl font-serif text-4xl leading-tight md:text-6xl">Kunjungi Taman Mas Kemambang bersama kami</h2>
        <p class="mx-auto mt-5 max-w-md text-xs text-white/80">Ayo kunjungi dan rasakan suasana asri Taman Mas Kemambang. Pesan tiket sekarang untuk Anda dan keluarga.</p>
        <div class="mt-6 inline-flex items-center gap-1 rounded-full bg-white/10 p-1">
            @if (Route::has('tickets.create'))
                <a href="{{ route('tickets.create') }}" class="btn-light py-2.5 text-xs">Pesan Sekarang</a>
            @endif
            <span class="px-4 text-xs font-semibold">{{ \App\Support\Format::rupiah($price) }}</span>
        </div>
        @php
            $bubbles = [
                ['perahu-bebek.jpg', 'left-[1%] top-[45%] size-48'], ['pondok-musala.jpg', 'left-[22%] top-[28%] size-22'],
                ['tulisan-mas-kemambang.jpg', 'left-[31%] top-[5%] size-11'], ['danau-perahu.jpg', 'left-[23%] top-[72%] size-28'],
                ['danau-senja.jpg', 'left-[37%] top-[50%] size-56'], ['gerbang.jpg', 'left-[58%] top-[86%] size-20'],
                ['taman-bermain.jpg', 'left-[60%] top-[22%] size-36'], ['danau-gazebo.jpg', 'left-[76%] top-[33%] size-48'],
                ['gazebo-lampu.jpg', 'left-[84%] top-[72%] size-30'], ['musala.jpg', 'left-[90%] top-[0%] size-20'],
            ];
        @endphp
        <div class="relative mx-auto mt-10 hidden h-64 max-w-6xl md:block" aria-hidden="true">
            @foreach ($bubbles as $i => [$img, $pos])
                <img src="{{ asset('images/'.$img) }}" alt="" loading="lazy" class="reveal absolute {{ $pos }} rounded-full object-cover shadow-xl transition duration-500 hover:scale-110" style="animation-delay: {{ $i * 60 }}ms">
            @endforeach
        </div>
        <div class="-mx-6 mt-8 flex gap-3 overflow-x-auto px-6 pb-8 md:hidden">
            @foreach ($bubbles as [$img])
                <img src="{{ asset('images/'.$img) }}" alt="" loading="lazy" class="size-24 shrink-0 rounded-full object-cover">
            @endforeach
        </div>
    </section>

    {{-- Harga --}}
    <section class="card mt-6 grid items-center gap-10 md:mt-10 md:grid-cols-[1fr_2fr]">
        <div>
            <h2 class="font-serif text-4xl leading-tight md:text-5xl">Harga terbaik untuk wisata keluarga</h2>
            <p class="mt-5 text-lg font-semibold text-accent">{{ \App\Support\Format::rupiah($price) }} / orang</p>
            @if (Route::has('tickets.create'))
                <a href="{{ route('tickets.create') }}" class="btn-dark mt-6">Pesan Tiket</a>
            @endif
        </div>
        <div class="relative h-[300px] md:h-[440px]">
            <img src="{{ asset('images/danau-gazebo.jpg') }}" alt="Danau dan gazebo" loading="lazy" class="absolute top-0 right-0 h-full w-[85%] rounded-3xl object-cover">
            <img src="{{ asset('images/taman-bermain.jpg') }}" alt="Taman bermain" loading="lazy" class="absolute top-[10%] left-0 w-[34%] rounded-2xl border-4 border-white object-cover shadow-xl aspect-square">
            <img src="{{ asset('images/perahu-bebek.jpg') }}" alt="Perahu bebek" loading="lazy" class="absolute right-0 bottom-0 w-[45%] rounded-2xl border-4 border-white object-cover shadow-xl aspect-[16/9]">
        </div>
    </section>
</x-layouts.app>
