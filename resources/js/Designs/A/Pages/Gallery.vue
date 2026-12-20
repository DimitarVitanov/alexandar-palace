<script setup>
// Design A · Gallery. Same props as classic Gallery (GalleryController@index: `items` grouped by
// category). The hotel's photo library is the curated base; CMS gallery items are added to their
// category, except placeholder/rejected files (lib/placeholders.js). Justified rows keep every
// photo's own shape; category filters; full-screen Lightbox.
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Lightbox from '@/Designs/A/Components/Lightbox.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { PHOTOS } from '@/Designs/A/lib/photos';
import { img, ratio as ratioOf } from '@/Designs/A/lib/media';
import { isUsablePhoto } from '@/Designs/A/lib/placeholders';
import { useCopy } from '@/Designs/A/lib/copy';

const props = defineProps({
    items: { type: [Object, Array], default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const copy = useCopy();

// config/designs.php → heroes.a.Gallery
const HERO = 'img/library/suite-presidential-salon.webp';

const CATEGORIES = {
    hotel: { en: 'The hotel', mk: 'Хотелот', sr: 'Hotel', tr: 'Otel', sq: 'Hoteli' },
    rooms: { en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' },
    spa: { en: 'Spa & pool', mk: 'Спа и базен', sr: 'Spa i bazen', tr: 'Spa ve havuz', sq: 'Spa dhe pishinë' },
    sport: { en: 'Sport', mk: 'Спорт', sr: 'Sport', tr: 'Spor', sq: 'Sport' },
    events: { en: 'Events', mk: 'Настани', sr: 'Događaji', tr: 'Etkinlikler', sq: 'Evente' },
    dining: { en: 'Dining', mk: 'Ресторани', sr: 'Restorani', tr: 'Yeme-içme', sq: 'Gastronomi' },
};
// CMS category names (stored in English) → filter key
const CMS_MAP = {
    hotel: 'hotel', exterior: 'hotel', interior: 'hotel', lobby: 'hotel',
    rooms: 'rooms', room: 'rooms', suites: 'rooms',
    spa: 'spa', pool: 'spa', wellness: 'spa',
    sport: 'sport', sports: 'sport', tennis: 'sport', activities: 'sport', fitness: 'sport',
    events: 'events', congress: 'events', celebrations: 'events', weddings: 'events',
    restaurant: 'dining', dining: 'dining', 'tennis restaurant': 'dining',
};

// Curated order for "All" (varied subjects, portraits spread out)
const LIBRARY = [
    ['twilight', 'hotel'], ['presidentialLiving', 'rooms'], ['spaCascade', 'spa'], ['tennisCourts', 'sport'],
    ['executiveLounge', 'rooms'], ['banquet', 'events'], ['spaRelax', 'spa'], ['bedroomWindow', 'rooms'],
    ['headboard', 'rooms'], ['congress', 'events'], ['presidentialLounge', 'rooms'], ['spaLights', 'spa'],
    ['terrace', 'dining'], ['twinRoom', 'rooms'], ['exteriorDay', 'hotel'], ['presidentialSalon', 'rooms'],
    ['basketball', 'sport'], ['spaLoungers', 'spa'], ['bedroomLight', 'rooms'], ['presidentialStudy', 'rooms'],
    ['football', 'sport'], ['spaWide', 'spa'], ['bedroomLamp', 'rooms'], ['presidentialOffice', 'rooms'],
    ['tennisRacket', 'sport'], ['presidentialVanity', 'rooms'],
];

const categoryLabel = (cat, fallback = '') => (CATEGORIES[cat] ? ml(CATEGORIES[cat]) : fallback || cat.replace(/^cms:/, ''));

// GalleryItem title/description: plain string or a { en, mk, … } map
const localized = (value) => (value && typeof value === 'object' ? ml(value) : value || '');
const GENERIC_TITLE = /^(gallery image|галерија слика|image|photo|слика)$/i;

const photos = computed(() => {
    const list = LIBRARY.map(([key, cat]) => {
        const p = PHOTOS[key];
        return { key: p.path, path: p.path, cat, ratio: p.width / p.height, alt: ml(p.alt) };
    });
    const seen = new Set(list.map((p) => p.path));
    Object.entries(props.items || {}).forEach(([category, entries]) => {
        const name = String(category || '').trim();
        const cat = CMS_MAP[name.toLowerCase()] || `cms:${name}`;
        (Array.isArray(entries) ? entries : []).forEach((item) => {
            const path = String(item?.image || '').replace(/^\/?assets\/paradise\//, '');
            if (!isUsablePhoto(path) || seen.has(path)) return;
            seen.add(path);
            const title = localized(item.title).trim();
            list.push({
                key: `cms-${item.id}-${path}`,
                path,
                cat,
                cmsLabel: name,
                ratio: ratioOf(path),
                alt: title && !GENERIC_TITLE.test(title) ? title : `${categoryLabel(cat, name)} · Aleksandar Palace`,
            });
        });
    });
    return list;
});


const filters = computed(() => {
    const counts = {};
    photos.value.forEach((p) => { counts[p.cat] = (counts[p.cat] || 0) + 1; });
    const known = Object.keys(CATEGORIES).filter((c) => counts[c]);
    const extra = Object.keys(counts).filter((c) => !CATEGORIES[c]);
    return [
        { key: 'all', label: ml({ en: 'All', mk: 'Сите', sr: 'Sve', tr: 'Tümü', sq: 'Të gjitha' }), count: photos.value.length },
        ...[...known, ...extra].map((c) => ({ key: c, label: categoryLabel(c, photos.value.find((p) => p.cat === c)?.cmsLabel), count: counts[c] })),
    ];
});

const active = ref('all');
const visible = computed(() => (active.value === 'all' ? photos.value : photos.value.filter((p) => p.cat === active.value)));

const tile = (p) => ({ ...img(p.path, p.ratio < 1 ? '(min-width: 1024px) 20vw, 45vw' : '(min-width: 1024px) 42vw, 92vw'), alt: p.alt });
const open = ref(null);
const lightboxImages = computed(() => visible.value.map((p) => ({ ...img(p.path, '100vw'), alt: p.alt })));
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
            :image="HERO"
            position="50% 55%"
            :alt="ml(PHOTOS.presidentialSalon.alt)"
            :label="t('nav.gallery')"
            :title="ml({ en: 'The hotel in pictures', mk: 'Хотелот во слики', sr: 'Hotel u slikama', tr: 'Fotoğraflarla otel', sq: 'Hoteli në fotografi' })"
            :text="ml({ en: 'Rooms and suites, the spa, the courts and our halls, photographed at the hotel.', mk: 'Соби и апартмани, спа центарот, терените и нашите сали, фотографирани во хотелот.', sr: 'Sobe i apartmani, spa centar, tereni i naše sale, fotografisani u hotelu.', tr: 'Odalar ve süitler, spa, kortlar ve salonlarımız; hepsi otelde çekildi.', sq: 'Dhoma dhe suita, spa, fushat dhe sallat tona, të fotografuara në hotel.' })"
            :crumbs="[{ label: t('nav.gallery') }]"
            :overlap="false"
        />

        <section class="a-section a-bg-ivory a-gal" aria-labelledby="a-gal-title">
            <h2 id="a-gal-title" class="a-sr-only">{{ t('nav.gallery') }}</h2>
            <div class="a-gal__bar">
                <div class="a-container">
                    <div class="a-gal__filters" role="group" :aria-label="ml({ en: 'Filter by category', mk: 'Филтрирај по категорија', sr: 'Filtriraj po kategoriji', tr: 'Kategoriye göre filtrele', sq: 'Filtro sipas kategorisë' })">
                        <button
                            v-for="f in filters" :key="f.key" type="button" class="a-gal__filter"
                            :class="{ 'is-active': active === f.key }" :aria-pressed="active === f.key" @click="active = f.key"
                        >{{ f.label }}<sup>{{ f.count }}</sup></button>
                    </div>
                </div>
            </div>

            <div class="a-container">
                <div :key="active" class="a-gal__grid">
                    <figure v-for="(p, i) in visible" :key="p.key" class="a-gal__item" :style="{ '--r': p.ratio, '--i': Math.min(i, 12) }">
                        <button type="button" class="a-gal__btn" :aria-label="`${p.alt} · ${i + 1} / ${visible.length}`" @click="open = i">
                            <img v-defer v-bind="tile(p)" alt="" loading="lazy" decoding="async">
                            <span class="a-gal__shade" aria-hidden="true"></span>
                            <figcaption class="a-gal__caption" aria-hidden="true">
                                <small>{{ categoryLabel(p.cat, p.cmsLabel) }}</small>
                                <span>{{ p.alt }}</span>
                            </figcaption>
                            <span class="a-gal__expand" aria-hidden="true"><Icon name="expand" :size="18" :stroke="1.3" /></span>
                        </button>
                    </figure>
                </div>
            </div>
            <Lightbox v-model="open" :images="lightboxImages" />
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="ml({ en: 'Come and see for yourself', mk: 'Дојдете и уверете се сами', sr: 'Dođite i uverite se sami', tr: 'Gelin ve kendiniz görün', sq: 'Ejani dhe shihni vetë' })"
            :text="ml({ en: 'Plan a stay, a celebration or a meeting with our team. Our reception is open 24/7.', mk: 'Испланирајте престој, прослава или средба со нашиот тим. Нашата рецепција е отворена 24/7.', sr: 'Isplanirajte boravak, proslavu ili sastanak sa našim timom. Naša recepcija radi 24/7.', tr: 'Konaklamanızı, kutlamanızı ya da toplantınızı ekibimizle planlayın. Resepsiyonumuz 7/24 açıktır.', sq: 'Planifikoni një qëndrim, festë ose takim me ekipin tonë. Recepsioni ynë është i hapur 24/7.' })"
        >
            <Button href="/rooms" variant="gold" arrow>{{ t('home.view_all_rooms') }}</Button>
            <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>

<style>
/* Gallery (Design A) */
.a-section.a-gal { padding-top: 0; }
.a-gal__bar {
    position: sticky;
    top: var(--a-header-h);
    z-index: 20;
    margin-bottom: clamp(32px, 4vw, 56px);
    background: rgba(248, 245, 240, 0.94);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--a-sand);
}
.a-gal__filters {
    display: flex;
    gap: 4px 28px;
    margin-inline: calc(-1 * var(--a-gutter));
    padding: 0 var(--a-gutter);
    overflow-x: auto;
    scrollbar-width: none;
}
.a-gal__filters::-webkit-scrollbar { display: none; }
@media (min-width: 900px) {
    .a-gal__filters { justify-content: center; flex-wrap: wrap; gap: 4px 40px; margin-inline: 0; padding: 0; }
}
.a-gal__filter {
    position: relative;
    flex: none;
    padding: 24px 0 22px;
    border: 0;
    background: none;
    color: var(--a-muted);
    font: 700 0.75rem/1 var(--a-sans);
    letter-spacing: 0.18em;
    text-transform: uppercase;
    white-space: nowrap;
    cursor: pointer;
    transition: color 0.35s var(--a-ease);
}
.a-gal__filter sup {
    margin-left: 6px;
    font-size: 0.625rem;
    letter-spacing: 0.06em;
    color: var(--a-gold-ink);
    vertical-align: super;
}
.a-gal__filter::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: -1px;
    height: 2px;
    background: var(--a-gold);
    transform: scaleX(0);
    transition: transform 0.6s var(--a-ease);
}
.a-gal__filter:hover { color: var(--a-navy); }
.a-gal__filter.is-active { color: var(--a-navy); }
.a-gal__filter.is-active::after { transform: scaleX(1); }

/* justified rows: every photo keeps its shape, rows fill the width */
/* rows grow to the full width; an item never grows past 1.6× the row height, so a short last
   row (or a filter with few photos) stays a sensible size and is centred */
.a-gal__grid {
    --h: 150px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}
@media (min-width: 640px) { .a-gal__grid { --h: 220px; gap: 12px; } }
@media (min-width: 1024px) { .a-gal__grid { --h: 300px; gap: 14px; } }
.a-gal__item {
    position: relative;
    flex: var(--r) 1 calc(var(--r) * var(--h));
    max-width: calc(var(--r) * var(--h) * 1.6);
    aspect-ratio: var(--r);
    margin: 0;
    overflow: hidden;
    background: var(--a-ivory-deep);
    animation: a-gal-in 0.8s var(--a-ease) both;
    animation-delay: calc(var(--i) * 45ms);
}
@keyframes a-gal-in {
    from { opacity: 0; transform: translateY(18px); }
    to { opacity: 1; transform: none; }
}
.a-gal__btn {
    position: absolute;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    padding: 0;
    border: 0;
    background: none;
    cursor: zoom-in;
}
.a-gal__btn img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.4s var(--a-ease);
}
.a-gal__shade {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(8, 15, 26, 0.72) 0%, rgba(8, 15, 26, 0) 48%);
    opacity: 0;
    transition: opacity 0.6s var(--a-ease);
}
.a-gal__caption {
    position: absolute;
    left: 20px;
    right: 64px;
    bottom: 18px;
    display: grid;
    gap: 4px;
    text-align: left;
    color: #fff;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.6s var(--a-ease), transform 0.6s var(--a-ease);
}
.a-gal__caption small {
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--a-gold-light);
}
.a-gal__caption span {
    font-family: var(--a-serif);
    font-size: 1.0625rem;
    line-height: 1.3;
}
.a-gal__expand {
    position: absolute;
    right: 16px;
    bottom: 16px;
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.94);
    color: var(--a-navy);
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.5s var(--a-ease), transform 0.5s var(--a-ease);
}
@media (hover: hover) {
    .a-gal__btn:hover img { transform: scale(1.05); }
    .a-gal__btn:hover :is(.a-gal__shade, .a-gal__caption, .a-gal__expand) { opacity: 1; transform: none; }
}
.a-gal__btn:focus-visible :is(.a-gal__shade, .a-gal__caption, .a-gal__expand) { opacity: 1; transform: none; }
.a-gal__btn:focus-visible { outline-offset: -3px; }
@media (max-width: 639px) {
    .a-gal__caption { display: none; }
}
</style>
