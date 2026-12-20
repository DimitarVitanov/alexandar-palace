<script setup>
// Inner-page hero: full-bleed photo (the preloaded LCP image via useHero), mono meta row,
// eyebrow, optional lead/extra content and a giant FitText <h1> hanging over the bottom edge.
// Follow it with a section that has .b-section--after-hero (or enough top padding).
//   <PageHero image="img/contact_hero.webp" :title="t('home.rooms_title')" :eyebrow="..." :lead="...">
//       <BookingCapsule />            ← default slot: extra content above the title
//       <template #meta>…</template>  ← right side of the top row
//   </PageHero>
// `img` overrides the image attributes ({ src, srcset, sizes }) when the page doesn't use the
// server's hero (e.g. Booking switches photos with the selected room).
import { computed } from 'vue';
import { useHero } from '@/composables/useResponsiveImage';
import FitText from './FitText.vue';
import { asset } from '../composables/useB';

const props = defineProps({
    image: { type: String, default: 'img/contact_hero.webp' },
    img: { type: Object, default: null },
    alt: { type: String, default: '' },
    pos: { type: String, default: '50% 50%' },
    posMobile: { type: String, default: null },      // object-position below 768px
    title: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    lead: { type: String, default: '' },
    index: { type: String, default: '' },
    size: { type: String, default: 'default' },      // default | tall | short
    max: { type: String, default: '11rem' },
    minChars: { type: Number, default: 8 },
    minCharsWide: { type: Number, default: 11 },
});

const heroImg = useHero();
const attrs = computed(() => (props.img ? { ...props.img, fetchpriority: 'high' } : heroImg(asset(props.image))));
</script>

<template>
    <section class="b-phero" :class="size !== 'default' && `b-phero--${size}`">
        <div class="b-phero__media" :style="{ '--pos': pos, '--pos-m': posMobile || pos }">
            <img v-bind="attrs" :alt="alt || title">
        </div>
        <div class="b-phero__top b-wrap b-label">
            <span><slot name="top">{{ index ? `(${index})` : '' }}</slot></span>
            <span><slot name="meta" /></span>
        </div>
        <div class="b-wrap">
            <p v-if="eyebrow" class="b-phero__eyebrow b-label"><span class="b-dot"></span>{{ eyebrow }}</p>
            <p v-if="lead" class="b-phero__lead">{{ lead }}</p>
            <div v-if="$slots.default" class="b-phero__extra"><slot /></div>
            <FitText tag="h1" class="b-phero__title" :text="title" :max="max" :min-chars="minChars" :min-chars-wide="minCharsWide" />
        </div>
    </section>
</template>
