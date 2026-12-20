<script setup>
// Label + serif heading (+ optional lead). The `aside` slot sits on the right from 900px
// (e.g. a "View all" link or rail controls).
//
// <SectionHead :label="t('home.rooms_small')" :title="t('home.rooms_title')" heading-id="rooms-title">
//     <template #aside><TextLink href="/rooms">…</TextLink></template>
// </SectionHead>
import Heading from './Heading.vue';
import { vReveal } from '../lib/motion';

defineProps({
    label: { type: String, default: '' },
    title: { type: String, default: '' },
    lead: { type: String, default: '' },
    as: { type: String, default: 'h2' },
    size: { type: String, default: 'h2' },
    align: { type: String, default: 'start' }, // start | center
    reveal: { type: [Boolean, String], default: true },
    headingId: { type: String, default: undefined },
});
</script>

<template>
    <header class="a-head" :class="{ 'a-head--center': align === 'center', 'a-head--row': $slots.aside }">
        <div class="a-head__main">
            <p v-if="label" v-reveal class="a-label">{{ label }}</p>
            <Heading v-if="title" :id="headingId" :as="as" :size="size" :text="title" :reveal="reveal" />
            <p v-if="lead" v-reveal="160" class="a-head__lead">{{ lead }}</p>
            <slot />
        </div>
        <div v-if="$slots.aside" class="a-head__aside">
            <slot name="aside" />
        </div>
    </header>
</template>
