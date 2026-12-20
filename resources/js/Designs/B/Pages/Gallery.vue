<script setup>
// Gallery · full-screen hero, category filter, an edge-to-edge mosaic (12-column grid: large, tall
// and regular tiles, fixed row heights so nothing shifts) and the shared Lightbox.
// CMS items that still point to the theme's grey demo files are skipped; with none left, the
// hotel's photo library (media.js) is shown instead.
import { ref, computed } from 'vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Lightbox from '../Components/Lightbox.vue';
import Button from '../Components/Button.vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';
import { LIBRARY, isPlaceholder, libraryPhotos, localized } from '../media';

const props = defineProps({
    items: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const heroImg = useHero();
const { t, ml, locale, s, siteName, onlineBooking } = useB();

// Categories are stored as plain English strings (same map as classic, plus Sport)
const categoryLabels = {
    Hotel: { en: 'Hotel', mk: 'Хотел', sr: 'Hotel', tr: 'Otel', sq: 'Hotel' },
    Restaurant: { en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' },
    Rooms: { en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhoma' },
    Spa: { en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' },
    Pool: { en: 'Pool', mk: 'Базен', sr: 'Bazen', tr: 'Havuz', sq: 'Pishinë' },
    Events: { en: 'Events', mk: 'Настани', sr: 'Dešavanja', tr: 'Etkinlikler', sq: 'Ngjarje' },
    Congress: { en: 'Congress', mk: 'Конгресен Центар', sr: 'Kongresni Centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' },
    Exterior: { en: 'Exterior', mk: 'Надворешност', sr: 'Eksterijer', tr: 'Dış Mekan', sq: 'Jashtë' },
    Interior: { en: 'Interior', mk: 'Ентериер', sr: 'Enterijer', tr: 'İç Mekan', sq: 'Brenda' },
    Sport: { en: 'Sport', mk: 'Спорт', sr: 'Sport', tr: 'Spor', sq: 'Sport' },
};
const categoryLabel = (category) => (categoryLabels[category] ? ml(categoryLabels[category]) : category);

// Real CMS photos (grouped by category in the prop)
const cmsPhotos = computed(() => {
    const groups = props.items && typeof props.items === 'object' ? props.items : {};
    return Object.entries(groups).flatMap(([category, list]) => (Array.isArray(list) ? list : [])
        .filter((item) => !isPlaceholder(item?.image))
        .map((item) => ({
            key: `cms-${item.id}`,
            src: item.image,
            cat: category,
            title: localized(item.title, locale.value),
            alt: localized(item.title, locale.value) || `${categoryLabel(category)} · ${siteName.value}`,
            portrait: false,
        })));
});
const photos = computed(() => (cmsPhotos.value.length
    ? cmsPhotos.value
    : libraryPhotos(ml).map((p) => ({ key: p.src, src: p.src, cat: p.cat, title: p.alt, alt: p.alt, portrait: p.h > p.w }))));

const filter = ref('all');
const categories = computed(() => {
    const counts = new Map();
    photos.value.forEach((p) => counts.set(p.cat, (counts.get(p.cat) || 0) + 1));
    return [...counts].map(([key, count]) => ({ key, count, label: categoryLabel(key) }));
});
const shown = computed(() => (filter.value === 'all' ? photos.value : photos.value.filter((p) => p.cat === filter.value)));

// Tile size: portrait photos tall; every fifth landscape photo large (8 × 2), the rest regular
const tiles = computed(() => {
    let landscape = 0;
    return shown.value.map((p) => {
        let size = 'reg';
        if (p.portrait) size = 'tall';
        else size = landscape++ % 5 === 0 ? 'big' : 'reg';
        const sizes = size === 'big' ? '(min-width: 768px) 66vw, 100vw' : '(min-width: 768px) 33vw, 50vw';
        const r = responsiveImage(p.src, sizes);
        return { ...p, size, img: r.srcset ? r : { src: asset(p.src) } };
    });
});

const lightbox = ref(null);
const lightboxImages = computed(() => shown.value.map((p) => ({ src: p.src, alt: p.alt })));

const copy = computed(() => ({
    heroAlt: ml(LIBRARY.find((p) => p.src === 'img/library/suite-executive-lounge.webp')?.alt || {}),
    heroText: ml({ en: 'Rooms and suites, the spa, the courts and the halls.', mk: 'Соби и апартмани, спа центарот, теренот и салите.', sr: 'Sobe i apartmani, spa centar, tereni i sale.', tr: 'Odalar ve süitler, spa, kortlar ve salonlar.', sq: 'Dhoma dhe suita, spa, fushat dhe sallat.' }),
    all: ml({ en: 'All', mk: 'Сите', sr: 'Sve', tr: 'Tümü', sq: 'Të gjitha' }),
    filterLabel: ml({ en: 'Show photos of', mk: 'Прикажи фотографии од', sr: 'Prikaži fotografije', tr: 'Fotoğrafları göster', sq: 'Shfaq fotot e' }),
    count: (n) => ml({ en: `${n} photos`, mk: `${n} фотографии`, sr: `${n} fotografija`, tr: `${n} fotoğraf`, sq: `${n} foto` }),
    endTitle: ml({ en: 'See it in person', mk: 'Видете го во живо', sr: 'Doživite ga uživo', tr: 'Yerinde görün', sq: 'Shiheni nga afër' }),
    endText: ml({ en: 'Beside the city park, on the right bank of the Vardar.', mk: 'Покрај Градскиот парк, на десниот брег на Вардар.', sr: 'Pored Gradskog parka, na desnoj obali Vardara.', tr: 'Şehir Parkı\'nın yanında, Vardar\'ın sağ kıyısında.', sq: 'Pranë Parkut të Qytetit, në bregun e djathtë të Vardarit.' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <PageHero :image="heroImg(asset('img/library/suite-executive-lounge.webp'))" :alt="copy.heroAlt" :label="siteName"
                  :title="t('nav.gallery')" :text="copy.heroText" position="50% 55%" mobile-position="40% 50%" />

        <section class="b-section b-gallery" aria-labelledby="b-gallery-title">
            <div class="b-container b-gallery__head">
                <SectionTitle id="b-gallery-title" :label="copy.count(shown.length)" :title="filter === 'all' ? t('nav.gallery') : categoryLabel(filter)" :rule="false" />
                <div v-if="categories.length > 1" v-reveal="{ delay: 150 }" class="b-filter b-reveal" role="group" :aria-label="copy.filterLabel">
                    <button type="button" class="b-filter__btn" :aria-pressed="filter === 'all' ? 'true' : 'false'" @click="filter = 'all'">
                        {{ copy.all }}<sup>{{ photos.length }}</sup>
                    </button>
                    <button v-for="cat in categories" :key="cat.key" type="button" class="b-filter__btn" :aria-pressed="filter === cat.key ? 'true' : 'false'" @click="filter = cat.key">
                        {{ cat.label }}<sup>{{ cat.count }}</sup>
                    </button>
                </div>
            </div>

            <ul :key="filter" class="b-mosaic" :aria-label="t('nav.gallery')">
                <li v-for="(tile, i) in tiles" :key="tile.key" v-reveal="{ delay: (i % 3) * 110 }" class="b-mosaic__tile b-reveal" :class="`b-mosaic__tile--${tile.size}`">
                    <button type="button" class="b-mosaic__btn" :aria-label="`${s.openPhoto}: ${tile.alt}`" @click="lightbox = i">
                        <img v-defer v-bind="tile.img" :alt="tile.alt" width="1600" height="1067" loading="lazy" decoding="async">
                        <span class="b-mosaic__cap" aria-hidden="true">
                            <span class="b-label">{{ categoryLabel(tile.cat) }}</span>
                            <span v-if="tile.title" class="b-mosaic__title">{{ tile.title }}</span>
                        </span>
                    </button>
                </li>
            </ul>
            <Lightbox v-model:index="lightbox" :images="lightboxImages" />
        </section>

        <section class="b-section b-section--coal b-center" aria-labelledby="b-gallery-end">
            <div class="b-container b-container--narrow">
                <SectionTitle id="b-gallery-end" :label="siteName" :title="copy.endTitle" :text="copy.endText" align="center" />
                <div v-reveal="{ delay: 200 }" class="b-actions b-actions--center b-reveal" style="margin-top: 40px">
                    <Button :href="onlineBooking ? '/booking' : '/contacts'" variant="sand">{{ onlineBooking ? s.bookStay : s.sendEnquiry }}</Button>
                    <Button href="/rooms" variant="link">{{ t('nav.rooms') }}</Button>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* ───────────── Gallery (design B) ───────────── */
.b-site .b-gallery {
    padding-bottom: 6px;
}
.b-site .b-gallery__head {
    display: grid;
    gap: 32px;
    margin-bottom: clamp(40px, 5vw, 72px);
}
@media (min-width: 1024px) {
    .b-site .b-gallery__head {
        grid-template-columns: auto 1fr;
        align-items: end;
    }
}
.b-site .b-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 26px;
}
@media (min-width: 1024px) {
    .b-site .b-filter {
        justify-content: flex-end;
    }
}
.b-site .b-filter__btn {
    position: relative;
    min-height: 44px;
    padding: 8px 0;
    font-size: 11.5px;
    font-weight: 450;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: var(--b-ink-3);
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-filter__btn sup {
    margin-left: 4px;
    font-size: 9px;
    letter-spacing: 0.05em;
    color: var(--b-sand);
}
.b-site .b-filter__btn::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0.24em;
    bottom: 6px;
    height: 1px;
    background: var(--b-sand);
    transform: scaleX(0);
    transform-origin: 0 50%;
    transition: transform var(--b-t2) var(--b-ease);
}
.b-site .b-filter__btn:hover,
.b-site .b-filter__btn[aria-pressed='true'] {
    color: var(--b-ink);
}
.b-site .b-filter__btn[aria-pressed='true']::after {
    transform: scaleX(1);
}

/* Mosaic: 2 columns on phones, 12 on larger screens; fixed row heights (no layout shift) */
.b-site .b-mosaic {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-auto-rows: 46vw;
    grid-auto-flow: dense;
    gap: 6px;
    padding-inline: 6px;
}
.b-site .b-mosaic__tile--big {
    grid-column: span 2;
    grid-row: span 2;
}
.b-site .b-mosaic__tile--tall {
    grid-row: span 2;
}
@media (min-width: 768px) {
    .b-site .b-mosaic {
        grid-template-columns: repeat(12, minmax(0, 1fr));
        grid-auto-rows: clamp(200px, 23vw, 380px);
    }
    .b-site .b-mosaic__tile {
        grid-column: span 4;
    }
    .b-site .b-mosaic__tile--big {
        grid-column: span 8;
    }
}
.b-site .b-mosaic__btn {
    position: relative;
    display: block;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background: var(--b-coal);
    cursor: zoom-in;
}
.b-site .b-mosaic__btn img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.8s var(--b-ease);
}
.b-site .b-mosaic__btn::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(12, 11, 10, 0.78) 0%, rgba(12, 11, 10, 0) 46%);
    opacity: 0;
    transition: opacity var(--b-t2) var(--b-ease);
}
.b-site .b-mosaic__cap {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 22px 24px;
    text-align: left;
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity var(--b-t2) var(--b-ease),
        transform var(--b-t2) var(--b-ease);
}
.b-site .b-mosaic__title {
    font-size: 15px;
    line-height: 1.4;
    color: var(--b-ink);
}
@media (hover: hover) {
    .b-site .b-mosaic__btn:hover img {
        transform: scale(1.045);
    }
    .b-site .b-mosaic__btn:hover::after,
    .b-site .b-mosaic__btn:hover .b-mosaic__cap {
        opacity: 1;
        transform: none;
    }
}
.b-site .b-mosaic__btn:focus-visible {
    outline-offset: -3px;
}
.b-site .b-mosaic__btn:focus-visible::after,
.b-site .b-mosaic__btn:focus-visible .b-mosaic__cap {
    opacity: 1;
    transform: none;
}
</style>
