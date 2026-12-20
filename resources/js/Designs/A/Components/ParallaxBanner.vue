<script setup>
// Full-width photo banner with a dark gradient, gold label, serif heading, a short line and
// actions. The photo drifts slowly as the banner crosses the screen (CSS scroll-driven
// animation where supported, static elsewhere and with reduced motion).
//   <ParallaxBanner :image="photo('spaCascade')" label="Spa & wellness" title="…" text="…">
//       <Button href="/amenities" variant="light" arrow>…</Button>
//   </ParallaxBanner>
defineProps({
    image: { type: Object, required: true }, // <img> attributes incl. alt (usePhotos / img())
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    align: { type: String, default: 'left' }, // left | center
    as: { type: String, default: 'h2' },
    position: { type: String, default: '' },
});
</script>

<template>
    <section class="a-banner" :class="`a-banner--${align}`">
        <div class="a-banner__media">
            <img v-defer v-bind="image" class="a-banner__img" :style="position ? { objectPosition: position } : null" loading="lazy" decoding="async">
        </div>
        <div class="a-banner__shade" aria-hidden="true"></div>
        <div class="a-container a-banner__inner">
            <div class="a-banner__content">
                <p v-if="label" class="a-label a-label--light">{{ label }}</p>
                <component :is="as" class="a-banner__title">{{ title }}</component>
                <span class="a-rule a-rule--gold" aria-hidden="true"></span>
                <p v-if="text" class="a-banner__text">{{ text }}</p>
                <div v-if="$slots.default" class="a-banner__actions"><slot /></div>
            </div>
        </div>
    </section>
</template>
