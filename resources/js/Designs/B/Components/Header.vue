<script setup>
// Fixed header: transparent over the hero, solid (blurred night) after 40px, hides while
// scrolling down and returns when scrolling up. Desktop: Skopje clock, language codes, the
// sun "Book" pill and the Menu button. Phones: brand + Menu (Book/Call live in MobileBar).
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useB } from '../composables/useB';
import SunMark from './SunMark.vue';
import Icon from './Icon.vue';
import Btn from './Btn.vue';
import LangSwitch from './LangSwitch.vue';

defineProps({ menuOpen: { type: Boolean, default: false } });
defineEmits(['menu']);

const { site, L, bookCta } = useB();
const words = computed(() => {
    const parts = String(site.value.site_name || 'Alexandar Palace').split(/\s+/);
    return [parts[0], parts.slice(1).join(' ')];
});

// Scroll state
const solid = ref(false);
const hidden = ref(false);
let lastY = 0;
let ticking = false;
const update = () => {
    const y = window.scrollY;
    solid.value = y > 40;
    if (Math.abs(y - lastY) > 6) {
        hidden.value = y > lastY && y > 320;
        lastY = y;
    }
    ticking = false;
};
const onScroll = () => {
    if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
    }
};

// Local time in Skopje
const time = ref('--:--');
let timer = null;
const tick = () => {
    try {
        time.value = new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Skopje', hour: '2-digit', minute: '2-digit', hour12: false }).format(new Date());
    } catch {
        time.value = '';
    }
};

onMounted(() => {
    lastY = window.scrollY;
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    tick();
    timer = setInterval(tick, 15000);
});
onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
    clearInterval(timer);
});
</script>

<template>
    <header class="b-header" :class="{ 'is-solid': solid, 'is-hidden': hidden && !menuOpen }">
        <div class="b-wrap b-header__inner">
            <Link href="/" class="b-brand" :aria-label="site.site_name || 'Alexandar Palace'">
                <SunMark class="b-brand__mark" />
                <span class="b-brand__word" aria-hidden="true"><span>{{ words[0] }}</span><span>{{ words[1] }}</span></span>
            </Link>

            <div class="b-header__meta">
                <span class="b-header__clock b-label" :title="L.localTime"><span class="b-dot"></span>{{ L.city }} <span class="b-num">{{ time }}</span></span>
                <LangSwitch codes />
            </div>

            <div class="b-header__actions">
                <Btn :href="bookCta.href" :label="bookCta.label" />
                <button type="button" class="b-menu-btn" aria-controls="b-menu" :aria-expanded="menuOpen ? 'true' : 'false'" @click="$emit('menu')">
                    <span>{{ L.menu }}</span>
                    <span class="b-menu-btn__bars"><Icon name="menu" /></span>
                </button>
            </div>
        </div>
    </header>
</template>
