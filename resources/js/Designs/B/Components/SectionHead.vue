<script setup>
// Section header: optional small kicker, a big title (words reveal) and an optional lead.
// Slot "aside" sits to the right of the title on desktop (a text link or a button).
//   <SectionHead :title="t('home.rooms_title')" split>
//       <template #aside><Btn href="/rooms" variant="ghost" :label="t('home.view_all_rooms')" /></template>
//   </SectionHead>
// `index` is accepted for backwards compatibility but no longer rendered (no "(02)" numbering).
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
        <p v-if="eyebrow" class="b-head__top b-kicker">{{ eyebrow }}</p>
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
