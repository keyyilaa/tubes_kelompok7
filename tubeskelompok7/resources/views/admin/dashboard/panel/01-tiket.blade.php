{{-- FITUR 1: grafik penjualan 7 hari, transaksi terbaru, dan pintasan check-in --}}
@php
    $days = collect(range(6, 0))->map(function ($i) {
        $day = today()->subDays($i);

        return [
            'label' => $day->locale('id')->isoFormat('ddd'),
            'value' => (int) \App\Models\TicketOrder::query()->where('payment_status', 'paid')->whereDate('paid_at', $day)->sum(\DB::raw('adult_qty + child_qty')),
            'today' => $i === 0,
        ];
    });
    $max = max(1, $days->max('value'));
    $orders = \App\Models\TicketOrder::query()->whereNotNull('payment_method')->latest()->take(5)->get();
@endphp
<section class="card xl:col-start-1 xl:row-start-1">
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
<section class="card overflow-x-auto xl:col-start-1 xl:row-start-2">
    <h2 class="h-card">Transaksi Tiket Terbaru</h2>
    <table class="mt-5 w-full min-w-[560px] text-left text-sm">
        <thead><tr class="bg-soft text-muted"><th class="rounded-l-2xl px-4 py-3 font-semibold">Kode</th><th class="px-4 font-semibold">Pengunjung</th><th class="px-4 font-semibold">Tiket</th><th class="px-4 font-semibold">Total</th><th class="rounded-r-2xl px-4 font-semibold">Status</th></tr></thead>
        <tbody>
            @forelse ($orders as $o)
                @php [$label, $tone] = $o->statusLabel(); @endphp
                <tr class="border-b border-line last:border-0"><td class="px-4 py-4">{{ $o->ticket_code ?? $o->order_code }}</td><td class="px-4">{{ $o->name }}</td><td class="px-4">{{ $o->quantity() }}</td><td class="px-4">{{ \App\Support\Format::rupiah($o->total) }}</td><td class="px-4"><span class="badge-{{ $tone }}">{{ $label }}</span></td></tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-muted">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
<section class="card-dark h-fit xl:col-start-2 xl:row-start-2">
    <span class="grid size-14 place-items-center rounded-full bg-white/10"><x-icon name="ticket" class="size-6" /></span>
    <h2 class="mt-5 font-serif text-4xl">Check-in Tiket</h2>
    <p class="mt-2 text-sm text-white/85">Masukkan kode tiket pengunjung di gerbang untuk konfirmasi masuk.</p>
    <a href="{{ route('admin.tickets') }}" class="btn-light mt-5 w-full">Buka Check-in</a>
</section>