<script setup>
// One tile of a .b-bento grid. Photo tiles get a scrim; `tone="sun"` / "bone" / "line" are
// text tiles. Sizes (12-col desktop / 2-col phone): xl 7×2 · lg 5×1 · tall 5×2 · wide 7×1 ·
// sm 4×1 · xs 3×1 (xl, tall, xs span both phone columns). Put grid-auto-flow:dense to work.
//   <div class="b-bento">
//       <BentoTile size="xl" index="01" :title="t('nav.rooms')" href="/rooms" image="img/suites/junior/5.webp" meta="From €80" />
//       <BentoTile size="xs" tone="sun" :title="…"><p>custom content</p></BentoTile>
//   </div>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../directives';
import Icon from './Icon.vue';

const props = defineProps({
    title: { type: String, default: '' },
    text: { type: String, default: '' },
    meta: { type: String, default: '' },
    index: { type: String, default: '' },
    href: { type: String, default: null },
    image: { type: String, default: null },
    pos: { type: String, default: '50% 50%' },
    sizes: { type: String, default: null },
    size: { type: String, default: 'sm' },
    tone: { type: String, default: 'image' },     // image | sun | bone | line
    titleTag: { type: String, default: 'h3' },
    delay: { type: Number, default: 0 },
    icon: { type: String, default: null },        // arrow icon override, e.g. 'phone'
});

const SIZES = { xl: '(min-width: 1024px) 58vw, 100vw', tall: '(min-width: 1024px) 42vw, 100vw', wide: '(min-width: 1024px) 58vw, 50vw', lg: '(min-width: 1024px) 42vw, 50vw', sm: '(min-width: 1024px) 33vw, 50vw', xs: '(min-width: 1024px) 25vw, 100vw' };
const img = computed(() => (props.image ? responsiveImage(props.image, props.sizes || SIZES[props.size] || '50vw') : null));
const external = computed(() => /^(https?:|tel:|mailto:)/.test(props.href || ''));
</script>

<template>
    <component
        :is="href ? (external ? 'a' : Link) : 'div'"
        :href="href || undefined"
        v-reveal="'scale'"
        class="b-tile"
        :class="[`b-tile--${size}`, tone !== 'image' && `b-tile--${tone}`]"
        :style="{ '--d': delay }"
    >
        <div v-if="img" class="b-tile__media" :style="{ '--pos': pos }">
            <img v-defer loading="lazy" decoding="async" v-bind="img" alt="" width="800" height="600">
        </div>
        <div class="b-tile__top">
            <span v-if="index" :class="img ? 'b-chip b-chip--glass' : 'b-index'">{{ index }}</span>
            <span v-else></span>
            <span v-if="href" class="b-tile__go"><Icon :name="icon || (external ? 'arrow-up-right' : 'arrow-right')" /></span>
        </div>
        <slot />
        <div v-if="title || meta || text" class="b-tile__bottom">
            <span v-if="meta" class="b-chip" :class="tone === 'image' ? 'b-chip--glass' : ''">{{ meta }}</span>
            <component :is="titleTag" v-if="title" class="b-tile__title">{{ title }}</component>
            <p v-if="text" class="b-tile__text">{{ text }}</p>
        </div>
    </component>
</template>
