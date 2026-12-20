<script setup>
// Small venue photos (the 400–500px originals of the congress, celebrations and tennis-restaurant
// galleries), always shown at their own size or smaller, never enlarged.
//   layout="rail" (default): a filmstrip in a Rail (swipe, drag, arrows) running off the screen edge.
//   layout="wall": an even full-bleed grid, `columns` across on desktop (2 on phones and tablets);
//                  the wall is capped at columns × width, so tiles never grow past the originals.
//   <PhotoStrip :label="…" :images="[{ src: 'img/congress/a-400x300.jpg', alt: '…' }]" :width="400" :height="300" />
import Rail from './Rail.vue';
import { vReveal } from '../reveal';
import { asset } from '../lib';

defineProps({
    label: { type: String, required: true }, // accessible name of the list
    images: { type: Array, default: () => [] }, // [{ src, alt }] (src: path under /assets/paradise)
    width: { type: Number, default: 400 }, // the originals' size in px
    height: { type: Number, default: 300 },
    layout: { type: String, default: 'rail' }, // rail | wall
    columns: { type: Number, default: 4 }, // wall: columns on desktop
});
</script>

<template>
    <template v-if="images.length">
        <ul v-if="layout === 'wall'" v-reveal class="b-wall b-stagger" :aria-label="label"
            :style="{ '--b-strip-w': `${width}px`, '--b-wall-cols': columns }">
            <li v-for="image in images" :key="image.src" :style="{ aspectRatio: `${width} / ${height}` }">
                <img v-defer :src="asset(image.src)" :alt="image.alt" :width="width" :height="height" loading="lazy" decoding="async">
            </li>
        </ul>
        <Rail v-else :label="label">
            <li v-for="image in images" :key="image.src" class="b-strip"
                :style="{ '--b-strip-w': `${width}px`, aspectRatio: `${width} / ${height}` }">
                <img v-defer :src="asset(image.src)" :alt="image.alt" :width="width" :height="height" loading="lazy" decoding="async">
            </li>
        </Rail>
    </template>
</template>
