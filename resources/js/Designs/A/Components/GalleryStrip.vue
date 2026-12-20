<script setup>
// Horizontal scroll-snap strip of photos that keep their own shape, opening a Lightbox.
//   <GalleryStrip :photos="['spaRelax', 'tennisCourts', …]" label="Gallery" title="A closer look">
//       <template #actions><Button href="/gallery" variant="link" arrow>…</Button></template>
//   </GalleryStrip>
// `photos` are keys from lib/photos.js, or objects { path, alt }.
import { ref, computed } from 'vue';
import { PHOTOS } from '../lib/photos';
import { img, ratio } from '../lib/media';
import { useLocale } from '@/composables/useLocale';
import Carousel from './Carousel.vue';
import Lightbox from './Lightbox.vue';
import SectionHeading from './SectionHeading.vue';
import Icon from './Icon.vue';

const props = defineProps({
    photos: { type: Array, required: true },
    label: { type: String, default: '' },
    title: { type: String, default: '' },
    text: { type: String, default: '' },
});

const { ml } = useLocale();
const open = ref(null);

const items = computed(() => props.photos.map((p) => {
    const entry = typeof p === 'string' ? PHOTOS[p] : p;
    const alt = typeof entry.alt === 'object' ? ml(entry.alt) : entry.alt || '';
    const r = entry.width ? entry.width / entry.height : ratio(entry.path);
    return {
        ratio: r,
        thumb: { ...img(entry.path, r < 1 ? '(min-width: 1024px) 22vw, 60vw' : '(min-width: 1024px) 45vw, 90vw'), alt },
        full: { ...img(entry.path, '100vw'), alt },
    };
}));
</script>

<template>
    <div class="a-strip">
        <Carousel :label="title || label" item="auto">
            <template #head>
                <SectionHeading :label="label" :title="title" :text="text">
                    <template v-if="$slots.actions" #actions><slot name="actions" /></template>
                </SectionHeading>
            </template>
            <figure v-for="(item, i) in items" :key="i" class="a-carousel__item a-strip__item" :style="{ '--a-ratio': item.ratio }">
                <button type="button" class="a-strip__btn a-zoom" :aria-label="item.thumb.alt" @click="open = i">
                    <img v-defer v-bind="item.thumb" alt="" loading="lazy" decoding="async">
                    <span class="a-strip__expand" aria-hidden="true"><Icon name="expand" :size="18" :stroke="1.3" /></span>
                </button>
            </figure>
        </Carousel>
        <Lightbox v-model="open" :images="items.map((item) => item.full)" />
    </div>
</template>
