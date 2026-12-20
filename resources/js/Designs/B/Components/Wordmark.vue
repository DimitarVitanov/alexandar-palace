<script setup>
// Typographic logo (B): the site name (Admin → Settings) over "Hotel · Skopje".
import { useB } from '../lib';

defineProps({
    size: { type: String, default: 'sm' }, // sm (header) | lg (footer)
    place: { type: Boolean, default: true },
});

const { siteName, s } = useB();
</script>

<template>
    <span class="b-wordmark" :class="`b-wordmark--${size}`">
        <span class="b-wordmark__name">{{ siteName }}</span>
        <span v-if="place" class="b-wordmark__place">{{ s.hotelSkopje }}</span>
    </span>
</template>
