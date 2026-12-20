<script setup>
// Gold label + serif heading (+ optional intro text and actions).
//   <SectionHeading label="Accommodation" title="Rooms & suites" text="…" align="center" />
// tone="light" for navy / photo backgrounds. `as` sets the heading level (h2 by default).
defineProps({
    label: { type: String, default: '' },
    title: { type: String, default: '' },
    text: { type: String, default: '' },
    align: { type: String, default: 'left' }, // left | center | split (title left, text/actions right)
    tone: { type: String, default: 'dark' }, // dark text (light bg) | light text (dark bg)
    as: { type: String, default: 'h2' },
    size: { type: String, default: 'lg' }, // lg | md
});
</script>

<template>
    <header class="a-heading" :class="[`a-heading--${align}`, `a-heading--${tone}`, `a-heading--${size}`]">
        <div class="a-heading__main">
            <p v-if="label" class="a-label" :class="{ 'a-label--light': tone === 'light', 'a-label--ruled': align === 'center' }">{{ label }}</p>
            <component :is="as" class="a-heading__title">{{ title }}<slot name="title" /></component>
        </div>
        <div v-if="text || $slots.default || $slots.actions" class="a-heading__side">
            <p v-if="text" class="a-heading__text">{{ text }}</p>
            <slot />
            <div v-if="$slots.actions" class="a-heading__actions"><slot name="actions" /></div>
        </div>
    </header>
</template>
