@props(['image', 'title', 'subtitle' => null, 'tall' => false])
<header class="rounded-[32px] bg-white p-1.5 md:rounded-[40px]">
    <div @class(['relative overflow-hidden rounded-[28px] md:rounded-[36px]', 'min-h-[560px] md:min-h-[740px]' => $tall, 'min-h-[300px] md:min-h-[380px]' => ! $tall])>
        <img src="{{ asset('images/'.$image) }}" alt="" class="absolute inset-0 h-full w-full scale-105 object-cover transition duration-[1.6s] ease-out" x-data x-init="$el.classList.remove('scale-105')">
        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/30 to-ink/10"></div>
        <x-wave />
        <div class="relative p-3 md:p-4"><x-navbar /></div>
        <div @class(['relative px-6 pb-8 md:px-14', 'pt-28 md:pt-40' => $tall, 'pt-16 md:pt-28' => ! $tall])>
            <h1 class="reveal font-serif text-5xl leading-[1.02] text-white md:text-[88px]">{!! $title !!}</h1>
            @if ($subtitle)
                <p class="reveal reveal-2 mt-4 max-w-xl text-sm text-white/90 md:text-base">{{ $subtitle }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</header>
