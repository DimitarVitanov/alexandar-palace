<script setup>
// Horizontal scroll-snap rail (native swipe, no library) that bleeds to the screen edges while
// its first item lines up with the page gutter. Prev/next buttons + a progress hairline below.
// Put it OUTSIDE .a-wrap; children are the items (use <li>).
//
// <Rail :label="t('home.rooms_title')"><li v-for="room in rooms"><RoomCard :room="room" /></li></Rail>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import Icon from './Icon.vue';
import { prefersReducedMotion } from '../lib/motion';
import { S } from '../lib/strings';

defineProps({
    label: { type: String, default: '' },
});

const { ml } = useLocale();
const track = ref(null);
const progress = ref(0.2);
const atStart = ref(true);
const atEnd = ref(false);

let frame = 0;
const update = () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        const el = track.value;
        if (!el) return;
        const max = el.scrollWidth - el.clientWidth;
        const ratio = el.clientWidth / el.scrollWidth;
        const pos = max > 0 ? el.scrollLeft / max : 1;
        progress.value = Math.min(1, ratio + (1 - ratio) * pos);
        atStart.value = el.scrollLeft <= 4;
        atEnd.value = el.scrollLeft >= max - 4;
    });
};

const step = (dir) => {
    const el = track.value;
    const item = el?.firstElementChild;
    if (!item) return;
    const gap = parseFloat(getComputedStyle(el).columnGap) || 0;
    el.scrollBy({ left: dir * (item.getBoundingClientRect().width + gap), behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
};

onMounted(() => {
    update();
    window.addEventListener('resize', update, { passive: true });
});
onBeforeUnmount(() => {
    window.removeEventListener('resize', update);
    cancelAnimationFrame(frame);
});
</script>

<template>
    <div class="a-rail">
        <ul ref="track" class="a-rail__track" :aria-label="label || null" @scroll.passive="update">
            <slot />
        </ul>
        <div class="a-wrap">
            <div class="a-rail__foot">
                <div class="a-rail__progress" aria-hidden="true"><i :style="{ '--p': progress }"></i></div>
                <div class="a-rail__nav">
                    <button type="button" class="a-round-btn" :disabled="atStart" :aria-label="ml(S.previous)" @click="step(-1)"><Icon name="arrow-left" /></button>
                    <button type="button" class="a-round-btn" :disabled="atEnd" :aria-label="ml(S.next)" @click="step(1)"><Icon name="arrow" /></button>
                </div>
            </div>
        </div>
    </div>
</template>
