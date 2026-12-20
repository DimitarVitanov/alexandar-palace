<script setup>
// Full-screen photo viewer. v-model:index (null = closed). Esc closes, ←/→ and swipe browse.
// Teleported to <body>, so its root carries .b-site for the design's tokens.
import { ref, computed, watch, nextTick, onUnmounted } from 'vue';
import Arrow from './Arrow.vue';
import { useB, asset } from '../lib';

const props = defineProps({
    images: { type: Array, default: () => [] }, // [{ src, alt }] (src: path under /assets/paradise)
    index: { type: Number, default: null },
});
const emit = defineEmits(['update:index']);
const { s } = useB();

const open = computed(() => props.index !== null && props.index >= 0 && props.images.length > 0);
const current = computed(() => props.images[props.index] || null);
const closeBtn = ref(null);
let opener = null;

const go = (delta) => emit('update:index', (props.index + delta + props.images.length) % props.images.length);
const close = () => emit('update:index', null);

const onKey = (e) => {
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowRight') go(1);
    else if (e.key === 'ArrowLeft') go(-1);
};

let startX = null;
const onTouchStart = (e) => { startX = e.touches[0].clientX; };
const onTouchEnd = (e) => {
    if (startX === null) return;
    const dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
    startX = null;
};

watch(open, async (isOpen) => {
    document.documentElement.classList.toggle('b-lock', isOpen);
    if (isOpen) {
        opener = document.activeElement;
        document.addEventListener('keydown', onKey);
        await nextTick();
        closeBtn.value?.focus();
    } else {
        document.removeEventListener('keydown', onKey);
        opener?.focus?.();
    }
});
onUnmounted(() => {
    document.removeEventListener('keydown', onKey);
    if (open.value) document.documentElement.classList.remove('b-lock');
});
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="b-site b-lightbox" role="dialog" aria-modal="true" :aria-label="s.gallery">
            <div class="b-lightbox__bar">
                <span aria-live="polite">{{ index + 1 }} / {{ images.length }}</span>
                <button ref="closeBtn" type="button" class="b-lightbox__close" @click="close">{{ s.close }} <span aria-hidden="true">×</span></button>
            </div>
            <div class="b-lightbox__stage" @click.self="close" @touchstart.passive="onTouchStart" @touchend="onTouchEnd">
                <img :key="current.src" :src="asset(current.src)" :alt="current.alt" class="b-lightbox__img" decoding="async">
            </div>
            <div v-if="images.length > 1" class="b-lightbox__nav">
                <button type="button" class="b-arrow b-arrow--prev" :aria-label="s.prev" @click="go(-1)"><Arrow dir="left" /></button>
                <button type="button" class="b-arrow b-arrow--next" :aria-label="s.next" @click="go(1)"><Arrow /></button>
            </div>
        </div>
    </Teleport>
</template>
