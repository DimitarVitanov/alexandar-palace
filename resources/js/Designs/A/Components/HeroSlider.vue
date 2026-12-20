<script setup>
// Full-screen home hero with a crossfading photo slider and a slow Ken Burns zoom.
// Slide 1 is the server-preloaded LCP image, painted at once (never faded in). The other
// slides are only added after the page has loaded, and each is decoded before it is shown.
// Reduced motion: no autoplay and no zoom (the progress lines still switch slides).
//
//   <HeroSlider :slides="[{ path, alt, caption, position }, …]" label="…" title="…" text="…">
//       <template #actions>…</template>
//   </HeroSlider>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { afterLoad } from '@/theme/loader';
import { img, useHeroImage } from '../lib/media';

const props = defineProps({
    slides: { type: Array, required: true }, // [{ path, alt, caption, position }]
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    interval: { type: Number, default: 6500 },
});

const hero = useHeroImage();
const root = ref(null);

const current = ref(0);
const previous = ref(-1);
const cycle = ref(0); // restarts the progress line animation
const extrasReady = ref(false); // other slides rendered (after load)
const loaded = ref(new Set([0])); // slides decoded and ready to show
const playing = ref(false);
const reduced = ref(false);

const firstAttrs = hero(props.slides[0]?.path);
const attrsFor = (slide, i) => (i === 0 ? firstAttrs : img(slide.path, '100vw'));
const caption = computed(() => props.slides[current.value]?.caption || '');

let timer = null;
let visible = true;
let io = null;

const go = (index, user = false) => {
    const n = props.slides.length;
    const next = ((index % n) + n) % n;
    if (next === current.value || !loaded.value.has(next)) return;
    previous.value = current.value;
    current.value = next;
    cycle.value++;
    if (user) schedule();
};

const nextLoaded = () => {
    const n = props.slides.length;
    for (let step = 1; step < n; step++) {
        const i = (current.value + step) % n;
        if (loaded.value.has(i)) return i;
    }
    return current.value;
};

const schedule = () => {
    clearTimeout(timer);
    if (!playing.value || reduced.value) return;
    timer = setTimeout(() => {
        if (visible && document.visibilityState === 'visible') go(nextLoaded());
        else cycle.value++; // keep the progress line honest while paused
        schedule();
    }, props.interval);
};

// Decode a slide before it can be shown, so a crossfade never reveals a half-loaded photo
const preload = (slide, i) => new Promise((resolve) => {
    const a = img(slide.path, '100vw');
    const im = new Image();
    im.decoding = 'async';
    if (a.srcset) {
        im.sizes = a.sizes;
        im.srcset = a.srcset;
    }
    im.src = a.src;
    const done = () => {
        loaded.value = new Set([...loaded.value, i]);
        resolve();
    };
    (im.decode ? im.decode() : Promise.resolve()).then(done, done);
});

const onVisibility = () => {
    if (document.visibilityState === 'visible') schedule();
};

onMounted(() => {
    reduced.value = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
    io = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }, { threshold: 0.2 });
    if (root.value) io.observe(root.value);
    document.addEventListener('visibilitychange', onVisibility);

    afterLoad().then(async () => {
        if (navigator.connection?.saveData) return;
        extrasReady.value = true;
        // Load in order; start the rotation once the second slide is ready
        for (let i = 1; i < props.slides.length; i++) {
            await preload(props.slides[i], i);
            if (i === 1) {
                playing.value = true;
                cycle.value++;
                schedule();
            }
        }
    });
});

onUnmounted(() => {
    clearTimeout(timer);
    io?.disconnect();
    document.removeEventListener('visibilitychange', onVisibility);
});
</script>

<template>
    <section ref="root" class="a-hero a-hero--slider" :class="{ 'is-playing': playing && !reduced }" :style="{ '--a-slide-ms': `${interval}ms` }">
        <div class="a-hero__media">
            <template v-for="(slide, i) in slides" :key="slide.path">
                <div
                    v-if="i === 0 || extrasReady"
                    class="a-hero__slide"
                    :class="{ 'is-active': i === current, 'is-prev': i === previous && i !== current }"
                    :aria-hidden="i === current ? undefined : 'true'"
                >
                    <img
                        class="a-hero__img"
                        v-bind="attrsFor(slide, i)"
                        :alt="i === 0 ? slide.alt : ''"
                        :style="slide.position ? { objectPosition: slide.position } : null"
                        :loading="i === 0 ? undefined : 'lazy'"
                        decoding="async"
                    >
                </div>
            </template>
        </div>
        <div class="a-hero__shade" aria-hidden="true"></div>

        <div class="a-hero__content">
            <p v-if="label" class="a-label a-label--light a-label--ruled a-hero__label">{{ label }}</p>
            <h1 class="a-hero__title">{{ title }}</h1>
            <p v-if="text" class="a-hero__text">{{ text }}</p>
            <div v-if="$slots.actions" class="a-hero__actions"><slot name="actions" /></div>
        </div>

        <div class="a-hero__footer">
            <p class="a-hero__caption" aria-live="polite">
                <span class="a-hero__count">{{ String(current + 1).padStart(2, '0') }} / {{ String(slides.length).padStart(2, '0') }}</span>
                <span class="a-hero__caption-text">{{ caption }}</span>
            </p>
            <div class="a-hero__dots" role="group" :aria-label="slides.map((s) => s.caption).join(', ')">
                <button
                    v-for="(slide, i) in slides"
                    :key="slide.path"
                    type="button"
                    class="a-hero__dot"
                    :class="{ 'is-active': i === current, 'is-ready': loaded.has(i) }"
                    :aria-label="`${i + 1} / ${slides.length}: ${slide.caption}`"
                    :aria-pressed="i === current ? 'true' : 'false'"
                    :disabled="!loaded.has(i) || undefined"
                    @click="go(i, true)"
                >
                    <span class="a-hero__dot-track"><span v-if="i === current" :key="cycle" class="a-hero__dot-fill"></span></span>
                </button>
            </div>
        </div>
        <slot name="after" />
    </section>
</template>
