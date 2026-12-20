<script setup>
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import ALink from '../../Components/ALink.vue';
import Heading from '../../Components/Heading.vue';
import Icon from '../../Components/Icon.vue';
import ImageFrame from '../../Components/ImageFrame.vue';
import Lightbox from '../../Components/Lightbox.vue';
import Rail from '../../Components/Rail.vue';
import RoomCard from '../../Components/RoomCard.vue';
import SectionHead from '../../Components/SectionHead.vue';
import TextLink from '../../Components/TextLink.vue';
import { formatPrice, indexLabel } from '../../lib/format';
import { amenityLabel, bedLabel, guestsLabel, hasPrice, shortDescription, viewLabel } from '../../lib/rooms';
import { effectivePrice } from '@/utils/roomPrice';
import { vReveal } from '../../lib/motion';
import { S } from '../../lib/strings';

const props = defineProps({
    room: { type: Object, required: true },
    relatedRooms: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const site = useSite();
const page = usePage();

const bookingHref = computed(() => {
    const query = new URLSearchParams(page.url.split('?')[1] || '');
    query.set('room', props.room.slug);
    query.delete('locale');
    query.delete('design');
    return `/booking?${query.toString()}`;
});

const price = computed(() => (hasPrice(props.room) ? formatPrice(effectivePrice(props.room)) : ''));
const short = computed(() => shortDescription(props.room, locale.value));
const heroLabel = computed(() => [props.room.bed_type ? bedLabel(props.room.bed_type, ml) : '', props.room.view_type ? viewLabel(props.room.view_type, ml) : ''].filter(Boolean).join(' · '));

const facts = computed(() => [
    props.room.square_meters ? { label: ml({ en: 'Size', mk: 'Површина', sr: 'Veličina', tr: 'Boyut', sq: 'Madhësia' }), value: `${props.room.square_meters} m²` } : null,
    props.room.bed_type ? { label: ml({ en: 'Bed', mk: 'Кревет', sr: 'Krevet', tr: 'Yatak', sq: 'Shtrat' }), value: bedLabel(props.room.bed_type, ml) } : null,
    props.room.max_guests ? { label: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafirler', sq: 'Mysafirë' }), value: guestsLabel(props.room.max_guests, ml) } : null,
    props.room.bedrooms ? { label: ml({ en: 'Bedrooms', mk: 'Спални', sr: 'Spavaće Sobe', tr: 'Yatak Odası', sq: 'Dhoma Gjumi' }), value: props.room.bedrooms } : null,
    props.room.bathrooms ? { label: ml({ en: 'Bathrooms', mk: 'Бањи', sr: 'Kupatila', tr: 'Banyo', sq: 'Banjo' }), value: props.room.bathrooms } : null,
    props.room.view_type ? { label: ml(S.view), value: viewLabel(props.room.view_type, ml) } : null,
    price.value ? { label: ml({ en: 'Price', mk: 'Цена', sr: 'Cena', tr: 'Fiyat', sq: 'Çmimi' }), value: `€${price.value} / ${ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' })}` } : null,
].filter(Boolean));

const amenities = computed(() => (props.room.amenities || []).map((a) => amenityLabel(a, ml)));

const gallery = computed(() => (props.room.gallery_images || []).filter(Boolean).map((src, i) => ({ src, alt: `${props.room.name} — ${ml(S.photo)} ${i + 1}` })));
const mosaic = computed(() => gallery.value.slice(0, 4));
const lightbox = ref(null);
const priceLine = (p) => ml({ en: `From €${p} / night`, mk: `Од €${p} / ноќ`, sr: `Od €${p} / noć`, tr: `Gecelik €${p}'dan itibaren`, sq: `Nga €${p} / natë` });
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternate-urls="seo.alternateUrls"
        :hide-booking-section="true"
    >
        <PageHero
            :key="room.id"
            :src="room.featured_image"
            :alt="room.name"
            :label="heroLabel || t('home.rooms_small')"
            :title="room.name"
            :vt="`room-${room.slug}`"
        >
            <template #aside>
                <p v-if="price" class="show-hero__price"><span class="a-label">{{ ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }) }}</span> <span class="a-num">€{{ price }}</span> <span class="a-label">/ {{ ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' }) }}</span></p>
                <a v-if="onlineBooking" :href="bookingHref" class="a-btn a-btn--light">{{ ml({ en: 'Book This Room', mk: 'Резервирај', sr: 'Rezerviši Ovu Sobu', tr: 'Bu Odayı Rezerve Et', sq: 'Rezervo Këtë Dhomë' }) }}</a>
                <ALink v-else href="/contacts" class="a-btn a-btn--light">{{ ml(S.enquire) }}</ALink>
            </template>
        </PageHero>

        <!-- Overview -->
        <section class="a-section a-tone-paper show-overview" aria-labelledby="overview-title">
            <div class="a-wrap a-grid">
                <aside class="a-col show-facts" :aria-label="room.name">
                    <dl>
                        <div v-for="fact in facts" :key="fact.label" class="show-facts__row">
                            <dt class="a-label">{{ fact.label }}</dt>
                            <dd>{{ fact.value }}</dd>
                        </div>
                    </dl>
                </aside>
                <div class="a-col show-overview__text">
                    <h2 id="overview-title" class="a-label">{{ ml(S.theRoom) }}</h2>
                    <Heading v-if="short" as="p" :text="short" size="h3" class="show-overview__title" />
                    <div v-if="room.description" v-reveal class="a-prose show-overview__prose" v-html="room.description"></div>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section v-if="gallery.length" class="a-section a-section--flush-top a-tone-paper show-gallery" :aria-label="ml(S.gallery)">
            <div class="a-wrap">
                <div class="show-mosaic" :class="`has-${mosaic.length}`">
                    <button
                        v-for="(image, i) in mosaic"
                        :key="image.src"
                        type="button"
                        class="show-mosaic__item"
                        :aria-label="`${ml(S.viewPhotos)} — ${image.alt}`"
                        @click="lightbox?.open(i)"
                    >
                        <ImageFrame :src="image.src" alt="" :ratio="i === 0 ? '3/2' : '4/5'" :sizes="i === 0 ? '(min-width: 900px) 60vw, 100vw' : '(min-width: 900px) 30vw, 50vw'" :parallax="i === 0" />
                    </button>
                </div>
                <div class="show-gallery__foot">
                    <button type="button" class="a-link" @click="lightbox?.open(0)">
                        <span>{{ ml(S.viewPhotos) }} ({{ gallery.length }})</span>
                        <Icon name="arrow" />
                    </button>
                </div>
            </div>
            <Lightbox ref="lightbox" :images="gallery" :label="room.name" />
        </section>

        <!-- Amenities -->
        <section v-if="amenities.length" class="a-section a-tone-stone show-amenities" aria-labelledby="amenities-title">
            <div class="a-wrap a-grid">
                <div class="a-col" style="--W: 4">
                    <SectionHead :label="room.name" :title="ml({ en: 'Amenities', mk: 'Удобности', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Pajisje' })" heading-id="amenities-title" />
                </div>
                <ul v-reveal:stagger class="a-col show-amenities__list" style="--S: 6; --W: 7">
                    <li v-for="(label, i) in amenities" :key="label">
                        <span class="a-index">{{ indexLabel(i + 1) }}</span>
                        <span>{{ label }}</span>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Book -->
        <section class="a-section a-tone-cypress show-cta" aria-labelledby="cta-title">
            <div class="a-wrap a-grid">
                <div class="a-col" style="--W: 7">
                    <p v-reveal class="a-label">{{ onlineBooking ? ml({ en: 'Book Now', mk: 'Резервирајте Сега', sr: 'Rezerviši Sada', tr: 'Hemen Rezervasyon Yap', sq: 'Rezervo Tani' }) : comingSoon.title }}</p>
                    <Heading id="cta-title" :text="room.name" size="h1" class="show-cta__title" />
                    <p v-if="price" v-reveal="120" class="a-lead show-cta__price">{{ priceLine(price) }}</p>
                </div>
                <div class="a-col show-cta__actions" style="--S: 9; --W: 4">
                    <p v-if="!onlineBooking" v-reveal class="a-muted">{{ comingSoon.text }}</p>
                    <a v-if="onlineBooking" v-reveal="160" :href="bookingHref" class="a-btn a-btn--solid">{{ ml({ en: 'Book This Room', mk: 'Резервирај', sr: 'Rezerviši Ovu Sobu', tr: 'Bu Odayı Rezerve Et', sq: 'Rezervo Këtë Dhomë' }) }} <Icon name="arrow" /></a>
                    <ALink v-else v-reveal="160" href="/contacts" class="a-btn a-btn--solid">{{ comingSoon.contact }} <Icon name="arrow" /></ALink>
                    <a v-if="site.contact?.phone" v-reveal="220" :href="site.contact.phone_href" class="show-cta__phone">
                        <span class="a-label">{{ comingSoon.phoneLabel }}</span>
                        <span class="a-h4">{{ site.contact.phone }}</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Other rooms -->
        <section v-if="relatedRooms.length" class="a-section a-tone-paper show-related" aria-labelledby="related-title">
            <div class="a-wrap">
                <SectionHead
                    :label="ml({ en: 'More Options', mk: 'Повеќе Опции', sr: 'Više Opcija', tr: 'Diğer Seçenekler', sq: 'Më Shumë Opsione' })"
                    :title="ml({ en: 'Other Rooms & Suites', mk: 'Други Соби и Апартмани', sr: 'Druge Sobe i Apartmani', tr: 'Diğer Oda ve Süitler', sq: 'Dhoma dhe Suita të Tjera' })"
                    heading-id="related-title"
                >
                    <template #aside><TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink></template>
                </SectionHead>
            </div>
            <Rail class="show-related__rail" :label="t('home.rooms_title')">
                <li v-for="related in relatedRooms.slice(0, 3)" :key="related.id">
                    <RoomCard :room="related" />
                </li>
            </Rail>
        </section>
    </Layout>
</template>

<style scoped>
.show-hero__price { display: flex; align-items: baseline; gap: 10px; }
.show-hero__price .a-num { font-size: clamp(2rem, 1.6rem + 1.6vw, 3.25rem); line-height: 1; color: var(--a-paper); }

.show-overview .a-grid { row-gap: 56px; }
.show-facts { order: 2; }
.show-facts dl { border-top: 1px solid var(--a-rule); }
.show-facts__row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 15px 0; border-bottom: 1px solid var(--a-rule); }
.show-facts__row dd { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: 1.1875rem; text-align: right; }
.show-overview__text { display: grid; gap: 24px; }
.show-overview__title { max-width: 22em; font-size: clamp(1.625rem, 1.3rem + 1.3vw, 2.625rem); line-height: 1.16; }
.show-overview__prose { margin-top: 12px; column-gap: var(--a-gap); }
@media (min-width: 900px) {
    .show-facts { order: 0; grid-column: 1 / span 3; align-self: start; position: sticky; top: calc(var(--a-header-h) + 32px); }
    .show-overview__text { grid-column: 5 / span 8; }
}
@media (min-width: 1200px) {
    .show-overview__prose { max-width: none; columns: 2; }
    .show-overview__prose :deep(p) { break-inside: avoid; }
}

.show-mosaic { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); align-items: start; }
.show-mosaic__item { display: block; padding: 0; cursor: zoom-in; text-align: left; }
.show-mosaic__item:first-child { grid-column: 1 / -1; }
.show-mosaic__item:nth-child(3) { margin-top: 48px; }
.show-mosaic__item :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.show-mosaic__item:hover :deep(.a-frame__layer) { transform: scale(1.03); }
.show-mosaic.has-2 .show-mosaic__item:nth-child(2) { grid-column: 1 / -1; }
@media (max-width: 899px) { .show-mosaic__item:nth-child(4) { display: none; } }
@media (min-width: 900px) {
    .show-mosaic { grid-template-columns: repeat(12, minmax(0, 1fr)); }
    .show-mosaic__item:nth-child(1) { grid-column: 1 / span 8; }
    .show-mosaic__item:nth-child(2) { grid-column: 9 / span 4; margin-top: clamp(64px, 8vw, 140px); }
    .show-mosaic__item:nth-child(3) { grid-column: 2 / span 4; margin-top: clamp(40px, 5vw, 96px); }
    .show-mosaic__item:nth-child(4) { grid-column: 7 / span 6; margin-top: clamp(120px, 14vw, 240px); }
    .show-mosaic__item:nth-child(4) :deep(.a-frame__box) { aspect-ratio: 3 / 2; }
    .show-mosaic.has-2 .show-mosaic__item:nth-child(2) { grid-column: 9 / span 4; }
}
.show-gallery__foot { display: flex; justify-content: flex-end; margin-top: 40px; }

.show-amenities .a-grid { row-gap: 40px; }
.show-amenities__list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 var(--a-gap); }
.show-amenities__list li { display: flex; gap: 14px; align-items: baseline; padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
@media (min-width: 1200px) { .show-amenities__list { grid-template-columns: repeat(3, minmax(0, 1fr)); } }

.show-cta .a-grid { row-gap: 40px; align-items: end; }
.show-cta__title { margin-top: 18px; }
.show-cta__price { margin-top: 22px; color: var(--a-fg-muted); }
.show-cta__actions { display: grid; gap: 24px; justify-items: start; }
.show-cta__phone { display: grid; gap: 6px; color: var(--a-fg); }

.show-related__rail { margin-top: clamp(40px, 4vw, 72px); }
</style>
