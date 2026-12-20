<script setup>
// Pill button / link. Renders an Inertia <Link> for internal hrefs, <a> for external,
// tel:, mailto: and hash links, and <button> without an href.
//   <Btn href="/booking" label="Book now" />                     sun pill (default)
//   <Btn href="tel:..." variant="ghost" icon="phone" label="Call" />
//   <Btn type="submit" :disabled="form.processing" label="Send" />
// variant: sun | bone | night | ghost   size: sm | md | lg   icon: any Icon name (or false)
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from './Icon.vue';

const props = defineProps({
    href: { type: String, default: null },
    label: { type: String, default: '' },
    variant: { type: String, default: 'sun' },
    size: { type: String, default: 'md' },
    icon: { type: [String, Boolean], default: 'arrow-right' },
    type: { type: String, default: 'button' },
    block: { type: Boolean, default: false },
    round: { type: Boolean, default: false },
    external: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    ariaLabel: { type: String, default: null },
});

const isExternal = computed(() => props.external || /^(https?:|tel:|mailto:|#)/.test(props.href || ''));
const tag = computed(() => (!props.href ? 'button' : isExternal.value ? 'a' : Link));
const attrs = computed(() => {
    if (!props.href) return { type: props.type, disabled: props.disabled || undefined };
    const a = { href: props.href };
    if (/^https?:/.test(props.href)) Object.assign(a, { target: '_blank', rel: 'noopener' });
    if (props.disabled) a['aria-disabled'] = 'true';
    return a;
});
const classes = computed(() => [
    'b-btn',
    `b-btn--${props.variant}`,
    props.size !== 'md' && `b-btn--${props.size}`,
    props.block && 'b-btn--block',
    props.round && 'b-btn--round',
]);
</script>

<template>
    <component :is="tag" v-bind="attrs" :class="classes" :aria-label="ariaLabel || (round ? label : undefined)">
        <span v-if="!round && (label || $slots.default)" class="b-btn__label" :data-label="label || undefined"><span><slot>{{ label }}</slot></span></span>
        <Icon v-if="icon" :name="icon" :class="['b-btn__icon', `b-btn__icon--${icon}`]" />
    </component>
</template>
