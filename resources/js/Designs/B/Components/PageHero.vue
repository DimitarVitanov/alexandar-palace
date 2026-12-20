<script setup>
// Inner-page hero: full-bleed photo (the preloaded LCP image via useHero), a darkened bottom
// and, sitting on it, a small kicker, the page <h1> (Unbounded, sized so its longest word always
// fits) and an optional one-line lead + actions (default slot).
//   <PageHero image="img/library/congress-hall.webp" :title="t('nav.congress')" :eyebrow="…" :lead="…">
//       <Btn … />                    ← default slot: actions under the lead
//   </PageHero>
// `img` overrides the image attributes ({ src, srcset, sizes }) when the page doesn't use the
// server's hero (e.g. Booking switches photos with the selected room).
// `index`, `max`, `minChars`, `minCharsWide` and the `top`/`meta` slots are accepted for
// backwards compatibility but no longer rendered (no numbering or meta chips in heroes).
import { computed } from 'vue';
import { useHero } from '@/composables/useResponsiveImage';
import { asset, plain } from '../composables/useB';

const props = defineProps({
    image: { type: String, default: 'img/about-us-modified.webp' },
    img: { type: Object, default: null },
    alt: { type: String, default: '' },
    pos: { type: String, default: '50% 50%' },
    posMobile: { type: String, default: null },      // object-position below 768px
    title: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    lead: { type: String, default: '' },
    index: { type: String, default: '' },
    size: { type: String, default: 'default' },      // default | tall | short
    max: { type: String, default: '' },
    minChars: { type: Number, default: 8 },
    minCharsWide: { type: Number, default: 11 },
});

const heroImg = useHero();
const attrs = computed(() => (props.img ? { ...props.img, fetchpriority: 'high' } : heroImg(asset(props.image))));
const heading = computed(() => plain(props.title).replace(/\n+/g, ' '));
// Longest word (in characters) caps the font size so it never overflows on a phone
const word = computed(() => Math.max(6, ...heading.value.split(/\s+/).map((w) => w.length)));
const leadText = computed(() => plain(props.lead).replace(/\n+/g, ' '));
</script>

<template>
    <section class="b-phero" :class="size !== 'default' && `b-phero--${size}`">
        <div class="b-phero__media" :style="{ '--pos': pos, '--pos-m': posMobile || pos }">
            <img v-bind="attrs" :alt="alt || heading">
        </div>
        <div class="b-wrap b-phero__inner">
            <p v-if="eyebrow" class="b-phero__eyebrow b-kicker">{{ eyebrow }}</p>
            <h1 class="b-phero__title" :style="{ '--word': word }">{{ heading }}</h1>
            <p v-if="leadText" class="b-phero__lead">{{ leadText }}</p>
            <div v-if="$slots.default" class="b-phero__extra"><slot /></div>
        </div>
    </section>
</template>
