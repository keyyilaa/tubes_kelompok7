<x-layouts.admin title="Dashboard" subtitle="Ringkasan aktivitas Taman Mas Kemambang hari ini.">
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="reveal rounded-[28px] bg-gradient-to-br from-[#1b9a5e] to-[#6fd08f] p-7 text-white">
            <span class="grid size-11 place-items-center rounded-full bg-white/20"><x-icon name="chart" /></span>
            <p class="mt-5 text-sm">Pendapatan Hari Ini</p>
            <p class="mt-1 font-serif text-4xl">{{ \App\Support\Qr::rupiah($revenue) }}</p>
        </div>
        @foreach ([['ticket', 'Tiket Terjual', $sold], ['user', 'Pengunjung Masuk', $visitors], ['chat', 'Keluhan Baru', $newComplaints]] as $i => [$icon, $label, $value])
            <div class="reveal reveal-{{ $i + 2 }} rounded-[28px] bg-white p-7">
                <span class="icon-badge"><x-icon :name="$icon" /></span>
                <p class="mt-5 text-sm text-muted">{{ $label }}</p>
                <p class="mt-1 font-serif text-5xl">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.75fr_1fr]">
        <section class="card">
            <h2 class="h-card">Penjualan Tiket 7 Hari</h2>
            <div class="mt-8 flex h-60 items-end gap-3 md:gap-6">
                @foreach ($days as $d)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-accent opacity-0 transition group-hover:opacity-100">{{ $d['value'] }}</span>
                        <div @class(['w-full origin-bottom rounded-2xl transition', 'bg-gradient-to-b from-leaf to-accent' => $d['today'], 'bg-gradient-to-b from-[#c8efd3] to-[#7ed49a] group-hover:brightness-95' => ! $d['today']])
                             style="height: {{ max(4, round($d['value'] / $max * 100)) }}%; animation: rise .7s {{ $loop->index * 70 }}ms both"></div>
                        <span class="text-xs text-muted">{{ $d['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="rounded-[28px] bg-white p-7 md:rounded-[36px]">
            <h2 class="h-card">Keluhan Terbaru</h2>
            <ul class="mt-5 space-y-3">
                @forelse ($complaints as $c)
                    <li><a href="{{ route('admin.complaints', ['id' => $c->id]) }}" class="row hover:bg-mint"><span class="truncate font-semibold">{{ $c->title() }}</span><span class="badge-{{ $c->statusTone() }}">{{ \App\Models\Complaint::STATUSES[$c->status] }}</span></a></li>
                @empty
                    <li class="text-sm text-muted">Belum ada keluhan.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.complaints') }}" class="btn-dark mt-5 w-full">Lihat Semua Keluhan</a>
        </section>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.75fr_1fr]">
        <section class="card overflow-x-auto">
            <h2 class="h-card">Transaksi Tiket Terbaru</h2>
            <table class="mt-5 w-full min-w-[560px] text-left text-sm">
                <thead><tr class="bg-soft text-muted"><th class="rounded-l-2xl px-4 py-3 font-semibold">Kode</th><th class="px-4 font-semibold">Pengunjung</th><th class="px-4 font-semibold">Tiket</th><th class="px-4 font-semibold">Total</th><th class="rounded-r-2xl px-4 font-semibold">Status</th></tr></thead>
                <tbody>
                    @forelse ($orders as $o)
                        @php [$label, $tone] = $o->statusLabel(); @endphp
                        <tr class="border-b border-line last:border-0"><td class="px-4 py-4">{{ $o->ticket_code ?? $o->order_code }}</td><td class="px-4">{{ $o->name }}</td><td class="px-4">{{ $o->quantity() }}</td><td class="px-4">{{ \App\Support\Qr::rupiah($o->total) }}</td><td class="px-4"><span class="badge-{{ $tone }}">{{ $label }}</span></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <section class="card-dark h-fit">
            <span class="grid size-14 place-items-center rounded-full bg-white/10"><x-icon name="ticket" class="size-6" /></span>
            <h2 class="mt-5 font-serif text-4xl">Check-in Tiket</h2>
            <p class="mt-2 text-sm text-white/85">Masukkan kode tiket pengunjung di gerbang untuk konfirmasi masuk.</p>
            <a href="{{ route('admin.tickets') }}" class="btn-light mt-5 w-full">Buka Check-in</a>
        </section>
    </div>
</x-layouts.admin>
