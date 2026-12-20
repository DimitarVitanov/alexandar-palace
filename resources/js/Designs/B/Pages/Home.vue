<script setup>
// Design B home: twilight hero with one statement → bento of the hotel's worlds (all photos)
// → rooms index (hover preview) → full-bleed spa split → 1,500 / 750 → sun closing band.
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import { effectivePrice } from '@/utils/roomPrice';
import Layout from '../Layout.vue';
import { useB, asset, pad, formatPrice, longestWord } from '../composables/useB';
import { vReveal } from '../directives';
import RevealText from '../Components/RevealText.vue';
import BookingCapsule from '../Components/BookingCapsule.vue';
import Rail from '../Components/Rail.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: { type: Array, default: () => [] },
    news: Array,
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
    // Hero photo (preloaded by the server, see App\Support\HeroImage + config/designs.php)
    lcp: Object,
});

const { t, ml, locale, site, L, onlineBooking, bookCta, roomPrice } = useB();

// Numbers as written in each language
const n1500 = computed(() => ({ en: '1,500', sq: '1 500' }[locale.value] || '1.500'));

// ---- Copy (display texts are written for this design, all five languages)
const C = computed(() => ({
    kicker: ml({ en: 'Hotel Alexandar Palace', mk: 'Хотел Александар Палас', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hotel Alexandar Palace' }),
    title: ml({ en: 'Your place in Skopje.', mk: 'Вашето место во Скопје.', sr: 'Vaše mesto u Skoplju.', tr: 'Üsküp’teki yeriniz.', sq: 'Vendi juaj në Shkup.' }),
    lead: ml({
        en: 'Rooms and suites, a spa with an indoor pool, tennis courts and halls for up to 1,500 guests.',
        mk: 'Соби и апартмани, спа со затворен базен, тениски терени и сали за до 1.500 гости.',
        sr: 'Sobe i apartmani, spa sa zatvorenim bazenom, teniski tereni i sale za do 1.500 gostiju.',
        tr: 'Odalar ve süitler, kapalı havuzlu spa, tenis kortları ve 1.500 kişiye kadar salonlar.',
        sq: 'Dhoma dhe suita, spa me pishinë të brendshme, fusha tenisi dhe salla deri në 1 500 të ftuar.',
    }),
    orCall: ml({ en: 'or call', mk: 'или јавете се на', sr: 'ili pozovite', tr: 'veya arayın', sq: 'ose telefononi' }),
    worlds: ml({ en: 'All under one roof.', mk: 'Сè под еден покрив.', sr: 'Sve pod jednim krovom.', tr: 'Hepsi tek çatı altında.', sq: 'Gjithçka nën një çati.' }),
    spaKicker: t('home.activities_spa'),
    spaTitle: ml({ en: 'The pool is open all year.', mk: 'Базенот е отворен цела година.', sr: 'Bazen radi cele godine.', tr: 'Havuz yıl boyunca açık.', sq: 'Pishina është e hapur gjithë vitin.' }),
    spaText: ml({
        en: 'An indoor pool, sauna, massage and a fitness room, all inside the hotel.',
        mk: 'Затворен базен, сауна, масажа и фитнес, сè во самиот хотел.',
        sr: 'Zatvoreni bazen, sauna, masaža i fitnes, sve u samom hotelu.',
        tr: 'Kapalı havuz, sauna, masaj ve fitness salonu; hepsi otelin içinde.',
        sq: 'Pishinë e brendshme, saunë, masazh dhe palestër, të gjitha brenda hotelit.',
    }),
    spaLink: ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i wellness', tr: 'Spa ve wellness', sq: 'Spa dhe wellness' }),
    meetTitle: ml({ en: 'Room for everyone.', mk: 'Место за сите.', sr: 'Mesta za sve.', tr: 'Herkese yer var.', sq: 'Vend për të gjithë.' }),
    congress: ml({
        en: 'Conferences, congresses and seminars for up to 1,500 people.',
        mk: 'Конференции, конгреси и семинари за до 1.500 луѓе.',
        sr: 'Konferencije, kongresi i seminari za do 1.500 ljudi.',
        tr: '1.500 kişiye kadar konferans, kongre ve seminerler.',
        sq: 'Konferenca, kongrese dhe seminare deri në 1 500 persona.',
    }),
    celebrations: ml({
        en: 'Weddings, banquets and family celebrations for up to 750 guests.',
        mk: 'Свадби, банкети и семејни прослави за до 750 гости.',
        sr: 'Venčanja, banketi i porodične proslave za do 750 gostiju.',
        tr: '750 kişiye kadar düğün, ziyafet ve aile kutlamaları.',
        sq: 'Dasma, banket dhe festa familjare deri në 750 të ftuar.',
    }),
    discover: ml({ en: 'Discover', mk: 'Повеќе', sr: 'Saznajte više', tr: 'Keşfedin', sq: 'Zbuloni' }),
}));

// ---- Bento: the hotel's worlds, every tile a real photo
const minPrice = computed(() => {
    const prices = props.rooms.map((r) => effectivePrice(r)).filter((p) => p > 0);
    return prices.length ? Math.min(...prices) : 0;
});
const worlds = computed(() => [
    {
        key: 'rooms', href: '/rooms', image: 'img/library/suite-executive-lounge.webp', pos: '62% 60%',
        sizes: '(min-width: 1024px) 56vw, 100vw',
        title: t('nav.rooms'),
        meta: minPrice.value ? `${L.value.from} €${formatPrice(minPrice.value)} ${L.value.perNight}` : '',
    },
    {
        key: 'spa', href: '/amenities', image: 'img/library/spa-pool-cascade.webp', pos: '55% 62%',
        sizes: '(min-width: 1024px) 40vw, 100vw',
        title: ml({ en: 'Spa & pool', mk: 'Спа и базен', sr: 'Spa i bazen', tr: 'Spa ve havuz', sq: 'Spa dhe pishinë' }),
        meta: ml({ en: 'Indoor pool, sauna, massage', mk: 'Затворен базен, сауна, масажа', sr: 'Zatvoreni bazen, sauna, masaža', tr: 'Kapalı havuz, sauna, masaj', sq: 'Pishinë e brendshme, saunë, masazh' }),
    },
    {
        key: 'congress', href: '/congress-center', image: 'img/library/congress-hall.webp', pos: '50% 62%',
        sizes: '(min-width: 1024px) 40vw, 50vw',
        title: t('nav.congress'),
        meta: ml({ en: 'Up to 1,500 people', mk: 'До 1.500 луѓе', sr: 'Do 1.500 ljudi', tr: '1.500 kişiye kadar', sq: 'Deri në 1 500 persona' }),
    },
    {
        key: 'sport', href: '/activities', image: 'img/library/sport-tennis-racket.webp', pos: '50% 62%',
        sizes: '(min-width: 1024px) 24vw, 50vw',
        title: ml({ en: 'Tennis & sport', mk: 'Тенис и спорт', sr: 'Tenis i sport', tr: 'Tenis ve spor', sq: 'Tenis dhe sport' }),
        meta: ml({ en: 'Tennis, basketball, football', mk: 'Тенис, кошарка, фудбал', sr: 'Tenis, košarka, fudbal', tr: 'Tenis, basketbol, futbol', sq: 'Tenis, basketboll, futboll' }),
    },
    {
        key: 'dining', href: '/restaurant', image: 'img/library/terrace-cocktail.webp', pos: '30% 58%',
        sizes: '(min-width: 1024px) 24vw, 50vw',
        title: ml({ en: 'Restaurants', mk: 'Ресторани', sr: 'Restorani', tr: 'Restoranlar', sq: 'Restorante' }),
        meta: ml({ en: 'À la carte and terrace', mk: 'À la carte и тераса', sr: 'À la carte i terasa', tr: 'À la carte ve teras', sq: 'À la carte dhe tarracë' }),
    },
    {
        key: 'celebrations', href: '/celebrations', image: 'img/celebrations/celebrations-banner.webp', pos: '50% 55%',
        sizes: '(min-width: 1024px) 48vw, 50vw',
        title: t('nav.celebrations'),
        meta: ml({ en: 'Up to 750 guests', mk: 'До 750 гости', sr: 'Do 750 gostiju', tr: '750 misafire kadar', sq: 'Deri në 750 të ftuar' }),
    },
]);

// ---- Rooms index (desktop: hover preview)
const activeRoom = ref(0);
const roomMeta = (room) => {
    const parts = [];
    if (room?.square_meters) parts.push(`${room.square_meters} m²`);
    if (room?.max_guests) parts.push(`${room.max_guests} ${room.max_guests === 1 ? L.value.guest : L.value.guestsLower}`);
    return parts.join(' · ');
};

// ---- Spa hours from Settings
const spaHours = computed(() => [
    { label: t('activities.monday_friday'), value: site.value.hours?.spa_weekdays },
    { label: t('activities.saturday_sunday'), value: site.value.hours?.spa_weekends },
].filter((row) => row.value));
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternateUrls="seo.alternateUrls"
    >
        <!-- ============ HERO ============ -->
        <section class="b-hero" aria-labelledby="b-home-title">
            <div class="b-hero__media" style="--pos: 50% 58%; --pos-m: 44% 50%">
                <img v-if="lcp" :src="lcp.src" :srcset="lcp.srcset" :sizes="lcp.sizes" :alt="site.site_name || 'Hotel Alexandar Palace'" fetchpriority="high">
                <img v-else :src="asset('img/library/hotel-twilight.webp')" :alt="site.site_name || 'Hotel Alexandar Palace'" fetchpriority="high">
            </div>
            <div class="b-wrap b-hero__inner">
                <h1 id="b-home-title" class="b-hero__title" :style="{ '--word': longestWord(C.title) }">
                    <span class="b-kicker">{{ C.kicker }}</span>
                    <span class="b-hero__line">{{ C.title }}</span>
                </h1>
                <div class="b-hero__foot">
                    <p class="b-hero__lead">{{ C.lead }}</p>
                    <div class="b-hero__actions">
                        <Btn :href="bookCta.href" :label="bookCta.label" size="lg" />
                        <Link v-if="onlineBooking" href="/rooms" class="b-textlink"><span>{{ t('home.view_all_rooms') }}</span><Icon name="arrow-right" /></Link>
                        <a v-else-if="site.contact?.phone_href" :href="site.contact.phone_href" class="b-textlink">{{ C.orCall }}&nbsp;<span>{{ site.contact.phone }}</span></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ WORLDS (bento) ============ -->
        <section class="b-section b-tone-night b-worlds" aria-labelledby="b-worlds-title">
            <div class="b-wrap">
                <RevealText id="b-worlds-title" tag="h2" class="b-h2 b-worlds__title" :text="C.worlds" />
                <div class="b-worlds__grid">
                    <Link
                        v-for="(w, i) in worlds"
                        :key="w.key"
                        v-reveal="'clip'"
                        :href="w.href"
                        class="b-world"
                        :class="`b-world--${w.key}`"
                        :style="{ '--d': i % 3 }"
                    >
                        <span class="b-world__media" :style="{ '--pos': w.pos }">
                            <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(w.image, w.sizes)" alt="" width="1200" height="800">
                        </span>
                        <span class="b-world__body">
                            <h3 class="b-world__title">{{ w.title }}<Icon name="arrow-right" class="b-world__go" /></h3>
                            <span v-if="w.meta" class="b-world__meta">{{ w.meta }}</span>
                        </span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ============ ROOMS ============ -->
        <section v-if="rooms.length" class="b-section b-tone-night b-hr" style="padding-top: 0" aria-labelledby="b-rooms-title">
            <div class="b-wrap">
                <header class="b-hr__head">
                    <RevealText id="b-rooms-title" tag="h2" class="b-h2" :text="t('home.rooms_title')" />
                    <Link href="/rooms" class="b-textlink"><span>{{ t('home.view_all_rooms') }}</span><Icon name="arrow-right" /></Link>
                </header>
                <div v-if="onlineBooking" class="b-hr__search"><BookingCapsule /></div>
            </div>
            <div class="b-wrap b-hr__grid">
                <div class="b-hr__railwrap">
                    <Rail :label="t('home.rooms_title')" list-class="b-hr__list">
                        <li v-for="(room, i) in rooms" :key="room.id" @mouseenter="activeRoom = i" @focusin="activeRoom = i">
                            <Link :href="`/rooms/${room.slug}`" class="b-hr__row">
                                <span class="b-hr__media">
                                    <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(room.featured_image, '80vw')" :alt="room.name" width="600" height="750">
                                </span>
                                <span class="b-hr__num" aria-hidden="true">{{ pad(i + 1) }}</span>
                                <h3 class="b-hr__name">{{ room.name }}</h3>
                                <span class="b-hr__meta">{{ roomMeta(room) }}</span>
                                <span v-if="roomPrice(room)" class="b-hr__price">{{ L.from }} {{ roomPrice(room) }}</span>
                                <Icon name="arrow-right" class="b-hr__go" />
                            </Link>
                        </li>
                    </Rail>
                </div>
                <div class="b-hr__preview" aria-hidden="true">
                    <img v-for="(room, i) in rooms" :key="room.id" v-defer loading="lazy" decoding="async" v-bind="responsiveImage(room.featured_image, '40vw')" alt="" width="800" height="960" :class="{ 'is-active': activeRoom === i }">
                </div>
            </div>
        </section>

        <!-- ============ SPA (full-bleed split) ============ -->
        <section class="b-spa b-tone-concrete" aria-labelledby="b-spa-title">
            <div class="b-spa__media">
                <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/library/spa-pool-cascade.webp', '(min-width: 1024px) 55vw, 100vw')" :alt="C.spaKicker" width="1600" height="1067">
            </div>
            <div class="b-spa__body">
                <p class="b-kicker">{{ C.spaKicker }}</p>
                <RevealText id="b-spa-title" tag="h2" class="b-spa__title" :text="C.spaTitle" />
                <p v-reveal class="b-spa__text">{{ C.spaText }}</p>
                <dl v-if="spaHours.length" v-reveal class="b-spa__hours" style="--d: 1">
                    <div v-for="row in spaHours" :key="row.label">
                        <dt>{{ row.label }}</dt>
                        <dd class="b-num">{{ row.value }}</dd>
                    </div>
                </dl>
                <Link href="/amenities" class="b-textlink"><span>{{ C.spaLink }}</span><Icon name="arrow-right" /></Link>
            </div>
        </section>

        <!-- ============ MEET & CELEBRATE ============ -->
        <section class="b-section b-tone-night b-meet" aria-labelledby="b-meet-title">
            <div class="b-wrap">
                <RevealText id="b-meet-title" tag="h2" class="b-h2 b-meet__title" :text="C.meetTitle" />
                <div class="b-meet__grid">
                    <Link href="/congress-center" class="b-meet__item">
                        <span v-reveal="'clip'" class="b-meet__media">
                            <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/library/congress-hall.webp', '(min-width: 1024px) 48vw, 100vw')" :alt="t('nav.congress')" width="1586" height="992">
                        </span>
                        <span class="b-meet__num" aria-hidden="true">{{ n1500 }}</span>
                        <span class="b-meet__body">
                            <h3 class="b-meet__name">{{ t('nav.congress') }}<Icon name="arrow-right" class="b-meet__go" /></h3>
                            <span class="b-meet__text">{{ C.congress }}</span>
                        </span>
                    </Link>
                    <Link href="/celebrations" class="b-meet__item b-meet__item--low">
                        <span v-reveal="'clip'" class="b-meet__media">
                            <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage('img/celebrations/celebrations-banner.webp', '(min-width: 1024px) 48vw, 100vw')" :alt="t('nav.celebrations')" width="1536" height="1024">
                        </span>
                        <span class="b-meet__num" aria-hidden="true">750</span>
                        <span class="b-meet__body">
                            <h3 class="b-meet__name">{{ t('nav.celebrations') }}<Icon name="arrow-right" class="b-meet__go" /></h3>
                            <span class="b-meet__text">{{ C.celebrations }}</span>
                        </span>
                    </Link>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Home-only layout (tokens and components come from resources/css/designs/b.css) */

/* ---- Worlds bento: 12 columns on desktop, 2 on phones; every tile is a photo */
.b-worlds__title { margin-bottom: clamp(32px, 4.5vw, 72px); max-width: 16ch; }
.b-worlds__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: var(--b-gap);
}
.b-world {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: flex-end;
    min-height: 0;
    overflow: hidden;
    border-radius: var(--b-r-sm);
    background: var(--b-concrete);
    color: var(--b-bone);
    aspect-ratio: 4 / 5;
}
.b-world--rooms,
.b-world--spa,
.b-world--celebrations { grid-column: span 2; aspect-ratio: 4 / 3.4; }
.b-world--rooms { aspect-ratio: 4 / 4.4; }
.b-world--congress { grid-column: span 2; aspect-ratio: 16 / 9; }
.b-world__media { position: absolute; inset: 0; z-index: -1; }
.b-world__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: var(--pos, 50% 50%);
    transition: transform 1.4s var(--b-ease-out);
}
.b-world--dining .b-world__media img { transform-origin: 32% 58%; scale: 1.25; }
.b-world--sport .b-world__media img { transform-origin: 76% 100%; scale: 1.5; }
.b-world::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(0deg, rgba(15, 15, 14, 0.78) 0%, rgba(15, 15, 14, 0.25) 38%, rgba(15, 15, 14, 0) 60%);
}
.b-world__body { display: grid; gap: 6px; padding: clamp(16px, 2vw, 28px); }
.b-world__title {
    font-family: var(--b-font-display);
    font-size: clamp(1.05rem, 0.8rem + 1vw, 1.9rem);
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -0.03em;
}
.b-world--rooms .b-world__title { font-size: clamp(1.5rem, 1rem + 2vw, 3rem); }
.b-world__go { display: inline-block; vertical-align: -0.04em; margin-left: 0.35em; width: 0.75em; height: 0.75em; opacity: 0; transform: translateX(-0.4em); transition: opacity var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
.b-world__meta { font-size: 0.9375rem; line-height: 1.4; color: rgba(238, 233, 223, 0.82); }
@media (max-width: 639px) {
    .b-world--sport .b-world__meta,
    .b-world--dining .b-world__meta { font-size: 0.8125rem; }
}
@media (hover: hover) {
    .b-world:hover .b-world__media img { transform: scale(1.04); }
    .b-world:hover .b-world__go { opacity: 1; transform: none; color: var(--b-sun); }
}
@media (min-width: 1024px) {
    .b-worlds__grid {
        grid-template-columns: repeat(12, minmax(0, 1fr));
        grid-auto-rows: clamp(220px, 19.5vw, 330px);
    }
    .b-world { aspect-ratio: auto !important; }
    .b-world--rooms { grid-column: 1 / span 7; grid-row: span 2; }
    .b-world--spa { grid-column: 8 / span 5; }
    .b-world--congress { grid-column: 8 / span 5; }
    .b-world--sport { grid-column: 1 / span 3; grid-row: span 2; }
    .b-world--dining { grid-column: 4 / span 3; grid-row: span 2; }
    .b-world--celebrations { grid-column: 7 / span 6; grid-row: span 2; }
}

/* ---- Rooms index: list (left) + sticky hover preview (right) on desktop, rail on phones */
.b-hr__head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px 40px; margin-bottom: clamp(28px, 4vw, 64px); }
.b-hr__search { margin: calc(-1 * clamp(8px, 2vw, 32px)) 0 clamp(28px, 4vw, 56px); }
.b-hr__preview { display: none; }
.b-hr__list { --rail-item: min(76%, 320px); }
.b-hr__row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    grid-template-areas: 'media media' 'name name' 'meta price';
    gap: 6px 12px;
    align-items: baseline;
    color: var(--b-bone);
}
.b-hr__media { grid-area: media; display: block; aspect-ratio: 4 / 5; overflow: hidden; margin-bottom: 12px; border-radius: var(--b-r-sm); background: var(--b-concrete); }
.b-hr__media img { width: 100%; height: 100%; object-fit: cover; }
.b-hr__num, .b-hr__go { display: none; }
.b-hr__name { grid-area: name; font-family: var(--b-font-display); font-size: 1.15rem; font-weight: 500; line-height: 1.1; letter-spacing: -0.03em; }
.b-hr__meta { grid-area: meta; font-size: 0.875rem; color: var(--b-fg-muted); }
.b-hr__price { grid-area: price; font-size: 0.875rem; color: var(--b-fg-soft); white-space: nowrap; }
@media (min-width: 1024px) {
    .b-hr__grid { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: clamp(40px, 5vw, 96px); align-items: start; }
    .b-hr__railwrap .b-rail { display: block; overflow: visible; padding: 0; scroll-snap-type: none; }
    .b-hr__railwrap .b-rail::after { display: none; }
    .b-hr__railwrap .b-rail__nav { display: none; }
    .b-hr__list { border-top: 1px solid var(--b-line); }
    .b-hr__list > li { border-bottom: 1px solid var(--b-line); }
    .b-hr__row {
        grid-template-columns: 3rem minmax(0, 1fr) auto 28px;
        grid-template-areas: 'num name price go' 'num meta price go';
        gap: 6px 24px;
        align-items: center;
        padding: clamp(22px, 2vw, 32px) 0;
    }
    .b-hr__media { display: none; }
    .b-hr__num { display: block; grid-area: num; align-self: start; padding-top: 0.75em; font-family: var(--b-font-mono); font-size: 0.75rem; color: var(--b-fg-muted); font-variant-numeric: tabular-nums; }
    .b-hr__name { font-size: clamp(1.5rem, 2.3vw, 2.5rem); transition: transform var(--b-dur) var(--b-ease), color var(--b-dur-fast) var(--b-ease); }
    .b-hr__price { font-size: 0.9375rem; }
    .b-hr__go { display: block; grid-area: go; width: 22px; height: 22px; color: var(--b-fg-muted); opacity: 0; transform: translateX(-6px); transition: opacity var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
    .b-hr__row:hover .b-hr__name,
    .b-hr__row:focus-visible .b-hr__name { transform: translateX(0.25em); color: var(--b-sun); }
    .b-hr__row:hover .b-hr__go,
    .b-hr__row:focus-visible .b-hr__go { opacity: 1; transform: none; color: var(--b-sun); }
    .b-hr__preview {
        display: block;
        position: sticky;
        top: calc(var(--b-header-h) + 24px);
        aspect-ratio: 4 / 5;
        max-height: calc(100svh - var(--b-header-h) - 48px);
        overflow: hidden;
        border-radius: var(--b-r-sm);
        background: var(--b-concrete);
    }
    .b-hr__preview img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        clip-path: inset(100% 0 0 0);
        transform: scale(1.08);
        transition: clip-path 700ms var(--b-ease), transform 1.1s var(--b-ease-out);
    }
    .b-hr__preview img.is-active { clip-path: inset(0); transform: none; z-index: 1; }
}

/* ---- Spa: full-bleed split (photo to the left edge, text on concrete) */
.b-spa { display: grid; }
.b-spa__media { position: relative; overflow: hidden; aspect-ratio: 4 / 3.6; background: var(--b-concrete-2); }
.b-spa__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 42% 55%; }
.b-spa__body {
    display: grid;
    align-content: center;
    justify-items: start;
    gap: clamp(18px, 2vw, 26px);
    padding: clamp(48px, 7vw, 120px) var(--b-gutter);
}
.b-spa__title {
    max-width: 13ch;
    font-family: var(--b-font-display);
    font-size: clamp(2rem, 1.2rem + 3.4vw, 4.6rem);
    font-weight: 500;
    line-height: 1;
    letter-spacing: -0.04em;
}
.b-spa__text { max-width: 40ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-spa__hours { width: min(100%, 440px); border-top: 1px solid var(--b-line); }
.b-spa__hours > div { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--b-line); }
.b-spa__hours dt { color: var(--b-fg-muted); font-size: 0.9375rem; }
.b-spa__hours dd { font-size: 1.0625rem; white-space: nowrap; }
@media (min-width: 1024px) {
    .b-spa { grid-template-columns: minmax(0, 11fr) minmax(0, 9fr); min-height: min(92svh, 900px); }
    .b-spa__media { aspect-ratio: auto; }
    .b-spa__body { padding-inline: clamp(48px, 6vw, 120px) var(--b-gutter); }
}

/* ---- Meet & celebrate: big numerals with the two halls */
.b-meet__title { margin-bottom: clamp(36px, 5vw, 80px); }
.b-meet__grid { display: grid; gap: clamp(56px, 8vw, 96px); }
.b-meet__item {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: clamp(14px, 1.6vw, 22px);
    color: var(--b-bone);
}
.b-meet__media { display: block; position: relative; overflow: hidden; aspect-ratio: 3 / 2; border-radius: var(--b-r-sm); background: var(--b-concrete); }
.b-meet__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.4s var(--b-ease-out); }
.b-meet__num {
    font-family: var(--b-font-display);
    font-size: clamp(4rem, 7.4vw, 7.4rem);
    font-weight: 300;
    line-height: 0.85;
    letter-spacing: -0.06em;
    color: var(--b-bone);
}
.b-meet__body { display: grid; gap: 8px; align-content: end; padding-bottom: 0.3em; }
.b-meet__name { font-family: var(--b-font-display); font-size: clamp(1.2rem, 1.6vw, 1.6rem); font-weight: 500; letter-spacing: -0.03em; }
.b-meet__go { display: inline-block; vertical-align: -0.05em; margin-left: 0.35em; width: 0.8em; height: 0.8em; transition: transform var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease); }
.b-meet__text { max-width: 34ch; color: var(--b-fg-soft); }
@media (min-width: 640px) {
    .b-meet__item { grid-template-columns: auto minmax(0, 1fr); column-gap: clamp(20px, 2.4vw, 40px); align-items: end; }
    .b-meet__media { grid-column: 1 / -1; }
}
@media (hover: hover) {
    .b-meet__item:hover .b-meet__media img { transform: scale(1.04); }
    .b-meet__item:hover .b-meet__go { transform: translateX(4px); color: var(--b-sun); }
}
@media (min-width: 1024px) {
    .b-meet__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: clamp(32px, 4vw, 72px); align-items: start; }
    .b-meet__item--low { margin-top: clamp(80px, 10vw, 180px); }
}
</style>
