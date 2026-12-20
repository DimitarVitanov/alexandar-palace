<script setup>
// Thin long arrow used by sliders, the lightbox and the newsletter button.
defineProps({ dir: { type: String, default: 'right' } });
</script>

<template>
    <svg viewBox="0 0 40 12" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
        <path v-if="dir === 'left'" d="M40 6H1M6.5 0.5 1 6l5.5 5.5" />
        <path v-else d="M0 6h39M33.5 0.5 39 6l-5.5 5.5" />
    </svg>
</template>
