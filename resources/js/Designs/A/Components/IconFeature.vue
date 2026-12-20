<script setup>
// Thin gold line icon + title + short text (facilities rows, room amenities, contact details).
//   <IconFeature icon="pool" title="Spa & indoor pool" text="Sauna, hammam and massage" />
// layout: stacked (centred, for grids) | inline (icon left, for lists)
import Icon from './Icon.vue';

defineProps({
    icon: { type: String, required: true },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    layout: { type: String, default: 'stacked' },
    tone: { type: String, default: 'dark' }, // dark text | light text (navy backgrounds)
    as: { type: String, default: 'h3' },
});
</script>

<template>
    <div class="a-feature" :class="[`a-feature--${layout}`, `a-feature--${tone}`]">
        <span class="a-feature__icon"><Icon :name="icon" :size="layout === 'stacked' ? 44 : 26" :stroke="1.2" /></span>
        <div class="a-feature__body">
            <component :is="as" class="a-feature__title">{{ title }}</component>
            <div v-if="text || $slots.default" class="a-feature__text">{{ text }}<slot /></div>
        </div>
    </div>
</template>
