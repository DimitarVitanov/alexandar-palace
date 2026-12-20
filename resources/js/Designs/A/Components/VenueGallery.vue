<script setup>
// Photo grid for a venue's own photographs (often small originals, so the cells stay modest):
// 2 columns on phones, `columns` from 900px, every second photo set lower for a calm rhythm.
// Each photo opens the Lightbox; a "View all photos (n)" button sits below.
//
// <VenueGallery :images="[{ src: 'img/congress/…', alt: '…' }]" :label="t('congress.gallery_title')" ratio="4/3" :columns="4" />
import { computed, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import Icon from './Icon.vue';
import ImageFrame from './ImageFrame.vue';
import Lightbox from './Lightbox.vue';
import { S } from '../lib/strings';

const props = defineProps({
    images: { type: Array, default: () => [] },
    label: { type: String, default: '' },
    ratio: { type: String, default: '4/3' },
    columns: { type: Number, default: 4 },
    stagger: { type: Boolean, default: true },
});

const { ml } = useLocale();
const lightbox = ref(null);
const sizes = computed(() => `(min-width: 900px) ${Math.ceil(100 / props.columns)}vw, 50vw`);
</script>

<template>
    <div v-if="images.length" class="a-vgal" :style="{ '--cols': columns }">
        <ul class="a-vgal__grid" :class="{ 'is-staggered': stagger }">
            <li v-for="(image, i) in images" :key="image.src">
                <button type="button" class="a-vgal__item" :aria-label="`${ml(S.viewPhotos)} — ${image.alt}`" @click="lightbox?.open(i)">
                    <ImageFrame :src="image.src" alt="" :ratio="ratio" :sizes="sizes" :position="image.position || ''" />
                </button>
            </li>
        </ul>
        <div class="a-vgal__foot">
            <button type="button" class="a-link" @click="lightbox?.open(0)">
                <span>{{ ml(S.viewPhotos) }} ({{ images.length }})</span>
                <Icon name="arrow" />
            </button>
        </div>
        <Lightbox ref="lightbox" :images="images" :label="label" />
    </div>
</template>

<style scoped>
.a-vgal__grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); align-items: start; }
.a-vgal__grid.is-staggered > li:nth-child(even) { margin-top: clamp(32px, 6vw, 64px); }
.a-vgal__item { display: block; width: 100%; padding: 0; cursor: zoom-in; text-align: left; }
.a-vgal__item :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.a-vgal__item:hover :deep(.a-frame__layer) { transform: scale(1.04); }
.a-vgal__foot { display: flex; justify-content: flex-end; margin-top: clamp(32px, 4vw, 48px); }
@media (min-width: 900px) {
    .a-vgal__grid { grid-template-columns: repeat(var(--cols, 4), minmax(0, 1fr)); }
    .a-vgal__grid.is-staggered > li:nth-child(even) { margin-top: clamp(48px, 5vw, 96px); }
}
</style>
