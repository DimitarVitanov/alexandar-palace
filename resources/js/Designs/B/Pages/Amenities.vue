<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Layout from '../Layout.vue';
import { useB, asset, pad } from '../composables/useB';
import { vReveal } from '../directives';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import FitText from '../Components/FitText.vue';
import Frame from '../Components/Frame.vue';
import Timetable from '../Components/Timetable.vue';
import OpenNow from '../Components/OpenNow.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';

const props = defineProps({
    amenities: { type: Object, default: () => ({}) },
    contact: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { t, ml, site, page, L } = useB();

// Texts (classic Pages/Amenities.vue) + the few labels design B adds
const T = computed(() => ({
    amenities: ml({ en: 'Amenities', mk: 'Содржини', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Komoditetet' }),
    welcome: ml({ en: 'Welcome to Alexandar Palace', mk: 'Добредојдовте во Alexandar Palace', sr: 'Dobrodošli u Alexandar Palace', tr: 'Alexandar Palace\'e Hoş Geldiniz', sq: 'Mirë se vini në Alexandar Palace' }),
    tagline: ml({ en: 'Discover Our World-Class Amenities', mk: 'Откријте ги нашите врвни услови и содржини', sr: 'Otkrijte naše vrhunske sadržaje', tr: 'Dünya standartlarındaki olanaklarımızı keşfedin', sq: 'Zbuloni ambientet tona të klasit botëror' }),
    guide: ml({ en: 'Guest guide', mk: 'Водич за гости', sr: 'Vodič za goste', tr: 'Misafir rehberi', sq: 'Udhëzues për mysafirët' }),
    onThisPage: ml({ en: 'On this page', mk: 'На оваа страница', sr: 'Na ovoj stranici', tr: 'Bu sayfada', sq: 'Në këtë faqe' }),
    // quick services
    wifi: ml({ en: 'Free WiFi', mk: 'Бесплатен WiFi', sr: 'Besplatan WiFi', tr: 'Ücretsiz WiFi', sq: 'WiFi Falas' }),
    parking: ml({ en: 'Free Parking', mk: 'Бесплатен Паркинг', sr: 'Besplatan Parking', tr: 'Ücretsiz Otopark', sq: 'Parking Falas' }),
    service: ml({ en: '24/7 Service', mk: 'Услуга 24/7', sr: 'Usluga 24/7', tr: '7/24 Hizmet', sq: 'Shërbim 24/7' }),
    secure: ml({ en: 'Secure', mk: 'Безбедност', sr: 'Bezbednost', tr: 'Güvenlik', sq: 'Siguri' }),
    // spa
    spaLabel: ml({ en: 'Relax & Rejuvenate', mk: 'Релаксирајте и Подмладете се', sr: 'Opustite se i Podmladite', tr: 'Rahatlayın ve Kendinizi Yenileyin', sq: 'Relaksohuni dhe Rinovohuni' }),
    spaTitle: ml({ en: 'SPA & Wellness', mk: 'СПА и Велнес', sr: 'SPA i Wellness', tr: 'SPA ve Wellness', sq: 'SPA dhe Wellness' }),
    spaFeatures: [
        ml({ en: 'Indoor Pool', mk: 'Затворен Базен', sr: 'Zatvoreni Bazen', tr: 'Kapalı Havuz', sq: 'Pishinë e Mbyllur' }),
        ml({ en: 'Sauna & Hammam', mk: 'Сауна и Хамам', sr: 'Sauna i Hamam', tr: 'Sauna ve Hamam', sq: 'Sauna dhe Hamam' }),
        ml({ en: 'Massages', mk: 'Масажи', sr: 'Masaže', tr: 'Masajlar', sq: 'Masazhe' }),
        ml({ en: 'Treatments', mk: 'Третмани', sr: 'Tretmani', tr: 'Bakımlar', sq: 'Trajtime' }),
    ],
    // sport
    sportLabel: ml({ en: 'Stay Active', mk: 'Останете Активни', sr: 'Ostanite Aktivni', tr: 'Aktif Kalın', sq: 'Qëndroni Aktivë' }),
    sportTitle: ml({ en: 'Sport & Recreation', mk: 'Спорт и Рекреација', sr: 'Sport i Rekreacija', tr: 'Spor ve Rekreasyon', sq: 'Sport dhe Argëtim' }),
    tennis: ml({ en: 'Tennis Courts', mk: 'Тениски Терени', sr: 'Teniski Tereni', tr: 'Tenis Kortları', sq: 'Fusha Tenisi' }),
    basketball: ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }),
    fitness: ml({ en: 'Fitness Center', mk: 'Фитнес Центар', sr: 'Fitnes Centar', tr: 'Fitness Merkezi', sq: 'Qendër Fitnesi' }),
    sportFeatures: [
        ml({ en: '4 Professional Tennis Courts', mk: '4 Професионални Тениски Терени', sr: '4 Profesionalna Teniska Terena', tr: '4 Profesyonel Tenis Kortu', sq: '4 Fusha Profesionale Tenisi' }),
        ml({ en: '2 Basketball Courts', mk: '2 Кошаркарски Терени', sr: '2 Košarkaška Terena', tr: '2 Basketbol Sahası', sq: '2 Fusha Basketbolli' }),
        ml({ en: 'Football Pitch', mk: 'Фудбалско Игралиште', sr: 'Fudbalsko Igralište', tr: 'Futbol Sahası', sq: 'Fushë Futbolli' }),
        ml({ en: 'Modern Fitness Center', mk: 'Модерен Фитнес Центар', sr: 'Moderan Fitnes Centar', tr: 'Modern Fitness Merkezi', sq: 'Qendër Moderne Fitnesi' }),
        ml({ en: 'Personal Trainers Available', mk: 'Достапни Лични Тренери', sr: 'Dostupni Lični Treneri', tr: 'Kişisel Antrenörler Mevcuttur', sq: 'Trajnerë Personalë në Dispozicion' }),
    ],
    // dining
    diningLabel: ml({ en: 'Culinary Excellence', mk: 'Кулинарска Извонредност', sr: 'Kulinarska Izvrsnost', tr: 'Mutfak Mükemmelliği', sq: 'Përsosmëri Kulinare' }),
    diningTitle: ml({ en: 'Dining & Restaurants', mk: 'Ресторани и Храна', sr: 'Restorani i Hrana', tr: 'Yemek ve Restoranlar', sq: 'Restorante dhe Ushqim' }),
    mainRestaurant: ml({ en: 'Main Restaurant', mk: 'Главен Ресторан', sr: 'Glavni Restoran', tr: 'Ana Restoran', sq: 'Restoranti Kryesor' }),
    mainCuisine: ml({ en: 'International & Local Cuisine', mk: 'Интернационална и Локална Кујна', sr: 'Internacionalna i Lokalna Kuhinja', tr: 'Uluslararası ve Yerel Mutfak', sq: 'Kuzhinë Ndërkombëtare dhe Vendase' }),
    tennisRestaurant: ml({ en: 'Tennis Restaurant', mk: 'Тениски Ресторан', sr: 'Teniski Restoran', tr: 'Tenis Restoranı', sq: 'Restoranti i Tenisit' }),
    tennisCuisine: ml({ en: 'Casual Dining & Drinks', mk: 'Опуштена Кујна и Пијалаци', sr: 'Opušteno Fine Dining i Pića', tr: 'Rahat Yemek ve İçecekler', sq: 'Ushqim Casual dhe Pije' }),
    breakfast: ml({ en: 'Breakfast Buffet', mk: 'Шведска Маса за Појадок', sr: 'Švedski Sto za Doručak', tr: 'Açık Büfe Kahvaltı', sq: 'Bufe Mëngjesi' }),
    poolBar: ml({ en: 'Pool Bar', mk: 'Бар до Базен', sr: 'Bar kod Bazena', tr: 'Havuz Barı', sq: 'Bar pranë Pishinës' }),
    roomService: ml({ en: 'Room Service 24h', mk: 'Рум Сервис 24ч', sr: 'Rum Servis 24h', tr: '24 Saat Oda Servisi', sq: 'Shërbim në Dhomë 24 orë' }),
    lobby: ml({ en: 'Lobby Lounge', mk: 'Лоби Бар', sr: 'Lobi Bar', tr: 'Lobi Barı', sq: 'Sallon i Lobit' }),
    food: ml({ en: 'Food', mk: 'Храна', sr: 'Hrana', tr: 'Yemek', sq: 'Ushqim' }),
    // rooms
    roomsLabel: ml({ en: 'Luxurious Comfort', mk: 'Луксузна Удобност', sr: 'Luksuzna Udobnost', tr: 'Lüks Konfor', sq: 'Rehati Luksoze' }),
    roomsTitle: ml({ en: 'Rooms & Suites', mk: 'Соби и Апартмани', sr: 'Sobe i Apartmani', tr: 'Odalar ve Süitler', sq: 'Dhoma dhe Suita' }),
    roomAmenities: [
        ml({ en: 'Free WiFi', mk: 'Бесплатен WiFi', sr: 'Besplatan WiFi', tr: 'Ücretsiz WiFi', sq: 'WiFi Falas' }),
        ml({ en: 'Smart TV', mk: 'Паметен Телевизор', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV Smart' }),
        ml({ en: 'Air Conditioning', mk: 'Клима Уред', sr: 'Klima Uređaj', tr: 'Klima', sq: 'Kondicioner' }),
        ml({ en: 'Safe Box', mk: 'Сеф', sr: 'Sef', tr: 'Kasa', sq: 'Kasafortë' }),
        ml({ en: 'Mini Bar', mk: 'Мини Бар', sr: 'Mini Bar', tr: 'Mini Bar', sq: 'Mini Bar' }),
        ml({ en: 'Premium Bedding', mk: 'Премиум Постелнина', sr: 'Premium Posteljina', tr: 'Premium Yatak Takımı', sq: 'Çarçafë Premium' }),
    ],
    // events
    eventsLabel: ml({ en: 'Celebrate With Us', mk: 'Прославете со Нас', sr: 'Proslavite sa Nama', tr: 'Bizimle Kutlayın', sq: 'Festojani me Ne' }),
    eventsTitle: ml({ en: 'Events & Conferences', mk: 'Настани и Конференции', sr: 'Događaji i Konferencije', tr: 'Etkinlikler ve Konferanslar', sq: 'Evente dhe Konferenca' }),
    congress: ml({ en: 'Congress Center', mk: 'Конгресен Центар', sr: 'Kongresni Centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' }),
    congressText: ml({ en: 'State-of-the-art facilities for conferences, seminars, and business meetings', mk: 'Врвни капацитети за конференции, семинари и деловни состаноци', sr: 'Vrhunski kapaciteti za konferencije, seminare i poslovne sastanke', tr: 'Konferanslar, seminerler ve iş toplantıları için son teknoloji tesisler', sq: 'Ambiente moderne për konferenca, seminare dhe takime biznesi' }),
    celebrations: ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }),
    celebrationsText: ml({ en: 'Perfect venue for weddings, anniversaries, and special occasions', mk: 'Совршено место за свадби, годишнини и специјални прилики', sr: 'Savršeno mesto za venčanja, godišnjice i posebne prilike', tr: 'Düğünler, yıldönümleri ve özel günler için mükemmel mekan', sq: 'Vendi perfekt për dasma, përvjetorë dhe raste të veçanta' }),
    eventServices: [
        ml({ en: 'AV Equipment', mk: 'АВ Опрема', sr: 'AV Oprema', tr: 'Görsel-İşitsel Ekipman', sq: 'Pajisje AV' }),
        ml({ en: 'Catering', mk: 'Кетеринг', sr: 'Ketering', tr: 'Catering', sq: 'Katering' }),
        ml({ en: 'Event Planning', mk: 'Организација на Настани', sr: 'Organizacija Događaja', tr: 'Etkinlik Planlama', sq: 'Planifikim Eventesh' }),
        ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodim' }),
    ],
    // help + goodbye
    help: ml({ en: 'Need Assistance?', mk: 'Ви Треба Помош?', sr: 'Da li Vam je Potrebna Pomoć?', tr: 'Yardıma mı İhtiyacınız Var?', sq: 'Keni Nevojë për Ndihmë?' }),
    helpText: ml({ en: 'Our team is available 24/7 for your needs', mk: 'Нашиот тим е достапен 24/7 за вашите потреби', sr: 'Naš tim je dostupan 24/7 za vaše potrebe', tr: 'Ekibimiz ihtiyaçlarınız için 7/24 hizmetinizdedir', sq: 'Ekipa jonë është në dispozicion 24/7 për nevojat tuaja' }),
    callReception: ml({ en: 'Call Reception', mk: 'Јавете се на Рецепција', sr: 'Pozovite Recepciju', tr: 'Resepsiyonu Arayın', sq: 'Telefononi Recepsionin' }),
    sendEmail: ml({ en: 'Send Email', mk: 'Испратете Е-пошта', sr: 'Pošaljite Email', tr: 'E-posta Gönderin', sq: 'Dërgoni Email' }),
    website: ml({ en: 'Website', mk: 'Веб-страница', sr: 'Veb-sajt', tr: 'Web sitesi', sq: 'Faqja e internetit' }),
    thanks: ml({ en: 'Thank you for choosing', mk: 'Ви благодариме што го избравте', sr: 'Hvala vam što ste izabrali', tr: 'Seçtiğiniz için teşekkür ederiz', sq: 'Faleminderit që zgjodhët' }),
    pleasant: ml({ en: 'We wish you a pleasant stay', mk: 'Ви посакуваме пријатен престој', sr: 'Želimo vam prijatan boravak', tr: 'Keyifli bir konaklama dileriz', sq: 'Ju dëshirojmë një qëndrim të këndshëm' }),
    stars: ml({ en: 'stars', mk: 'ѕвезди', sr: 'zvezdica', tr: 'yıldız', sq: 'yje' }),
}));

// ---- Contact: Admin → Settings first (kept up to date), the controller's fixed details as fallback
const telHref = (phone) => `tel:${String(phone || '').replace(/[^\d+]/g, '')}`;
const phone = computed(() => site.value.contact?.phone || props.contact?.phone || '');
const phoneHref = computed(() => (site.value.contact?.phone ? site.value.contact.phone_href : phone.value ? telHref(phone.value) : ''));
const email = computed(() => site.value.contact?.email || props.contact?.email || '');
const address = computed(() => site.value.contact?.address || props.contact?.address || '');
const website = computed(() => {
    try {
        const url = page.props.ziggy?.url;
        if (url) return new URL(url).host.replace(/^www\./, 'www.');
    } catch { /* ignore */ }
    return props.contact?.website || '';
});
const siteName = computed(() => site.value.site_name || 'Alexandar Palace');
const stars = computed(() => Math.min(5, Math.max(0, Number(site.value.hotel?.star_rating) || 0)));

// ---- Hours (Admin → Settings, classic values as fallback)
const EVERY = [0, 1, 2, 3, 4, 5, 6];
const hours = computed(() => ({
    spaWeek: site.value.hours?.spa_weekdays || '06:00 – 22:00',
    spaWeekend: site.value.hours?.spa_weekends || '',
    sport: site.value.hours?.sport_courts || '08:00 – 22:00',
    restaurant: site.value.hours?.restaurant || '07:00 – 23:00',
    tennis: site.value.hours?.tennis_restaurant || '10:00 – 22:00',
    breakfast: site.value.hours?.breakfast || '',
}));
const spaHours = computed(() => [
    { label: t('activities.monday_friday'), value: hours.value.spaWeek, days: [1, 2, 3, 4, 5] },
    { label: t('activities.saturday_sunday'), value: hours.value.spaWeekend, days: [0, 6] },
]);
const sportHours = computed(() => [{ label: t('activities.everyday'), value: hours.value.sport, days: EVERY }]);

// ---- Directory (anchors on this page)
const directory = computed(() => [
    { id: 'spa', title: T.value.spaTitle, meta: hours.value.spaWeek },
    { id: 'sport', title: T.value.sportTitle, meta: hours.value.sport },
    { id: 'dining', title: T.value.diningTitle, meta: hours.value.restaurant },
    { id: 'rooms', title: T.value.roomsTitle, meta: site.value.hotel?.checkin_time ? `${L.value.checkIn} ${site.value.hotel.checkin_time}` : '' },
    { id: 'events', title: T.value.eventsTitle, meta: '' },
    { id: 'help', title: T.value.help, meta: '24/7' },
]);

// ---- Rooms: classic cards, linked to the room page when it exists
const roomsList = computed(() => (Array.isArray(page.props.rooms) ? page.props.rooms : []));
const roomLink = (slug) => (roomsList.value.some((r) => r.slug === slug) ? `/rooms/${slug}` : '/rooms');
const roomCards = computed(() => [
    { name: ml({ en: 'Single Room', mk: 'Еднокреветна Соба', sr: 'Jednokrevetna Soba', tr: 'Tek Kişilik Oda', sq: 'Dhomë Teke' }), image: 'img/rooms/single-room.webp', href: roomLink('single-room'), pos: '50% 50%' },
    { name: ml({ en: 'Executive Suite', mk: 'Извршен Апартман', sr: 'Izvršni Apartman', tr: 'Executive Süit', sq: 'Suitë Ekzekutive' }), image: 'img/rooms/executive.webp', href: roomLink('executive-suite'), pos: '50% 50%' },
    { name: ml({ en: 'Presidential Suite', mk: 'Претседателски Апартман', sr: 'Predsednički Apartman', tr: 'Prezidential Süit', sq: 'Suitë Presidenciale' }), image: 'img/rooms/presidental.webp', href: roomLink('presidential-suite'), pos: '50% 50%' },
]);
const foods = ['slatko-1-400x340.webp', 'slatko-2-400x340.webp', 'slatko-3-400x340.webp', 'slatko-4-400x340.webp'].map((f) => `img/tennis-restaurant/${f}`);
</script>

<template>
    <Layout
        :title="seo?.title"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternateUrls="seo?.alternateUrls"
        :noIndex="!!(seo?.noIndex || seo?.noindex)"
        :hideBookingSection="true"
    >
        <PageHero image="img/spa/DSC_4700-scaled.webp" :alt="T.spaTitle" :title="T.amenities" :eyebrow="T.welcome" :lead="T.tagline" pos="40% 55%" pos-mobile="30% 50%" max="14rem">
            <template #top><span v-if="stars" class="b-am-stars" :aria-label="`${stars} ${T.stars}`">{{ '★'.repeat(stars) }}</span></template>
            <template #meta>{{ L.city }}</template>
        </PageHero>

        <!-- ============ QUICK SERVICES + DIRECTORY ============ -->
        <section class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap">
                <ul class="b-am-quick">
                    <li v-reveal>
                        <Icon name="wifi" />
                        <span>{{ T.wifi }}</span>
                    </li>
                    <li v-reveal style="--d: 1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="3" /><path d="M9.5 17V7.5h3.2a2.9 2.9 0 0 1 0 5.8H9.5" /></svg>
                        <span>{{ T.parking }}</span>
                    </li>
                    <li v-reveal style="--d: 2">
                        <Icon name="clock" />
                        <span>{{ T.service }}</span>
                    </li>
                    <li v-reveal style="--d: 3">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.3-7.5 9.5-4.3-1.2-7.5-4.9-7.5-9.5V6z" /><path d="M8.8 12.2l2.2 2.2 4.3-4.4" /></svg>
                        <span>{{ T.secure }}</span>
                    </li>
                </ul>

                <nav class="b-am-dir" :aria-label="T.onThisPage">
                    <p class="b-head__top b-label"><span class="b-head__index">(✺)</span><span>{{ T.guide }}</span></p>
                    <ol>
                        <li v-for="(item, i) in directory" :key="item.id" v-reveal :style="{ '--d': i % 3 }">
                            <a :href="`#${item.id}`" class="b-am-dir__row">
                                <span class="b-index">{{ pad(i + 1) }}</span>
                                <span class="b-am-dir__title">{{ item.title }}</span>
                                <span v-if="item.meta" class="b-am-dir__meta b-label">{{ item.meta }}</span>
                                <Icon name="arrow-down" class="b-am-dir__go" />
                            </a>
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- ============ 01 SPA ============ -->
        <section id="spa" class="b-section b-tone-bone b-am-sec">
            <div class="b-wrap">
                <SectionHead index="01" :eyebrow="T.spaLabel" :title="T.spaTitle">
                    <template #aside><Btn href="/activities#spa" variant="ghost" :label="t('activities.spa_services_title')" icon="arrow-up-right" /></template>
                </SectionHead>
                <div class="b-am-spa">
                    <Frame class="b-am-spa__main" src="img/spa/9b59dce9-a19c-4190-a02d-cf60d3867e73-scaled.webp" :alt="T.spaTitle" ratio="16 / 10" sizes="(min-width: 1024px) 64vw, 100vw" reveal parallax round />
                    <Frame class="b-am-spa__side" src="img/spa/26991eb2-5b77-4586-8283-1e6d42e61df8-scaled.webp" :alt="T.spaFeatures[0]" ratio="4 / 3" sizes="(min-width: 1024px) 32vw, 50vw" reveal round :delay="1" />
                    <Frame class="b-am-spa__side" src="img/spa/4c57de08-be2f-4d4b-984f-3dda85a7b5ae-scaled.webp" :alt="T.spaFeatures[1]" ratio="4 / 3" sizes="(min-width: 1024px) 32vw, 50vw" reveal round :delay="2" />
                </div>
                <div class="b-am-split">
                    <ol class="b-am-cells">
                        <li v-for="(f, i) in T.spaFeatures" :key="f" v-reveal :style="{ '--d': i }"><span class="b-index">{{ pad(i + 1) }}</span><span>{{ f }}</span></li>
                    </ol>
                    <Timetable :rows="spaHours" size="lg" />
                </div>
            </div>
        </section>

        <!-- ============ 02 SPORT ============ -->
        <section id="sport" class="b-section b-tone-night b-am-sec">
            <div class="b-wrap">
                <SectionHead index="02" :eyebrow="T.sportLabel" :title="T.sportTitle">
                    <template #aside><Btn href="/activities" :label="t('activities.book_court')" /></template>
                </SectionHead>
                <div class="b-am-sport">
                    <figure v-reveal="'clip'" class="b-am-tile b-am-tile--lg">
                        <img v-defer loading="lazy" decoding="async" :src="asset('img/activities/teniski-teren-scaled.webp')" :alt="T.tennis" width="1067" height="1600" style="object-position: 50% 70%">
                        <figcaption><span class="b-index">01</span>{{ T.tennis }}</figcaption>
                    </figure>
                    <figure v-reveal="'clip'" class="b-am-tile" style="--d: 1">
                        <img v-defer loading="lazy" decoding="async" :src="asset('img/activities/kosarkarski-teren-scaled.webp')" :alt="T.basketball" width="1067" height="1600">
                        <figcaption><span class="b-index">02</span>{{ T.basketball }}</figcaption>
                    </figure>
                    <figure v-reveal="'clip'" class="b-am-tile" style="--d: 2">
                        <img v-defer loading="lazy" decoding="async" :src="asset('img/activities/Fitness3-440x550.webp')" :alt="T.fitness" width="440" height="550">
                        <figcaption><span class="b-index">03</span>{{ T.fitness }}</figcaption>
                    </figure>
                </div>
                <div class="b-am-split">
                    <ul class="b-am-checks">
                        <li v-for="(f, i) in T.sportFeatures" :key="f" v-reveal :style="{ '--d': i }"><Icon name="check" /><span>{{ f }}</span></li>
                    </ul>
                    <Timetable :rows="sportHours" size="lg" />
                </div>
            </div>
        </section>

        <!-- ============ 03 DINING ============ -->
        <section id="dining" class="b-section b-tone-bone b-am-sec">
            <div class="b-wrap">
                <SectionHead index="03" :eyebrow="T.diningLabel" :title="T.diningTitle" />
                <div class="b-am-dining">
                    <Link href="/restaurant" class="b-am-rest">
                        <span class="b-am-rest__media"><img v-defer loading="lazy" decoding="async"  v-bind="responsiveImage('img/restaurant/restaurant_hero.webp', '(min-width: 768px) 50vw, 100vw')" :alt="T.mainRestaurant" width="1600" height="1000"></span>
                        <span class="b-am-rest__body">
                            <OpenNow :hours="hours.restaurant" glass />
                            <h3 class="b-am-rest__title">{{ T.mainRestaurant }}</h3>
                            <span class="b-label b-am-rest__meta">{{ T.mainCuisine }}</span>
                        </span>
                        <span class="b-am-rest__go"><Icon name="arrow-up-right" /></span>
                    </Link>
                    <Link href="/tennis-restaurant" class="b-am-rest">
                        <span class="b-am-rest__media"><img v-defer loading="lazy" decoding="async" :src="asset('img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp')" :alt="T.tennisRestaurant" width="2048" height="2048"></span>
                        <span class="b-am-rest__body">
                            <OpenNow :hours="hours.tennis" glass />
                            <h3 class="b-am-rest__title">{{ T.tennisRestaurant }}</h3>
                            <span class="b-label b-am-rest__meta">{{ T.tennisCuisine }}</span>
                        </span>
                        <span class="b-am-rest__go"><Icon name="arrow-up-right" /></span>
                    </Link>
                </div>
                <ul class="b-am-food" :aria-label="T.food">
                    <li v-for="(src, i) in foods" :key="src" v-reveal="'clip'" :style="{ '--d': i }">
                        <img v-defer loading="lazy" decoding="async" :src="asset(src)" :alt="`${T.food} ${i + 1}`" width="400" height="340">
                    </li>
                </ul>
                <ol class="b-am-cells b-am-cells--4">
                    <li v-reveal><span class="b-index">01</span><span>{{ T.breakfast }}</span><span v-if="hours.breakfast" class="b-label b-muted b-num">{{ hours.breakfast }}</span></li>
                    <li v-reveal style="--d: 1"><span class="b-index">02</span><span>{{ T.poolBar }}</span></li>
                    <li v-reveal style="--d: 2"><span class="b-index">03</span><span>{{ T.roomService }}</span></li>
                    <li v-reveal style="--d: 3"><span class="b-index">04</span><span>{{ T.lobby }}</span></li>
                </ol>
            </div>
        </section>

        <!-- ============ 04 ROOMS ============ -->
        <section id="rooms" class="b-section b-tone-night b-am-sec">
            <div class="b-wrap">
                <SectionHead index="04" :eyebrow="T.roomsLabel" :title="T.roomsTitle">
                    <template #aside><Btn href="/rooms" variant="ghost" :label="t('home.view_all_rooms')" /></template>
                </SectionHead>
                <ul class="b-am-rooms">
                    <li v-for="(room, i) in roomCards" :key="room.image">
                        <Link :href="room.href" class="b-am-room">
                            <span class="b-am-room__media"><img v-defer loading="lazy" decoding="async" :src="asset(room.image)" :alt="room.name" width="750" height="1000" :style="{ objectPosition: room.pos }"></span>
                            <span class="b-chip b-chip--glass">{{ pad(i + 1) }}</span>
                            <h3 class="b-am-room__name">{{ room.name }}</h3>
                            <span class="b-am-room__go"><Icon name="arrow-right" /></span>
                        </Link>
                    </li>
                </ul>
                <div class="b-am-split">
                    <ul class="b-chips b-am-roomchips">
                        <li v-for="a in T.roomAmenities" :key="a" class="b-chip b-chip--lg">{{ a }}</li>
                    </ul>
                    <dl class="b-specs b-specs--3 b-am-times">
                        <div v-if="site.hotel?.checkin_time"><dt class="b-label">{{ L.checkIn }}</dt><dd class="b-num">{{ site.hotel.checkin_time }}</dd></div>
                        <div v-if="site.hotel?.checkout_time"><dt class="b-label">{{ L.checkOut }}</dt><dd class="b-num">{{ site.hotel.checkout_time }}</dd></div>
                        <div><dt class="b-label">{{ L.reception }}</dt><dd>24/7</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- ============ 05 EVENTS ============ -->
        <section id="events" class="b-section b-tone-bone b-am-sec">
            <div class="b-wrap">
                <SectionHead index="05" :eyebrow="T.eventsLabel" :title="T.eventsTitle" />
                <div class="b-am-events">
                    <Link href="/congress-center" class="b-am-event">
                        <Frame src="img/congress/kongres-sala-banner.webp" :alt="T.congress" ratio="16 / 10" sizes="(min-width: 1024px) 46vw, 100vw" reveal round />
                        <span class="b-am-event__body">
                            <span class="b-index">01</span>
                            <h3 class="b-am-event__title">{{ T.congress }}</h3>
                            <span class="b-soft">{{ T.congressText }}</span>
                            <span class="b-more">{{ L.details }} <Icon name="arrow-right" class="b-more__icon" /></span>
                        </span>
                    </Link>
                    <Link href="/celebrations" class="b-am-event">
                        <Frame src="img/celebrations/celebrations-banner.webp" :alt="T.celebrations" ratio="16 / 10" sizes="(min-width: 1024px) 46vw, 100vw" reveal round :delay="1" />
                        <span class="b-am-event__body">
                            <span class="b-index">02</span>
                            <h3 class="b-am-event__title">{{ T.celebrations }}</h3>
                            <span class="b-soft">{{ T.celebrationsText }}</span>
                            <span class="b-more">{{ L.details }} <Icon name="arrow-right" class="b-more__icon" /></span>
                        </span>
                    </Link>
                </div>
                <ul class="b-am-checks b-am-checks--row">
                    <li v-for="(s, i) in T.eventServices" :key="s" v-reveal :style="{ '--d': i }"><Icon name="check" /><span>{{ s }}</span></li>
                </ul>
            </div>
        </section>

        <!-- ============ 06 HELP + THANK YOU ============ -->
        <section id="help" class="b-section b-tone-sun b-am-help" aria-labelledby="b-am-help">
            <SunMark class="b-cta__sun" />
            <div class="b-wrap">
                <p class="b-head__top b-label" style="margin-bottom: clamp(28px, 4vw, 56px)"><span class="b-head__index">(06)</span><span>{{ L.reception }} · 24/7</span></p>
                <div class="b-cta__grid">
                    <div class="b-cq">
                        <FitText id="b-am-help" tag="h2" :text="T.help" cq :anim="false" max="8rem" :min-chars="8" :min-chars-wide="10" />
                    </div>
                    <div>
                        <p class="b-lead" style="color: var(--b-fg-soft)">{{ T.helpText }}</p>
                        <div class="b-cta__actions">
                            <Btn v-if="phone" :href="phoneHref" size="lg" icon="phone" :label="T.callReception" :aria-label="`${T.callReception}: ${phone}`" />
                            <Btn v-if="email" :href="`mailto:${email}`" variant="ghost" size="lg" icon="mail" :label="T.sendEmail" />
                        </div>
                        <dl class="b-specs b-am-help__specs" style="margin-top: 36px; --cols: 2">
                            <div v-if="phone"><dt class="b-label">{{ t('contact.phone') }}</dt><dd class="b-num"><a :href="phoneHref">{{ phone }}</a></dd></div>
                            <div v-if="email"><dt class="b-label">{{ t('contact.email_label') }}</dt><dd><a :href="`mailto:${email}`">{{ email }}</a></dd></div>
                            <div v-if="address"><dt class="b-label">{{ t('contact.address') }}</dt><dd>{{ address }}</dd></div>
                            <div v-if="website"><dt class="b-label">{{ T.website }}</dt><dd>{{ website }}</dd></div>
                        </dl>
                    </div>
                </div>
                <div class="b-am-bye">
                    <p class="b-label">{{ T.thanks }}</p>
                    <p class="b-am-bye__name">{{ siteName }}</p>
                    <p class="b-label">{{ T.pleasant }}</p>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-am-stars { color: var(--b-sun); letter-spacing: 0.25em; font-size: 1rem; }

/* Quick services */
.b-am-quick { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
@media (min-width: 1024px) { .b-am-quick { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-am-quick li {
    display: grid;
    gap: 18px;
    align-content: space-between;
    min-height: clamp(130px, 12vw, 180px);
    padding: 20px 16px 22px 0;
    border-bottom: 1px solid var(--b-line);
    font-family: var(--b-font-display);
    font-size: clamp(1.05rem, 1.7vw, 1.6rem);
    font-weight: 500;
    letter-spacing: -0.025em;
    line-height: 1.1;
}
.b-am-quick li + li { padding-left: clamp(12px, 1.6vw, 24px); border-left: 1px solid var(--b-line); }
@media (max-width: 1023px) { .b-am-quick li:nth-child(odd) { padding-left: 0; border-left: 0; } }
.b-am-quick svg { width: clamp(28px, 2.6vw, 38px); height: clamp(28px, 2.6vw, 38px); color: var(--b-sun); }

/* Directory */
.b-am-dir { margin-top: clamp(64px, 9vw, 140px); }
.b-am-dir .b-head__top { margin-bottom: clamp(18px, 2.4vw, 32px); }
.b-am-dir ol { border-top: 1px solid var(--b-line); }
.b-am-dir li { border-bottom: 1px solid var(--b-line); }
.b-am-dir__row {
    display: grid;
    grid-template-columns: 2.6rem minmax(0, 1fr) auto;
    grid-template-areas: 'num title go' '. meta meta';
    align-items: center;
    gap: 6px 12px;
    padding: clamp(16px, 2vw, 26px) 0;
}
@media (min-width: 768px) {
    .b-am-dir__row { grid-template-columns: 4.5rem minmax(0, 1fr) auto 48px; grid-template-areas: 'num title meta go'; column-gap: 24px; }
}
.b-am-dir__row .b-index { grid-area: num; }
.b-am-dir__title {
    grid-area: title;
    font-family: var(--b-font-display);
    font-size: clamp(1.3rem, 3.4vw, 3.4rem);
    font-weight: 500;
    line-height: 1.02;
    letter-spacing: -0.04em;
    transition: transform var(--b-dur) var(--b-ease), color var(--b-dur-fast) var(--b-ease);
}
.b-am-dir__meta { grid-area: meta; color: var(--b-fg-muted); white-space: nowrap; }
.b-am-dir__go { grid-area: go; justify-self: end; width: 22px; height: 22px; color: var(--b-fg-muted); transition: transform var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease); }
@media (hover: hover) {
    .b-am-dir__row:hover .b-am-dir__title { transform: translateX(0.3em); color: var(--b-sun); }
    .b-am-dir__row:hover .b-am-dir__go { color: var(--b-sun); transform: translateY(4px); }
}
.b-am-sec { scroll-margin-top: 0; }

/* Shared bits */
.b-am-split { display: grid; gap: clamp(28px, 4vw, 56px); margin-top: clamp(40px, 5vw, 72px); align-items: start; }
@media (min-width: 1024px) { .b-am-split { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); column-gap: clamp(40px, 5vw, 96px); } }
.b-am-cells { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--b-line); }
.b-am-cells--4 { margin-top: clamp(40px, 5vw, 72px); }
@media (min-width: 1024px) { .b-am-cells--4 { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-am-cells li {
    display: grid;
    gap: 10px;
    align-content: start;
    min-height: clamp(104px, 9vw, 140px);
    padding: 18px 16px 20px 0;
    border-bottom: 1px solid var(--b-line);
    font-family: var(--b-font-display);
    font-size: clamp(1rem, 1.5vw, 1.4rem);
    font-weight: 500;
    letter-spacing: -0.02em;
    line-height: 1.15;
}
.b-am-cells li > .b-index { margin-bottom: auto; padding-bottom: 14px; }
.b-am-checks { display: grid; border-top: 1px solid var(--b-line); }
.b-am-checks li {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid var(--b-line);
    font-family: var(--b-font-display);
    font-size: clamp(1rem, 1.5vw, 1.35rem);
    font-weight: 500;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.b-am-checks svg { flex: none; width: 26px; height: 26px; padding: 5px; border-radius: 50%; background: var(--b-accent); color: var(--b-on-accent); }
.b-am-checks--row { margin-top: clamp(40px, 5vw, 64px); }
@media (min-width: 768px) { .b-am-checks--row { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: var(--b-gap); } }
@media (min-width: 1024px) { .b-am-checks--row { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

/* Spa */
.b-am-spa { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); }
.b-am-spa .b-am-spa__main { grid-column: 1 / -1; }
@media (min-width: 1024px) {
    .b-am-spa { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); grid-template-rows: 1fr 1fr; }
    .b-am-spa .b-am-spa__main { grid-column: 1; grid-row: 1 / span 2; }
    .b-am-spa .b-am-spa__side { aspect-ratio: auto; height: 100%; }
}

/* Sport */
.b-am-sport { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); }
.b-am-tile { position: relative; overflow: hidden; margin: 0; border-radius: var(--b-r); background: var(--b-concrete); aspect-ratio: 4 / 5; }
.b-am-tile--lg { grid-column: 1 / -1; aspect-ratio: 4 / 3; }
@media (min-width: 1024px) {
    .b-am-sport { grid-template-columns: minmax(0, 6fr) minmax(0, 3fr) minmax(0, 3fr); }
    .b-am-tile--lg { grid-column: auto; aspect-ratio: auto; }
    .b-am-sport .b-am-tile:not(.b-am-tile--lg) { aspect-ratio: 3 / 4.6; }
}
.b-am-tile img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-am-tile::after { content: ''; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(15, 15, 14, 0.75), rgba(15, 15, 14, 0) 45%); }
.b-am-tile figcaption {
    position: absolute;
    z-index: 1;
    left: clamp(14px, 1.6vw, 22px);
    right: clamp(14px, 1.6vw, 22px);
    bottom: clamp(14px, 1.6vw, 22px);
    display: grid;
    gap: 6px;
    font-family: var(--b-font-display);
    font-size: clamp(1.05rem, 2vw, 1.9rem);
    font-weight: 600;
    line-height: 1;
    letter-spacing: -0.035em;
    text-transform: uppercase;
    color: var(--b-bone);
}
@media (hover: hover) { .b-am-tile:hover img { transform: scale(1.05); } }

/* Dining */
.b-am-dining { display: grid; gap: var(--b-gap); }
@media (min-width: 768px) { .b-am-dining { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.b-am-rest {
    position: relative;
    isolation: isolate;
    display: grid;
    align-content: end;
    min-height: clamp(340px, 38vw, 560px);
    overflow: hidden;
    padding: clamp(18px, 2.4vw, 32px);
    border-radius: var(--b-r-lg);
    background: var(--b-night);
    color: var(--b-bone);
}
.b-am-rest__media { position: absolute; inset: 0; z-index: -1; }
.b-am-rest__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-am-rest__media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(15, 15, 14, 0.88), rgba(15, 15, 14, 0.1) 62%); }
.b-am-rest__body { display: grid; gap: 12px; justify-items: start; }
.b-am-rest__title { font-size: clamp(1.7rem, 3.4vw, 3.4rem); font-weight: 600; line-height: 0.95; letter-spacing: -0.045em; text-transform: uppercase; }
.b-am-rest__meta { color: rgba(238, 233, 223, 0.8); }
.b-am-rest__go { position: absolute; top: clamp(18px, 2.4vw, 32px); right: clamp(18px, 2.4vw, 32px); display: grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: var(--b-bone); color: var(--b-night); transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease); }
.b-am-rest__go svg { width: 20px; height: 20px; }
@media (hover: hover) {
    .b-am-rest:hover .b-am-rest__media img { transform: scale(1.05); }
    .b-am-rest:hover .b-am-rest__go { background: var(--b-sun); transform: rotate(45deg); }
}
.b-am-food { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--b-gap); margin-top: var(--b-gap); }
@media (min-width: 1024px) { .b-am-food { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
.b-am-food li { overflow: hidden; border-radius: var(--b-r); aspect-ratio: 400 / 340; background: var(--b-surface); }
.b-am-food img { width: 100%; height: 100%; object-fit: cover; }

/* Rooms */
.b-am-rooms { display: grid; grid-auto-flow: column; grid-auto-columns: min(78%, 340px); gap: var(--b-gap); overflow-x: auto; scroll-snap-type: x mandatory; margin-inline: calc(var(--b-gutter) * -1); padding-inline: var(--b-gutter); scrollbar-width: none; }
.b-am-rooms::-webkit-scrollbar { display: none; }
.b-am-rooms > li { scroll-snap-align: start; }
@media (min-width: 768px) {
    .b-am-rooms { grid-auto-flow: row; grid-template-columns: repeat(3, minmax(0, 1fr)); overflow: visible; margin-inline: 0; padding-inline: 0; }
}
.b-am-room { position: relative; isolation: isolate; display: grid; align-content: end; aspect-ratio: 3 / 4; overflow: hidden; padding: 18px; border-radius: var(--b-r); background: var(--b-concrete); color: var(--b-bone); }
.b-am-room__media { position: absolute; inset: 0; z-index: -1; }
.b-am-room__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--b-ease-out); }
.b-am-room__media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(15, 15, 14, 0.82), rgba(15, 15, 14, 0) 50%); }
.b-am-room .b-chip { position: absolute; left: 14px; top: 14px; }
.b-am-room__name { max-width: 12ch; font-size: clamp(1.25rem, 2vw, 1.9rem); font-weight: 600; line-height: 1; letter-spacing: -0.035em; text-transform: uppercase; }
.b-am-room__go { position: absolute; right: 14px; top: 14px; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--b-bone); color: var(--b-night); transition: transform var(--b-dur) var(--b-ease), background-color var(--b-dur) var(--b-ease); }
.b-am-room__go svg { width: 18px; height: 18px; }
@media (hover: hover) {
    .b-am-room:hover .b-am-room__media img { transform: scale(1.05); }
    .b-am-room:hover .b-am-room__go { background: var(--b-sun); transform: rotate(-45deg); }
}
.b-am-roomchips { align-content: start; }
.b-am-times { border-top-color: var(--b-line); }

/* Events */
.b-am-events { display: grid; gap: clamp(48px, 6vw, 72px) var(--b-gap); }
@media (min-width: 1024px) { .b-am-events { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: clamp(24px, 3vw, 48px); } .b-am-events > :nth-child(2) { margin-top: clamp(48px, 7vw, 120px); } }
.b-am-event { display: grid; gap: clamp(18px, 2vw, 26px); align-content: start; }
.b-am-event__body { display: grid; gap: 12px; justify-items: start; }
.b-am-event__title { font-size: var(--b-fs-h2); font-weight: 500; line-height: 1; letter-spacing: -0.04em; }
.b-am-event .b-soft { max-width: 44ch; }
.b-am-event .b-frame img { transition: transform 1.1s var(--b-ease-out); }
@media (hover: hover) {
    .b-am-event:hover .b-frame img { transform: scale(1.04); }
    .b-am-event:hover .b-more__icon { background: var(--b-night); color: var(--b-bone); border-color: var(--b-night); transform: rotate(-45deg); }
}

/* Help + goodbye */
.b-am-help { overflow: hidden; }
.b-am-help__specs dd { font-family: var(--b-font-body); font-size: clamp(1rem, 1.25vw, 1.2rem); font-weight: 500; letter-spacing: -0.01em; line-height: 1.35; overflow-wrap: anywhere; }
@media (max-width: 767px) { .b-am-help__specs { grid-template-columns: minmax(0, 1fr); } }
.b-am-help__specs a { text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.18em; }
.b-am-bye { display: grid; justify-items: center; gap: 12px; margin-top: clamp(72px, 10vw, 150px); padding-top: clamp(32px, 4vw, 56px); border-top: 1px solid var(--b-line-strong); text-align: center; }
.b-am-bye__name { font-family: var(--b-font-display); font-size: clamp(2rem, 7vw, 6.5rem); font-weight: 800; line-height: 0.95; letter-spacing: -0.05em; text-transform: uppercase; }
</style>
