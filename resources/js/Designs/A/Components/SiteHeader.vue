<script setup>
// Fixed header: transparent with white text over the page hero, solid white with a soft shadow
// once the page scrolls (or always, with :transparent="false"). Menu button + language on the
// left, the logo centred, the gold Book now / Enquire button on the right.
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useSite } from '@/composables/useSite';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useCopy } from '../lib/copy';
import Button from './Button.vue';
import Icon from './Icon.vue';
import LanguageSwitcher from './LanguageSwitcher.vue';
import MenuOverlay from './MenuOverlay.vue';

const props = defineProps({
    transparent: { type: Boolean, default: true },
});

const site = useSite();
const copy = useCopy();
const { onlineBooking } = useOnlineBooking();

const scrolled = ref(false);
const menuOpen = ref(false);
const toggle = ref(null);

const solid = computed(() => !props.transparent || scrolled.value);
const bookHref = computed(() => (onlineBooking.value ? '/booking' : '/contacts'));
const bookLabel = computed(() => (onlineBooking.value ? copy.value.bookNow : copy.value.enquire));
const logo = computed(() => site.value.logo || '/assets/paradise/img/logo.png');

const onScroll = () => {
    scrolled.value = window.scrollY > 40;
};
onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => window.removeEventListener('scroll', onScroll));

const openMenu = () => {
    menuOpen.value = true;
};
const closeMenu = async () => {
    menuOpen.value = false;
    await nextTick();
    toggle.value?.focus();
};
</script>

<template>
    <header class="a-header" :class="{ 'is-solid': solid }">
        <div class="a-header__bar">
            <div class="a-header__left">
                <button ref="toggle" type="button" class="a-header__menu" :aria-label="copy.menu" aria-controls="a-menu" :aria-expanded="menuOpen ? 'true' : 'false'" @click="openMenu">
                    <span class="a-burger" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span class="a-header__menu-label">{{ copy.menu }}</span>
                </button>
                <LanguageSwitcher class="a-header__lang" />
            </div>

            <Link href="/" class="a-header__logo" :aria-label="site.site_name || 'Alexandar Palace'">
                <img :src="logo" width="200" height="75" :alt="site.site_name || 'Alexandar Palace'">
            </Link>

            <div class="a-header__right">
                <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-header__phone">
                    <Icon name="phone" :size="15" :stroke="1.3" />
                    <span>{{ site.contact.phone }}</span>
                </a>
                <Button :href="bookHref" variant="gold" size="sm" class="a-header__book">{{ bookLabel }}</Button>
                <!-- Phones: one gold icon button (book online, or call the reception) -->
                <Link v-if="onlineBooking" href="/booking" class="a-header__book-m" :aria-label="bookLabel"><Icon name="calendar" :size="20" :stroke="1.4" /></Link>
                <a v-else :href="site.contact?.phone_href || '/contacts'" class="a-header__book-m" :aria-label="`${copy.callUs} ${site.contact?.phone || ''}`"><Icon name="phone" :size="20" :stroke="1.4" /></a>
            </div>
        </div>
    </header>

    <MenuOverlay :open="menuOpen" @close="closeMenu" />
</template>
