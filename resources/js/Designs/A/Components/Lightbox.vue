<script setup>
// Full-screen photo viewer: a modal <dialog> with a scroll-snap track (native swipe), prev/next,
// arrow keys, Esc, and a counter. Images load lazily as they come into view.
//
// <Lightbox ref="lightbox" :images="[{ src: 'img/…', alt: '…' }]" />   lightbox.value.open(index)
import { nextTick, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import Icon from './Icon.vue';
import { mediaUrl } from '../lib/media';
import { prefersReducedMotion } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    images: { type: Array, default: () => [] },
    label: { type: String, default: '' },
});

const { ml } = useLocale();
const dialog = ref(null);
const track = ref(null);
const current = ref(0);
const isOpen = ref(false);

const go = (index, smooth = true) => {
    const el = track.value;
    if (!el) return;
    const n = props.images.length;
    const i = (index + n) % n;
    el.scrollTo({ left: i * el.clientWidth, behavior: smooth && !prefersReducedMotion() ? 'smooth' : 'auto' });
    current.value = i;
};

const open = async (index = 0) => {
    isOpen.value = true;
    dialog.value?.showModal();
    await nextTick();
    go(index, false);
};
const close = () => dialog.value?.close();

const onScroll = () => {
    const el = track.value;
    if (el?.clientWidth) current.value = Math.round(el.scrollLeft / el.clientWidth);
};
const onKey = (event) => {
    if (event.key === 'ArrowRight') go(current.value + 1);
    if (event.key === 'ArrowLeft') go(current.value - 1);
};

defineExpose({ open, close });
</script>

<template>
    <dialog ref="dialog" class="a-lightbox a-modal" :aria-label="label || ml(S.gallery)" @close="isOpen = false" @keydown="onKey">
        <div ref="track" class="a-lightbox__track" @scroll.passive="onScroll">
            <figure v-for="(image, i) in images" :key="i" class="a-lightbox__slide">
                <img v-if="isOpen" :src="mediaUrl(image.src, 1600)" :alt="image.alt" loading="lazy" decoding="async">
            </figure>
        </div>
        <div class="a-lightbox__bar">
            <p class="a-label a-lightbox__title">{{ label }}</p>
            <button type="button" class="a-lightbox__close" @click="close">{{ ml(S.close) }} <Icon name="close" /></button>
        </div>
        <div class="a-lightbox__foot">
            <p class="a-num a-lightbox__count" aria-live="polite">{{ String(current + 1).padStart(2, '0') }} <span>/ {{ String(images.length).padStart(2, '0') }}</span></p>
            <div class="a-rail__nav">
                <button type="button" class="a-round-btn" :aria-label="ml(S.previous)" @click="go(current - 1)"><Icon name="arrow-left" /></button>
                <button type="button" class="a-round-btn" :aria-label="ml(S.next)" @click="go(current + 1)"><Icon name="arrow" /></button>
            </div>
        </div>
    </dialog>
</template>
