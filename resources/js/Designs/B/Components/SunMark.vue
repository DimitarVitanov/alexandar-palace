<script setup>
// The design's motif: an eight-ray sun with broadening rays (after the Macedonian flag's sun).
// Decorative. Colour = currentColor. <SunMark class="b-sun-spin" /> rotates slowly.
const rays = Array.from({ length: 8 }, (_, i) => {
    const a = (i * 45 * Math.PI) / 180;
    const pt = (r, da) => {
        const ang = a + (da * Math.PI) / 180;
        return `${(Math.cos(ang) * r).toFixed(2)},${(Math.sin(ang) * r).toFixed(2)}`;
    };
    return `${pt(15, -5)} ${pt(49, -10.5)} ${pt(49, 10.5)} ${pt(15, 5)}`;
});
</script>

<template>
    <svg class="b-sun" viewBox="-50 -50 100 100" fill="currentColor" aria-hidden="true" focusable="false">
        <circle r="11.5" />
        <polygon v-for="(points, i) in rays" :key="i" :points="points" />
    </svg>
</template>
