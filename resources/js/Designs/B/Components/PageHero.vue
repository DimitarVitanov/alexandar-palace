<script setup>
// Full-screen photo hero with the page title centred (the page's H1).
// `image` is the <img> attribute object: pass useHero()(fallback) for the server-preloaded LCP image
// (painted at once, never lazy), or responsiveImage(path, '100vw').
import ScrollHint from './ScrollHint.vue';

defineProps({
    image: { type: Object, required: true }, // { src, srcset?, sizes?, fetchpriority? }
    alt: { type: String, default: '' },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    size: { type: String, default: 'full' }, // full (100svh) | tall (84svh)
    position: { type: String, default: '' }, // object-position (desktop)
    mobilePosition: { type: String, default: '' }, // object-position (phones)
    caption: { type: String, default: '' }, // small credit line, bottom-left (desktop)
    kenburns: { type: Boolean, default: true },
    scrollHint: { type: Boolean, default: true },
});
</script>

<template>
    <section class="b-hero" :class="{ 'b-hero--tall': size === 'tall' }"
             :style="{ '--b-pos': position || undefined, '--b-pos-m': mobilePosition || undefined }">
        <div class="b-hero__media">
            <img v-bind="image" :alt="alt" class="b-hero__img" :class="{ 'b-kenburns': kenburns }" fetchpriority="high" decoding="async">
        </div>
        <div class="b-hero__shade" aria-hidden="true"></div>
        <div class="b-hero__content">
            <p v-if="label || $slots.label" class="b-label b-label--ink"><slot name="label">{{ label }}</slot></p>
            <h1 class="b-h1">{{ title }}</h1>
            <span class="b-rule" aria-hidden="true"></span>
            <p v-if="text" class="b-hero__text">{{ text }}</p>
            <div v-if="$slots.default" class="b-hero__actions"><slot /></div>
        </div>
        <p v-if="caption" class="b-hero__caption" aria-hidden="true">{{ caption }}</p>
        <ScrollHint v-if="scrollHint && size === 'full'" />
    </section>
</template>
