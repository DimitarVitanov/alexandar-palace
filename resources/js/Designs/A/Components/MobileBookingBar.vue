<script setup>
// Phones only: a slim sticky bar that slides in once the hero has scrolled away and hides over the
// footer. "Dates · Guests" opens a bottom sheet with the availability search; "Book" goes to the
// reservation page. With online booking off it offers "Call" and "Enquire" instead.
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import StaySearch from './StaySearch.vue';
import { S } from '../lib/strings';

const { ml } = useLocale();
const { onlineBooking } = useOnlineBooking();
const site = useSite();
const page = usePage();

const visible = ref(false);
const sheet = ref(null);
const sheetOpen = ref(false);
let footerInView = false;
let io = null;
let frame = 0;

const update = () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        visible.value = window.scrollY > window.innerHeight * 0.75 && !footerInView;
    });
};

onMounted(() => {
    window.addEventListener('scroll', update, { passive: true });
    const footer = document.querySelector('.a-footer');
    if (footer && 'IntersectionObserver' in window) {
        io = new IntersectionObserver(([entry]) => {
            footerInView = entry.isIntersecting;
            update();
        });
        io.observe(footer);
    }
    update();
});
onBeforeUnmount(() => {
    window.removeEventListener('scroll', update);
    io?.disconnect();
    cancelAnimationFrame(frame);
});

const openSheet = () => {
    sheet.value?.showModal();
    sheetOpen.value = true;
};
const closeSheet = () => sheet.value?.close();

// Leave room for the design-preview switcher (staging only), which sits bottom-left
const preview = Boolean(page.props.design?.preview);
</script>

<template>
    <div class="a-mbar" :class="{ 'is-visible': visible && !sheetOpen }" :style="preview ? { '--a-switcher-space': '64px' } : null">
        <template v-if="onlineBooking">
            <button type="button" class="a-mbar__main" aria-haspopup="dialog" aria-controls="a-stay-sheet" :aria-expanded="sheetOpen ? 'true' : 'false'" @click="openSheet">
                <Icon name="calendar" />
                <span>{{ ml(S.datesGuests) }}</span>
            </button>
            <ALink href="/booking" class="a-mbar__cta">{{ ml(S.book) }}</ALink>
        </template>
        <template v-else>
            <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-mbar__main">
                <Icon name="phone" />
                <span>{{ ml(S.call) }}</span>
            </a>
            <ALink href="/contacts" class="a-mbar__cta">{{ ml(S.enquire) }}</ALink>
        </template>
    </div>

    <dialog v-if="onlineBooking" id="a-stay-sheet" ref="sheet" class="a-sheet a-modal" :aria-label="ml(S.checkAvailability)" @close="sheetOpen = false" @click.self="closeSheet">
        <div class="a-sheet__inner">
            <div class="a-sheet__head">
                <p class="a-h4">{{ ml(S.checkAvailability) }}</p>
                <button type="button" class="a-round-btn" :aria-label="ml(S.close)" @click="closeSheet"><Icon name="close" /></button>
            </div>
            <StaySearch layout="stack" id-prefix="sheet" @submit="closeSheet" />
        </div>
    </dialog>
</template>
