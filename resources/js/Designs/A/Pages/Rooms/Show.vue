<script setup>
// Design A · a room or suite. Same props as classic Rooms/Show (RoomController@show).
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import RoomCard from '@/Designs/A/Components/RoomCard.vue';
import Lightbox from '@/Designs/A/Components/Lightbox.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { img } from '@/Designs/A/lib/media';
import { useRoomText } from '@/Designs/A/lib/rooms';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    room: { type: Object, required: true },
    relatedRooms: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const page = usePage();
const site = useSite();
const copy = useCopy();
const r = useRoomText();
const { onlineBooking } = useOnlineBooking();

const hotel = computed(() => site.value.hotel || {});
const bookingHref = computed(() => {
    const query = new URLSearchParams(page.url.split('?')[1] || '');
    query.set('room', props.room.slug);
    return `/booking?${query.toString()}`;
});

const amenities = computed(() => (props.room.amenities || []).map(r.amenity));
const gallery = computed(() => (props.room.gallery_images || []).filter(Boolean));
const mosaic = computed(() => gallery.value.slice(0, 5));
const lightboxImages = computed(() => gallery.value.map((path, i) => ({ ...img(path, '100vw'), alt: `${props.room.name} · ${i + 1}` })));
const open = ref(null);

const facts = computed(() => [
    props.room.square_meters && { icon: 'area', label: ml({ en: 'Size', mk: 'Површина', sr: 'Veličina', tr: 'Büyüklük', sq: 'Madhësia' }), value: r.size(props.room) },
    props.room.max_guests && { icon: 'guests', label: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafir', sq: 'Mysafirë' }), value: r.guests(props.room.max_guests) },
    props.room.bed_type && { icon: 'bed', label: ml({ en: 'Bed', mk: 'Кревет', sr: 'Krevet', tr: 'Yatak', sq: 'Shtrati' }), value: r.bed(props.room) },
    props.room.bathrooms && { icon: 'bath', label: ml({ en: 'Bathrooms', mk: 'Бањи', sr: 'Kupatila', tr: 'Banyo', sq: 'Banjo' }), value: String(props.room.bathrooms) },
].filter(Boolean).slice(0, 4));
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
            :image="room.featured_image"
            :alt="room.name"
            :label="r.kind(room)"
            :title="room.name"
            :text="r.short(room)"
            :crumbs="[{ label: t('home.rooms_title'), href: '/rooms' }, { label: room.name }]"
        />

        <!-- Key facts -->
        <div class="a-overlap">
            <div class="a-container">
                <div class="a-facts">
                    <div v-for="f in facts" :key="f.icon" class="a-facts__item">
                        <Icon :name="f.icon" :size="26" :stroke="1.2" />
                        <div><small>{{ f.label }}</small><strong>{{ f.value }}</strong></div>
                    </div>
                    <div class="a-facts__cta">
                        <p class="a-price"><span class="a-price__from">{{ copy.from }}</span> <strong>€{{ r.price(room) }}</strong> <span class="a-price__unit">/ {{ copy.night }}</span></p>
                        <Button v-if="onlineBooking" :href="bookingHref" variant="gold" size="sm">{{ copy.bookNow }}</Button>
                        <Button v-else href="/contacts" variant="gold" size="sm">{{ copy.enquire }}</Button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overview -->
        <section class="a-section a-section--after-overlap a-bg-white" aria-labelledby="a-overview-title">
            <div class="a-container">
                <div class="a-split a-split--wide">
                    <div v-reveal>
                        <p class="a-label">{{ ml({ en: 'Overview', mk: 'Преглед', sr: 'Pregled', tr: 'Genel bakış', sq: 'Përmbledhje' }) }}</p>
                        <h2 id="a-overview-title" class="a-h2">{{ ml({ en: `About the ${r.isSuite(room) ? 'suite' : 'room'}`, mk: r.isSuite(room) ? 'За апартманот' : 'За собата', sr: r.isSuite(room) ? 'O apartmanu' : 'O sobi', tr: r.isSuite(room) ? 'Süit hakkında' : 'Oda hakkında', sq: r.isSuite(room) ? 'Rreth suitës' : 'Rreth dhomës' }) }}</h2>
                        <div class="a-prose" style="margin-top: 32px" v-html="room.description"></div>
                    </div>
                    <aside class="a-aside a-aside--sticky" v-reveal="1">
                        <p class="a-label a-label--light">{{ copy.reservations }}</p>
                        <h2 class="a-aside__title">{{ room.name }}</h2>
                        <p class="a-price"><span class="a-price__from">{{ copy.from }}</span> <strong>€{{ r.price(room) }}</strong> <span class="a-price__unit">/ {{ copy.night }}</span></p>
                        <ul class="a-aside__list">
                            <li><span>{{ copy.checkIn }}</span><strong>{{ copy.checkInFrom }} {{ hotel.checkin_time || '14:00' }}</strong></li>
                            <li><span>{{ copy.checkOut }}</span><strong>{{ copy.checkOutUntil }} {{ hotel.checkout_time || '11:00' }}</strong></li>
                            <li v-if="room.max_guests"><span>{{ ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafir', sq: 'Mysafirë' }) }}</span><strong>{{ r.guests(room.max_guests) }}</strong></li>
                        </ul>
                        <Button v-if="onlineBooking" :href="bookingHref" variant="gold" block arrow>{{ ml({ en: 'Book this room', mk: 'Резервирајте ја собата', sr: 'Rezervišite ovu sobu', tr: 'Bu odayı rezerve edin', sq: 'Rezervoni këtë dhomë' }) }}</Button>
                        <Button v-else href="/contacts" variant="gold" block arrow>{{ copy.sendEnquiry }}</Button>
                        <p v-if="!onlineBooking" class="a-aside__note">{{ ml({ en: 'Online reservations are coming soon. Until then, our team will arrange your stay by phone or email.', mk: 'Онлајн резервациите наскоро. Дотогаш, нашиот тим ќе го организира вашиот престој преку телефон или е-пошта.', sr: 'Online rezervacije uskoro. Do tada će naš tim organizovati vaš boravak telefonom ili e-poštom.', tr: 'Online rezervasyon çok yakında. O zamana kadar ekibimiz konaklamanızı telefon veya e-posta ile ayarlar.', sq: 'Rezervimet online së shpejti. Deri atëherë, ekipi ynë do ta organizojë qëndrimin tuaj me telefon ose email.' }) }}</p>
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-aside__phone"><Icon name="phone" :size="20" :stroke="1.3" />{{ site.contact.phone }}</a>
                    </aside>
                </div>
            </div>
        </section>

        <!-- Amenities -->
        <section v-if="amenities.length" class="a-section a-section--tight a-bg-ivory" aria-labelledby="a-amenities-title">
            <div class="a-container">
                <SectionHeading :label="ml({ en: 'In your room', mk: 'Во вашата соба', sr: 'U vašoj sobi', tr: 'Odanızda', sq: 'Në dhomën tuaj' })" size="md">
                    <template #title><span id="a-amenities-title">{{ ml({ en: 'Amenities & services', mk: 'Удобности и услуги', sr: 'Sadržaji i usluge', tr: 'Olanaklar ve hizmetler', sq: 'Pajisje dhe shërbime' }) }}</span></template>
                </SectionHeading>
                <ul class="a-amenities">
                    <li v-for="(a, i) in amenities" :key="a.key" v-reveal="i % 4"><Icon :name="a.icon" :size="24" :stroke="1.2" />{{ a.label }}</li>
                </ul>
            </div>
        </section>

        <!-- Gallery -->
        <section v-if="gallery.length" class="a-section a-bg-white" aria-labelledby="a-gallery-title">
            <div class="a-container">
                <SectionHeading align="split" :label="t('nav.gallery')">
                    <template #title><span id="a-gallery-title">{{ ml({ en: 'A look inside', mk: 'Поглед одвнатре', sr: 'Pogled iznutra', tr: 'İçeriden bir bakış', sq: 'Një vështrim brenda' }) }}</span></template>
                    <template #actions>
                        <Button variant="link" arrow @click="open = 0">{{ ml({ en: `View all photos (${gallery.length})`, mk: `Сите фотографии (${gallery.length})`, sr: `Sve fotografije (${gallery.length})`, tr: `Tüm fotoğraflar (${gallery.length})`, sq: `Të gjitha fotot (${gallery.length})` }) }}</Button>
                    </template>
                </SectionHeading>
                <div class="a-mosaic">
                    <button v-for="(path, i) in mosaic" :key="path + i" type="button" class="a-mosaic__item" :aria-label="`${room.name} · ${i + 1} / ${gallery.length}`" @click="open = i" v-reveal="i">
                        <img v-defer v-bind="img(path, i === 0 ? '(min-width: 900px) 50vw, 100vw' : '(min-width: 900px) 25vw, 50vw')" alt="" loading="lazy" decoding="async">
                        <span v-if="i === mosaic.length - 1 && gallery.length > mosaic.length" class="a-mosaic__more">+{{ gallery.length - mosaic.length }}</span>
                    </button>
                </div>
                <Lightbox v-model="open" :images="lightboxImages" />
            </div>
        </section>

        <!-- Other rooms -->
        <section v-if="relatedRooms.length" class="a-section a-bg-ivory" aria-labelledby="a-related-title">
            <div class="a-container">
                <SectionHeading align="split" :label="ml({ en: 'More options', mk: 'Повеќе опции', sr: 'Više opcija', tr: 'Diğer seçenekler', sq: 'Më shumë opsione' })">
                    <template #title><span id="a-related-title">{{ ml({ en: 'Other rooms & suites', mk: 'Други соби и апартмани', sr: 'Druge sobe i apartmani', tr: 'Diğer oda ve süitler', sq: 'Dhoma dhe suita të tjera' }) }}</span></template>
                    <template #actions><Button href="/rooms" variant="link" arrow>{{ t('home.view_all_rooms') }}</Button></template>
                </SectionHeading>
                <div class="a-grid-3">
                    <div v-for="(related, i) in relatedRooms.slice(0, 3)" :key="related.id" v-reveal="i">
                        <RoomCard :room="related" />
                    </div>
                </div>
            </div>
        </section>

        <CtaBand
            :label="copy.reservations"
            :title="onlineBooking ? ml({ en: `Reserve the ${room.name}`, mk: `Резервирајте: ${room.name}`, sr: `Rezervišite: ${room.name}`, tr: `${room.name} için rezervasyon`, sq: `Rezervoni: ${room.name}` }) : ml({ en: 'Plan your stay with us', mk: 'Планирајте го престојот со нас', sr: 'Isplanirajte boravak sa nama', tr: 'Konaklamanızı bizimle planlayın', sq: 'Planifikoni qëndrimin me ne' })"
            :text="ml({ en: `From €${r.price(room)} per night. Our reception is open 24/7.`, mk: `Од €${r.price(room)} за ноќ. Нашата рецепција е отворена 24/7.`, sr: `Od €${r.price(room)} po noći. Naša recepcija radi 24/7.`, tr: `Fiyatlar gecelik €${r.price(room)} ile başlar. Resepsiyonumuz 7/24 açıktır.`, sq: `Nga €${r.price(room)} për natë. Recepsioni ynë është i hapur 24/7.` })"
        >
            <Button v-if="onlineBooking" :href="bookingHref" variant="gold" arrow>{{ copy.bookNow }}</Button>
            <Button v-else-if="site.contact?.phone" :href="site.contact.phone_href" variant="gold" icon="phone">{{ site.contact.phone }}</Button>
            <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
        </CtaBand>
    </Layout>
</template>
