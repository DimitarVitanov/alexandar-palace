<script setup>
// Full-screen navy menu: a photo on the left (changes with the hovered link, desktop),
// large serif links on the right, contact details, languages and social links.
// Esc closes, focus stays inside while open, the page behind does not scroll.
import { ref, watch, onUnmounted, nextTick } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useSite } from '@/composables/useSite';
import { useNav } from '../lib/nav';
import { useCopy } from '../lib/copy';
import { usePhotos } from '../lib/photos';
import Icon from './Icon.vue';
import LanguageSwitcher from './LanguageSwitcher.vue';

const props = defineProps({ open: { type: Boolean, default: false } });
const emit = defineEmits(['close']);

const site = useSite();
const copy = useCopy();
const { primary, secondary } = useNav();
const photo = usePhotos();

const panel = ref(null);
const closeBtn = ref(null);
const active = ref(0);
// Photos are only requested once the menu has been opened
const photosReady = ref(false);
const logo = () => site.value.logo || '/assets/paradise/img/logo.png';

const onKey = (e) => {
    if (!props.open) return;
    if (e.key === 'Escape') {
        e.preventDefault();
        emit('close');
        return;
    }
    if (e.key !== 'Tab' || !panel.value) return;
    const focusables = [...panel.value.querySelectorAll('a[href], button:not([disabled])')].filter((el) => el.offsetParent !== null);
    if (!focusables.length) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
    }
};

watch(() => props.open, async (open) => {
    document.documentElement.classList.toggle('a-no-scroll', open);
    if (open) {
        photosReady.value = true;
        document.addEventListener('keydown', onKey);
        await nextTick();
        closeBtn.value?.focus();
    } else {
        document.removeEventListener('keydown', onKey);
    }
});

onUnmounted(() => {
    document.documentElement.classList.remove('a-no-scroll');
    document.removeEventListener('keydown', onKey);
});
</script>

<template>
    <div id="a-menu" ref="panel" class="a-menu" :class="{ 'is-open': open }" role="dialog" aria-modal="true" :aria-label="copy.menu" :inert="!open || undefined">
        <div class="a-menu__media" aria-hidden="true">
            <template v-if="photosReady">
                <img v-for="(item, i) in primary" :key="item.href" class="a-menu__photo" :class="{ 'is-active': i === active }" v-bind="photo(item.photo, '45vw')" alt="" loading="lazy" decoding="async">
            </template>
            <div class="a-menu__media-shade"></div>
        </div>

        <div class="a-menu__panel">
            <div class="a-menu__top">
                <button ref="closeBtn" type="button" class="a-menu__close" @click="emit('close')">
                    <Icon name="close" :size="22" :stroke="1.3" />
                    <span>{{ copy.close }}</span>
                </button>
                <Link href="/" class="a-menu__logo" @click="emit('close')">
                    <img :src="logo()" width="200" height="75" :alt="site.site_name || 'Alexandar Palace'">
                </Link>
            </div>

            <nav class="a-menu__nav" :aria-label="copy.menu">
                <ol class="a-menu__primary">
                    <li v-for="(item, i) in primary" :key="item.href" :style="{ '--i': i }">
                        <Link :href="item.href" class="a-menu__link" @mouseenter="active = i" @focus="active = i" @click="emit('close')">
                            <span class="a-menu__num">{{ String(i + 1).padStart(2, '0') }}</span>
                            <span>{{ item.label }}</span>
                        </Link>
                    </li>
                </ol>
                <ul class="a-menu__secondary">
                    <li v-for="item in secondary" :key="item.href"><Link :href="item.href" @click="emit('close')">{{ item.label }}</Link></li>
                </ul>
            </nav>

            <div class="a-menu__details">
                <div>
                    <p class="a-menu__heading">{{ copy.reservations }}</p>
                    <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-menu__phone">{{ site.contact.phone }}</a>
                    <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a>
                </div>
                <div>
                    <p class="a-menu__heading">{{ copy.address }}</p>
                    <p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                </div>
                <div class="a-menu__meta">
                    <LanguageSwitcher variant="inline" />
                    <div class="a-social">
                        <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" aria-label="Instagram"><Icon name="instagram" :size="18" :stroke="1.3" /></a>
                        <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" aria-label="Facebook"><Icon name="facebook" :size="18" :stroke="1.3" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
