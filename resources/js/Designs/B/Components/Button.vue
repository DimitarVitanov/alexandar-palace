<script setup>
// One button/link component for the whole design.
//   <Button href="/rooms">…</Button>                 Inertia <Link> (internal page)
//   <Button href="/booking?room=x" native>…</Button>  plain <a> (full page load)
//   <Button href="tel:…"> / mailto: / https://        plain <a> automatically (https opens in a new tab)
//   <Button type="submit" :disabled="…">…</Button>    <button>
// variant: outline (default, thin 1px border, sand fill on hover) | sand (filled) | link (text + line)
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: { type: String, default: '' },
    variant: { type: String, default: 'outline' },
    size: { type: String, default: 'md' }, // md | sm
    block: { type: Boolean, default: false },
    native: { type: Boolean, default: false },
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
});

const external = computed(() => /^(https?:|tel:|mailto:)/.test(props.href));
const classes = computed(() => (props.variant === 'link'
    ? ['b-link']
    : ['b-btn', { 'b-btn--sand': props.variant === 'sand', 'b-btn--sm': props.size === 'sm', 'b-btn--block': props.block }]));
</script>

<template>
    <a v-if="href && (native || external)" :href="href" :class="classes"
       :target="href.startsWith('http') ? '_blank' : undefined" :rel="href.startsWith('http') ? 'noopener' : undefined"><slot /></a>
    <Link v-else-if="href" :href="href" :class="classes"><slot /></Link>
    <button v-else :type="type" :class="classes" :disabled="disabled"><slot /></button>
</template>
