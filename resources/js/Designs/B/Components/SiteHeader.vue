<script setup>
// Fixed header: MENU (left), wordmark (centre), BOOK / ENQUIRE (right).
// Transparent over the hero; a black translucent bar once the page scrolls.
// `intro` (home): the wordmark stays hidden while the opening screen shows the large one.
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import Wordmark from './Wordmark.vue';
import { useB } from '../lib';

defineProps({
    menuOpen: { type: Boolean, default: false },
    intro: { type: Boolean, default: false },
});
const emit = defineEmits(['toggle', 'warm']);

const { s, siteName, bookHref, bookLabel } = useB();

const solid = ref(false);
const pastIntro = ref(false);
let frame = 0;
const update = () => {
    frame = 0;
    const y = window.scrollY;
    solid.value = y > 40;
    pastIntro.value = y > window.innerHeight * 0.55;
};
const onScroll = () => {
    if (!frame) frame = requestAnimationFrame(update);
};
onMounted(() => {
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
    if (frame) cancelAnimationFrame(frame);
});
</script>

<template>
    <header class="b-header" :class="{ 'is-solid': solid && !menuOpen, 'is-menu': menuOpen, 'is-intro': intro && !pastIntro && !menuOpen }">
        <div class="b-header__left">
            <button id="b-menu-button" type="button" class="b-header__menu" :aria-expanded="menuOpen ? 'true' : 'false'" aria-controls="b-menu"
                    :aria-label="menuOpen ? s.close : s.menu" @click="emit('toggle')" @pointerenter="emit('warm')" @focus="emit('warm')">
                <span class="b-burger" aria-hidden="true"><span></span><span></span></span>
                <span class="b-header__menu-text" aria-hidden="true">{{ menuOpen ? s.close : s.menu }}</span>
            </button>
        </div>
        <Link href="/" class="b-header__brand" :aria-label="`${siteName}, ${s.home}`">
            <Wordmark />
        </Link>
        <div class="b-header__right">
            <Link :href="bookHref" class="b-header__cta">{{ bookLabel }}</Link>
        </div>
    </header>
</template>
