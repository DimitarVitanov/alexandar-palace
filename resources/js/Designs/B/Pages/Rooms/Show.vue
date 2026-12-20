<script setup>
// Room page · full-screen hero (the room's own photo, preloaded), overview with the room's facts,
// a full-height photo rail with lightbox, amenities, a booking call and the other rooms.
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import PageHero from '../../Components/PageHero.vue';
import SectionTitle from '../../Components/SectionTitle.vue';
import Rail from '../../Components/Rail.vue';
import Lightbox from '../../Components/Lightbox.vue';
import RoomCard from '../../Components/RoomCard.vue';
import ClosingCall from '../../Components/ClosingCall.vue';
import Button from '../../Components/Button.vue';
import RoomMeta from '../../Components/RoomMeta.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../../reveal';
import { useB, asset } from '../../lib';

const props = defineProps({
    room: { type: Object, required: true },
    relatedRooms: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
});

const page = usePage();
const heroImg = useHero();
const { t, ml, s, onlineBooking, price, roomShort } = useB();

// Keep a search (?check_in=…) on the booking link, like classic
const bookingHref = computed(() => {
    const query = new URLSearchParams(page.url.split('?')[1] || '');
    query.set('room', props.room.slug);
    return `/booking?${query.toString()}`;
});

const amenityLabels = {
    wifi: { en: 'Wi-Fi internet', mk: 'Wi-Fi интернет', sr: 'Wi-Fi internet', tr: 'Wi-Fi internet', sq: 'Internet Wi-Fi' },
    lan: { en: 'LAN connection', mk: 'LAN конекција', sr: 'LAN konekcija', tr: 'LAN bağlantısı', sq: 'Lidhje LAN' },
    parking: { en: 'Free parking', mk: 'Бесплатен паркинг', sr: 'Besplatan parking', tr: 'Ücretsiz otopark', sq: 'Parking falas' },
    'smart-tv': { en: 'Smart TV', mk: 'Smart TV', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV smart' },
    'mini-bar': { en: 'Mini bar', mk: 'Мини бар', sr: 'Mini bar', tr: 'Mini bar', sq: 'Minibar' },
    telephone: { en: 'Telephone', mk: 'Телефон', sr: 'Telefon', tr: 'Telefon', sq: 'Telefon' },
    spa: { en: 'Spa access', mk: 'Пристап до спа', sr: 'Pristup spa centru', tr: 'Spa erişimi', sq: 'Qasje në spa' },
    pool: { en: 'Swimming pool', mk: 'Базен', sr: 'Bazen', tr: 'Yüzme havuzu', sq: 'Pishinë' },
    laundry: { en: 'Laundry service', mk: 'Перење алишта', sr: 'Pranje veša', tr: 'Çamaşır hizmeti', sq: 'Shërbim lavanderie' },
    fitness: { en: 'Fitness centre', mk: 'Фитнес центар', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Qendër fitnesi' },
    'turkish-bath': { en: 'Turkish bath', mk: 'Турска бања', sr: 'Tursko kupatilo', tr: 'Türk hamamı', sq: 'Banjë turke' },
    'swedish-sauna': { en: 'Swedish sauna', mk: 'Шведска сауна', sr: 'Švedska sauna', tr: 'İsveç saunası', sq: 'Saunë suedeze' },
    'infrared-sauna': { en: 'Infrared sauna', mk: 'Инфрацрвена сауна', sr: 'Infracrvena sauna', tr: 'Kızılötesi sauna', sq: 'Saunë infra të kuqe' },
    'steam-room': { en: 'Steam room', mk: 'Парна соба', sr: 'Parno kupatilo', tr: 'Buhar odası', sq: 'Dhomë avulli' },
    massage: { en: 'Massage', mk: 'Масажа', sr: 'Masaža', tr: 'Masaj', sq: 'Masazh' },
    'dry-cleaning': { en: 'Dry cleaning', mk: 'Хемиско чистење', sr: 'Hemijsko čišćenje', tr: 'Kuru temizleme', sq: 'Pastrim kimik' },
    jacuzzi: { en: 'Jacuzzi', mk: 'Џакузи', sr: 'Džakuzi', tr: 'Jakuzi', sq: 'Xhakuzi' },
    'vip-service': { en: 'VIP service', mk: 'ВИП услуга', sr: 'VIP usluga', tr: 'VIP hizmet', sq: 'Shërbim VIP' },
    'airport-transfer': { en: 'Airport transfer', mk: 'Аеродромски трансфер', sr: 'Transfer sa aerodroma', tr: 'Havalimanı transferi', sq: 'Transfer nga aeroporti' },
    'private-dining': { en: 'Private dining', mk: 'Приватна трпезарија', sr: 'Privatna trpezarija', tr: 'Özel yemek', sq: 'Darkë private' },
};
const amenities = computed(() => (props.room.amenities || []).map((key) => (amenityLabels[key] ? ml(amenityLabels[key]) : key)));

const gallery = computed(() => (props.room.gallery_images || []).filter(Boolean));
const lightbox = ref(null);
const lightboxImages = computed(() => gallery.value.map((src, i) => ({ src, alt: `${props.room.name} · ${s.value.photo} ${i + 1}` })));

const copy = computed(() => ({
    overview: ml({ en: 'The room', mk: 'Собата', sr: 'Soba', tr: 'Oda', sq: 'Dhoma' }),
    size: ml({ en: 'Size', mk: 'Површина', sr: 'Površina', tr: 'Büyüklük', sq: 'Sipërfaqja' }),
    guests: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafir', sq: 'Mysafirë' }),
    bedrooms: ml({ en: 'Bedrooms', mk: 'Спални', sr: 'Spavaće sobe', tr: 'Yatak odası', sq: 'Dhoma gjumi' }),
    bathrooms: ml({ en: 'Bathrooms', mk: 'Бањи', sr: 'Kupatila', tr: 'Banyo', sq: 'Banjo' }),
    bed: ml({ en: 'Bed', mk: 'Кревет', sr: 'Krevet', tr: 'Yatak', sq: 'Shtrati' }),
    view: ml({ en: 'View', mk: 'Поглед', sr: 'Pogled', tr: 'Manzara', sq: 'Pamja' }),
    upTo: (n) => ml({ en: `Up to ${n}`, mk: `До ${n}`, sr: `Do ${n}`, tr: `${n} kişiye kadar`, sq: `Deri në ${n}` }),
    galleryTitle: ml({ en: 'A closer look', mk: 'Одблиску', sr: 'Izbliza', tr: 'Yakından', sq: 'Nga afër' }),
    amenitiesLabel: ml({ en: 'Amenities', mk: 'Опрема', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Pajisjet' }),
    amenitiesTitle: ml({ en: 'In the room and around it', mk: 'Во собата и околу неа', sr: 'U sobi i oko nje', tr: 'Odada ve çevresinde', sq: 'Në dhomë dhe përreth saj' }),
    reserve: ml({ en: 'Reserve', mk: 'Резервирајте', sr: 'Rezervišite', tr: 'Rezervasyon', sq: 'Rezervoni' }),
    bookText: ml({ en: 'Send us your dates and our reservations team will confirm your stay.', mk: 'Испратете ни ги датумите и нашиот тим за резервации ќе го потврди вашиот престој.', sr: 'Pošaljite nam datume i naš tim za rezervacije će potvrditi vaš boravak.', tr: 'Tarihlerinizi gönderin, rezervasyon ekibimiz konaklamanızı onaylasın.', sq: 'Na dërgoni datat dhe ekipi ynë i rezervimeve do ta konfirmojë qëndrimin tuaj.' }),
    otherLabel: ml({ en: 'More options', mk: 'Повеќе опции', sr: 'Više opcija', tr: 'Diğer seçenekler', sq: 'Më shumë mundësi' }),
    otherTitle: ml({ en: 'Other rooms & suites', mk: 'Други соби и апартмани', sr: 'Druge sobe i apartmani', tr: 'Diğer oda ve süitler', sq: 'Dhoma dhe suita të tjera' }),
}));

const facts = computed(() => [
    props.room.square_meters ? { label: copy.value.size, value: `${props.room.square_meters} m²` } : null,
    props.room.max_guests ? { label: copy.value.guests, value: copy.value.upTo(props.room.max_guests) } : null,
    props.room.bedrooms ? { label: copy.value.bedrooms, value: props.room.bedrooms } : null,
    props.room.bathrooms ? { label: copy.value.bathrooms, value: props.room.bathrooms } : null,
    props.room.bed_type ? { label: copy.value.bed, value: props.room.bed_type } : null,
    props.room.view_type ? { label: copy.value.view, value: props.room.view_type } : null,
].filter(Boolean));

const closingImage = computed(() => gallery.value.find((g) => g !== props.room.featured_image) || props.room.featured_image);
const related = computed(() => props.relatedRooms.slice(0, 3));
</script>

<template>
    <Layout
        :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
        :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls"
        hide-booking-section
    >
        <PageHero :image="heroImg(asset(room.featured_image))" :alt="room.name" :title="room.name"
                  :text="`${s.from} €${price(room)} / ${s.night}`">
            <template #label><RoomMeta :room="room" /></template>
            <Button :href="onlineBooking ? bookingHref : '/contacts'" :native="onlineBooking" variant="sand">{{ onlineBooking ? s.bookRoom : s.sendEnquiry }}</Button>
        </PageHero>

        <!-- Overview -->
        <section class="b-section" aria-labelledby="b-room-overview">
            <div class="b-container b-roomintro">
                <div v-reveal class="b-roomintro__main b-stagger">
                    <h2 id="b-room-overview" class="b-label">{{ copy.overview }}</h2>
                    <p v-if="roomShort(room)" class="b-roomintro__lead">{{ roomShort(room) }}</p>
                    <span class="b-rule" aria-hidden="true"></span>
                    <div class="b-prose" v-html="room.description"></div>
                </div>
                <aside v-reveal="{ delay: 150 }" class="b-roomintro__aside b-reveal">
                    <dl class="b-specs">
                        <div v-for="fact in facts" :key="fact.label">
                            <dt>{{ fact.label }}</dt>
                            <dd>{{ fact.value }}</dd>
                        </div>
                    </dl>
                    <p class="b-roomintro__price">{{ s.from }} <strong>€{{ price(room) }}</strong> / {{ s.night }}</p>
                    <Button v-if="onlineBooking" :href="bookingHref" native variant="sand" block>{{ s.bookRoom }}</Button>
                    <Button v-else href="/contacts" variant="sand" block>{{ s.sendEnquiry }}</Button>
                </aside>
            </div>
        </section>

        <!-- Photos -->
        <section v-if="gallery.length" class="b-section b-section--top-0" aria-labelledby="b-room-gallery">
            <div class="b-container" style="margin-bottom: clamp(32px, 4vw, 56px)">
                <SectionTitle id="b-room-gallery" :label="s.gallery" :title="copy.galleryTitle" :rule="false" />
            </div>
            <Rail :label="`${room.name} · ${s.gallery}`">
                <li v-for="(image, i) in gallery" :key="image" class="b-photo">
                    <button type="button" class="b-photo__btn" :aria-label="`${s.openPhoto} ${i + 1}`" @click="lightbox = i">
                        <img v-defer :src="asset(image)" :alt="`${room.name} · ${s.photo} ${i + 1}`" width="1500" height="1000" loading="lazy" decoding="async">
                    </button>
                </li>
            </Rail>
            <Lightbox v-model:index="lightbox" :images="lightboxImages" />
        </section>

        <!-- Amenities -->
        <section v-if="amenities.length" class="b-section b-section--coal" aria-labelledby="b-room-amenities">
            <div class="b-container">
                <SectionTitle id="b-room-amenities" :label="copy.amenitiesLabel" :title="copy.amenitiesTitle" />
                <ul v-reveal class="b-amenities b-stagger">
                    <li v-for="item in amenities" :key="item">{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- Book -->
        <ClosingCall :image="closingImage" :alt="room.name" :label="copy.reserve" :title="room.name" :text="copy.bookText" :contacts="!onlineBooking">
            <div class="b-actions b-actions--center">
                <Button v-if="onlineBooking" :href="bookingHref" native variant="sand">{{ s.bookRoom }}</Button>
                <Button v-else href="/contacts" variant="sand">{{ s.sendEnquiry }}</Button>
                <Button href="/rooms" variant="link">{{ t('home.view_all_rooms') }}</Button>
            </div>
        </ClosingCall>

        <!-- Other rooms -->
        <section v-if="related.length" class="b-section" aria-labelledby="b-room-other">
            <div class="b-container">
                <div class="b-actions" style="justify-content: space-between; align-items: flex-end; margin-bottom: clamp(40px, 5vw, 72px)">
                    <SectionTitle id="b-room-other" :label="copy.otherLabel" :title="copy.otherTitle" :rule="false" />
                    <Button href="/rooms" variant="link">{{ s.viewAll }}</Button>
                </div>
                <div class="b-cards">
                    <div v-for="(r, i) in related" :key="r.id" v-reveal="{ delay: i * 120 }" class="b-reveal">
                        <RoomCard :room="r" />
                    </div>
                </div>
            </div>
        </section>
    </Layout>
</template>
