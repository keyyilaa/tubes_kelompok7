<x-layouts.admin title="Kelola Peta Denah" subtitle="Tambah dan atur titik lokasi fasilitas di dalam taman.">
    <div class="grid items-start gap-6 xl:grid-cols-[400px_1fr]"
         x-data="{ mode: 'pilih', form: null,
                   blank: { id: null, name: '', label: '', category: 'fasilitas', icon: 'pin', note: '', x: 50, y: 50 },
                   edit(p) { this.form = { ...p }; this.mode = 'geser' },
                   add() { this.form = { ...this.blank }; this.mode = 'tambah' },
                   place(e) { if (e.currentTarget.dataset.suppressClick === 'true') { e.currentTarget.dataset.suppressClick = 'false'; return }
                       if (this.mode === 'pilih' || !this.form) return; const r = e.currentTarget.getBoundingClientRect();
                       const zoom = Number(e.currentTarget.dataset.zoom || 1);
                       const panX = Number(e.currentTarget.dataset.panX || 0);
                       const panY = Number(e.currentTarget.dataset.panY || 0);
                       this.form.x = Math.round((((e.clientX - r.left - r.width / 2 - panX) / zoom + r.width / 2) / r.width) * 1000) / 10;
                       this.form.y = Math.round((((e.clientY - r.top - r.height / 2 - panY) / zoom + r.height / 2) / r.height) * 1000) / 10 } }">
        <section class="h-fit rounded-[28px] bg-white p-7 md:rounded-[36px]">
            <div class="flex items-center justify-between"><h2 class="h-card">Titik Lokasi</h2>
                <button type="button" @click="add()" class="btn-dark py-2.5"><x-icon name="plus" class="size-4" /> Titik</button></div>
            <ul class="mt-5 space-y-3">
                @foreach ($points as $p)
                    <li class="row py-3" :class="form && form.id === {{ $p->id }} && 'ring-2 ring-leaf bg-white'">
                        <span class="icon-badge size-9"><x-icon :name="['ticket' => 'ticket', 'camera' => 'camera', 'pin' => 'pin', 'info' => 'info', 'parking' => 'parking'][$p->icon] ?? 'pin'" class="size-4" /></span>
                        <span class="flex-1"><span class="block font-semibold">{{ $p->name }}</span><span class="text-xs text-muted">{{ \App\Models\MapPoint::CATEGORIES[$p->category] }}</span></span>
                        <button type="button" @click="edit(@js($p->only(['id', 'name', 'label', 'category', 'icon', 'note', 'x', 'y'])))" class="grid size-9 place-items-center rounded-full bg-white text-accent hover:bg-mint" aria-label="Ubah {{ $p->name }}"><x-icon name="edit" class="size-4" /></button>
                    </li>
                @endforeach
            </ul>

            <template x-if="form">
                <form method="POST" :action="form.id ? @js(url('admin/peta')) + '/' + form.id : @js(route('admin.map.store'))" class="mt-5 space-y-3 rounded-3xl border-2 border-leaf/40 bg-mint/40 p-5">
                    @csrf
                    <template x-if="form.id"><input type="hidden" name="_method" value="PUT"></template>
                    <p class="font-semibold" x-text="form.id ? 'Ubah titik' : 'Titik baru'"></p>
                    <p class="text-xs text-accent">Klik peta di sebelah kanan untuk menentukan posisi.</p>
                    <div><label class="label">Nama lokasi</label><input name="name" x-model="form.name" required class="input bg-white"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="label">Label di peta</label><input name="label" x-model="form.label" class="input bg-white"></div>
                        <div><label class="label">Keterangan</label><input name="note" x-model="form.note" placeholder="120 m" class="input bg-white"></div>
                        <div><label class="label">Kategori</label><select name="category" x-model="form.category" class="input bg-white">@foreach (\App\Models\MapPoint::CATEGORIES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                        <div><label class="label">Ikon</label><select name="icon" x-model="form.icon" class="input bg-white">@foreach (\App\Models\MapPoint::ICONS as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                    </div>
                    <input type="hidden" name="x" :value="form.x"><input type="hidden" name="y" :value="form.y">
                    <p class="text-xs text-muted">Posisi: <span x-text="form.x"></span>%, <span x-text="form.y"></span>%</p>
                    <div class="flex flex-wrap gap-2">
                        <button class="btn-dark py-2.5">Simpan</button>
                        <button type="button" @click="form = null; mode = 'pilih'" class="btn-outline py-2.5">Batal</button>
                        <button x-show="form.id" type="submit" form="delete-point" class="ml-auto text-sm font-semibold text-rose-ink underline underline-offset-4">Hapus</button>
                    </div>
                </form>
            </template>
            <form id="delete-point" method="POST" :action="form && form.id ? @js(url('admin/peta')) + '/' + form.id : ''" onsubmit="return confirm('Hapus titik ini?')">@csrf @method('DELETE')</form>
            @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
        </section>

        <section class="rounded-[28px] bg-white p-3 md:rounded-[36px]">
            <x-park-map :points="$points" class="aspect-[4/3] w-full" x-bind:class="mode !== 'pilih' && form ? 'cursor-crosshair' : ''" @click="place($event)">
                <x-slot:controls>
                    <div class="absolute top-4 left-4 z-20 flex gap-1 rounded-full bg-white p-1 shadow" data-map-control @click.stop @pointerdown.stop>
                        <button type="button" @click="mode = 'pilih'; form = null" class="chip px-4 py-2" :class="mode === 'pilih' && 'chip-on'">Pilih</button>
                        <button type="button" @click="add()" class="chip px-4 py-2" :class="mode === 'tambah' && 'chip-on'">Tambah pin</button>
                        <button type="button" @click="form && (mode = 'geser')" class="chip px-4 py-2" :class="mode === 'geser' && 'chip-on'" title="Pilih titik dulu (ikon pensil)">Geser</button>
                    </div>
                </x-slot:controls>
                @foreach ($points as $p)
                    <x-map-pin :point="$p" x-show="!form || form.id !== {{ $p->id }}" />
                @endforeach
                <template x-if="form">
                    <span class="pointer-events-none absolute flex -translate-x-1/2 -translate-y-1/2 items-center gap-2 rounded-full bg-ink py-1 pr-3.5 pl-1 text-xs font-semibold whitespace-nowrap text-white shadow-lg ring-4 ring-leaf/40"
                          :style="position(form.x, form.y)"><span class="grid size-8 place-items-center rounded-full bg-leaf"><x-icon name="pin" class="size-4" /></span><span x-text="form.label || form.name || 'Titik baru'"></span></span>
                </template>
            </x-park-map>
        </section>
    </div>
</x-layouts.admin>
