<script setup>
// Thin-line icons (1px strokes to match the hairlines of the design). Decorative: aria-hidden.
// <Icon name="arrow" /> · arrow-left · arrow-down · plus · minus · close · phone · mail · calendar
// play · pause · instagram · facebook · pin
defineProps({ name: { type: String, required: true } });
</script>

<template>
    <svg v-if="name === 'arrow' || name === 'arrow-left'" class="a-arrow" viewBox="0 0 26 10" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false" :style="name === 'arrow-left' ? 'transform: scaleX(-1)' : null">
        <path d="M0 5h25M20.5 .5 25 5l-4.5 4.5" />
    </svg>
    <svg v-else-if="name === 'arrow-down'" class="a-icon" viewBox="0 0 10 26" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M5 0v25M.5 20.5 5 25l4.5-4.5" />
    </svg>
    <svg v-else-if="name === 'plus' || name === 'minus'" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.1" aria-hidden="true" focusable="false">
        <path d="M0 6h12" /><path v-if="name === 'plus'" d="M6 0v12" />
    </svg>
    <svg v-else-if="name === 'close'" class="a-icon" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M1 1l16 16M17 1 1 17" />
    </svg>
    <svg v-else-if="name === 'phone'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M6.6 2.5 4.2 2.6C3.3 2.7 2.6 3.5 2.7 4.4c.6 7 6 12.4 13 13 .9.1 1.7-.6 1.8-1.5l.1-2.4-3.4-1.4-1.7 1.7a10 10 0 0 1-5.3-5.3l1.7-1.7-1.4-3.4Z" />
    </svg>
    <svg v-else-if="name === 'mail'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M2.5 4.5h15v11h-15z" /><path d="m2.5 4.5 7.5 6.5 7.5-6.5" />
    </svg>
    <svg v-else-if="name === 'calendar'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M2.5 4.5h15v13h-15zM2.5 8.5h15M6.5 2v4M13.5 2v4" />
    </svg>
    <svg v-else-if="name === 'pin'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M10 18s6-5.4 6-10a6 6 0 1 0-12 0c0 4.6 6 10 6 10Z" /><circle cx="10" cy="8" r="2" />
    </svg>
    <svg v-else-if="name === 'play'" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true" focusable="false">
        <path d="M2 1v10l9-5z" />
    </svg>
    <svg v-else-if="name === 'pause'" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true" focusable="false">
        <path d="M2 1h3v10H2zM7 1h3v10H7z" />
    </svg>
    <svg v-else-if="name === 'instagram'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <rect x="2.5" y="2.5" width="15" height="15" rx="4" /><circle cx="10" cy="10" r="3.4" /><circle cx="14.4" cy="5.6" r=".6" fill="currentColor" />
    </svg>
    <svg v-else-if="name === 'facebook'" class="a-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <path d="M11.2 18v-7h2.4l.4-2.8h-2.8V6.5c0-.8.3-1.4 1.4-1.4H14V2.6a19 19 0 0 0-2.2-.1c-2.2 0-3.6 1.3-3.6 3.7v2H5.8V11h2.4v7" />
    </svg>
</template>
