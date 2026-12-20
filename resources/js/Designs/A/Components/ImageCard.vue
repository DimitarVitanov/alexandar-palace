<script setup>
// Tall photo card with a title overlay (experiences, venues, spa treatments…).
// The photo zooms and the gold line grows on hover; the whole card is one link.
//   <ImageCard :image="photo('terrace', '(min-width: 1024px) 33vw, 80vw')" label="Dining"
//              title="Restaurant & terrace" text="…" href="/restaurant" :link-label="copy.discover" />
// `image` is an attribute object for the <img> ({ src, srcset, sizes, alt }), e.g. from usePhotos().
import { Link } from '@inertiajs/vue3';
import Icon from './Icon.vue';

defineProps({
    image: { type: Object, required: true },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    href: { type: String, default: '' },
    linkLabel: { type: String, default: '' },
    ratio: { type: String, default: '3 / 4' },
    as: { type: String, default: 'h3' },
    position: { type: String, default: '' },
});
</script>

<template>
    <article class="a-image-card" :style="{ '--a-ratio': ratio }">
        <div class="a-image-card__media a-zoom">
            <img v-defer v-bind="image" :style="position ? { objectPosition: position } : null" loading="lazy" decoding="async">
        </div>
        <div class="a-image-card__shade" aria-hidden="true"></div>
        <div class="a-image-card__body">
            <p v-if="label" class="a-label a-label--light">{{ label }}</p>
            <component :is="as" class="a-image-card__title">
                <Link v-if="href" :href="href" class="a-stretched">{{ title }}</Link>
                <template v-else>{{ title }}</template>
            </component>
            <p v-if="text" class="a-image-card__text">{{ text }}</p>
            <span v-if="href && linkLabel" class="a-image-card__link" aria-hidden="true"><span class="a-image-card__rule"></span>{{ linkLabel }} <Icon name="arrow-right" :size="16" :stroke="1.3" /></span>
        </div>
    </article>
</template>
