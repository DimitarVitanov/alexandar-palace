<script setup>
// Internal link: an Inertia <Link> when Design A has the target page, otherwise a plain <a>
// (full page load, so a classic page never mixes stylesheets with this design). External,
// mailto: and tel: links always render as <a>. Extra attributes/props pass through.
import { computed, useAttrs } from 'vue';
import { Link } from '@inertiajs/vue3';
import { isDesignRoute } from '../lib/links';

defineOptions({ inheritAttrs: false });

const props = defineProps({
    href: { type: String, required: true },
    // Inertia-only options (ignored on plain links)
    prefetch: { type: [Boolean, String, Array], default: false },
    viewTransition: { type: Boolean, default: false },
    preserveScroll: { type: Boolean, default: false },
});

const attrs = useAttrs();
const inertia = computed(() => isDesignRoute(props.href));
</script>

<template>
    <Link v-if="inertia" v-bind="attrs" :href="href" :prefetch="prefetch || undefined" :view-transition="viewTransition || undefined" :preserve-scroll="preserveScroll">
        <slot />
    </Link>
    <a v-else v-bind="attrs" :href="href"><slot /></a>
</template>
