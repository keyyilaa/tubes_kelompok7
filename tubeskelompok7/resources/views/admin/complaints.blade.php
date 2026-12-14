<x-layouts.admin title="Kelola Keluhan" subtitle="Tanggapi dan pantau keluhan dari pengunjung.">
    <div class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <section class="card overflow-x-auto">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.complaints') }}" @class(['chip px-5 py-2.5', 'chip-on' => ! $status])>Semua {{ $total }}</a>
                @foreach (\App\Models\Complaint::STATUSES as $k => $v)
                    <a href="{{ route('admin.complaints', ['status' => $k]) }}" @class(['chip px-5 py-2.5', 'chip-on' => $status === $k])>{{ $v }} {{ $counts[$k] ?? 0 }}</a>
                @endforeach
            </div>
            <table class="mt-5 w-full min-w-[560px] text-left text-sm">
                <thead><tr class="bg-soft text-muted"><th class="rounded-l-2xl px-4 py-3 font-semibold">ID</th><th class="px-4 font-semibold">Pelapor</th><th class="px-4 font-semibold">Kategori</th><th class="px-4 font-semibold">Keluhan</th><th class="rounded-r-2xl px-4 font-semibold">Status</th></tr></thead>
                <tbody>
                    @forelse ($list as $c)
                        <tr onclick="location = @js(route('admin.complaints', array_filter(['status' => $status, 'id' => $c->id, 'page' => request('page')])))"
                            @class(['cursor-pointer border-b border-line transition last:border-0 hover:bg-soft', 'bg-mint/60' => $selected?->id === $c->id])>
                            <td class="px-4 py-4 font-medium">{{ $c->code() }}</td><td class="px-4">{{ $c->name }}</td><td class="px-4">{{ $c->category }}</td>
                            <td class="max-w-48 px-4">{{ $c->title() }}</td><td class="px-4"><span class="badge-{{ $c->statusTone() }}">{{ \App\Models\Complaint::STATUSES[$c->status] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-muted">Tidak ada keluhan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $list->links() }}</div>
        </section>

        @if ($selected)
            <form method="POST" action="{{ route('admin.complaints.update', $selected) }}" x-data="{ status: @js($selected->status) }"
                  class="h-fit rounded-[28px] bg-white p-7 md:rounded-[36px]">
                @csrf
                <h2 class="font-serif text-4xl">Detail {{ $selected->code() }}</h2>
                @if ($selected->photoUrl())
                    <a href="{{ $selected->photoUrl() }}" target="_blank"><img src="{{ $selected->photoUrl() }}" alt="Foto keluhan" class="mt-5 aspect-[16/7] w-full rounded-2xl object-cover"></a>
                @endif
                <p class="mt-5 font-bold">{{ $selected->title() }}</p>
                <p class="mt-1 text-xs text-muted">Dilaporkan {{ $selected->name }} · {{ $selected->location }} · {{ $selected->created_at->locale('id')->diffForHumans() }}</p>
                <p class="mt-4 rounded-2xl bg-soft p-4 text-sm">{{ $selected->description }}</p>
                <label for="reply" class="label mt-5">Balasan pengelola</label>
                <textarea id="reply" name="reply" rows="3" placeholder="Tulis di sini…" class="input">{{ old('reply', $selected->reply) }}</textarea>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (\App\Models\Complaint::STATUSES as $k => $v)
                        @continue(! $selected->canMoveTo($k))
                        <label class="chip px-5 py-2.5" :class="status === '{{ $k }}' && 'chip-on'"><input type="radio" name="status" value="{{ $k }}" x-model="status" class="sr-only">{{ $v }}</label>
                    @endforeach
                </div>
                <button class="btn-dark mt-5 w-full">Kirim Tanggapan</button>
                @if ($selected->replied_at)<p class="mt-3 text-center text-xs text-muted">Terakhir dibalas {{ $selected->replied_at->locale('id')->diffForHumans() }}</p>@endif
            </form>
        @endif
    </div>
</x-layouts.admin>
