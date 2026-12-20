<script setup>
// Horizontal slider: native scroll-snap track (swipe on touch, drag with the mouse, keyboard),
// thin progress line and prev/next arrows. Put <li> items in the default slot.
import { ref, onMounted, onUnmounted } from 'vue';
import Arrow from './Arrow.vue';
import { useB } from '../lib';

defineProps({
    label: { type: String, required: true }, // accessible name of the list
});

const { s } = useB();
const track = ref(null);
const progress = ref(0);
const atStart = ref(true);
const atEnd = ref(false);

let frame = 0;
const measure = () => {
    frame = 0;
    const el = track.value;
    if (!el) return;
    const max = el.scrollWidth - el.clientWidth;
    atStart.value = el.scrollLeft <= 4;
    atEnd.value = el.scrollLeft >= max - 4;
    progress.value = el.scrollWidth ? Math.min(1, (el.scrollLeft + el.clientWidth) / el.scrollWidth) : 1;
};
const onScroll = () => {
    if (!frame) frame = requestAnimationFrame(measure);
};

const step = (dir) => {
    const el = track.value;
    const item = el?.firstElementChild;
    if (!item) return;
    const gap = parseFloat(getComputedStyle(el).columnGap) || 0;
    const smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.scrollBy({ left: dir * (item.getBoundingClientRect().width + gap), behavior: smooth ? 'smooth' : 'auto' });
};

// Mouse drag (touch uses native scrolling)
let drag = null;
let moved = false;
const onPointerDown = (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    drag = { x: e.clientX, left: track.value.scrollLeft };
    moved = false;
};
const onPointerMove = (e) => {
    if (!drag) return;
    const dx = e.clientX - drag.x;
    if (!moved && Math.abs(dx) > 6) {
        moved = true;
        track.value.classList.add('is-dragging');
        track.value.setPointerCapture?.(e.pointerId);
    }
    if (moved) track.value.scrollLeft = drag.left - dx;
};
const endDrag = () => {
    if (!drag) return;
    drag = null;
    if (!moved) return;
    const el = track.value;
    // Let scroll-snap settle on the nearest item
    const left = el.scrollLeft;
    el.classList.remove('is-dragging');
    el.scrollLeft = left;
};
// A drag must not count as a click on the link underneath
const onClickCapture = (e) => {
    if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
    }
};

let resizeObserver = null;
onMounted(() => {
    measure();
    if ('ResizeObserver' in window) {
        resizeObserver = new ResizeObserver(onScroll);
        resizeObserver.observe(track.value);
    }
});
onUnmounted(() => {
    resizeObserver?.disconnect();
    if (frame) cancelAnimationFrame(frame);
});
</script>

<template>
    <div class="b-rail">
        <ul ref="track" class="b-rail__track" :aria-label="label" tabindex="0"
            @scroll.passive="onScroll" @pointerdown="onPointerDown" @pointermove="onPointerMove"
            @pointerup="endDrag" @pointercancel="endDrag" @pointerleave="endDrag" @click.capture="onClickCapture" @dragstart.prevent>
            <slot />
        </ul>
        <div class="b-rail__nav">
            <div class="b-rail__bar" aria-hidden="true"><span class="b-rail__progress" :style="{ transform: `scaleX(${progress})` }"></span></div>
            <div class="b-rail__arrows">
                <button type="button" class="b-arrow b-arrow--prev" :aria-label="s.prev" :disabled="atStart" @click="step(-1)"><Arrow dir="left" /></button>
                <button type="button" class="b-arrow b-arrow--next" :aria-label="s.next" :disabled="atEnd" @click="step(1)"><Arrow /></button>
            </div>
        </div>
    </div>
</template>
