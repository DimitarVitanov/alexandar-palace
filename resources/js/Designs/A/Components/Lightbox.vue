<script setup>
// Full-screen photo viewer. v-model is the open index (null = closed).
//   <Lightbox v-model="open" :images="[{ src, srcset, sizes, alt }, …]" />
// Keyboard: Esc closes, ← → browse. Swipe on touch screens. Focus returns to the opener.
import { ref, computed, watch, onUnmounted, nextTick } from 'vue';
import { useCopy } from '../lib/copy';
import Icon from './Icon.vue';

const props = defineProps({
    images: { type: Array, default: () => [] },
    modelValue: { type: Number, default: null },
});
const emit = defineEmits(['update:modelValue']);

const copy = useCopy();
const dialog = ref(null);
const isOpen = computed(() => props.modelValue !== null && props.modelValue >= 0 && props.images.length > 0);
const index = computed(() => (isOpen.value ? props.modelValue % props.images.length : 0));
const current = computed(() => props.images[index.value] || {});
let opener = null;

const close = () => emit('update:modelValue', null);
const go = (dir) => emit('update:modelValue', (index.value + dir + props.images.length) % props.images.length);

const onKey = (e) => {
    if (!isOpen.value) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowRight') go(1);
    else if (e.key === 'ArrowLeft') go(-1);
    else if (e.key === 'Tab' && dialog.value) {
        const items = [...dialog.value.querySelectorAll('button')];
        const first = items[0];
        const last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
};

let touchX = null;
const onTouchStart = (e) => { touchX = e.touches[0].clientX; };
const onTouchEnd = (e) => {
    if (touchX === null) return;
    const dx = e.changedTouches[0].clientX - touchX;
    if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
    touchX = null;
};

watch(isOpen, async (open) => {
    document.documentElement.classList.toggle('a-no-scroll', open);
    if (open) {
        opener = document.activeElement;
        document.addEventListener('keydown', onKey);
        await nextTick();
        dialog.value?.querySelector('.a-lightbox__close')?.focus();
    } else {
        document.removeEventListener('keydown', onKey);
        opener?.focus?.();
    }
});

onUnmounted(() => {
    document.removeEventListener('keydown', onKey);
    document.documentElement.classList.remove('a-no-scroll');
});
</script>

<template>
    <Teleport to="body">
        <Transition name="a-fade">
            <div v-if="isOpen" ref="dialog" class="a-lightbox" role="dialog" aria-modal="true" :aria-label="current.alt || 'Gallery'" @click.self="close" @touchstart.passive="onTouchStart" @touchend="onTouchEnd">
                <button type="button" class="a-lightbox__close" :aria-label="copy.close" @click="close"><Icon name="close" :size="26" :stroke="1.2" /></button>
                <button v-if="images.length > 1" type="button" class="a-lightbox__nav a-lightbox__nav--prev" :aria-label="copy.previous" @click="go(-1)"><Icon name="arrow-left" :size="24" :stroke="1.2" /></button>
                <figure class="a-lightbox__figure">
                    <img :key="current.src" class="a-lightbox__img" :src="current.src" :srcset="current.srcset" :sizes="current.srcset ? '100vw' : undefined" :alt="current.alt || ''" decoding="async">
                    <figcaption class="a-lightbox__caption">
                        <span>{{ current.alt }}</span>
                        <span class="a-lightbox__count">{{ index + 1 }} / {{ images.length }}</span>
                    </figcaption>
                </figure>
                <button v-if="images.length > 1" type="button" class="a-lightbox__nav a-lightbox__nav--next" :aria-label="copy.next" @click="go(1)"><Icon name="arrow-right" :size="24" :stroke="1.2" /></button>
            </div>
        </Transition>
    </Teleport>
</template>
