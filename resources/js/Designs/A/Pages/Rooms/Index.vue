<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import ALink from '../../Components/ALink.vue';
import Heading from '../../Components/Heading.vue';
import Icon from '../../Components/Icon.vue';
import ImageFrame from '../../Components/ImageFrame.vue';
import StaySearch from '../../Components/StaySearch.vue';
import TextLink from '../../Components/TextLink.vue';
import { formatDay, indexLabel } from '../../lib/format';
import { amenityLabel, bedLabel, fromPrice, guestsLabel, shortDescription, viewLabel } from '../../lib/rooms';
import { warmImage } from '../../lib/media';
import { vReveal } from '../../lib/motion';
import { S } from '../../lib/strings';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    searchParams: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
    featuredImage: String,
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const { onlineBooking } = useOnlineBooking();

const searched = computed(() => Boolean(props.searchParams?.has_searched));
const hasDates = computed(() => Boolean(props.searchParams?.check_in && props.searchParams?.check_out));
const dateRange = computed(() => {
    if (!hasDates.value) return '';
    const opts = { day: 'numeric', month: 'short', year: 'numeric' };
    return `${formatDay(props.searchParams.check_in, locale.value, opts)} – ${formatDay(props.searchParams.check_out, locale.value, opts)}`;
});

// Same query handling as the classic page: carry the search into the room and booking links
const availabilityQuery = () => {
    if (!searched.value) return '';
    const query = new URLSearchParams({ adults: props.searchParams.adults, children: props.searchParams.children });
    if (hasDates.value) {
        query.set('check_in', props.searchParams.check_in);
        query.set('check_out', props.searchParams.check_out);
    }
    return query.toString();
};
const bookingHref = (room) => {
    const query = availabilityQuery();
    return `/booking?room=${encodeURIComponent(room.slug)}${query ? `&${query}` : ''}`;
};
const roomHref = (room) => {
    const query = availabilityQuery();
    return `/rooms/${room.slug}${query ? `?${query}` : ''}`;
};

const facts = (room) => [
    room.square_meters ? { label: ml({ en: 'Size', mk: 'Површина', sr: 'Veličina', tr: 'Boyut', sq: 'Madhësia' }), value: `${room.square_meters} m²` } : null,
    room.bed_type ? { label: ml({ en: 'Bed', mk: 'Кревет', sr: 'Krevet', tr: 'Yatak', sq: 'Shtrat' }), value: bedLabel(room.bed_type, ml) } : null,
    room.max_guests ? { label: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafirler', sq: 'Mysafirë' }), value: guestsLabel(room.max_guests, ml) } : null,
    room.view_type ? { label: ml(S.view), value: viewLabel(room.view_type, ml) } : null,
].filter(Boolean);

const highlights = (room) => (room.amenities || []).slice(0, 3).map((a) => amenityLabel(a, ml));
const total = computed(() => props.searchParams?.total_rooms || props.rooms.length);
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
    >
        <PageHero
            :src="featuredImage || 'img/contact_hero.webp'"
            :alt="t('home.rooms_title')"
            :label="ml({ en: 'Luxury Hotel Experience', mk: 'Луксузно Хотелско Искуство', sr: 'Luksuzno Hotelsko Iskustvo', tr: 'Lüks Otel Deneyimi', sq: 'Përvojë Hoteli Luksoze' })"
            :title="t('home.rooms_title')"
            size="tall"
        >
            <template #aside>
                <p class="rooms-count"><span class="a-num">{{ indexLabel(total) }}</span><span class="a-label">{{ ml(S.roomsAndSuites) }}</span></p>
            </template>
        </PageHero>

        <!-- Search -->
        <section v-if="onlineBooking || searched" class="a-section--tight a-tone-paper rooms-search" :aria-label="ml(S.checkAvailability)">
            <div class="a-wrap">
                <div v-if="searched" class="rooms-results" role="status">
                    <div>
                        <p class="a-label">{{ ml(S.yourStay) }}</p>
                        <p v-if="rooms.length" class="a-h3 rooms-results__title">
                            {{ ml({ en: 'Available Rooms', mk: 'Достапни соби', sr: 'Dostupne Sobe', tr: 'Uygun Odalar', sq: 'Dhoma të Disponueshme' }) }}
                            <span class="a-muted">({{ rooms.length }} {{ ml({ en: 'of', mk: 'од', sr: 'od', tr: '/', sq: 'nga' }) }} {{ searchParams.total_rooms }})</span>
                        </p>
                        <p class="a-muted">
                            <span v-if="dateRange">{{ dateRange }} · </span>
                            {{ ml({ en: 'For', mk: 'За', sr: 'Za', tr: 'İçin', sq: 'Për' }) }} {{ searchParams.adults }} {{ ml({ en: 'adults', mk: 'возрасни', sr: 'odraslih', tr: 'yetişkin', sq: 'të rritur' }) }}<template v-if="searchParams.children > 0">, {{ searchParams.children }} {{ ml({ en: 'children', mk: 'деца', sr: 'dece', tr: 'çocuk', sq: 'fëmijë' }) }}</template>
                        </p>
                    </div>
                    <TextLink href="/rooms" :arrow="false">{{ ml({ en: 'Show All', mk: 'Прикажи ги сите', sr: 'Prikaži Sve', tr: 'Tümünü Göster', sq: 'Shfaq të Gjitha' }) }}</TextLink>
                </div>
                <StaySearch v-if="onlineBooking" layout="row" id-prefix="rooms-stay" :initial="searchParams" :class="{ 'rooms-search__form': searched }" />
            </div>
        </section>

        <!-- No results -->
        <section v-if="searched && rooms.length === 0" class="a-section a-tone-stone rooms-empty">
            <div class="a-wrap">
                <Heading :text="ml({ en: 'No Rooms Available', mk: 'Нема достапни соби', sr: 'Nema Dostupnih Soba', tr: 'Uygun Oda Yok', sq: 'Nuk ka Dhoma të Disponueshme' })" size="h2" />
                <p v-if="hasDates" class="a-lead rooms-empty__lead">
                    {{ ml({
                        en: `No rooms available for ${dateRange}.`,
                        mk: `Нема достапни соби за периодот ${dateRange}.`,
                        sr: `Nema dostupnih soba za period ${dateRange}.`,
                        tr: `${dateRange} tarihleri için uygun oda yok.`,
                        sq: `Nuk ka dhoma të disponueshme për periudhën ${dateRange}.`,
                    }) }}
                </p>
                <p v-else class="a-lead rooms-empty__lead">
                    {{ ml({ en: 'No rooms available for', mk: 'Нема соби за', sr: 'Nema soba za', tr: 'Şunlar için uygun oda yok:', sq: 'Nuk ka dhoma për' }) }} {{ searchParams.adults + searchParams.children }} {{ ml({ en: 'guests', mk: 'гости', sr: 'gostiju', tr: 'misafir', sq: 'mysafirë' }) }}.
                </p>
                <p class="a-muted">
                    {{ ml({
                        en: 'Please try different dates or contact us directly.',
                        mk: 'Ве молиме изберете други датуми или контактирајте нè директно.',
                        sr: 'Molimo pokušajte sa drugim datumima ili nas kontaktirajte direktno.',
                        tr: 'Lütfen farklı tarihler deneyin veya doğrudan bizimle iletişime geçin.',
                        sq: 'Ju lutemi provoni data të tjera ose na kontaktoni drejtpërdrejt.',
                    }) }}
                </p>
                <div class="rooms-empty__actions">
                    <ALink href="/rooms" class="a-btn a-btn--solid">{{ ml({ en: 'Show All Rooms', mk: 'Прикажи ги сите соби', sr: 'Prikaži Sve Sobe', tr: 'Tüm Odaları Göster', sq: 'Shfaq të Gjitha Dhomat' }) }}</ALink>
                    <TextLink href="/contacts">{{ ml({ en: 'Contact Us', mk: 'Контактирајте нè', sr: 'Kontaktirajte Nas', tr: 'Bize Ulaşın', sq: 'Na Kontaktoni' }) }}</TextLink>
                </div>
            </div>
        </section>

        <!-- Rooms -->
        <section v-if="rooms.length" class="a-section a-tone-paper rooms-list" :aria-label="t('home.rooms_title')">
            <div class="a-wrap">
                <article
                    v-for="(room, i) in rooms"
                    :key="room.id"
                    class="a-grid rooms-row"
                    :class="{ 'is-flipped': i % 2 === 1 }"
                    :aria-labelledby="`room-${room.id}`"
                >
                    <div class="a-col rooms-row__media">
                        <ALink :href="roomHref(room)" view-transition prefetch tabindex="-1" aria-hidden="true" @pointerenter="warmImage(room.featured_image)">
                            <ImageFrame
                                :src="room.featured_image"
                                :alt="room.name"
                                ratio="4/3"
                                sizes="(min-width: 900px) 58vw, 100vw"
                                :vt="`room-${room.slug}`"
                            />
                        </ALink>
                    </div>
                    <div class="a-col rooms-row__text">
                        <p v-reveal class="a-index">{{ indexLabel(i + 1) }} <span class="a-muted">/ {{ indexLabel(rooms.length) }}</span></p>
                        <Heading :id="`room-${room.id}`" :text="room.name" size="h2" />
                        <p v-if="shortDescription(room, locale)" v-reveal="100" class="a-muted rooms-row__desc">{{ shortDescription(room, locale) }}</p>
                        <dl v-reveal="160" class="rooms-row__facts">
                            <div v-for="fact in facts(room)" :key="fact.label">
                                <dt class="a-label">{{ fact.label }}</dt>
                                <dd>{{ fact.value }}</dd>
                            </div>
                        </dl>
                        <p v-if="highlights(room).length" v-reveal="200" class="a-small a-muted">{{ highlights(room).join(' · ') }}</p>
                        <p v-if="fromPrice(room, ml)" v-reveal="220" class="a-serif rooms-row__price">{{ fromPrice(room, ml) }}</p>
                        <div v-reveal="260" class="rooms-row__actions">
                            <a v-if="onlineBooking" :href="bookingHref(room)" class="a-btn a-btn--solid">{{ ml({ en: 'Book Now', mk: 'Резервирај', sr: 'Rezerviši Sada', tr: 'Hemen Rezervasyon Yap', sq: 'Rezervo Tani' }) }}<span class="a-sr"> — {{ room.name }}</span></a>
                            <ALink v-else href="/contacts" class="a-btn">{{ ml(S.enquire) }}<span class="a-sr"> — {{ room.name }}</span></ALink>
                            <ALink :href="roomHref(room)" class="a-link" view-transition prefetch @pointerenter="warmImage(room.featured_image)" @focus="warmImage(room.featured_image)">
                                <span>{{ ml(S.discoverRoom) }}<span class="a-sr"> — {{ room.name }}</span></span>
                                <Icon name="arrow" />
                            </ALink>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.rooms-count { display: grid; justify-items: inherit; gap: 6px; }
.rooms-count .a-num { font-size: clamp(3rem, 2rem + 3vw, 5.5rem); line-height: .8; }
.rooms-count .a-label { color: rgba(245, 241, 234, .82); }

.rooms-search { padding-bottom: 0; }
.rooms-results { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 20px 40px; padding-bottom: 28px; border-bottom: 1px solid var(--a-rule); }
.rooms-results__title { margin: 10px 0 6px; }
.rooms-results__title .a-muted { font-size: .6em; }
.rooms-search__form { margin-top: 12px; }

.rooms-empty .a-wrap { display: grid; gap: 22px; justify-items: start; max-width: 980px; margin-inline: 0; }
.rooms-empty__lead { max-width: 28em; }
.rooms-empty__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 32px; margin-top: 12px; }

.rooms-row { row-gap: 32px; align-items: center; }
.rooms-row + .rooms-row { margin-top: clamp(96px, 10vw, 176px); }
.rooms-row__media :deep(.a-frame__box) { aspect-ratio: 4 / 5; }
.rooms-row__media a { display: block; }
.rooms-row__media a:hover :deep(.a-frame__layer) { transform: scale(1.03); }
.rooms-row__media :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.rooms-row__text { display: grid; gap: 18px; justify-items: start; }
.rooms-row__desc { max-width: 30em; }
.rooms-row__facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 24px; width: 100%; margin-top: 6px; border-top: 1px solid var(--a-rule); }
.rooms-row__facts > div { padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
.rooms-row__facts dd { margin-top: 4px; font-size: var(--a-fs-small); }
.rooms-row__price { font-size: var(--a-fs-h4); font-weight: 340; }
.rooms-row__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 32px; margin-top: 8px; }
@media (min-width: 900px) {
    .rooms-row__media { grid-column: 1 / span 7; grid-row: 1; }
    .rooms-row__media :deep(.a-frame__box) { aspect-ratio: 4 / 3; }
    .rooms-row__text { grid-column: 9 / span 4; grid-row: 1; }
    .is-flipped .rooms-row__media { grid-column: 7 / span 5; }
    .is-flipped .rooms-row__media :deep(.a-frame__box) { aspect-ratio: 4 / 5; }
    .is-flipped .rooms-row__text { grid-column: 2 / span 4; }
}
</style>
