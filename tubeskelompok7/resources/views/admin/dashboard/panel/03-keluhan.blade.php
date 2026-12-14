{{-- FITUR 3: keluhan terbaru --}}
@php
    $complaints = \App\Models\Complaint::query()->latest()->take(3)->get();
    // Di samping grafik tiket bila fitur tiket ada; selain itu selebar dashboard.
    $place = Route::has('admin.tickets') ? 'xl:col-start-2 xl:row-start-1' : 'xl:col-span-2';
@endphp
<section class="rounded-[28px] bg-white p-7 md:rounded-[36px] {{ $place }}">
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