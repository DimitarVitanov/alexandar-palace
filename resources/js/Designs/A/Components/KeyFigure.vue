<script setup>
// A large serif figure over a hairline with a small caption: capacities, distances, times.
// Only for numbers the content already states (classic texts, settings) — never invented ones.
//
// <KeyFigure value="1500" :label="t('congress.persons_conferences')" />
// Props: value, label, size ('lg' default | 'xl' | 'md'), rule (hairline above, default true).
// Slot (optional): replaces the value, e.g. a number with a smaller unit or symbol.
defineProps({
    value: { type: [String, Number], default: '' },
    label: { type: String, default: '' },
    size: { type: String, default: 'lg' },
    rule: { type: Boolean, default: true },
});
</script>

<template>
    <div class="a-figure" :class="[`a-figure--${size}`, { 'a-figure--rule': rule }]">
        <span class="a-figure__value"><slot>{{ value }}</slot></span>
        <span v-if="label" class="a-label a-figure__label">{{ label }}</span>
    </div>
</template>

<style scoped>
.a-figure { display: grid; align-content: start; gap: 16px; min-width: 0; }
.a-figure--rule { padding-top: 20px; border-top: 1px solid var(--a-rule-strong); }
.a-figure__value {
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 300;
    font-variant-numeric: lining-nums;
    font-size: clamp(3.25rem, 2.1rem + 4.6vw, 7rem);
    line-height: .86;
    letter-spacing: -.025em;
    white-space: nowrap;
}
.a-figure--xl .a-figure__value { font-size: clamp(4.5rem, 2.4rem + 8.6vw, 11.5rem); letter-spacing: -.035em; }
.a-figure--md .a-figure__value { font-size: clamp(2.5rem, 1.9rem + 2.4vw, 4.25rem); }
.a-figure__label { max-width: 18em; }
</style>
