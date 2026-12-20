<script setup>
// Full-screen photo viewer for the Gallery on a native modal <dialog> (no library): Esc closes,
// ←/→ (and Home/End) navigate, swipe on touch, counter + progress, caption, and the
// neighbouring photos are preloaded so paging feels instant. v-model = open index (null = closed).
//   <GalleryLightbox v-model="open" :images="[{ full: { src, srcset, sizes }, alt, caption, meta }]" />
import { computed, nextTick, ref, watch } from 'vue';
import { useB, pad } from '../composables/useB';
import Icon from './Icon.vue';

const props = defineProps({
    images: { type: Array, default: () => [] },
    modelValue: { type: Number, default: null },
});
const emit = defineEmits(['update:modelValue']);

const { L } = useB();
const dialog = ref(null);
const count = computed(() => props.images.length);
const index = computed(() => Math.min(Math.max(props.modelValue ?? 0, 0), Math.max(count.value - 1, 0)));
const current = computed(() => props.images[index.value]);
const loaded = ref(false);
const dir = ref(0);

const preload = (i) => {
    [i + 1, i - 1].forEach((j) => {
        const item = props.images[(j + count.value) % count.value];
        if (!item?.full?.src) return;
        const img = new Image();
        img.decoding = 'async';
        if (item.full.sizes) img.sizes = item.full.sizes;
        if (item.full.srcset) img.srcset = item.full.srcset;
        img.src = item.full.src;
    });
};

watch(() => props.modelValue, async (value) => {
    await nextTick();
    const el = dialog.value;
    if (!el) return;
    if (value !== null && value !== undefined) {
        if (!el.open) {
            dir.value = 0;
            el.showModal();
        }
        preload(value);
    } else if (el.open) {
        el.close();
    }
});
watch(() => current.value?.full?.src, () => { loaded.value = false; });

const close = () => emit('update:modelValue', null);
const go = (step) => {
    if (count.value < 2) return;
    dir.value = step;
    emit('update:modelValue', (index.value + step + count.value) % count.value);
};
const onKey = (e) => {
    if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
    if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
    if (e.key === 'Home') { e.preventDefault(); emit('update:modelValue', 0); }
    if (e.key === 'End') { e.preventDefault(); emit('update:modelValue', count.value - 1); }
};
let x0 = null;
let y0 = null;
const onTouchStart = (e) => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; };
const onTouchEnd = (e) => {
    if (x0 === null) return;
    const dx = e.changedTouches[0].clientX - x0;
    const dy = e.changedTouches[0].clientY - y0;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) go(dx < 0 ? 1 : -1);
    else if (dy > 90 && Math.abs(dy) > Math.abs(dx) * 1.5) close();   // swipe down closes
    x0 = null;
};
</script>

<template>
    <dialog
        ref="dialog"
        class="b-lightbox b-glb"
        :aria-label="current?.alt || L.photo"
        @close="modelValue !== null && close()"
        @keydown="onKey"
        @touchstart.passive="onTouchStart"
        @touchend="onTouchEnd"
    >
        <div class="b-glb__bar">
            <p class="b-label b-glb__count" aria-live="polite"><span class="b-index">{{ pad(index + 1) }}</span> / {{ pad(count) }}</p>
            <div class="b-glb__progress" aria-hidden="true"><span :style="{ transform: `scaleX(${count ? (index + 1) / count : 0})` }"></span></div>
            <button type="button" class="b-icon-btn" :aria-label="L.close" autofocus @click="close"><Icon name="close" /></button>
        </div>
        <div class="b-glb__stage" @click.self="close">
            <img
                v-if="current?.full?.src"
                :key="current.full.src"
                v-bind="current.full"
                :alt="current.alt"
                decoding="async"
                :class="{ 'is-loaded': loaded }"
                :style="{ '--dir': dir }"
                @load="loaded = true"
                @error="loaded = true"
            >
            <Icon v-if="!loaded" name="loader" class="b-glb__spin" />
        </div>
        <div v-if="current?.caption || current?.meta" class="b-glb__cap">
            <span v-if="current.meta" class="b-label b-glb__meta">{{ current.meta }}</span>
            <span v-if="current.caption" class="b-glb__text">{{ current.caption }}</span>
        </div>
        <div v-if="count > 1" class="b-lightbox__nav b-glb__nav">
            <button type="button" class="b-icon-btn" :aria-label="L.previous" @click="go(-1)"><Icon name="arrow-left" /></button>
            <button type="button" class="b-icon-btn" :aria-label="L.next" @click="go(1)"><Icon name="arrow-right" /></button>
        </div>
    </dialog>
</template>

<style>
.b-glb { overscroll-behavior: contain; background: #0a0a09; }
.b-glb__bar { position: absolute; inset: 0 0 auto; z-index: 2; display: flex; align-items: center; gap: clamp(14px, 2vw, 28px); height: 72px; padding-inline: var(--b-gutter); }
.b-glb__count { flex: none; color: var(--b-muted); }
.b-glb__progress { position: relative; flex: 1; height: 1px; overflow: hidden; background: rgba(238, 233, 223, 0.16); }
.b-glb__progress span { position: absolute; inset: 0; background: var(--b-sun); transform-origin: 0 50%; transition: transform var(--b-dur) var(--b-ease); }
.b-glb__stage { position: absolute; inset: 72px 0 150px; display: grid; place-items: center; padding-inline: var(--b-gutter); }
@media (min-width: 1024px) { .b-glb__stage { inset: 72px 96px 112px; } }
.b-glb__stage img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: var(--b-r-xs);
    opacity: 0;
}
.b-glb__stage img.is-loaded { opacity: 1; animation: b-glb-in 520ms var(--b-ease-out); }
@keyframes b-glb-in { from { opacity: 0; transform: translateX(calc(var(--dir, 0) * 48px)) scale(0.985); } }
.b-glb__spin { position: absolute; width: 28px; height: 28px; color: var(--b-sun); animation: b-spin 1s linear infinite; }
.b-glb__cap {
    position: absolute;
    left: var(--b-gutter);
    right: var(--b-gutter);
    bottom: 84px;
    display: grid;
    justify-items: center;
    gap: 6px;
    text-align: center;
}
@media (min-width: 1024px) { .b-glb__cap { bottom: 30px; } }
.b-glb__meta { color: var(--b-sun); }
.b-glb__text { max-width: 60ch; font-size: 0.9375rem; line-height: 1.45; color: var(--b-fg-soft, #cfcac0); }
.b-glb__nav .b-icon-btn { background: rgba(15, 15, 14, 0.55); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
@media (hover: hover) { .b-glb__nav .b-icon-btn:hover { background: var(--b-sun); border-color: var(--b-sun); color: var(--b-night); } }
</style>
