{{-- Ilustrasi peta taman + pin lokasi. Posisi pin dalam persen (x, y). --}}
@props(['points'])
<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#71ce8a] via-[#d3f1dc] to-[#c4ecd0]']) }}>
    <div class="absolute inset-y-0 left-[48.5%] w-[2.5%] bg-white/70"></div>
    <div class="absolute inset-x-0 top-[20%] h-[3.5%] bg-white/70"></div>
    <div class="absolute top-[33%] left-[29%] h-[38%] w-[42%] rounded-[50%] bg-gradient-to-br from-[#8be0ee] to-[#3ab4c8]"></div>
    <div class="absolute top-[33%] left-[48.5%] h-[42%] w-[2.5%] bg-white/50"></div>
    <span class="absolute top-[75%] left-[50.3%] size-4 -translate-x-1/2 rounded-full border-2 border-white bg-blue-500 shadow" title="Posisi kamu"><span class="absolute inset-0 animate-ping rounded-full bg-blue-400"></span></span>
    {{ $slot }}
</div>
