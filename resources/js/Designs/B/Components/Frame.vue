<script setup>
// Image in a fixed-ratio box (no layout shift). Lazy + deferred until the page has loaded,
// unless `eager`. `zoom`: slow scale as it scrolls through; `reveal`: curtain reveal on entry.
import { computed } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { asset } from '../lib';

const props = defineProps({
    src: { type: String, required: true }, // path under /assets/paradise (or absolute)
    alt: { type: String, default: '' },
    sizes: { type: String, default: '100vw' },
    ratio: { type: String, default: '' }, // e.g. "3 / 2"; or size the box with CSS
    position: { type: String, default: '' },
    zoom: { type: Boolean, default: false },
    reveal: { type: Boolean, default: false },
    eager: { type: Boolean, default: false },
    width: { type: [Number, String], default: 1600 },
    height: { type: [Number, String], default: 1067 },
});

const img = computed(() => {
    const r = responsiveImage(props.src, props.sizes);
    return r.srcset ? r : { src: asset(props.src) };
});
</script>

<template>
    <figure v-reveal class="b-frame" :class="{ 'b-frame--zoom': zoom, 'b-clip': reveal }"
            :style="{ aspectRatio: ratio || undefined, '--b-pos': position || undefined }">
        <img v-if="eager" v-bind="img" :alt="alt" :width="width" :height="height" decoding="async">
        <img v-else v-defer v-bind="img" :alt="alt" :width="width" :height="height" loading="lazy" decoding="async">
        <slot />
    </figure>
</template>
