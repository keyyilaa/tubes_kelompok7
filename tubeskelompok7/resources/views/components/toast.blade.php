{{-- Notifikasi kecil di bawah layar. Muncul dari session('toast') atau event window "toast". --}}
<div x-data="{ show: false, text: '', timer: null,
        open(t) { this.text = t; this.show = true; clearTimeout(this.timer); this.timer = setTimeout(() => this.show = false, 2600) } }"
     x-init="@if (session('toast')) $nextTick(() => open(@js(session('toast')))) @endif"
     @toast.window="open($event.detail)"
     class="pointer-events-none fixed bottom-8 left-1/2 z-50" role="status" aria-live="polite">
    <div x-cloak x-show="show" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-6 opacity-0"
         x-transition:leave="transition duration-200" x-transition:leave-end="translate-y-4 opacity-0"
         class="-translate-x-1/2 flex items-center gap-3 rounded-full bg-ink py-3 pr-6 pl-3 text-sm font-medium whitespace-nowrap text-white shadow-2xl shadow-ink/30">
        <span class="grid size-7 place-items-center rounded-full bg-leaf"><x-icon name="check" class="size-4" /></span>
        <span x-text="text"></span>
    </div>
</div>
