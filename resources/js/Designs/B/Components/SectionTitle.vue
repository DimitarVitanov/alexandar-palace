<script setup>
// Label + heading + thin sand rule + optional lead text. Reveals on scroll.
import { vReveal } from '../reveal';

defineProps({
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    align: { type: String, default: 'left' }, // left | center
    level: { type: Number, default: 2 },
    size: { type: String, default: 'h2' }, // h2 | h3 (visual size)
    rule: { type: Boolean, default: true },
    id: { type: String, default: undefined }, // heading id, for aria-labelledby on the section
});
</script>

<template>
    <header v-reveal class="b-stitle b-stagger" :class="{ 'b-stitle--center': align === 'center' }">
        <p v-if="label" class="b-label">{{ label }}</p>
        <component :is="`h${level}`" :id="id" :class="size === 'h3' ? 'b-h3' : 'b-h2'">{{ title }}</component>
        <span v-if="rule" class="b-rule" aria-hidden="true"></span>
        <p v-if="text" class="b-lead">{{ text }}</p>
        <slot />
    </header>
</template>
