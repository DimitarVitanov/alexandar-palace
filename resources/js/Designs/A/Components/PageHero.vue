<script setup>
// Full-bleed page hero. The image is the page's Largest Contentful Paint: it uses the `lcp`
// prop the server preloads (App\Support\HeroImage, sizes 100vw) and never starts hidden — only a
// transform-only settle (scale 1.045 → 1). Caption bottom-left, optional aside bottom-right.
//
// <PageHero src="img/contact_hero.webp" :alt="…" :label="…" :title="…" size="medium">
//     <template #actions>…buttons…</template>
//     <template #aside>…price / coordinates…</template>
// </PageHero>
//
// Props: src (fallback path when there is no preloaded lcp, e.g. after client-side navigation),
// alt, label, title (may contain <br>), lead, size ('full' 100svh | 'tall' 86svh | 'medium' 74svh),
// position (object-position), video (URL; desktop-only, after load, never with reduced motion
// or Save-Data), vt (view-transition-name for the room card → hero morph),
// layout ('overlay' = caption over a full-bleed photo · 'stacked' = a title page on paper with the
// photo full width beneath it; pair 'stacked' with <Layout solid-header>).
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useHero } from '@/composables/useResponsiveImage';
import { useLocale } from '@/composables/useLocale';
import { afterLoad } from '@/theme/loader';
import Heading from './Heading.vue';
import Icon from './Icon.vue';
import { media } from '../lib/media';
import { prefersReducedMotion } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    src: { type: String, default: '' },
    alt: { type: String, default: '' },
    label: { type: String, default: '' },
    title: { type: String, default: '' },
    lead: { type: String, default: '' },
    size: { type: String, default: 'full' },
    position: { type: String, default: '' },
    video: { type: String, default: '' },
    vt: { type: String, default: '' },
    layout: { type: String, default: 'overlay' },
    // stacked only: the photo's real width in px when it is smaller than the screen — it is then
    // framed at that width (3:2) instead of stretched full width, so it is never upscaled
    mediaMax: { type: Number, default: 0 },
});

const page = usePage();
const { ml } = useLocale();
const hero = useHero();

// Preloaded hero on a full page load; a responsive variant after client-side navigation
const imgAttrs = computed(() => (page.props.lcp ? hero(props.src) : { ...media(props.src, '100vw'), fetchpriority: 'high' }));

const videoSrc = ref('');
const playing = ref(false);
const paused = ref(false);
const videoEl = ref(null);
let alive = true;

onMounted(() => {
    if (!props.video) return;
    afterLoad().then(() => {
        if (!alive) return;
        const wide = window.matchMedia('(min-width: 900px)').matches;
        if (wide && !prefersReducedMotion() && !navigator.connection?.saveData) videoSrc.value = props.video;
    });
});
onBeforeUnmount(() => {
    alive = false;
});

const toggleVideo = () => {
    const v = videoEl.value;
    if (!v) return;
    if (v.paused) {
        v.play().catch(() => {});
        paused.value = false;
    } else {
        v.pause();
        paused.value = true;
    }
};
</script>

<template>
    <!-- Title page: label, H1 and lead on paper, the photograph full width beneath -->
    <section v-if="layout === 'stacked'" class="a-hero-s a-tone-paper" :class="`a-hero-s--${size}`" :style="position ? { '--pos': position } : null">
        <div class="a-wrap a-hero-s__head">
            <div class="a-hero-s__caption">
                <p v-if="label" class="a-label">{{ label }}</p>
                <Heading as="h1" size="display" class="a-hero-s__title" :text="title" reveal="load" />
                <p v-if="lead" class="a-lead a-hero-s__lead">{{ lead }}</p>
            </div>
            <div v-if="$slots.actions || $slots.aside" class="a-hero-s__side">
                <slot name="aside" />
                <div v-if="$slots.actions" class="a-hero-s__actions"><slot name="actions" /></div>
            </div>
        </div>
        <div class="a-hero-s__media" :class="{ 'is-framed': mediaMax }" :style="[vt ? { viewTransitionName: vt } : null, mediaMax ? { '--media-max': `${mediaMax}px` } : null]">
            <img class="a-hero__img" v-bind="imgAttrs" :alt="alt">
        </div>
    </section>

    <section v-else class="a-hero" :class="size !== 'full' ? `a-hero--${size}` : null" :style="position ? { '--pos': position } : null">
        <div class="a-hero__media" :style="vt ? { viewTransitionName: vt } : null">
            <img class="a-hero__img" v-bind="imgAttrs" :alt="alt">
            <video
                v-if="videoSrc"
                ref="videoEl"
                class="a-hero__video"
                :class="{ 'is-playing': playing }"
                :src="videoSrc"
                muted
                autoplay
                loop
                playsinline
                preload="auto"
                aria-hidden="true"
                tabindex="-1"
                @loadeddata="(e) => e.target.play().catch(() => {})"
                @playing="playing = true"
            ></video>
        </div>
        <div class="a-hero__content">
            <div class="a-wrap a-hero__grid">
                <div class="a-hero__caption">
                    <p v-if="label" class="a-label a-hero__label">{{ label }}</p>
                    <Heading as="h1" size="display" class="a-hero__title" :text="title" reveal="load" />
                    <p v-if="lead" class="a-hero__lead">{{ lead }}</p>
                    <div v-if="$slots.actions" class="a-hero__actions"><slot name="actions" /></div>
                </div>
                <div v-if="$slots.aside || video" class="a-hero__aside">
                    <slot name="aside" />
                    <!-- Rendered (hidden) from the start so the aside doesn't move when the video starts -->
                    <button v-if="video" type="button" class="a-video-toggle" :class="{ 'is-ready': playing }" :tabindex="playing ? null : -1" :aria-hidden="playing ? null : 'true'" @click="toggleVideo">
                        <Icon :name="paused ? 'play' : 'pause'" />
                        {{ paused ? ml(S.playVideo) : ml(S.pauseVideo) }}
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
