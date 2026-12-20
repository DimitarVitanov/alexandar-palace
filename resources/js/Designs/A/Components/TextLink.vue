<script setup>
// Uppercase text link with a hairline underline and an arrow.
// <TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink>
// Props: href, arrow (default true), back (arrow points left), tone ('accent' for bronze).
import ALink from './ALink.vue';
import Icon from './Icon.vue';

defineProps({
    href: { type: String, required: true },
    arrow: { type: Boolean, default: true },
    back: { type: Boolean, default: false },
    tone: { type: String, default: '' },
});
</script>

<template>
    <ALink :href="href" class="a-link" :class="{ 'a-link--accent': tone === 'accent' }">
        <Icon v-if="arrow && back" name="arrow-left" />
        <span><slot /></span>
        <Icon v-if="arrow && !back" name="arrow" />
    </ALink>
</template>
