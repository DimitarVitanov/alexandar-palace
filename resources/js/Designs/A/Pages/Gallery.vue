<script setup>
// Gallery: every active photo (GalleryController groups them by category) in one art-directed
// grid with a category filter, opening in the design's Lightbox (<dialog>, swipe, arrow keys, Esc,
// lazy images). Fixed aspect-ratio boxes per grid position, so nothing shifts while photos load.
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import ALink from '../Components/ALink.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import Lightbox from '../Components/Lightbox.vue';
import { vReveal } from '../lib/motion';

const props = defineProps({
    items: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const site = useSite();

// Gallery categories are stored as plain (English) strings: the classic page's translations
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
};
const categoryLabel = (category) => categoryLabels[category]?.[locale.value] || category;

// title/description arrive as a string or a { en, mk, … } object
const localizedText = (value) => {
    if (value && typeof value === 'object') return value[locale.value] || value.en || Object.values(value)[0] || '';
    return value || '';
};

const photos = computed(() => Object.entries(props.items || {})
    .filter(([, list]) => Array.isArray(list))
    .flatMap(([category, list]) => list
        .filter((item) => item?.image)
        .map((item) => ({ id: item.id ?? item.image, category, src: item.image, title: localizedText(item.title) }))));

const categories = computed(() => {
    const counts = new Map();
    photos.value.forEach((photo) => counts.set(photo.category, (counts.get(photo.category) || 0) + 1));
    return [...counts].map(([key, count]) => ({ key, label: categoryLabel(key), count }));
});

const filter = ref('all');
const shown = computed(() => (filter.value === 'all' ? photos.value : photos.value.filter((photo) => photo.category === filter.value)));
const altFor = (photo) => photo.title || `${categoryLabel(photo.category)} — ${t('nav.gallery')}`;
const lightboxImages = computed(() => shown.value.map((photo) => ({ src: photo.src, alt: altFor(photo) })));
const lightboxLabel = computed(() => (filter.value === 'all' ? t('nav.gallery') : categoryLabel(filter.value)));

const lightbox = ref(null);
const gridKey = ref(0);
const choose = (key) => {
    if (filter.value === key) return;
    filter.value = key;
    gridKey.value += 1; // re-hang the grid so the frames reveal again
};

// Never upscale: a photo smaller than its tile is shown at its own size on the placeholder tone
const fitSmall = (event) => {
    const img = event.target;
    if (img?.tagName === 'IMG' && img.naturalWidth && img.naturalWidth < img.clientWidth * 0.9) img.classList.add('is-small');
};

// A missing file leaves the quiet placeholder tone instead of a broken-image icon
const hideBroken = (event) => {
    if (event.target?.tagName === 'IMG') event.target.style.visibility = 'hidden';
};

const L = computed(() => ({
    all: ml({ en: 'All', mk: 'Сите', sr: 'Sve', tr: 'Tümü', sq: 'Të gjitha' }),
    photos: ml({ en: 'photographs', mk: 'фотографии', sr: 'fotografija', tr: 'fotoğraf', sq: 'fotografi' }),
    filter: ml({ en: 'Show photographs of', mk: 'Прикажи фотографии од', sr: 'Prikaži fotografije', tr: 'Fotoğrafları göster', sq: 'Shfaq fotografitë e' }),
    open: ml({ en: 'Open photo', mk: 'Отвори фотографија', sr: 'Otvori fotografiju', tr: 'Fotoğrafı aç', sq: 'Hap foton' }),
    empty: ml({ en: 'New photographs are on their way. Until then, come and see the hotel in person.', mk: 'Новите фотографии наскоро пристигнуваат. Дотогаш, дојдете и видете го хотелот во живо.', sr: 'Nove fotografije uskoro stižu. Do tada, dođite i pogledajte hotel uživo.', tr: 'Yeni fotoğraflar yolda. O zamana kadar oteli yerinde görmeye gelin.', sq: 'Fotografitë e reja janë në rrugë. Deri atëherë, ejani ta shihni hotelin nga afër.' }),
}));
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <PageHero
            src="img/library/spa-pool-cascade.webp"
            :alt="ml({ en: 'The indoor pool with its water cascade', mk: 'Затворениот базен со водопадот', sr: 'Zatvoreni bazen s vodopadom', tr: 'Şelaleli kapalı havuz', sq: 'Pishina e brendshme me ujëvarën' })"
            :label="ml({ en: 'The hotel in pictures', mk: 'Хотелот во слики', sr: 'Hotel u slikama', tr: 'Fotoğraflarla otel', sq: 'Hoteli në fotografi' })"
            :title="t('nav.gallery')"
            size="medium"
            position="50% 58%"
        />

        <section class="a-section a-tone-paper gal" :aria-label="t('nav.gallery')">
            <div class="a-wrap">
                <template v-if="photos.length">
                    <!-- Category filter -->
                    <div v-if="categories.length > 1" class="gal-filter" role="group" :aria-label="L.filter">
                        <button type="button" class="gal-filter__btn" :aria-pressed="filter === 'all' ? 'true' : 'false'" @click="choose('all')">
                            <span>{{ L.all }}</span><sup class="a-num">{{ photos.length }}</sup>
                        </button>
                        <button
                            v-for="category in categories"
                            :key="category.key"
                            type="button"
                            class="gal-filter__btn"
                            :aria-pressed="filter === category.key ? 'true' : 'false'"
                            @click="choose(category.key)"
                        >
                            <span>{{ category.label }}</span><sup class="a-num">{{ category.count }}</sup>
                        </button>
                    </div>

                    <p class="a-sr" aria-live="polite">{{ shown.length }} {{ L.photos }} — {{ lightboxLabel }}</p>

                    <!-- Grid -->
                    <ul :key="gridKey" class="gal-grid" :class="{ 'is-few': shown.length < 3 }" @error.capture="hideBroken" @load.capture="fitSmall">
                        <li v-for="(photo, i) in shown" :key="photo.id" class="gal-grid__item">
                            <button type="button" class="gal-item" :aria-label="`${L.open}: ${altFor(photo)} (${i + 1} / ${shown.length})`" @click="lightbox?.open(i)">
                                <ImageFrame :src="photo.src" alt="" ratio="4/5" sizes="(min-width: 900px) 45vw, (min-width: 640px) 50vw, 100vw" />
                                <span class="gal-item__cap">
                                    <span class="a-label">{{ categoryLabel(photo.category) }}</span>
                                    <span class="gal-item__zoom" aria-hidden="true"><Icon name="plus" /></span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </template>

                <div v-else class="gal-empty">
                    <p class="a-lead">{{ L.empty }}</p>
                    <ALink href="/contacts" class="a-link">{{ t('nav.contact') }} <Icon name="arrow" /></ALink>
                </div>
            </div>

            <Lightbox v-if="photos.length" ref="lightbox" :images="lightboxImages" :label="lightboxLabel" />
        </section>
    </Layout>
</template>

<style scoped>
.gal-grid :deep(img.is-small) { object-fit: scale-down; }

/* Filter: an editorial index of categories */
.gal-filter { display: flex; flex-wrap: wrap; gap: 6px clamp(20px, 3vw, 48px); padding-bottom: clamp(28px, 3vw, 44px); margin-bottom: clamp(40px, 5vw, 80px); border-bottom: 1px solid var(--a-rule); }
.gal-filter__btn {
    position: relative; display: inline-flex; align-items: flex-start; gap: 6px; padding: 4px 0 8px;
    font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.75rem, 1.3rem + 2vw, 3.5rem); line-height: 1.05;
    color: var(--a-fg-muted); cursor: pointer; transition: color .5s var(--a-ease);
}
.gal-filter__btn sup { font-size: .875rem; line-height: 1; margin-top: .45em; color: var(--a-accent); top: 0; }
.gal-filter__btn::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1px; background: currentColor; transform: scaleX(0); transform-origin: 0 50%; transition: transform .8s var(--a-ease); }
.gal-filter__btn:hover, .gal-filter__btn[aria-pressed='true'] { color: var(--a-fg); }
.gal-filter__btn[aria-pressed='true']::after { transform: scaleX(1); }

/* Grid: phones — one wide, two side by side (the second a little lower); repeat */
.gal-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px var(--a-gap); align-items: start; }
.gal-grid__item:nth-child(3n + 1) { grid-column: 1 / -1; }
.gal-grid__item:nth-child(3n + 1) :deep(.a-frame__box) { aspect-ratio: 3 / 2; }
.gal-grid__item:nth-child(3n) { margin-top: 40px; }

/* From 900px: [7 | 5] then [4 | 4 | 4], every row with its own rhythm */
@media (min-width: 900px) {
    .gal-grid { grid-template-columns: repeat(12, minmax(0, 1fr)); row-gap: clamp(56px, 6vw, 112px); }
    .gal-grid__item:nth-child(n) { grid-column: span 4; margin-top: 0; }
    .gal-grid__item:nth-child(n) :deep(.a-frame__box) { aspect-ratio: 4 / 5; }
    .gal-grid__item:nth-child(5n + 1) { grid-column: 1 / span 7; }
    .gal-grid__item:nth-child(5n + 1) :deep(.a-frame__box) { aspect-ratio: 3 / 2; }
    .gal-grid__item:nth-child(5n + 2) { grid-column: 9 / span 4; align-self: end; }
    .gal-grid__item:nth-child(5n + 2) :deep(.a-frame__box) { aspect-ratio: 4 / 5; }
    .gal-grid__item:nth-child(5n + 3) :deep(.a-frame__box) { aspect-ratio: 1 / 1; }
    .gal-grid__item:nth-child(5n + 4) { margin-top: clamp(64px, 8vw, 144px); }
    .gal-grid__item:nth-child(5n) :deep(.a-frame__box) { aspect-ratio: 3 / 4; }
    .gal-grid__item:nth-child(5n) { margin-top: clamp(24px, 3vw, 56px); }
    .gal-grid.is-few .gal-grid__item:nth-child(2) { align-self: start; margin-top: clamp(64px, 8vw, 144px); }
}

.gal-item { display: grid; gap: 14px; width: 100%; padding: 0; text-align: left; cursor: zoom-in; color: var(--a-fg); }
.gal-item :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.gal-item:hover :deep(.a-frame__layer) { transform: scale(1.035); }
.gal-item:focus-visible { outline-offset: 6px; }
.gal-item__cap { display: flex; align-items: baseline; gap: 12px; }
.gal-item__zoom { margin-left: auto; display: grid; place-items: center; width: 28px; height: 28px; border: 1px solid var(--a-rule-strong); border-radius: 50%; opacity: 0; transform: scale(.8); transition: opacity .5s var(--a-ease), transform .5s var(--a-ease); align-self: center; }
.gal-item__zoom svg { width: 10px; height: 10px; }
.gal-item:hover .gal-item__zoom, .gal-item:focus-visible .gal-item__zoom { opacity: 1; transform: none; }
@media (hover: none) { .gal-item__zoom { opacity: 1; transform: none; } }

.gal-empty { display: grid; gap: 28px; justify-items: start; max-width: 38em; }
</style>
