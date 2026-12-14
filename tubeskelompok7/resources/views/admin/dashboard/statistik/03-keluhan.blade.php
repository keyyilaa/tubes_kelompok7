{{-- FITUR 3: kartu jumlah keluhan baru --}}
<div class="reveal reveal-4 rounded-[28px] bg-white p-7">
    <span class="icon-badge"><x-icon name="chat" /></span>
    <p class="mt-5 text-sm text-muted">Keluhan Baru</p>
    <p class="mt-1 font-serif text-5xl">{{ \App\Models\Complaint::query()->where('status', 'baru')->count() }}</p>
</div>
