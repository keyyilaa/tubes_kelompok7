<x-layouts.app title="Peta Denah">
    <x-slot:hero><x-hero image="danau-perahu.jpg" title="Peta Denah" subtitle="Temukan wahana, toilet, musala, kuliner, dan area parkir di Taman Mas Kemambang." /></x-slot:hero>
    @php $icons = ['ticket' => 'ticket', 'camera' => 'camera', 'pin' => 'pin', 'info' => 'info', 'parking' => 'parking']; @endphp

    <div class="grid gap-6 lg:grid-cols-[380px_1fr]" x-data="{ q: '', cat: 'semua', active: null,
            show(name, cat) { return (this.cat === 'semua' || this.cat === cat) && name.toLowerCase().includes(this.q.toLowerCase()) } }">
        <section class="reveal rounded-[28px] bg-white p-6 md:rounded-[36px] md:p-8">
            <h2 class="h-card">Lokasi di Taman</h2>
            <label class="relative mt-5 block">
                <x-icon name="search" class="absolute top-1/2 left-4 size-4.5 -translate-y-1/2 text-muted" />
                <input x-model="q" type="search" placeholder="Cari lokasi…" class="input rounded-full pl-11" aria-label="Cari lokasi">
            </label>
            <div class="mt-4 flex gap-2">
                @foreach (['semua' => 'Semua', 'wahana' => 'Wahana', 'fasilitas' => 'Fasilitas'] as $k => $v)
                    <button type="button" @click="cat = '{{ $k }}'" class="chip px-5 py-2.5" :class="cat === '{{ $k }}' && 'chip-on'">{{ $v }}</button>
                @endforeach
            </div>
            <ul class="mt-5 space-y-3">
                @foreach ($points as $p)
                    <li x-show="show(@js($p->name), '{{ $p->category }}')" x-transition>
                        <button type="button" @click="active = active === {{ $p->id }} ? null : {{ $p->id }}" class="flex w-full items-center gap-3.5 rounded-2xl bg-soft p-3.5 text-left transition hover:bg-mint" :class="active === {{ $p->id }} && 'ring-2 ring-leaf bg-white'">
                            <span class="icon-badge"><x-icon :name="$icons[$p->icon] ?? 'pin'" /></span>
                            <span class="flex-1"><span class="block text-sm font-semibold">{{ $p->name }}</span><span class="block text-xs text-muted">{{ $p->note }}</span></span>
                            <x-icon name="chevron-right" class="size-4 text-muted" />
                        </button>
                    </li>
                @endforeach
            </ul>
            <p x-cloak x-show="![...$el.previousElementSibling.children].some(li => li.style.display !== 'none')" class="mt-4 text-sm text-muted">Lokasi tidak ditemukan.</p>
        </section>
        <section class="reveal reveal-2 rounded-[28px] bg-white p-3 md:rounded-[36px]">
            <x-park-map :points="$points" class="aspect-[4/3] h-full min-h-[360px] w-full lg:aspect-auto">
                @foreach ($points as $p)
                    <x-map-pin :point="$p" x-show="show({{ \Illuminate\Support\Js::from($p->name) }}, '{{ $p->category }}')" ::class="active === {{ $p->id }} && 'scale-125 ring-4 ring-leaf/40 z-10'" />
                @endforeach
            </x-park-map>
        </section>
    </div>
</x-layouts.app>
