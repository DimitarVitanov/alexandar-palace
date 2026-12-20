<script setup>
// Horizontal scroll-snap row with previous / next buttons (no slider library).
// Put any items inside; give them the class a-carousel__item (width is set by the modifier):
//   <Carousel :label="…" item="room">   … 3 per row on desktop, 1.2 on phones
//   <Carousel :label="…" item="auto">   … items keep their own width (gallery strip)
// Slot #head renders on the left of the controls row (e.g. a SectionHeading).
import { ref, onMounted, onUnmounted } from 'vue';
import { useCopy } from '../lib/copy';
import Icon from './Icon.vue';

defineProps({
    label: { type: String, required: true },
    item: { type: String, default: 'room' }, // room | card | auto
    tone: { type: String, default: 'dark' },
});

const copy = useCopy();
const track = ref(null);
const atStart = ref(true);
const atEnd = ref(false);

const update = () => {
    const el = track.value;
    if (!el) return;
    atStart.value = el.scrollLeft <= 4;
    atEnd.value = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4;
};

const step = (dir) => {
    const el = track.value;
    if (!el) return;
    const first = el.querySelector('.a-carousel__item');
    const gap = parseFloat(getComputedStyle(el).columnGap) || 0;
    const amount = first ? first.getBoundingClientRect().width + gap : el.clientWidth * 0.8;
    const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    el.scrollBy({ left: dir * amount, behavior: reduce ? 'auto' : 'smooth' });
};

let ro = null;
onMounted(() => {
    update();
    track.value?.addEventListener('scroll', update, { passive: true });
    if ('ResizeObserver' in window) {
        ro = new ResizeObserver(update);
        ro.observe(track.value);
    }
});
onUnmounted(() => {
    track.value?.removeEventListener('scroll', update);
    ro?.disconnect();
});
</script>

<template>
    <div class="a-carousel" :class="[`a-carousel--${item}`, `a-carousel--${tone}`]">
        <div class="a-carousel__head">
            <div class="a-carousel__title"><slot name="head" /></div>
            <div class="a-carousel__controls">
                <button type="button" class="a-carousel__btn" :aria-label="copy.previous" :disabled="atStart" @click="step(-1)"><Icon name="arrow-left" :size="20" :stroke="1.2" /></button>
                <button type="button" class="a-carousel__btn" :aria-label="copy.next" :disabled="atEnd" @click="step(1)"><Icon name="arrow-right" :size="20" :stroke="1.2" /></button>
            </div>
        </div>
        <div ref="track" class="a-carousel__track" role="region" :aria-label="label" tabindex="0">
            <slot />
        </div>
    </div>
</template>
