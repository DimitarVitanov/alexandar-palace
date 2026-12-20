<script setup>
// Full-screen image viewer on a modal <dialog> (Esc closes, focus is kept inside).
// v-model is the open image index (null = closed). Arrow keys / buttons / swipe navigate.
//   <Lightbox v-model="lightbox" :images="room.gallery_images.map((p) => ({ src: p, alt: room.name }))" />
import { computed, nextTick, ref, watch } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB, pad } from '../composables/useB';
import Icon from './Icon.vue';

const props = defineProps({
    images: { type: Array, default: () => [] },   // [{ src, alt }]
    modelValue: { type: Number, default: null },
});
const emit = defineEmits(['update:modelValue']);

const { L } = useB();
const dialog = ref(null);
const current = computed(() => props.images[props.modelValue ?? 0]);
const img = computed(() => (current.value ? responsiveImage(current.value.src, '100vw') : {}));

const close = () => emit('update:modelValue', null);
const go = (dir) => emit('update:modelValue', (props.modelValue + dir + props.images.length) % props.images.length);

watch(() => props.modelValue, async (value) => {
    await nextTick();
    const el = dialog.value;
    if (!el) return;
    if (value !== null && !el.open) el.showModal();
    if (value === null && el.open) el.close();
});

const onKey = (e) => {
    if (e.key === 'ArrowRight') go(1);
    if (e.key === 'ArrowLeft') go(-1);
};
let x0 = null;
const onTouchStart = (e) => { x0 = e.touches[0].clientX; };
const onTouchEnd = (e) => {
    if (x0 === null) return;
    const dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
    x0 = null;
};
</script>

<template>
    <dialog ref="dialog" class="b-lightbox" :aria-label="current?.alt || L.photo" @close="modelValue !== null && close()" @keydown="onKey" @touchstart.passive="onTouchStart" @touchend="onTouchEnd">
        <div class="b-lightbox__bar">
            <span class="b-label">{{ pad((modelValue ?? 0) + 1) }} / {{ pad(images.length) }}</span>
            <button type="button" class="b-icon-btn" :aria-label="L.close" autofocus @click="close"><Icon name="close" /></button>
        </div>
        <div class="b-lightbox__stage" @click.self="close">
            <img v-if="current" :key="current.src" v-bind="img" :alt="current.alt" decoding="async">
        </div>
        <div v-if="images.length > 1" class="b-lightbox__nav">
            <button type="button" class="b-icon-btn" :aria-label="L.previous" @click="go(-1)"><Icon name="arrow-left" /></button>
            <button type="button" class="b-icon-btn" :aria-label="L.next" @click="go(1)"><Icon name="arrow-right" /></button>
        </div>
    </dialog>
</template>
