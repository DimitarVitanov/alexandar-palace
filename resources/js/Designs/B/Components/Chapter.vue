<script setup>
// A home "chapter": full-bleed 100svh photo, dark gradient, small label, title, one line, link(s).
// The photo zooms in slowly as it scrolls past (scroll-driven animation, IntersectionObserver fallback).
import { computed } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Button from './Button.vue';
import { vReveal } from '../reveal';

const props = defineProps({
    image: { type: String, required: true }, // path under /assets/paradise
    alt: { type: String, default: '' },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    links: { type: Array, default: () => [] }, // [{ href, label }]
    align: { type: String, default: 'left' }, // left | center | right | split (portrait photo right, text left); phones: bottom-left
    position: { type: String, default: '' }, // object-position desktop
    mobilePosition: { type: String, default: '' }, // object-position phones
    level: { type: Number, default: 2 },
});

const img = computed(() => responsiveImage(props.image, '100vw'));
</script>

<template>
    <section v-reveal class="b-chapter" :class="`b-chapter--${align}`"
             :style="{ '--b-pos': position || undefined, '--b-pos-m': mobilePosition || undefined }">
        <div class="b-chapter__media">
            <img v-defer v-bind="img" :alt="alt" class="b-chapter__img" width="1920" height="1280" loading="lazy" decoding="async">
        </div>
        <div class="b-chapter__shade" aria-hidden="true"></div>
        <div v-reveal class="b-chapter__content b-stagger">
            <p v-if="label" class="b-label">{{ label }}</p>
            <component :is="`h${level}`" class="b-h2">{{ title }}</component>
            <span class="b-rule" aria-hidden="true"></span>
            <p v-if="text" class="b-chapter__text">{{ text }}</p>
            <div v-if="links.length" class="b-chapter__links b-actions">
                <Button v-for="link in links" :key="link.href" :href="link.href" variant="link">{{ link.label }}</Button>
            </div>
            <slot />
        </div>
    </section>
</template>
