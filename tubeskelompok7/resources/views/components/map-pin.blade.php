@props(['point', 'active' => false])
@php $icons = ['ticket' => 'ticket', 'camera' => 'camera', 'pin' => 'pin', 'info' => 'info', 'parking' => 'parking']; @endphp
<span {{ $attributes->merge(['class' => 'absolute flex -translate-x-1/2 -translate-y-1/2 items-center gap-2 rounded-full bg-white py-1 pr-3.5 pl-1 text-xs font-semibold whitespace-nowrap shadow-md transition duration-300']) }}
      style="left: {{ $point->x }}%; top: {{ $point->y }}%">
    <span class="icon-badge size-8"><x-icon :name="$icons[$point->icon] ?? 'pin'" class="size-4" /></span>{{ $point->label ?: $point->name }}
</span>
