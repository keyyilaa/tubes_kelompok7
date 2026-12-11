@php $S = \App\Models\Setting::class; @endphp
<x-layouts.admin title="Kelola Informasi" subtitle="Atur informasi umum, fasilitas, dan pengumuman taman.">
    <div class="grid gap-6 xl:grid-cols-[1.35fr_1fr]"
         x-data="{ form: null, blank: { id: null, title: '', detail: '', starts_at: '', status: 'aktif' },
                   edit(a) { this.form = { ...a } }, add() { this.form = { ...this.blank } } }">
        <section class="card h-fit">
            <div class="flex items-center justify-between gap-3">
                <h2 class="h-card">Pengumuman &amp; Agenda</h2>
                <button type="button" @click="add()" class="btn-dark py-2.5"><x-icon name="plus" class="size-4" /> Tambah</button>
            </div>
            <ul class="mt-5 space-y-3">
                @forelse ($announcements as $a)
                    <li class="row py-4">
                        <div><p class="font-bold">{{ $a->title }}</p><p class="text-xs text-muted">{{ $a->starts_at->locale('id')->isoFormat('ddd, D MMM Y · HH.mm') }}{{ $a->detail ? ' · '.$a->detail : '' }}</p></div>
                        <div class="flex items-center gap-2">
                            <span class="badge-{{ $a->status === 'aktif' ? 'green' : 'amber' }}">{{ ucfirst($a->status) }}</span>
                            <button type="button" @click="edit(@js(['id' => $a->id, 'title' => $a->title, 'detail' => $a->detail, 'starts_at' => $a->starts_at->format('Y-m-d\TH:i'), 'status' => $a->status]))"
                                    class="grid size-9 place-items-center rounded-full bg-white text-accent hover:bg-mint" aria-label="Ubah {{ $a->title }}"><x-icon name="edit" class="size-4" /></button>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-muted">Belum ada pengumuman.</li>
                @endforelse
            </ul>

            {{-- Form tambah / ubah pengumuman --}}
            <template x-if="form">
                <form method="POST" :action="form.id ? @js(url('admin/pengumuman')) + '/' + form.id : @js(route('admin.announcements.store'))"
                      class="mt-5 space-y-4 rounded-3xl border-2 border-leaf/40 bg-mint/40 p-5" x-transition>
                    @csrf
                    <template x-if="form.id"><input type="hidden" name="_method" value="PUT"></template>
                    <p class="font-semibold" x-text="form.id ? 'Ubah pengumuman' : 'Pengumuman baru'"></p>
                    <div><label class="label">Judul</label><input name="title" x-model="form.title" required class="input bg-white"></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="label">Tanggal &amp; jam</label><input type="datetime-local" name="starts_at" x-model="form.starts_at" required class="input bg-white"></div>
                        <div><label class="label">Status</label><select name="status" x-model="form.status" class="input bg-white"><option value="aktif">Aktif (tampil di website)</option><option value="draf">Draf</option></select></div>
                    </div>
                    <div><label class="label">Keterangan singkat</label><input name="detail" x-model="form.detail" placeholder="Contoh: Pukul 19.00 · Area Taman Apung" class="input bg-white"></div>
                    <div class="flex flex-wrap gap-2">
                        <button class="btn-dark py-2.5">Simpan</button>
                        <button type="button" @click="form = null" class="btn-outline py-2.5">Batal</button>
                        <button x-show="form.id" type="submit" form="delete-announcement" class="ml-auto text-sm font-semibold text-rose-ink underline underline-offset-4">Hapus</button>
                    </div>
                </form>
            </template>
            <form id="delete-announcement" method="POST" :action="form && form.id ? @js(url('admin/pengumuman')) + '/' + form.id : ''" onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf @method('DELETE')
            </form>
            @if ($errors->hasAny(['title', 'starts_at', 'status']))<p class="error">{{ $errors->first() }}</p>@endif
        </section>

        <form method="POST" action="{{ route('admin.info.update') }}" class="h-fit rounded-[28px] bg-white p-7 md:rounded-[36px]">
            @csrf
            <h2 class="h-card">Informasi Umum</h2>
            <div class="mt-5 grid grid-cols-2 gap-4">
                <div><label class="label" for="jam_buka">Jam buka</label><input id="jam_buka" name="jam_buka" value="{{ old('jam_buka', $S::get('jam_buka')) }}" class="input" placeholder="07.00"></div>
                <div><label class="label" for="jam_tutup">Jam tutup</label><input id="jam_tutup" name="jam_tutup" value="{{ old('jam_tutup', $S::get('jam_tutup')) }}" class="input" placeholder="18.00"></div>
            </div>
            @error('jam_buka')<p class="error">{{ $message }}</p>@enderror @error('jam_tutup')<p class="error">{{ $message }}</p>@enderror
            <label class="label mt-4" for="harga">Harga tiket per orang (Rp)</label>
            <input id="harga" name="harga_tiket" type="number" min="0" value="{{ old('harga_tiket', $S::price()) }}" class="input">
            <label class="label mt-4" for="alamat">Alamat</label>
            <input id="alamat" name="alamat" value="{{ old('alamat', $S::get('alamat')) }}" class="input">
            <p class="label mt-4">Fasilitas (klik untuk menampilkan / menyembunyikan)</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($allFacilities as $f)
                    <label class="chip px-4 py-2.5 has-[:checked]:bg-ink has-[:checked]:text-white">
                        <input type="checkbox" name="fasilitas[]" value="{{ $f }}" @checked(in_array($f, $facilities)) class="sr-only">{{ $f }}
                    </label>
                @endforeach
            </div>
            <input name="fasilitas_baru" placeholder="+ Tambah fasilitas baru" class="input mt-3 py-2.5">
            <button class="btn-dark mt-5 w-full">Simpan Perubahan</button>
        </form>
    </div>
</x-layouts.admin>
