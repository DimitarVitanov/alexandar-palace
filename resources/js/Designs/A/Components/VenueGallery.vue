<script setup>
// Grid of small venue photos (the 400–500px congress / celebration / dessert pictures) that
// opens the Lightbox. Tiles never grow beyond a photo's own pixel width, so nothing is
// upscaled; the Lightbox also shows them at their natural size.
//   <VenueGallery :photos="[{ path: 'img/congress/x-400x300.jpg', width: 400, height: 300, alt: '…' }]" :columns="4" />
import { ref, computed } from 'vue';
import { asset } from '../lib/media';
import Lightbox from './Lightbox.vue';
import Icon from './Icon.vue';
import { vReveal } from '../lib/reveal';

const props = defineProps({
    photos: { type: Array, default: () => [] }, // [{ path, width, height, alt }]
    columns: { type: Number, default: 4 }, // per row on desktop (2 on phones, 3 on tablets)
});

const open = ref(null);
const items = computed(() => props.photos.filter((p) => p && p.path).map((p) => ({
    ...p,
    src: asset(p.path),
    ratio: `${p.width || 4} / ${p.height || 3}`,
})));
const full = computed(() => items.value.map((p) => ({ src: p.src, alt: p.alt || '' })));
</script>

<template>
    <ul v-if="items.length" class="a-vgallery" :style="{ '--a-vg-cols': columns }">
        <li v-for="(p, i) in items" :key="p.path" class="a-vgallery__item" v-reveal="i % columns">
            <button
                type="button"
                class="a-vgallery__btn"
                :style="{ aspectRatio: p.ratio, maxWidth: p.width ? `${p.width}px` : null }"
                :aria-label="p.alt"
                @click="open = i"
            >
                <img v-defer :src="p.src" alt="" :width="p.width" :height="p.height" loading="lazy" decoding="async">
                <span class="a-vgallery__expand" aria-hidden="true"><Icon name="expand" :size="18" :stroke="1.3" /></span>
            </button>
        </li>
    </ul>
    <Lightbox v-model="open" :images="full" />
</template>
