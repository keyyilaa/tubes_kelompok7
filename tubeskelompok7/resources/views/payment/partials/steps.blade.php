<div>
    <p class="mb-3 text-[13px] font-bold">{{ $title ?? 'Cara bayar' }}</p>
    <ol class="space-y-3">
        @foreach ($steps as $i => $step)
            <li class="flex gap-3 text-sm"><span class="grid size-6.5 shrink-0 place-items-center rounded-full bg-mint text-xs font-bold text-accent">{{ $i + 1 }}</span><span class="pt-0.5">{!! $step !!}</span></li>
        @endforeach
    </ol>
</div>
