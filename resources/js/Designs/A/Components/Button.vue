<script setup>
// Design A button / button-link.
//   href starting with "/"      → Inertia <Link> (internal page)
//   href http(s)/tel:/mailto:  → <a> (http opens in a new tab when `external`)
//   no href                     → <button :type>
// Variants: gold (primary), navy, outline (navy hairline), light (white outline, on photos/navy),
//           link (text link with gold underline), link-light (same on dark backgrounds).
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from './Icon.vue';

const props = defineProps({
    href: { type: String, default: '' },
    variant: { type: String, default: 'gold' },
    size: { type: String, default: 'md' }, // sm | md | lg
    type: { type: String, default: 'button' },
    arrow: { type: Boolean, default: false },
    icon: { type: String, default: '' }, // leading icon name (Icon.vue)
    block: { type: Boolean, default: false },
    external: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
});

const internal = computed(() => props.href.startsWith('/') && !props.href.startsWith('//') && !props.external);
const tag = computed(() => (!props.href ? 'button' : internal.value ? Link : 'a'));
const classes = computed(() => [
    'a-btn',
    `a-btn--${props.variant}`,
    `a-btn--${props.size}`,
    { 'a-btn--block': props.block, 'is-disabled': props.disabled },
]);
const attrs = computed(() => {
    if (!props.href) return { type: props.type, disabled: props.disabled || undefined };
    if (internal.value) return { href: props.href };
    const newTab = props.external && /^https?:/.test(props.href);
    return { href: props.href, target: newTab ? '_blank' : undefined, rel: newTab ? 'noopener' : undefined };
});
</script>

<template>
    <component :is="tag" :class="classes" v-bind="attrs">
        <Icon v-if="icon" :name="icon" :size="16" :stroke="1.4" class="a-btn__icon" />
        <span class="a-btn__label"><slot /></span>
        <Icon v-if="arrow" name="arrow-right" :size="16" :stroke="1.3" class="a-btn__arrow" />
    </component>
</template>
