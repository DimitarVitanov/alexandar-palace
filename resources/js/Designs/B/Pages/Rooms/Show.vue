<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Layout from '../../Layout.vue';
import { useB, pad } from '../../composables/useB';
import { vReveal } from '../../directives';
import PageHero from '../../Components/PageHero.vue';
import SectionHead from '../../Components/SectionHead.vue';
import FitText from '../../Components/FitText.vue';
import Stat from '../../Components/Stat.vue';
import Rail from '../../Components/Rail.vue';
import RoomCard from '../../Components/RoomCard.vue';
import Lightbox from '../../Components/Lightbox.vue';
import Btn from '../../Components/Btn.vue';
import Icon from '../../Components/Icon.vue';
import SunMark from '../../Components/SunMark.vue';

const props = defineProps({
    room: { type: Object, required: true },
    relatedRooms: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, page, site, onlineBooking, comingSoon, L, roomPrice, amenityLabel } = useB();

// Same as classic: keep the searched dates/guests when going on to the booking form
const bookingHref = computed(() => {
    const query = new URLSearchParams(page.url.split('?')[1] || '');
    query.set('room', props.room.slug);
    return `/booking?${query.toString()}`;
});

const price = computed(() => roomPrice(props.room));
const gallery = computed(() => (props.room.gallery_images || []).map((src, i) => ({ src, alt: `${props.room.name} — ${L.value.photo} ${i + 1}` })));
const lightbox = ref(null);

const eyebrow = computed(() => [props.room.bed_type, props.room.view_type].filter(Boolean).join(' · ') || ml({ en: 'Luxury', mk: 'Луксузно', sr: 'Luksuzno', tr: 'Lüks', sq: 'Luksoze' }));
const amenitiesTitle = computed(() => ml({ en: 'Amenities', mk: 'Удобности', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Pajisje' }));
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
        :hideBookingSection="true"
    >
        <PageHero :image="room.featured_image" :alt="room.name" :title="room.name" :eyebrow="eyebrow" :lead="room.short_description" size="tall" max="12rem" :min-chars-wide="12">
            <template #top><Link href="/rooms" class="b-link">← {{ t('home.rooms_title') }}</Link></template>
            <template #meta><span v-if="price" class="b-chip b-chip--sun">{{ L.from }} {{ price }} {{ L.perNight }}</span></template>
            <div class="b-feature__actions">
                <Btn v-if="onlineBooking" :href="bookingHref" external :label="ml({ en: 'Book This Room', mk: 'Резервирај', sr: 'Rezerviši Ovu Sobu', tr: 'Bu Odayı Rezerve Et', sq: 'Rezervo Këtë Dhomë' })" />
                <Btn v-else href="/contacts" :label="L.enquire" />
                <Btn v-if="gallery.length" variant="ghost" icon="expand" :label="ml({ en: 'FullScreen Gallery', mk: 'Целосна Галерија', sr: 'Puni Ekran Galerije', tr: 'Tam Ekran Galeri', sq: 'Galeri Ekran i Plotë' })" @click="lightbox = 0" />
            </div>
        </PageHero>

        <!-- Overview -->
        <section class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap b-grid b-room-over">
                <div class="b-room-over__aside">
                    <p class="b-label b-muted"><span class="b-index">(01)</span>&nbsp; {{ t('home.rooms_small') }}</p>
                    <p v-if="price" class="b-room-over__price"><span class="b-label b-muted">{{ L.from }}</span><span class="b-num">{{ price }}</span><span class="b-label b-muted">{{ L.perNight }}</span></p>
                    <div class="b-feature__actions">
                        <Btn v-if="onlineBooking" :href="bookingHref" external :label="ml({ en: 'Book This Room', mk: 'Резервирај', sr: 'Rezerviši Ovu Sobu', tr: 'Bu Odayı Rezerve Et', sq: 'Rezervo Këtë Dhomë' })" />
                        <Btn v-else href="/contacts" :label="L.enquire" />
                        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" :label="L.call" :aria-label="`${L.call}: ${site.contact.phone}`" />
                    </div>
                    <p v-if="!onlineBooking" class="b-label b-muted"><span class="b-dot b-dot--pulse"></span>&nbsp; {{ comingSoon.title }}</p>
                </div>
                <div class="b-room-over__main">
                    <div v-reveal class="b-prose" v-html="room.description"></div>
                    <div class="b-stats" style="--cols: 4; --stat-size: clamp(2.2rem, 3.6vw, 3.8rem); margin-top: clamp(40px, 5vw, 72px)">
                        <Stat v-if="room.square_meters" :value="room.square_meters" suffix="m²" :label="L.size" />
                        <Stat v-if="room.max_guests" :value="room.max_guests" :label="L.guests" />
                        <Stat v-if="room.bedrooms" :value="room.bedrooms" :label="L.bedrooms" />
                        <Stat v-if="room.bathrooms" :value="room.bathrooms" :label="L.bathrooms" />
                    </div>
                    <dl class="b-specs" style="--cols: 2">
                        <div v-if="room.bed_type"><dt class="b-label">{{ L.bed }}</dt><dd>{{ room.bed_type }}</dd></div>
                        <div v-if="room.view_type"><dt class="b-label">{{ L.view }}</dt><dd>{{ room.view_type }}</dd></div>
                        <div v-if="site.hotel?.checkin_time"><dt class="b-label">{{ L.checkIn }}</dt><dd class="b-num">{{ site.hotel.checkin_time }}</dd></div>
                        <div v-if="site.hotel?.checkout_time"><dt class="b-label">{{ L.checkOut }}</dt><dd class="b-num">{{ site.hotel.checkout_time }}</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section v-if="gallery.length" class="b-section b-tone-night" style="padding-top: 0" :aria-label="L.openGallery">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="room.name" :title="ml({ en: 'Gallery', mk: 'Галерија', sr: 'Galerija', tr: 'Galeri', sq: 'Galeria' })">
                    <template #aside><span class="b-label b-muted">{{ pad(gallery.length) }} {{ L.photos }}</span></template>
                </SectionHead>
            </div>
            <Rail :label="ml({ en: 'Gallery', mk: 'Галерија', sr: 'Galerija', tr: 'Galeri', sq: 'Galeria' })" item-width="min(82%, 560px)">
                <li v-for="(image, i) in gallery" :key="image.src" class="b-gal__item" :class="{ 'b-gal__item--tall': i % 3 === 1 }">
                    <button type="button" class="b-gal__btn" :aria-label="`${L.openGallery}: ${image.alt}`" @click="lightbox = i">
                        <img v-defer loading="lazy" decoding="async" v-bind="responsiveImage(image.src, '(min-width: 1024px) 40vw, 82vw')" :alt="image.alt" width="800" height="600">
                        <span class="b-chip b-chip--glass">{{ pad(i + 1) }}</span>
                        <span class="b-gal__zoom"><Icon name="expand" /></span>
                    </button>
                </li>
            </Rail>
        </section>

        <!-- Amenities -->
        <section v-if="room.amenities?.length" class="b-section b-tone-bone">
            <div class="b-wrap">
                <SectionHead index="03" :eyebrow="room.name" :title="amenitiesTitle" />
                <ol class="b-amen">
                    <li v-for="(a, i) in room.amenities" :key="a" v-reveal :style="{ '--d': i % 4 }">
                        <span class="b-index">{{ pad(i + 1) }}</span>
                        <span>{{ amenityLabel(a) }}</span>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Book this room -->
        <section class="b-cta b-section b-tone-sun" aria-labelledby="b-room-cta">
            <SunMark class="b-cta__sun" />
            <div class="b-wrap">
                <p class="b-head__top b-label" style="margin-bottom: clamp(28px, 4vw, 56px)"><span class="b-head__index">(✺)</span><span>{{ onlineBooking ? ml({ en: 'Book Now', mk: 'Резервирајте Сега', sr: 'Rezerviši Sada', tr: 'Hemen Rezervasyon Yap', sq: 'Rezervo Tani' }) : comingSoon.title }}</span></p>
                <div class="b-cta__grid">
                    <div v-reveal class="b-cq">
                        <FitText id="b-room-cta" tag="h2" :text="room.name" cq :anim="false" max="8rem" :min-chars-wide="10" />
                    </div>
                    <div>
                        <p v-if="price" class="b-h3">{{ L.from }} {{ price }} <span class="b-label">{{ L.perNight }}</span></p>
                        <p v-if="!onlineBooking" class="b-soft" style="margin-top: 12px; max-width: 44ch">{{ comingSoon.text }}</p>
                        <div class="b-cta__actions">
                            <Btn v-if="onlineBooking" :href="bookingHref" external size="lg" :label="ml({ en: 'Book This Room', mk: 'Резервирај', sr: 'Rezerviši Ovu Sobu', tr: 'Bu Odayı Rezerve Et', sq: 'Rezervo Këtë Dhomë' })" />
                            <Btn v-else href="/contacts" size="lg" :label="L.enquire" />
                            <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" size="lg" :label="site.contact.phone" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Other rooms -->
        <section v-if="relatedRooms.length" class="b-section b-tone-night">
            <div class="b-wrap">
                <SectionHead index="04" :eyebrow="ml({ en: 'More Options', mk: 'Повеќе Опции', sr: 'Više Opcija', tr: 'Diğer Seçenekler', sq: 'Më Shumë Opsione' })" :title="ml({ en: 'Other Rooms & Suites', mk: 'Други Соби и Апартмани', sr: 'Druge Sobe i Apartmani', tr: 'Diğer Oda ve Süitler', sq: 'Dhoma dhe Suita të Tjera' })">
                    <template #aside><Btn href="/rooms" variant="ghost" :label="t('home.view_all_rooms')" /></template>
                </SectionHead>
            </div>
            <Rail :label="ml({ en: 'Other Rooms & Suites', mk: 'Други Соби и Апартмани', sr: 'Druge Sobe i Apartmani', tr: 'Diğer Oda ve Süitler', sq: 'Dhoma dhe Suita të Tjera' })" item-width="min(80%, 400px)">
                <li v-for="(related, i) in relatedRooms" :key="related.id"><RoomCard :room="related" :index="i + 1" /></li>
            </Rail>
        </section>

        <Lightbox v-model="lightbox" :images="gallery" />
    </Layout>
</template>

<style>
.b-room-over { row-gap: clamp(32px, 5vw, 56px); }
.b-room-over__aside { display: grid; gap: 22px; justify-items: start; align-content: start; }
.b-room-over__price { display: grid; gap: 6px; }
.b-room-over__price .b-num { font-family: var(--b-font-display); font-size: clamp(3rem, 6vw, 6rem); font-weight: 600; letter-spacing: -0.05em; line-height: 0.9; color: var(--b-sun); }
@media (min-width: 1024px) {
    .b-room-over__aside { grid-column: 1 / span 4; position: sticky; top: calc(var(--b-header-h) + 32px); align-self: start; }
    .b-room-over__main { grid-column: 6 / -1; }
}
.b-gal__btn { position: relative; display: block; width: 100%; aspect-ratio: 4 / 3; overflow: hidden; border-radius: var(--b-r); background: var(--b-concrete); cursor: zoom-in; }
.b-gal__item--tall .b-gal__btn { aspect-ratio: 4 / 3; }
@media (min-width: 1024px) { .b-gal__item--tall .b-gal__btn { aspect-ratio: 3 / 3.4; } .b-gal__item--tall { flex-basis: min(60%, 420px) !important; } }
.b-gal__btn img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-gal__btn .b-chip { position: absolute; left: 12px; top: 12px; }
.b-gal__zoom { position: absolute; right: 12px; bottom: 12px; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--b-bone); color: var(--b-night); transition: background-color var(--b-dur) var(--b-ease), transform var(--b-dur) var(--b-ease); }
.b-gal__zoom svg { width: 18px; height: 18px; }
@media (hover: hover) {
    .b-gal__btn:hover img { transform: scale(1.05); }
    .b-gal__btn:hover .b-gal__zoom { background: var(--b-sun); transform: scale(1.08); }
}
.b-rail > .b-gal__item { align-self: end; }

.b-amen { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
@media (min-width: 768px) { .b-amen { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (min-width: 1280px) { .b-amen { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-amen li { display: grid; gap: 14px; align-content: space-between; min-height: clamp(110px, 10vw, 150px); padding: 18px 16px 20px 0; border-bottom: 1px solid var(--b-line); font-family: var(--b-font-display); font-size: clamp(1rem, 1.4vw, 1.3rem); font-weight: 500; letter-spacing: -0.02em; line-height: 1.15; }
</style>
