{{-- Ilustrasi peta taman + pin lokasi. Posisi pin dalam persen (x, y). --}}
@props(['points'])
<div
    x-data="{
        zoom: 1, panX: 0, panY: 0, nextPanX: 0, nextPanY: 0, frameId: null, width: 0, height: 0, dragging: false, moved: false, suppressClick: false, dragX: 0, dragY: 0, startX: 0, startY: 0,
        init() {
            this.resize();
        },
        resize() {
            this.width = this.$el.clientWidth;
            this.height = this.$el.clientHeight;
            this.clampPan();
        },
        setZoom(value) {
            this.zoom = Math.max(1, Math.min(2.5, value));
            this.clampPan();
        },
        clampPan() {
            const maxX = this.width * (this.zoom - 1) / 2;
            const maxY = this.height * (this.zoom - 1) / 2;
            this.panX = Math.max(-maxX, Math.min(maxX, this.panX));
            this.panY = Math.max(-maxY, Math.min(maxY, this.panY));
            this.nextPanX = this.panX;
            this.nextPanY = this.panY;
        },
        position(x, y) {
            return `left:${this.width / 2 + (x / 100 * this.width - this.width / 2) * this.zoom + this.panX}px;top:${this.height / 2 + (y / 100 * this.height - this.height / 2) * this.zoom + this.panY}px`;
        },
        startPan(event) {
            if (this.zoom <= 1 || event.target.closest('[data-map-control]')) return;
            this.dragging = true;
            this.moved = false;
            this.dragX = event.clientX - this.panX;
            this.dragY = event.clientY - this.panY;
            this.startX = event.clientX;
            this.startY = event.clientY;
            this.nextPanX = this.panX;
            this.nextPanY = this.panY;
            this.$el.setPointerCapture(event.pointerId);
        },
        movePan(event) {
            if (!this.dragging) return;
            const nextX = event.clientX - this.dragX;
            const nextY = event.clientY - this.dragY;
            this.moved = this.moved || Math.abs(event.clientX - this.startX) + Math.abs(event.clientY - this.startY) > 3;
            const maxX = this.width * (this.zoom - 1) / 2;
            const maxY = this.height * (this.zoom - 1) / 2;
            this.nextPanX = Math.max(-maxX, Math.min(maxX, nextX));
            this.nextPanY = Math.max(-maxY, Math.min(maxY, nextY));
            if (this.frameId === null) {
                this.frameId = window.requestAnimationFrame(() => {
                    this.panX = this.nextPanX;
                    this.panY = this.nextPanY;
                    this.frameId = null;
                });
            }
        },
        endPan() {
            if (!this.dragging) return;
            this.dragging = false;
            if (this.moved) {
                this.suppressClick = true;
                window.setTimeout(() => this.suppressClick = false, 0);
            }
        }
    }"
    :data-zoom="zoom"
    :data-pan-x="panX"
    :data-pan-y="panY"
    :data-suppress-click="suppressClick"
    @wheel.prevent="setZoom(zoom + ($event.deltaY < 0 ? 0.25 : -0.25))"
    @resize.window="resize()"
    @pointerdown="startPan($event)"
    @pointermove="movePan($event)"
    @pointerup="endPan()"
    @pointercancel="endPan()"
    @dragstart.prevent
    :style="zoom > 1 ? { cursor: dragging ? 'grabbing' : 'grab' } : {}"
    {{ $attributes->merge(['class' => 'relative touch-none overflow-hidden rounded-3xl bg-mint']) }}
>
    <div class="pointer-events-none absolute inset-0 origin-center will-change-transform" :style="`transform: translate3d(${panX}px, ${panY}px, 0) scale(${zoom})`">
        <img
            src="{{ asset('images/peta-kemambang.jpg') }}"
            alt="Peta Denah Taman Mas Kemambang"
            class="size-full object-cover select-none"
            style="-webkit-user-drag: none; user-drag: none;"
            draggable="false"
            @dragstart.prevent
        >
    </div>

    <div class="absolute inset-0 z-10">{{ $slot }}</div>

    <div class="absolute top-4 right-4 z-20 flex items-center gap-1 rounded-full bg-white/95 p-1 shadow-md" data-map-control @click.stop @pointerdown.stop>
        <button type="button" @click="setZoom(zoom - 0.25)" class="grid size-9 place-items-center rounded-full text-ink transition hover:bg-soft disabled:opacity-40" :disabled="zoom <= 1" aria-label="Perkecil peta" title="Perkecil peta">
            <span aria-hidden="true" class="text-xl leading-none">−</span>
        </button>
        <span class="min-w-12 text-center text-xs font-semibold text-ink" aria-live="polite" x-text="`${Math.round(zoom * 100)}%`"></span>
        <button type="button" @click="setZoom(zoom + 0.25)" class="grid size-9 place-items-center rounded-full text-ink transition hover:bg-soft disabled:opacity-40" :disabled="zoom >= 2.5" aria-label="Perbesar peta" title="Perbesar peta">
            <span aria-hidden="true" class="text-xl leading-none">+</span>
        </button>
    </div>
    {{ $controls ?? '' }}
</div>