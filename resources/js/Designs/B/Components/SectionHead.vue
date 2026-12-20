<script setup>
// Section header: "(01) — EYEBROW ———" rule, a big title (words reveal) and an optional lead.
// Slot "aside" sits to the right of the title on desktop (buttons, links, chips).
//   <SectionHead index="02" :eyebrow="t('home.rooms_small')" :title="t('home.rooms_title')" split>
//       <template #aside><Btn href="/rooms" variant="ghost" :label="t('home.view_all_rooms')" /></template>
//   </SectionHead>
import RevealText from './RevealText.vue';

defineProps({
    index: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    title: { type: String, default: '' },
    lead: { type: String, default: '' },
    tag: { type: String, default: 'h2' },
    titleClass: { type: String, default: 'b-h2' },
    split: { type: Boolean, default: false },
    center: { type: Boolean, default: false },
});
</script>

<template>
    <header class="b-head" :class="{ 'b-head--split': split || $slots.aside, 'b-head--center': center }">
        <div v-if="index || eyebrow" class="b-head__top b-label">
            <span v-if="index" class="b-head__index">({{ index }})</span>
            <span v-if="eyebrow">{{ eyebrow }}</span>
        </div>
        <div class="b-stack-y" style="--gap: clamp(16px, 2vw, 26px)">
            <RevealText :tag="tag" :class="['b-head__title', titleClass]" :text="title" />
            <p v-if="lead" class="b-head__lead">{{ lead }}</p>
            <slot />
        </div>
        <div v-if="$slots.aside" class="b-head__aside">
            <slot name="aside" />
        </div>
    </header>
</template>
