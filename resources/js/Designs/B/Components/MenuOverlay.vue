<script setup>
// Full-screen menu on a modal <dialog>: Esc closes it, focus stays inside, the page behind is
// inert. Opens with a clip-path wipe (@starting-style); links stagger in. Desktop hover shows
// a photo of the section. Contacts, socials and all languages sit beside the links.
import { computed, nextTick, onUnmounted, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { responsiveUrl } from '@/composables/useResponsiveImage';
import { useB, pad } from '../composables/useB';
import SunMark from './SunMark.vue';
import Icon from './Icon.vue';
import Btn from './Btn.vue';
import LangSwitch from './LangSwitch.vue';

const props = defineProps({ open: { type: Boolean, default: false } });
const emit = defineEmits(['update:open']);

const { t, site, L, nav, isCurrent, bookCta } = useB();
const dialog = ref(null);
const active = ref(0);
const loaded = ref(false);

const words = computed(() => {
    const parts = String(site.value.site_name || 'Alexandar Palace').split(/\s+/);
    return [parts[0], parts.slice(1).join(' ')];
});

const close = () => emit('update:open', false);

watch(() => props.open, async (open) => {
    await nextTick();
    const el = dialog.value;
    if (!el) return;
    if (open && !el.open) {
        loaded.value = true;
        active.value = Math.max(0, nav.value.findIndex((item) => isCurrent(item.href)));
        el.showModal();
    } else if (!open && el.open) {
        el.close();
    }
});

// Close as soon as a visit starts (link clicks inside the menu)
const off = router.on('start', () => { if (props.open) close(); });
onUnmounted(off);
</script>

<template>
    <dialog id="b-menu" ref="dialog" class="b-menu b-tone-night" :aria-label="L.menu" @close="open && close()">
        <div class="b-menu__bar">
            <div class="b-wrap b-header__inner">
                <Link href="/" class="b-brand" :aria-label="site.site_name || 'Alexandar Palace'" @click="close">
                    <SunMark class="b-brand__mark" />
                    <span class="b-brand__word" aria-hidden="true"><span>{{ words[0] }}</span><span>{{ words[1] }}</span></span>
                </Link>
                <button type="button" class="b-menu-btn" autofocus @click="close">
                    <span>{{ L.close }}</span>
                    <span class="b-menu-btn__bars"><Icon name="close" /></span>
                </button>
            </div>
        </div>

        <div class="b-wrap b-menu__body">
            <nav :aria-label="L.menu">
                <ol class="b-menu__list">
                    <li v-for="(item, i) in nav" :key="item.href" class="b-menu__item" :style="{ '--i': i }">
                        <Link
                            :href="item.href"
                            class="b-menu__link"
                            :aria-current="isCurrent(item.href) ? 'page' : undefined"
                            @mouseenter="active = i"
                            @focus="active = i"
                        >
                            <span class="b-menu__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                            <span class="b-menu__text">{{ item.label }}</span>
                        </Link>
                    </li>
                </ol>
            </nav>

            <div class="b-menu__aside">
                <div class="b-menu__preview" aria-hidden="true">
                    <template v-if="loaded">
                        <img v-for="(item, i) in nav" :key="item.href" :src="responsiveUrl(item.image, 768)" :class="{ 'is-active': active === i }" alt="" loading="lazy" decoding="async" width="768" height="576">
                    </template>
                </div>

                <div class="b-menu__cols">
                    <div>
                        <h2>{{ L.address }}</h2>
                        <p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                        <p v-if="site.contact?.map_url" style="margin-top: 0.6rem"><a :href="site.contact.map_url" target="_blank" rel="noopener" class="b-link b-link--accent">{{ L.directions }}</a></p>
                    </div>
                    <div>
                        <h2>{{ t('footer.contacts') }}</h2>
                        <ul>
                            <li v-if="site.contact?.phone"><a :href="site.contact.phone_href" class="b-link">{{ site.contact.phone }}</a></li>
                            <li v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></li>
                            <li v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></li>
                        </ul>
                        <div class="b-menu__social">
                            <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" class="b-icon-btn" aria-label="Instagram"><Icon name="instagram" /></a>
                            <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" class="b-icon-btn" aria-label="Facebook"><Icon name="facebook" /></a>
                        </div>
                    </div>
                    <div style="grid-column: 1 / -1">
                        <h2>{{ L.language }}</h2>
                        <LangSwitch />
                    </div>
                </div>

                <Btn :href="bookCta.href" :label="bookCta.label" size="lg" block />
            </div>
        </div>
    </dialog>
</template>
