<script setup>
// Inner page hero: full-width photo (the server-preloaded LCP image), dark gradient,
// breadcrumb, gold label, centred H1 and an optional sub-line.
//
//   <PageHero image="img/library/suite-presidential-living.webp" :alt="…" label="Accommodation"
//             :title="t('home.rooms_title')" text="…" :crumbs="[{ label: 'Rooms & suites' }]" />
//
// `image` must be the photo configured for this page in config/designs.php (heroes.a) or,
// for record pages, the record's own photo: it is only the fallback for client-side visits.
// size: tall (70vh, default) | medium (56vh, for form pages). Slot #after sits on the hero's
// bottom edge (e.g. a BookingBar or a facts card with class a-overlap).
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useHeroImage, img } from '../lib/media';
import { useCopy } from '../lib/copy';

const props = defineProps({
    image: { type: String, required: true },
    alt: { type: String, default: '' },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    crumbs: { type: Array, default: () => [] }, // [{ label, href? }] after "Home"
    size: { type: String, default: 'tall' },
    position: { type: String, default: '' }, // object-position of the photo, e.g. "50% 70%"
    overlap: { type: Boolean, default: true }, // false when nothing overlaps the hero's bottom edge
    // false when `image` is not the photo the server preloaded (e.g. a record whose own photo is a
    // placeholder and was swapped for a library photo): then the preloaded `lcp` is ignored
    preloaded: { type: Boolean, default: true },
});

const hero = useHeroImage();
const copy = useCopy();
const attrs = computed(() => (props.preloaded ? hero(props.image) : { ...img(props.image, '100vw'), fetchpriority: 'high' }));
</script>

<template>
    <section class="a-hero a-hero--page" :class="[`a-hero--${size}`, { 'a-hero--no-overlap': !overlap }]">
        <div class="a-hero__media">
            <div class="a-hero__slide is-active">
                <img class="a-hero__img" v-bind="attrs" :alt="alt" :style="position ? { objectPosition: position } : null" decoding="async">
            </div>
        </div>
        <div class="a-hero__shade" aria-hidden="true"></div>
        <div class="a-hero__content">
            <nav v-if="crumbs.length" class="a-crumbs" aria-label="Breadcrumb">
                <ol>
                    <li><Link href="/">{{ copy.home }}</Link></li>
                    <li v-for="(crumb, i) in crumbs" :key="i">
                        <Link v-if="crumb.href" :href="crumb.href">{{ crumb.label }}</Link>
                        <span v-else aria-current="page">{{ crumb.label }}</span>
                    </li>
                </ol>
            </nav>
            <p v-if="label" class="a-label a-label--light a-hero__label">{{ label }}</p>
            <h1 class="a-hero__title">{{ title }}</h1>
            <p v-if="text" class="a-hero__text">{{ text }}</p>
            <div v-if="$slots.default" class="a-hero__actions"><slot /></div>
        </div>
    </section>
    <slot name="after" />
</template>
