<script setup>
// Full-screen menu: a modal <dialog> (Esc closes, focus is trapped and restored natively) that
// drops in like a curtain via @starting-style. Large serif links with a photo preview on hover
// (desktop), secondary links, contact details and the language switcher.
//
// Layout.vue owns it: <MenuOverlay ref="menu" @toggle="menuOpen = $event" />, menu.value.open()
import { computed, onBeforeUnmount, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import LanguageLinks from './LanguageLinks.vue';
import { mediaUrl } from '../lib/media';
import { indexLabel } from '../lib/format';
import { S } from '../lib/strings';

const emit = defineEmits(['toggle']);

const { t } = useI18n();
const { ml } = useLocale();
const { onlineBooking } = useOnlineBooking();
const site = useSite();
const page = usePage();

const dialog = ref(null);
const active = ref(0);
const imagesOn = ref(false);

const primary = computed(() => [
    { label: t('nav.rooms'), href: '/rooms', image: 'img/rooms/double/2.webp' },
    { label: t('restaurant.title'), href: '/restaurant', image: 'img/restaurant/restaurant_hero.webp' },
    { label: t('nav.tennis_restaurant'), href: '/tennis-restaurant', image: 'img/tennis-restaurant/tennis-court-banner.webp' },
    { label: t('home.activities_spa'), href: '/amenities', image: 'img/spa/DSC_4700-scaled.webp' },
    { label: t('nav.activities'), href: '/activities', image: 'img/activities/teniszaweb.webp' },
    { label: t('nav.congress'), href: '/congress-center', image: 'img/congress/kongres-sala-banner.webp' },
    { label: t('nav.celebrations'), href: '/celebrations', image: 'img/celebrations/celebrations-banner.webp' },
]);

const secondary = computed(() => [
    { label: t('nav.home'), href: '/' },
    { label: t('nav.about'), href: '/about' },
    { label: t('nav.gallery'), href: '/gallery' },
    { label: t('nav.contact'), href: '/contacts' },
]);

const currentPath = computed(() => (page.url || '/').split('?')[0].replace(/\/$/, '') || '/');
const isCurrent = (href) => (href === '/' ? currentPath.value === '/' : currentPath.value === href || currentPath.value.startsWith(`${href}/`));

const name = computed(() => site.value.site_name || 'Alexandar Palace');

function open() {
    imagesOn.value = true;
    const current = primary.value.findIndex((item) => isCurrent(item.href));
    active.value = current >= 0 ? current : 0;
    dialog.value?.showModal();
    emit('toggle', true);
}
function close() {
    dialog.value?.close();
}
const onClose = () => emit('toggle', false);

// Close as soon as an Inertia visit starts (the dialog would otherwise survive the page swap)
const stop = router.on('start', () => {
    if (dialog.value?.open) close();
});
onBeforeUnmount(stop);

defineExpose({ open, close });
</script>

<template>
    <dialog id="a-menu" ref="dialog" class="a-menu a-modal a-tone-cypress" :aria-label="ml(S.menu)" @close="onClose">
        <div class="a-menu__inner">
            <div class="a-wrap a-menu__bar">
                <button type="button" class="a-header__menu a-menu__close" @click="close">
                    <span class="a-burger" aria-hidden="true"><i></i><i></i></span>
                    <span class="a-header__menu-text">{{ ml(S.close) }}</span>
                </button>
                <ALink href="/" class="a-wordmark" @click="close"><span>{{ name }}</span></ALink>
                <ALink v-if="onlineBooking" href="/booking" class="a-header__book" @click="close"><span>{{ ml(S.book) }}</span></ALink>
                <ALink v-else href="/contacts" class="a-header__book" @click="close"><span>{{ ml(S.enquire) }}</span></ALink>
            </div>

            <div class="a-wrap a-menu__body">
                <nav class="a-menu__nav" :aria-label="ml(S.mainNav)">
                    <ol class="a-menu__list">
                        <li v-for="(item, i) in primary" :key="item.href" class="a-menu__item">
                            <ALink
                                :href="item.href"
                                class="a-menu__link"
                                :style="{ '--i': i }"
                                :aria-current="isCurrent(item.href) ? 'page' : null"
                                @mouseenter="active = i"
                                @focus="active = i"
                            >
                                <span class="a-menu__num" aria-hidden="true">{{ indexLabel(i + 1) }}</span>
                                <span class="a-menu__text">{{ item.label }}</span>
                            </ALink>
                        </li>
                    </ol>
                    <ul class="a-menu__secondary">
                        <li v-for="item in secondary" :key="item.href">
                            <ALink :href="item.href" class="a-link a-link--plain" :aria-current="isCurrent(item.href) ? 'page' : null">{{ item.label }}</ALink>
                        </li>
                    </ul>
                </nav>

                <div class="a-menu__preview" aria-hidden="true">
                    <template v-if="imagesOn">
                        <img
                            v-for="(item, i) in primary"
                            :key="item.href"
                            :src="mediaUrl(item.image, 768)"
                            :class="{ 'is-active': active === i }"
                            alt=""
                            width="600"
                            height="750"
                            decoding="async"
                            loading="lazy"
                        >
                    </template>
                </div>

                <div class="a-menu__info">
                    <div v-if="site.contact?.address_lines?.length">
                        <p class="a-label">{{ t('contact.address') }}</p>
                        <address class="a-menu__address">
                            <template v-for="(line, i) in site.contact.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                        </address>
                    </div>
                    <div class="a-menu__contact">
                        <p class="a-label">{{ t('footer.contacts') }}</p>
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href">{{ site.contact.phone }}</a>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a>
                    </div>
                    <div>
                        <p class="a-label">{{ ml(S.language) }}</p>
                        <LanguageLinks />
                    </div>
                    <div v-if="site.social?.instagram || site.social?.facebook" class="a-menu__social">
                        <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" aria-label="Instagram"><Icon name="instagram" /></a>
                        <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" aria-label="Facebook"><Icon name="facebook" /></a>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
</template>

<style scoped>
.a-menu__social { display: flex; gap: 14px; }
.a-menu__social a { display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid rgba(245, 241, 234, .3); border-radius: 50%; color: var(--a-paper); transition: background-color .4s, color .4s; }
.a-menu__social a:hover { background: var(--a-paper); color: var(--a-cypress); }
</style>
