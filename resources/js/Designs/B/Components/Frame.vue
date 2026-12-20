<script setup>
// Below-the-fold image in a fixed aspect-ratio box (no layout shift), lazy + deferred, with
// responsive WebP variants when they exist. Optional clip reveal and scroll parallax.
//   <Frame src="img/about-1.webp" alt="…" ratio="4 / 5" sizes="(min-width: 1024px) 40vw, 100vw" reveal parallax />
//   <Frame :src="room.featured_image" ratio="16 / 9" caption="01" round />
import { computed } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../directives';

const props = defineProps({
    src: { type: String, required: true },
    alt: { type: String, default: '' },
    ratio: { type: String, default: '4 / 3' },
    sizes: { type: String, default: '100vw' },
    pos: { type: String, default: '50% 50%' },
    reveal: { type: Boolean, default: false },
    parallax: { type: Boolean, default: false },
    round: { type: Boolean, default: false },
    caption: { type: String, default: '' },
    delay: { type: Number, default: 0 },
});
const img = computed(() => responsiveImage(props.src, props.sizes));
// Plain numbers ("01") are not shown: no numbering on photos
const showCaption = computed(() => props.caption && !/^\s*\(?\d+\)?\s*$/.test(props.caption));
</script>

<template>
    <figure v-if="reveal" v-reveal="'clip'" class="b-frame" :class="{ 'b-parallax': parallax, 'b-frame--round': round }" :style="{ '--ratio': ratio, '--pos': pos, '--d': delay }">
        <img v-defer loading="lazy" decoding="async" v-bind="img" :alt="alt" width="1200" height="900">
        <figcaption v-if="showCaption" class="b-frame__cap">{{ caption }}</figcaption>
    </figure>
    <figure v-else class="b-frame" :class="{ 'b-parallax': parallax, 'b-frame--round': round }" :style="{ '--ratio': ratio, '--pos': pos }">
        <img v-defer loading="lazy" decoding="async" v-bind="img" :alt="alt" width="1200" height="900">
        <figcaption v-if="showCaption" class="b-frame__cap">{{ caption }}</figcaption>
    </figure>
</template>
