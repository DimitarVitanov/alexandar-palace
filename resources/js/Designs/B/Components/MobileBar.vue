<script setup>
// Floating bottom pill on phones/tablets (< 1024px): Menu · Book (or Enquire) · Call.
// Hidden over the first half screen (the header has a Menu button there).
// Sits bottom-right; lifted above the design-preview switcher when preview mode is on.
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useB } from '../composables/useB';
import Icon from './Icon.vue';

defineProps({ menuOpen: { type: Boolean, default: false } });
defineEmits(['menu']);

const { page, site, L, bookCta } = useB();
const preview = computed(() => Boolean(page.props.design?.preview));

// Slides in once the visitor has scrolled past the first half screen (the hero stays clean)
const shown = ref(false);
const onScroll = () => { shown.value = window.scrollY > window.innerHeight * 0.45; };
onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <nav class="b-mbar" :class="{ 'b-mbar--lifted': preview, 'is-shown': shown }" :aria-label="L.quickLinks">
        <button type="button" class="b-mbar__item" aria-controls="b-menu" :aria-expanded="menuOpen ? 'true' : 'false'" @click="$emit('menu')">
            <Icon name="menu" />{{ L.menu }}
        </button>
        <Link :href="bookCta.href" class="b-mbar__item b-mbar__item--sun">{{ bookCta.short }}</Link>
        <a v-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-mbar__item b-mbar__item--icon" :aria-label="`${L.call}: ${site.contact.phone}`"><Icon name="phone" /></a>
    </nav>
</template>
