<script setup>
// Full-screen menu: large thin links; on desktop, hovering a link crossfades a full-screen photo
// behind the menu (photos load only once the menu is about to open). Esc closes; the rest of the
// page is made inert by the Layout while it is open.
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { useB, LOCALES } from '../lib';

const props = defineProps({
    open: { type: Boolean, default: false },
    warm: { type: Boolean, default: false }, // pointer is on the MENU button: start loading the photos
});
const emit = defineEmits(['close']);

const { s, nav, site, locale, isCurrent } = useB();

const current = computed(() => Math.max(0, nav.value.findIndex((item) => isCurrent(item.href))));
const active = ref(0);
const photos = ref(false);
const root = ref(null);

let desktop = null;
onMounted(() => {
    desktop = window.matchMedia('(min-width: 1024px) and (hover: hover)');
});

watch(
    () => [props.open, props.warm],
    ([open, warm]) => {
        if ((open || warm) && desktop?.matches) photos.value = true;
    },
);

const onKey = (e) => {
    if (e.key === 'Escape') emit('close');
};

watch(
    () => props.open,
    async (open) => {
        active.value = current.value;
        document.documentElement.classList.toggle('b-lock', open);
        if (open) {
            document.addEventListener('keydown', onKey);
            await nextTick();
            setTimeout(() => root.value?.querySelector('.b-menu__link')?.focus({ preventScroll: true }), 350);
        } else {
            document.removeEventListener('keydown', onKey);
        }
    },
);

onUnmounted(() => {
    document.documentElement.classList.remove('b-lock');
    document.removeEventListener('keydown', onKey);
});
</script>

<template>
    <div id="b-menu" ref="root" class="b-menu" :class="{ 'is-open': open }" role="dialog" aria-modal="true" :aria-label="s.menu" :aria-hidden="open ? 'false' : 'true'" :inert="!open">
        <div class="b-menu__bg" aria-hidden="true">
            <template v-if="photos">
                <img v-for="(item, i) in nav" :key="item.href" v-bind="responsiveImage(item.image, '100vw')" alt="" decoding="async"
                     class="b-menu__img" :class="{ 'is-active': i === active }" :style="item.position ? { objectPosition: item.position } : null">
            </template>
        </div>

        <div class="b-menu__inner">
            <nav :aria-label="s.menu">
                <ul class="b-menu__list" @mouseleave="active = current">
                    <li v-for="(item, i) in nav" :key="item.href" :style="{ '--i': i }">
                        <Link :href="item.href" class="b-menu__link" :class="{ 'is-current': isCurrent(item.href) }"
                              :aria-current="isCurrent(item.href) ? 'page' : undefined"
                              @mouseenter="active = i" @focus="active = i" @click="emit('close')">{{ item.label }}</Link>
                    </li>
                </ul>
            </nav>

            <div class="b-menu__foot">
                <div>
                    <p class="b-label">{{ s.address }}</p>
                    <p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                </div>
                <div>
                    <p class="b-label">{{ s.reception247 }}</p>
                    <p>
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="b-underline">{{ site.contact.phone }}</a><br>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`" class="b-underline">{{ site.contact.email }}</a>
                    </p>
                </div>
                <div>
                    <p class="b-label">{{ s.languages }}</p>
                    <div class="b-langs">
                        <a v-for="lang in LOCALES" :key="lang.code" :href="`/locale/${lang.code}`" :lang="lang.code" :title="lang.name"
                           :aria-label="lang.name" :aria-current="lang.code === locale ? 'true' : undefined">{{ lang.short }}</a>
                    </div>
                </div>
                <div>
                    <p class="b-label">{{ s.follow }}</p>
                    <div class="b-social">
                        <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener" class="b-underline">Instagram</a>
                        <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener" class="b-underline">Facebook</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
