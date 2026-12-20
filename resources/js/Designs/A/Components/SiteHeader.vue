<script setup>
// "Menu | wordmark | Book" header: transparent over the hero, paper once the page scrolls,
// tucked away while scrolling down (after the first screen) and back on scroll up.
// With online booking off, "Book" becomes "Enquire" (→ contact page).
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import ALink from './ALink.vue';
import { S } from '../lib/strings';

const props = defineProps({
    solid: { type: Boolean, default: false },
    menuOpen: { type: Boolean, default: false },
});
const emit = defineEmits(['menu']);

const { t } = useI18n();
const { ml } = useLocale();
const { onlineBooking } = useOnlineBooking();
const site = useSite();

const scrolled = ref(false);
const hidden = ref(false);
let lastY = 0;
let frame = 0;

const onScroll = () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        const y = window.scrollY;
        scrolled.value = y > 40;
        if (Math.abs(y - lastY) > 6) {
            hidden.value = y > lastY && y > window.innerHeight * 0.9;
            lastY = y;
        }
    });
};

onMounted(() => {
    lastY = window.scrollY;
    scrolled.value = lastY > 40;
    window.addEventListener('scroll', onScroll, { passive: true });
});
onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    cancelAnimationFrame(frame);
});

const name = computed(() => site.value.site_name || 'Alexandar Palace');
</script>

<template>
    <header class="a-header" :class="{ 'is-solid': solid || scrolled, 'is-hidden': hidden && !menuOpen }">
        <div class="a-wrap a-header__bar">
            <button
                type="button"
                class="a-header__menu"
                aria-haspopup="dialog"
                aria-controls="a-menu"
                :aria-expanded="menuOpen ? 'true' : 'false'"
                @click="emit('menu')"
            >
                <span class="a-burger" aria-hidden="true"><i></i><i></i></span>
                <span class="a-header__menu-text">{{ ml(S.menu) }}</span>
            </button>
            <ALink href="/" class="a-wordmark" :aria-label="`${name} — ${t('nav.home')}`">
                <span>{{ name }}</span>
            </ALink>
            <ALink v-if="onlineBooking" href="/booking" class="a-header__book"><span>{{ ml(S.book) }}</span></ALink>
            <ALink v-else href="/contacts" class="a-header__book"><span>{{ ml(S.enquire) }}</span></ALink>
        </div>
    </header>
</template>
