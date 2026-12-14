{{-- FITUR 1: kartu angka penjualan tiket hari ini --}}
@php
    $paidToday = \App\Models\TicketOrder::query()->where('payment_status', 'paid')->whereDate('paid_at', today());
    $revenue = (int) (clone $paidToday)->sum('total');
    $sold = (int) (clone $paidToday)->sum(\DB::raw('adult_qty + child_qty'));
    $visitors = (int) \App\Models\TicketOrder::query()->whereDate('checked_in_at', today())->sum(\DB::raw('adult_qty + child_qty'));
@endphp
<div class="reveal rounded-[28px] bg-gradient-to-br from-[#1b9a5e] to-[#6fd08f] p-7 text-white">
    <span class="grid size-11 place-items-center rounded-full bg-white/20"><x-icon name="chart" /></span>
    <p class="mt-5 text-sm">Pendapatan Hari Ini</p>
    <p class="mt-1 font-serif text-4xl">{{ \App\Support\Format::rupiah($revenue) }}</p>
</div>
@foreach ([['ticket', 'Tiket Terjual', $sold], ['user', 'Pengunjung Masuk', $visitors]] as $i => [$icon, $label, $value])
    <div class="reveal reveal-{{ $i + 2 }} rounded-[28px] bg-white p-7">
        <span class="icon-badge"><x-icon :name="$icon" /></span>
        <p class="mt-5 text-sm text-muted">{{ $label }}</p>
        <p class="mt-1 font-serif text-5xl">{{ $value }}</p>
    </div>
@endforeach
