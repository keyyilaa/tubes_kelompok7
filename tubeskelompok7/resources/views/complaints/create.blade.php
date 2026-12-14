<x-layouts.app title="Keluhan Pelanggan">
    <x-slot:hero><x-hero image="taman-bermain.jpg" title="Keluhan Pelanggan" subtitle="Sampaikan keluhan atau saran agar layanan taman semakin baik." /></x-slot:hero>

    <div class="grid gap-6 lg:grid-cols-[1fr_420px]">
        <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data" novalidate
              x-data="{ category: @js(old('category', 'Kebersihan')), file: null, sending: false }" @submit="sending = true" class="card reveal space-y-5">
            @csrf
            <div><p class="eyebrow">Form</p><h2 class="h-step">Kirim keluhanmu</h2></div>
            <fieldset>
                <legend class="label text-sm">Kategori</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach (\App\Models\Complaint::CATEGORIES as $c)
                        <label class="chip px-5 py-2.5 has-[:checked]:bg-ink has-[:checked]:text-white has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-leaf/30">
                            <input type="radio" name="category" value="{{ $c }}" x-model="category" class="sr-only">{{ $c }}
                        </label>
                    @endforeach
                </div>
                @error('category')<p class="error">{{ $message }}</p>@enderror
            </fieldset>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Nama</label>
                    <input id="name" name="name" value="{{ old('name') }}" placeholder="Tulis di sini…" @class(['input', 'input-error' => $errors->has('name')])>
                    @error('name')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="location">Lokasi di taman</label>
                    <input id="location" name="location" value="{{ old('location') }}" list="lokasi" placeholder="Contoh: Area Taman Apung" @class(['input', 'input-error' => $errors->has('location')])>
                    <datalist id="lokasi">@if (Route::has('map')) @foreach (\App\Models\MapPoint::pluck('name') as $n)<option value="{{ $n }}">@endforeach @endif<option value="Area Taman Apung"></datalist>
                    @error('location')<p class="error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="label" for="description">Deskripsi keluhan</label>
                <textarea id="description" name="description" rows="5" placeholder="Tulis detail keluhan di sini…" @class(['input resize-y', 'input-error' => $errors->has('description')])>{{ old('description') }}</textarea>
                @error('description')<p class="error">{{ $message }}</p>@enderror
            </div>
            <label class="flex cursor-pointer items-center justify-center gap-2.5 rounded-2xl border-2 border-dashed border-leaf/40 bg-mint/70 px-4 py-5 text-sm font-semibold text-accent transition hover:bg-mint">
                <x-icon name="camera" class="size-5" />
                <span x-text="file ? file : 'Tambah foto (opsional)'"></span>
                <input type="file" name="photo" accept="image/*" class="sr-only" @change="file = $event.target.files[0]?.name">
            </label>
            @error('photo')<p class="error">{{ $message }}</p>@enderror
            <button class="btn-dark w-full" :disabled="sending"><span x-show="!sending">Kirim Keluhan</span><span x-cloak x-show="sending">Mengirim…</span></button>
        </form>

        <div class="space-y-6">
            <section class="reveal reveal-2 rounded-[28px] bg-white p-6 md:rounded-[36px] md:p-8">
                <h2 class="h-card">Status Keluhan Saya</h2>
                <ul class="mt-5 space-y-3">
                    @forelse ($mine as $c)
                        <li class="rounded-2xl bg-soft p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-bold">{{ $c->title() }}</p>
                                <span class="badge-{{ $c->statusTone() }} shrink-0">{{ \App\Models\Complaint::STATUSES[$c->status] }}</span>
                            </div>
                            <p class="mt-1 text-xs text-muted">{{ $c->code() }} · {{ $c->created_at->locale('id')->diffForHumans() }}</p>
                            @if ($c->reply)
                                <p class="mt-3 rounded-xl bg-white p-3 text-xs"><span class="font-semibold text-accent">Balasan pengelola:</span> {{ $c->reply }}</p>
                            @endif
                        </li>
                    @empty
                        <li class="rounded-2xl bg-soft p-4 text-sm text-muted">Keluhan yang kamu kirim dari perangkat ini akan muncul di sini.</li>
                    @endforelse
                </ul>
            </section>
            <section class="card-dark reveal reveal-3">
                <h2 class="font-serif text-3xl">Respon cepat</h2>
                <p class="mt-3 text-sm text-white/85">Pengelola menanggapi setiap keluhan maksimal 1×24 jam. Statusnya bisa kamu pantau langsung di website.</p>
            </section>
        </div>
    </div>

    @if (session('complaint_sent'))
        <div x-data="{ open: true }" x-show="open" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-ink/55 p-6 backdrop-blur-sm">
            <div class="pop w-full max-w-sm rounded-[32px] bg-white p-8 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-leaf text-white"><x-icon name="check" class="size-8" /></span>
                <p class="mt-5 font-serif text-3xl">Keluhan terkirim!</p>
                <p class="mt-1 text-sm text-muted">Nomor keluhan <b>{{ session('complaint_sent') }}</b>. Pantau statusnya di halaman ini.</p>
                <button type="button" @click="open = false" class="btn-dark mt-6 w-full">Oke</button>
            </div>
        </div>
    @endif
</x-layouts.app>
