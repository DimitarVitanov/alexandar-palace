<script setup>
// White facts card on the hero's bottom edge (venue capacities, opening hours…): four
// icon + label + value items and a call to action in the slot. Same look as the facts card
// of Rooms/Show (.a-facts in a.css). Follow it with a section that has a-section--after-overlap.
//   <PageHero … />            (keep the default :overlap="true")
//   <KeyFacts :items="[{ icon: 'guests', label: 'Conferences', value: 'Up to 1,500 guests' }, …]">
//       <Button href="#enquiry" variant="gold" size="sm">Send an enquiry</Button>
//   </KeyFacts>
import Icon from './Icon.vue';

defineProps({
    items: { type: Array, required: true }, // [{ icon, label, value }] — four fill the row on desktop
    note: { type: String, default: '' }, // short line before the action (e.g. "Reservations")
    label: { type: String, default: '' }, // accessible name of the list
});
</script>

<template>
    <div class="a-overlap">
        <div class="a-container">
            <div class="a-facts a-keyfacts" role="group" :aria-label="label || undefined">
                <div v-for="(f, i) in items" :key="i" class="a-facts__item">
                    <Icon :name="f.icon" :size="26" :stroke="1.2" />
                    <div><small>{{ f.label }}</small><strong>{{ f.value }}</strong></div>
                </div>
                <div v-if="$slots.default" class="a-facts__cta">
                    <p v-if="note" class="a-keyfacts__note">{{ note }}</p>
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
