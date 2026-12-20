<script setup>
// Small-photo gallery for venue pages with the full-screen Lightbox.
// layout "grid": tiles in a grid (`cols` from 1024px, 2 on phones; `stagger` offsets every
// other column). layout "rail": a full-bleed scroll-snap rail (place it outside .b-wrap).
// The venue photos are small originals (≈400px), so tiles stay small enough to look sharp.
//   <VenueGallery :images="[{ src: 'img/congress/…jpg', alt: '…' }]" cols="4" />
import { ref } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB, pad } from '../composables/useB';
import { vReveal } from '../directives';
import Rail from './Rail.vue';
import Lightbox from './Lightbox.vue';
import Icon from './Icon.vue';

defineProps({
    images: { type: Array, default: () => [] },   // [{ src, alt }]
    layout: { type: String, default: 'grid' },    // grid | rail
    cols: { type: [Number, String], default: 4 },
    ratio: { type: String, default: '4 / 3' },
    stagger: { type: Boolean, default: false },
    label: { type: String, default: '' },
    sizes: { type: String, default: '(min-width: 1024px) 25vw, 50vw' },
});

const { L } = useB();
const open = ref(null);
</script>

<template>
    <div class="b-vgal" :class="[`b-vgal--${layout}`, { 'b-vgal--stagger': stagger }]" :style="{ '--cols': cols, '--ratio': ratio }">
        <ul v-if="layout === 'grid'" class="b-vgal__grid" :aria-label="label || undefined">
            <li v-for="(image, i) in images" :key="image.src" v-reveal="'clip'" :style="{ '--d': i % 4 }">
                <button type="button" class="b-vgal__btn" :aria-label="`${L.openGallery}: ${image.alt}`" @click="open = i">
                    <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(image.src, sizes)" :alt="image.alt" width="400" height="300">
                    <span class="b-chip b-chip--glass">{{ pad(i + 1) }}</span>
                    <span class="b-vgal__zoom"><Icon name="expand" /></span>
                </button>
            </li>
        </ul>
        <Rail v-else :label="label" item-width="min(76%, 340px)">
            <li v-for="(image, i) in images" :key="image.src" class="b-vgal__item">
                <button type="button" class="b-vgal__btn" :aria-label="`${L.openGallery}: ${image.alt}`" @click="open = i">
                    <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(image.src, sizes)" :alt="image.alt" width="400" height="340">
                    <span class="b-chip b-chip--glass">{{ pad(i + 1) }} / {{ pad(images.length) }}</span>
                    <span class="b-vgal__zoom"><Icon name="expand" /></span>
                </button>
            </li>
        </Rail>
        <Lightbox v-model="open" :images="images" />
    </div>
</template>

<style>
.b-vgal__grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); }
@media (min-width: 768px) { .b-vgal__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1024px) { .b-vgal__grid { grid-template-columns: repeat(var(--cols), minmax(0, 1fr)); } }
.b-vgal--stagger .b-vgal__grid { padding-bottom: clamp(24px, 4vw, 64px); }
.b-vgal--stagger .b-vgal__grid > li:nth-child(even) { translate: 0 clamp(24px, 4vw, 64px); }
.b-vgal__btn {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: var(--ratio, 4 / 3);
    overflow: hidden;
    border-radius: var(--b-r-sm);
    background: var(--b-surface);
    cursor: zoom-in;
}
.b-vgal__btn img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out), filter var(--b-dur) var(--b-ease); }
.b-vgal__btn .b-chip { position: absolute; left: 10px; top: 10px; }
.b-vgal__zoom {
    position: absolute;
    right: 10px;
    bottom: 10px;
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--b-bone);
    color: var(--b-night);
    transform: scale(0.6);
    opacity: 0;
    transition: transform var(--b-dur) var(--b-ease), opacity var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease);
}
.b-vgal__zoom svg { width: 17px; height: 17px; }
@media (hover: none) { .b-vgal__zoom { transform: none; opacity: 1; } }
@media (hover: hover) {
    .b-vgal__btn:hover img { transform: scale(1.06); }
    .b-vgal__btn:hover .b-vgal__zoom,
    .b-vgal__btn:focus-visible .b-vgal__zoom { transform: none; opacity: 1; background: var(--b-sun); }
}
.b-vgal--rail .b-vgal__btn { aspect-ratio: 400 / 340; }
</style>
