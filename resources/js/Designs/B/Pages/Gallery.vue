<script setup>
import { computed, nextTick, ref } from 'vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Layout from '../Layout.vue';
import { useB, pad } from '../composables/useB';
import { vReveal } from '../directives';
import PageHero from '../Components/PageHero.vue';
import GalleryLightbox from '../Components/GalleryLightbox.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    items: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, locale, site, L } = useB();

// Gallery categories are stored as plain (English) strings — translated here (classic labels)
const CATEGORY_LABELS = {
    Hotel: { en: 'Hotel', mk: 'Хотел', sr: 'Hotel', tr: 'Otel', sq: 'Hotel' },
    Restaurant: { en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' },
    Rooms: { en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhoma' },
    Spa: { en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' },
    Pool: { en: 'Pool', mk: 'Базен', sr: 'Bazen', tr: 'Havuz', sq: 'Pishinë' },
    Events: { en: 'Events', mk: 'Настани', sr: 'Dešavanja', tr: 'Etkinlikler', sq: 'Ngjarje' },
    Congress: { en: 'Congress', mk: 'Конгресен Центар', sr: 'Kongresni Centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' },
    Exterior: { en: 'Exterior', mk: 'Надворешност', sr: 'Eksterijer', tr: 'Dış Mekan', sq: 'Jashtë' },
    Interior: { en: 'Interior', mk: 'Ентериер', sr: 'Enterijer', tr: 'İç Mekan', sq: 'Brenda' },
};
const categoryLabel = (category) => (CATEGORY_LABELS[category] ? ml(CATEGORY_LABELS[category]) : category);
// title/description may be a plain string or a { en, mk, … } map
const text = (value) => (value && typeof value === 'object' ? value[locale.value] || value.en || Object.values(value)[0] || '' : value || '');

// Stored paths are relative to /assets/paradise (WebP variants when available); full URLs stay as they are
const img = (path, sizes) => {
    const p = String(path || '');
    if (/^(https?:)?\/\//.test(p) || (p.startsWith('/') && !p.startsWith('/assets/paradise/'))) return { src: p };
    return responsiveImage(p, sizes);
};

// Shown only when the CMS gallery is empty: the hotel's own photography from the site
const FALLBACK = {
    Hotel: ['img/library/hotel-twilight.webp', 'img/about-us-modified.webp', 'img/library/sport-football.webp', 'img/activities/teniszaweb.webp'],
    Rooms: ['img/library/suite-presidential-living.webp', 'img/library/suite-executive-lounge.webp', 'img/library/bedroom-window.webp', 'img/library/bedroom-headboard-detail.webp', 'img/library/twin-room.webp', 'img/library/suite-presidential-vanity.webp'],
    Spa: ['img/library/spa-pool-cascade.webp', 'img/library/spa-pool-lights.webp', 'img/library/spa-loungers.webp', 'img/library/spa-relax.webp'],
    Restaurant: ['img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp', 'img/library/terrace-cocktail.webp'],
    Events: ['img/library/congress-hall.webp', 'img/celebrations/celebrations-banner.webp'],
};

// The theme's grey demo images ("1600 × 1000" placeholders) that the seeded gallery points to:
// never show them; when nothing real is left the hotel's own photography is shown instead
const isPlaceholder = (path) => /^\/?(assets\/paradise\/)?img\/(rooms\/(\d+|\d+_b|opt_\d+)\.jpg|local_amenities_\d+\.jpg)$/.test(String(path || ''));

// ---- Tile spans: a repeating 8-photo pattern on a 4-column grid (big 2×2, wide 2×1, singles),
// with the last photos of a category arranged so every row is complete (no holes).
const TAILS = { 1: ['F'], 2: ['B', 'B'], 3: ['B', 'W', 'W'], 4: ['B', 'S', 'S', 'W'], 5: ['B', 'S', 'S', 'S', 'S'], 6: ['B', 'S', 'S', 'W', 'W', 'W'], 7: ['B', 'S', 'S', 'S', 'S', 'W', 'W'] };
const CYCLE = ['B', 'S', 'S', 'S', 'S', 'W', 'S', 'S'];
const spansFor = (n) => {
    const out = [];
    let cycle = 0;
    while (out.length < n) {
        const left = n - out.length;
        const block = left >= 8 && left !== 9 ? CYCLE : TAILS[Math.min(left, 7)] || CYCLE;
        // every other block puts its big photo on the right
        const ordered = cycle % 2 && block[0] === 'B' && block.length >= 5 ? ['S', 'S', 'B', ...block.slice(3)] : block;
        out.push(...ordered.slice(0, left));
        cycle += 1;
    }
    return out;
};
// phones (2 columns): every third photo full width, an unpaired last photo too
const mobileSpan = (i, n) => (i % 3 === 0 || (i === n - 1 && (i % 3) === 1) ? 'full' : 'half');

const groups = computed(() => {
    const source = props.items && !Array.isArray(props.items) ? props.items : {};
    let list = Object.entries(source)
        .map(([category, items]) => ({ category, items: (Array.isArray(items) ? items : Object.values(items || {})).filter((it) => it?.image && !isPlaceholder(it.image)) }))
        .filter((g) => g.items.length);
    const fallback = !list.length;
    if (fallback) list = Object.entries(FALLBACK).map(([category, paths]) => ({ category, items: paths.map((image, i) => ({ id: `${category}-${i}`, image, category })) }));
    return list.map((g, gi) => {
        const spans = spansFor(g.items.length);
        return {
            key: g.category,
            label: categoryLabel(g.category),
            index: pad(gi + 1),
            items: g.items.map((item, i) => {
                const title = text(item.title);
                const description = text(item.description);
                const label = categoryLabel(g.category);
                const span = spans[i];
                const sizes = span === 'B' || span === 'F' ? '(min-width: 1024px) 50vw, 100vw' : span === 'W' ? '(min-width: 1024px) 50vw, 100vw' : '(min-width: 1024px) 25vw, 50vw';
                return {
                    id: item.id ?? `${g.category}-${i}`,
                    span,
                    mspan: mobileSpan(i, g.items.length),
                    thumb: img(item.image, sizes),
                    full: img(item.image, '100vw'),
                    alt: title && title !== description ? `${label} — ${title}` : `${label} — ${L.value.photo} ${i + 1}`,
                    meta: `${label} · ${pad(i + 1)}`,
                    caption: [title, description].filter(Boolean).join(' — '),
                };
            }),
        };
    });
});
const total = computed(() => groups.value.reduce((sum, g) => sum + g.items.length, 0));

// ---- Filter (View Transition where supported)
const active = ref('all');
const visible = computed(() => (active.value === 'all' ? groups.value : groups.value.filter((g) => g.key === active.value)));
const flat = computed(() => visible.value.flatMap((g) => g.items));
const quiet = () => window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
const filter = (key) => {
    if (key === active.value) return;
    const apply = () => { active.value = key; return nextTick(); };
    if (document.startViewTransition && !quiet()) document.startViewTransition(apply);
    else apply();
};

// ---- Lightbox
const open = ref(null);
const openAt = (item) => { open.value = flat.value.findIndex((x) => x.id === item.id); };

// Missing files: hide the broken image, show the sun placeholder
const broken = ref(new Set());
const onError = (id) => { broken.value = new Set([...broken.value, id]); };

const allLabel = computed(() => ml({ en: 'All', mk: 'Сите', sr: 'Sve', tr: 'Tümü', sq: 'Të gjitha' }));
const filterLabel = computed(() => ml({ en: 'Filter photos', mk: 'Филтрирај фотографии', sr: 'Filtriraj fotografije', tr: 'Fotoğrafları filtrele', sq: 'Filtro fotot' }));
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
    >
        <PageHero
            image="img/library/suite-presidential-study.webp"
            :alt="site.site_name || 'Hotel Aleksandar Palace'"
            :title="t('nav.gallery')"
            :eyebrow="site.site_name || ''"
            :lead="ml({ en: 'The hotel, rooms, restaurant and halls in photos.', mk: 'Хотелот, собите, ресторанот и салите во фотографии.', sr: 'Hotel, sobe, restoran i sale u fotografijama.', tr: 'Fotoğraflarla otel, odalar, restoran ve salonlar.', sq: 'Hoteli, dhomat, restoranti dhe sallat në fotografi.' })"
            size="short"
            pos="50% 55%"
        />

        <section class="b-section b-section--after-hero b-tone-night b-gl">
            <div class="b-wrap">
                <div v-if="groups.length > 1" class="b-gl__filter" role="group" :aria-label="filterLabel">
                    <button type="button" class="b-gl__chip" :aria-pressed="active === 'all' ? 'true' : 'false'" @click="filter('all')">
                        {{ allLabel }}<sup class="b-num">{{ total }}</sup>
                    </button>
                    <button v-for="g in groups" :key="g.key" type="button" class="b-gl__chip" :aria-pressed="active === g.key ? 'true' : 'false'" @click="filter(g.key)">
                        {{ g.label }}<sup class="b-num">{{ g.items.length }}</sup>
                    </button>
                </div>

                <div v-for="g in visible" :key="g.key" class="b-gl__group">
                    <header class="b-gl__head">
                        <h2 class="b-gl__title">{{ g.label }}</h2>
                    </header>
                    <ul class="b-gl__grid">
                        <li
                            v-for="(item, i) in g.items"
                            :key="item.id"
                            v-reveal="'clip'"
                            class="b-gl__tile"
                            :class="[`is-${item.span}`, `is-m-${item.mspan}`, { 'is-broken': broken.has(item.id) }]"
                            :style="{ '--d': i % 4, viewTransitionName: `b-gl-${String(item.id).replace(/[^a-zA-Z0-9_-]/g, '')}` }"
                        >
                            <button type="button" class="b-gl__btn" :aria-label="`${L.openGallery}: ${item.alt}`" @click="openAt(item)">
                                <img v-if="!broken.has(item.id)" v-defer loading="lazy" decoding="async" v-bind="item.thumb" :alt="item.alt" width="800" height="600" @error="onError(item.id)">
                                <SunMark v-else class="b-gl__ph" />
                                <span class="b-gl__cap">
                                    <span class="b-gl__zoom"><Icon name="expand" /></span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <GalleryLightbox v-model="open" :images="flat" />
    </Layout>
</template>

<style>
.b-gl { padding-top: calc(var(--b-section) * 0.7 + 3vw); }
.b-gl__filter {
    display: flex;
    gap: 8px;
    margin-bottom: clamp(48px, 7vw, 110px);
    overflow-x: auto;
    margin-inline: calc(var(--b-gutter) * -1);
    padding: 4px var(--b-gutter);
    scrollbar-width: none;
}
.b-gl__filter::-webkit-scrollbar { display: none; }
@media (min-width: 768px) { .b-gl__filter { flex-wrap: wrap; overflow: visible; margin-inline: 0; padding-inline: 0; } }
.b-gl__chip {
    display: inline-flex;
    align-items: flex-start;
    gap: 4px;
    flex: none;
    min-height: 48px;
    padding: 0.85em 1.2em;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r-pill);
    font-family: var(--b-font-display);
    font-size: clamp(0.9375rem, 1.2vw, 1.125rem);
    font-weight: 500;
    line-height: 1;
    letter-spacing: -0.02em;
    transition: background-color var(--b-dur-fast) var(--b-ease), border-color var(--b-dur-fast) var(--b-ease), color var(--b-dur-fast) var(--b-ease);
}
.b-gl__chip sup { font-size: 0.6875rem; letter-spacing: 0.04em; color: var(--b-fg-muted); transform: translateY(-0.2em); }
.b-gl__chip[aria-pressed='true'] { background: var(--b-sun); border-color: var(--b-sun); color: var(--b-night); }
.b-gl__chip[aria-pressed='true'] sup { color: var(--b-night); }
@media (hover: hover) { .b-gl__chip:not([aria-pressed='true']):hover { border-color: var(--b-fg); } }

.b-gl__group { container-type: inline-size; }
.b-gl__group + .b-gl__group { margin-top: clamp(72px, 10vw, 160px); }
.b-gl__head {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: baseline;
    gap: 14px;
    margin-bottom: clamp(20px, 2.6vw, 36px);
    padding-bottom: clamp(12px, 1.4vw, 18px);
    border-bottom: 1px solid var(--b-line);
}
.b-gl__title {
    font-size: clamp(1.9rem, 5.6vw, 5.6rem);
    font-weight: 700;
    line-height: 0.92;
    letter-spacing: -0.045em;
    text-transform: uppercase;
}

/* Mosaic: 2 columns on phones, 4 from 1024px; cells keep a fixed ratio (no layout shift) */
.b-gl__grid {
    --cols: 2;
    --gap: var(--b-gap);
    --cell: calc((100cqi - (var(--cols) - 1) * var(--gap)) / var(--cols));
    display: grid;
    grid-template-columns: repeat(var(--cols), minmax(0, 1fr));
    grid-auto-rows: calc(var(--cell) * 0.95);
    grid-auto-flow: dense;
    gap: var(--gap);
}
@supports not (width: 1cqi) { .b-gl__grid { grid-auto-rows: 44vw; } }
.b-gl__tile { min-width: 0; }
.b-gl__tile.is-m-full { grid-column: span 2; }
@media (min-width: 1024px) {
    .b-gl__grid { --cols: 4; grid-auto-rows: calc(var(--cell) * 0.78); }
    .b-gl__tile.is-m-full { grid-column: auto; }
    .b-gl__tile.is-B { grid-column: span 2; grid-row: span 2; }
    .b-gl__tile.is-W { grid-column: span 2; }
    .b-gl__tile.is-F { grid-column: span 4; grid-row: span 2; }
}
.b-gl__btn {
    position: relative;
    display: block;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: var(--b-r-sm);
    background: var(--b-concrete);
    cursor: zoom-in;
}
.b-gl__btn img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out), opacity var(--b-dur) var(--b-ease); }
.b-gl__ph { position: absolute; inset: 50% auto auto 50%; width: 22%; max-width: 72px; translate: -50% -50%; color: var(--b-concrete-2); }
.b-gl__cap { position: absolute; inset: 12px 12px auto; display: flex; align-items: flex-start; justify-content: space-between; pointer-events: none; }
.b-gl__zoom {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--b-sun);
    color: var(--b-night);
    opacity: 0;
    transform: scale(0.6) rotate(-45deg);
    transition: opacity var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease);
}
.b-gl__zoom svg { width: 17px; height: 17px; }
@media (hover: hover) {
    .b-gl__grid:has(.b-gl__btn:hover) .b-gl__btn:not(:hover) img { opacity: 0.45; }
    .b-gl__btn:hover img { transform: scale(1.06); }
    .b-gl__btn:hover .b-gl__zoom { opacity: 1; transform: none; }
}
.b-gl__btn:focus-visible { outline-offset: 3px; }
.b-gl__btn:focus-visible .b-gl__zoom { opacity: 1; transform: none; }
@media (hover: none) { .b-gl__zoom { opacity: 1; transform: none; width: 34px; height: 34px; } }

html:has(.b-gl)::view-transition-group(*) { animation-duration: 520ms; animation-timing-function: cubic-bezier(0.7, 0, 0.2, 1); }
</style>
