<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { effectivePrice } from '@/utils/roomPrice';
import Layout from '../../Layout.vue';
import { useB, pad, formatPrice } from '../../composables/useB';
import { vReveal } from '../../directives';
import PageHero from '../../Components/PageHero.vue';
import BookingCapsule from '../../Components/BookingCapsule.vue';
import Frame from '../../Components/Frame.vue';
import Btn from '../../Components/Btn.vue';
import SunMark from '../../Components/SunMark.vue';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    searchParams: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
    featuredImage: String,
});

const { t, ml, locale, onlineBooking, L, roomPrice, amenityLabel } = useB();

const dateLocales = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };
const formatDate = (value) => (value ? new Date(`${value}T00:00:00`).toLocaleDateString(dateLocales[locale.value] || 'en-GB', { day: '2-digit', month: 'short' }) : '');

const searched = computed(() => Boolean(props.searchParams?.has_searched));
const minPrice = computed(() => {
    const prices = props.rooms.map((r) => effectivePrice(r)).filter((p) => p > 0);
    return prices.length ? Math.min(...prices) : 0;
});

// Same links as classic: keep the searched dates/guests on the way to details and booking
const availabilityQuery = () => {
    if (!searched.value) return '';
    const query = new URLSearchParams({ adults: props.searchParams.adults, children: props.searchParams.children });
    if (props.searchParams.check_in && props.searchParams.check_out) {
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
const resetSearch = () => router.get('/rooms');

const summary = computed(() => {
    const p = props.searchParams || {};
    const parts = [`${p.adults} ${ml({ en: 'adults', mk: 'возрасни', sr: 'odraslih', tr: 'yetişkin', sq: 'të rritur' })}`];
    if (p.children > 0) parts.push(`${p.children} ${ml({ en: 'children', mk: 'деца', sr: 'dece', tr: 'çocuk', sq: 'fëmijë' })}`);
    if (p.check_in && p.check_out) parts.push(`${formatDate(p.check_in)} → ${formatDate(p.check_out)}`);
    return parts.join(' · ');
});

const shortDescription = (room) => (typeof room.short_description === 'object' && room.short_description
    ? room.short_description[locale.value] || room.short_description.en
    : room.short_description || '');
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
        <PageHero
            :image="featuredImage || 'img/contact_hero.webp'"
            :alt="t('home.rooms_title')"
            :title="t('home.rooms_title')"
            :eyebrow="ml({ en: 'Luxury Hotel Experience', mk: 'Луксузно Хотелско Искуство', sr: 'Luksuzno Hotelsko Iskustvo', tr: 'Lüks Otel Deneyimi', sq: 'Përvojë Hoteli Luksoz' })"
            index="03"
            size="tall"
            pos="50% 40%"
        >
            <template #meta><span v-if="minPrice">{{ L.from }} €{{ formatPrice(minPrice) }} {{ L.perNight }}</span></template>
            <BookingCapsule :defaults="searchParams || {}" />
        </PageHero>

        <section class="b-section b-section--after-hero b-tone-night" aria-labelledby="b-rooms-list">
            <div class="b-wrap">
                <h2 id="b-rooms-list" class="b-sr">{{ t('home.rooms_title') }}</h2>

                <!-- Search results -->
                <div v-if="searched" class="b-results">
                    <div>
                        <p class="b-label b-muted">{{ ml({ en: 'Available Rooms', mk: 'Достапни соби', sr: 'Dostupne Sobe', tr: 'Uygun Odalar', sq: 'Dhoma të Disponueshme' }) }}</p>
                        <p class="b-h3" style="margin-top: 8px">
                            <span class="b-num b-accent">{{ pad(rooms.length) }}</span>
                            <span class="b-muted"> / {{ pad(searchParams.total_rooms || 0) }}</span>
                        </p>
                        <p class="b-label" style="margin-top: 10px">{{ summary }}</p>
                    </div>
                    <Btn variant="ghost" icon="close" :label="ml({ en: 'Show All', mk: 'Прикажи ги сите', sr: 'Prikaži Sve', tr: 'Tümünü Göster', sq: 'Shfaq të Gjitha' })" @click="resetSearch" />
                </div>

                <!-- No results -->
                <div v-if="searched && rooms.length === 0" class="b-empty">
                    <SunMark class="b-empty__sun b-sun-spin" />
                    <h3 class="b-h2">{{ ml({ en: 'No Rooms Available', mk: 'Нема достапни соби', sr: 'Nema Dostupnih Soba', tr: 'Uygun Oda Yok', sq: 'Nuk ka Dhoma të Disponueshme' }) }}</h3>
                    <p class="b-lead b-soft">
                        {{ ml({ en: 'Please try different dates or contact us directly.', mk: 'Ве молиме изберете други датуми или контактирајте нè директно.', sr: 'Molimo pokušajte sa drugim datumima ili nas kontaktirajte direktno.', tr: 'Lütfen farklı tarihler deneyin veya doğrudan bizimle iletişime geçin.', sq: 'Ju lutemi provoni data të tjera ose na kontaktoni drejtpërdrejt.' }) }}
                    </p>
                    <div class="b-feature__actions" style="justify-content: center">
                        <Btn :label="ml({ en: 'Show All Rooms', mk: 'Прикажи ги сите соби', sr: 'Prikaži Sve Sobe', tr: 'Tüm Odaları Göster', sq: 'Shfaq të Gjitha Dhomat' })" @click="resetSearch" />
                        <Btn href="/contacts" variant="ghost" :label="ml({ en: 'Contact Us', mk: 'Контактирајте нè', sr: 'Kontaktirajte Nas', tr: 'Bize Ulaşın', sq: 'Na Kontaktoni' })" />
                    </div>
                </div>

                <!-- Rooms -->
                <div class="b-features">
                    <article v-for="(room, i) in rooms" :key="room.id" class="b-feature" :class="{ 'b-feature--flip': i % 2 }" :aria-labelledby="`room-${room.id}`">
                        <Link :href="roomHref(room)" class="b-feature__media" tabindex="-1" aria-hidden="true">
                            <Frame :src="room.featured_image" :alt="room.name" ratio="4 / 3" sizes="(min-width: 1024px) 58vw, 100vw" reveal parallax round />
                            <span class="b-feature__num">{{ pad(i + 1) }}</span>
                        </Link>
                        <div class="b-feature__body">
                            <div class="b-chips">
                                <span v-if="roomPrice(room)" class="b-chip b-chip--sun b-chip--lg">{{ L.from }} {{ roomPrice(room) }} {{ L.perNight }}</span>
                                <span v-if="room.view_type" class="b-chip b-chip--lg">{{ room.view_type }}</span>
                            </div>
                            <h3 :id="`room-${room.id}`" v-reveal class="b-feature__title"><Link :href="roomHref(room)">{{ room.name }}</Link></h3>
                            <p v-if="shortDescription(room)" v-reveal class="b-soft" style="--d: 1; max-width: 46ch">{{ shortDescription(room) }}</p>
                            <dl class="b-specs b-specs--3">
                                <div v-if="room.square_meters"><dt class="b-label">{{ L.size }}</dt><dd>{{ room.square_meters }} m²</dd></div>
                                <div v-if="room.max_guests"><dt class="b-label">{{ L.guests }}</dt><dd>{{ room.max_guests }}</dd></div>
                                <div v-if="room.bed_type"><dt class="b-label">{{ L.bed }}</dt><dd>{{ room.bed_type }}</dd></div>
                            </dl>
                            <ul v-if="room.amenities?.length" class="b-chips" :aria-label="ml({ en: 'Amenities', mk: 'Удобности', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Pajisje' })">
                                <li v-for="a in room.amenities.slice(0, 5)" :key="a" class="b-chip">{{ amenityLabel(a) }}</li>
                                <li v-if="room.amenities.length > 5" class="b-chip">+{{ room.amenities.length - 5 }}</li>
                            </ul>
                            <div class="b-feature__actions">
                                <Btn v-if="onlineBooking" :href="bookingHref(room)" external :label="ml({ en: 'Book Now', mk: 'Резервирај', sr: 'Rezerviši Sada', tr: 'Hemen Rezervasyon Yap', sq: 'Rezervo Tani' })" />
                                <Btn v-else href="/contacts" :label="L.enquire" />
                                <Btn :href="roomHref(room)" variant="ghost" :label="L.details" icon="arrow-up-right" />
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-results {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: clamp(56px, 8vw, 120px);
    padding: clamp(20px, 3vw, 36px);
    border: 1px solid var(--b-line);
    border-left: 3px solid var(--b-sun);
    border-radius: var(--b-r);
    background: var(--b-surface);
}
.b-empty { display: grid; justify-items: center; gap: 22px; padding: clamp(40px, 7vw, 96px) 0; text-align: center; }
.b-empty .b-lead { max-width: 44ch; }
.b-empty__sun { width: 72px; color: var(--b-sun); }
</style>
