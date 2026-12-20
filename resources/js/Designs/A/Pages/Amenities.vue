<script setup>
// Amenities: the guest directory (the page behind the in-room QR code) with the classic page's
// chapters — spa & wellness, sport, dining, rooms, events — and "Need assistance?" contacts.
// Texts are the classic page's; opening hours come from Admin → Settings (site.hours) with the
// classic values as fallbacks. Spa appointments go through the contact page / phone / spa e-mail,
// and courts are booked on the Activities page (there is no separate spa booking route).
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import ALink from '../Components/ALink.vue';
import Heading from '../Components/Heading.vue';
import Hours from '../Components/Hours.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import TextLink from '../Components/TextLink.vue';
import { indexLabel } from '../lib/format';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    amenities: { type: Object, default: () => ({}) },
    contact: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();

const hours = computed(() => site.value.hours || {});

// Contact details: Admin → Settings first (the same values as the header, footer and contact
// page), then the page's `contact` prop and the classic fallbacks
const phone = computed(() => site.value.contact?.phone || props.contact?.phone || '+389 2 3092 392');
const phoneHref = computed(() => site.value.contact?.phone_href || `tel:${phone.value.replace(/[^\d+]/g, '')}`);
const email = computed(() => site.value.contact?.email || props.contact?.email || 'info@aleksandarpalace.com.mk');
const address = computed(() => site.value.contact?.address_lines?.join(', ') || site.value.contact?.address || props.contact?.address || 'Bul. Ilinden 101, 1000 Skopje');
const website = computed(() => props.contact?.website || 'www.alexandarpalace.com.mk');
const websiteHref = computed(() => (/^https?:\/\//.test(website.value) ? website.value : `https://${website.value}`));

const stars = computed(() => '★'.repeat(Math.min(5, Math.max(0, Number(site.value.hotel?.star_rating || 5)))));

const T = computed(() => ({
    amenities: ml({ en: 'Amenities', mk: 'Удобности', sr: 'Sadržaji', tr: 'Olanaklar', sq: 'Pajisje' }),
    welcome: ml({ en: 'Welcome to Alexandar Palace', mk: 'Добредојдовте во Alexandar Palace', sr: 'Dobrodošli u Alexandar Palace', tr: 'Alexandar Palace\'e Hoş Geldiniz', sq: 'Mirë se vini në Alexandar Palace' }),
    tagline: ml({ en: 'Discover Our World-Class Amenities', mk: 'Откријте ги нашите врвни услови и содржини', sr: 'Otkrijte naše vrhunske sadržaje', tr: 'Dünya standartlarındaki olanaklarımızı keşfedin', sq: 'Zbuloni ambientet tona të klasit botëror' }),
    daily: ml({ en: 'Daily', mk: 'Секој ден', sr: 'Svakog dana', tr: 'Her gün', sq: 'Çdo ditë' }),
    contents: ml({ en: 'On this page', mk: 'На оваа страница', sr: 'Na ovoj stranici', tr: 'Bu sayfada', sq: 'Në këtë faqe' }),
}));

// Quick services bar
const quick = computed(() => [
    { icon: 'wifi', label: ml({ en: 'Free WiFi', mk: 'Бесплатен WiFi', sr: 'Besplatan WiFi', tr: 'Ücretsiz WiFi', sq: 'WiFi Falas' }) },
    { icon: 'parking', label: ml({ en: 'Free Parking', mk: 'Бесплатен Паркинг', sr: 'Besplatan Parking', tr: 'Ücretsiz Otopark', sq: 'Parking Falas' }) },
    { icon: 'clock', label: ml({ en: '24/7 Service', mk: 'Услуга 24/7', sr: 'Usluga 24/7', tr: '7/24 Hizmet', sq: 'Shërbim 24/7' }) },
    { icon: 'shield', label: ml({ en: 'Secure', mk: 'Безбедност', sr: 'Bezbednost', tr: 'Güvenlik', sq: 'Siguri' }) },
]);

const chapters = computed(() => [
    { id: 'spa', label: ml({ en: 'Relax & Rejuvenate', mk: 'Релаксирајте и Подмладете се', sr: 'Opustite se i Podmladite', tr: 'Rahatlayın ve Kendinizi Yenileyin', sq: 'Relaksohuni dhe Rinovohuni' }), title: ml({ en: 'SPA & Wellness', mk: 'СПА и Велнес', sr: 'SPA i Wellness', tr: 'SPA ve Wellness', sq: 'SPA dhe Wellness' }) },
    { id: 'sport', label: ml({ en: 'Stay Active', mk: 'Останете Активни', sr: 'Ostanite Aktivni', tr: 'Aktif Kalın', sq: 'Qëndroni Aktivë' }), title: ml({ en: 'Sport & Recreation', mk: 'Спорт и Рекреација', sr: 'Sport i Rekreacija', tr: 'Spor ve Rekreasyon', sq: 'Sport dhe Argëtim' }) },
    { id: 'dining', label: ml({ en: 'Culinary Excellence', mk: 'Кулинарска Извонредност', sr: 'Kulinarska Izvrsnost', tr: 'Mutfak Mükemmelliği', sq: 'Përsosmëri Kulinare' }), title: ml({ en: 'Dining & Restaurants', mk: 'Ресторани и Храна', sr: 'Restorani i Hrana', tr: 'Yemek ve Restoranlar', sq: 'Restorante dhe Ushqim' }) },
    { id: 'rooms', label: ml({ en: 'Luxurious Comfort', mk: 'Луксузна Удобност', sr: 'Luksuzna Udobnost', tr: 'Lüks Konfor', sq: 'Rehati Luksoze' }), title: ml({ en: 'Rooms & Suites', mk: 'Соби и Апартмани', sr: 'Sobe i Apartmani', tr: 'Odalar ve Süitler', sq: 'Dhoma dhe Suita' }) },
    { id: 'events', label: ml({ en: 'Celebrate With Us', mk: 'Прославете со Нас', sr: 'Proslavite sa Nama', tr: 'Bizimle Kutlayın', sq: 'Festojani me Ne' }), title: ml({ en: 'Events & Conferences', mk: 'Настани и Конференции', sr: 'Događaji i Konferencije', tr: 'Etkinlikler ve Konferanslar', sq: 'Evente dhe Konferenca' }) },
    { id: 'assistance', label: ml({ en: '24/7 Service', mk: 'Услуга 24/7', sr: 'Usluga 24/7', tr: '7/24 Hizmet', sq: 'Shërbim 24/7' }), title: ml({ en: 'Need Assistance?', mk: 'Ви Треба Помош?', sr: 'Da li Vam je Potrebna Pomoć?', tr: 'Yardıma mı İhtiyacınız Var?', sq: 'Keni Nevojë për Ndihmë?' }) },
]);
const ch = computed(() => Object.fromEntries(chapters.value.map((c, i) => [c.id, { ...c, n: indexLabel(i + 1) }])));

// 01 Spa
const spaFeatures = computed(() => [
    ml({ en: 'Indoor Pool', mk: 'Затворен Базен', sr: 'Zatvoreni Bazen', tr: 'Kapalı Havuz', sq: 'Pishinë e Mbyllur' }),
    ml({ en: 'Sauna & Hammam', mk: 'Сауна и Хамам', sr: 'Sauna i Hamam', tr: 'Sauna ve Hamam', sq: 'Sauna dhe Hamam' }),
    ml({ en: 'Massages', mk: 'Масажи', sr: 'Masaže', tr: 'Masajlar', sq: 'Masazhe' }),
    ml({ en: 'Treatments', mk: 'Третмани', sr: 'Tretmani', tr: 'Bakımlar', sq: 'Trajtime' }),
]);
const spaHours = computed(() => (hours.value.spa_weekdays || hours.value.spa_weekends
    ? [
        { days: t('activities.monday_friday'), time: hours.value.spa_weekdays },
        { days: t('activities.saturday_sunday'), time: hours.value.spa_weekends },
    ]
    : [{ days: T.value.daily, time: '06:00 – 22:00' }]));

// 02 Sport
const sportImages = computed(() => [
    { src: 'img/activities/teniski-teren-scaled.webp', label: ml({ en: 'Tennis Courts', mk: 'Тениски Терени', sr: 'Teniski Tereni', tr: 'Tenis Kortları', sq: 'Fusha Tenisi' }) },
    { src: 'img/activities/kosarkarski-teren-scaled.webp', label: ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }) },
    { src: 'img/activities/Fitness3-440x550.webp', label: ml({ en: 'Fitness Center', mk: 'Фитнес Центар', sr: 'Fitnes Centar', tr: 'Fitness Merkezi', sq: 'Qendër Fitnesi' }) },
]);
const sportFeatures = computed(() => [
    ml({ en: '4 Professional Tennis Courts', mk: '4 Професионални Тениски Терени', sr: '4 Profesionalna Teniska Terena', tr: '4 Profesyonel Tenis Kortu', sq: '4 Fusha Profesionale Tenisi' }),
    ml({ en: '2 Basketball Courts', mk: '2 Кошаркарски Терени', sr: '2 Košarkaška Terena', tr: '2 Basketbol Sahası', sq: '2 Fusha Basketbolli' }),
    ml({ en: 'Football Pitch', mk: 'Фудбалско Игралиште', sr: 'Fudbalsko Igralište', tr: 'Futbol Sahası', sq: 'Fushë Futbolli' }),
    ml({ en: 'Modern Fitness Center', mk: 'Модерен Фитнес Центар', sr: 'Moderan Fitnes Centar', tr: 'Modern Fitness Merkezi', sq: 'Qendër Moderne Fitnesi' }),
    ml({ en: 'Personal Trainers Available', mk: 'Достапни Лични Тренери', sr: 'Dostupni Lični Treneri', tr: 'Kişisel Antrenörler Mevcuttur', sq: 'Trajnerë Personalë në Dispozicion' }),
]);
const sportHours = computed(() => [{ days: T.value.daily, time: hours.value.sport_courts || '08:00 – 22:00' }]);

// 03 Dining
const restaurants = computed(() => [
    {
        name: ml({ en: 'Main Restaurant', mk: 'Главен Ресторан', sr: 'Glavni Restoran', tr: 'Ana Restoran', sq: 'Restoranti Kryesor' }),
        text: ml({ en: 'International & Local Cuisine', mk: 'Интернационална и Локална Кујна', sr: 'Internacionalna i Lokalna Kuhinja', tr: 'Uluslararası ve Yerel Mutfak', sq: 'Kuzhinë Ndërkombëtare dhe Vendase' }),
        time: hours.value.restaurant || '07:00 – 23:00',
        image: 'img/restaurant/restaurant_hero.webp',
        href: '/restaurant',
        ratio: '4/5',
    },
    {
        name: ml({ en: 'Tennis Restaurant', mk: 'Тениски Ресторан', sr: 'Teniski Restoran', tr: 'Tenis Restoranı', sq: 'Restoranti i Tenisit' }),
        text: ml({ en: 'Casual Dining & Drinks', mk: 'Опуштена Кујна и Пијалаци', sr: 'Opušteno Fine Dining i Pića', tr: 'Rahat Yemek ve İçecekler', sq: 'Ushqim Casual dhe Pije' }),
        time: hours.value.tennis_restaurant || '10:00 – 22:00',
        image: 'img/tennis-restaurant/5C8B3760-FC2B-4EAD-B731-9663CD55A9D9-2048x2048.webp',
        href: '/tennis-restaurant',
        ratio: '4/5',
    },
]);
const food = ['img/tennis-restaurant/slatko-1-400x340.webp', 'img/tennis-restaurant/slatko-2-400x340.webp', 'img/tennis-restaurant/slatko-3-400x340.webp', 'img/tennis-restaurant/slatko-4-400x340.webp'];
const diningFeatures = computed(() => [
    ml({ en: 'Breakfast Buffet', mk: 'Шведска Маса за Појадок', sr: 'Švedski Sto za Doručak', tr: 'Açık Büfe Kahvaltı', sq: 'Bufe Mëngjesi' }),
    ml({ en: 'Pool Bar', mk: 'Бар до Базен', sr: 'Bar kod Bazena', tr: 'Havuz Barı', sq: 'Bar pranë Pishinës' }),
    ml({ en: 'Room Service 24h', mk: 'Рум Сервис 24ч', sr: 'Rum Servis 24h', tr: '24 Saat Oda Servisi', sq: 'Shërbim në Dhomë 24 orë' }),
    ml({ en: 'Lobby Lounge', mk: 'Лоби Бар', sr: 'Lobi Bar', tr: 'Lobi Barı', sq: 'Sallon i Lobit' }),
]);

// 04 Rooms
const roomCards = computed(() => [
    { name: ml({ en: 'Single Room', mk: 'Еднокреветна Соба', sr: 'Jednokrevetna Soba', tr: 'Tek Kişilik Oda', sq: 'Dhomë Teke' }), image: 'img/rooms/single-room.webp' },
    { name: ml({ en: 'Executive Suite', mk: 'Извршен Апартман', sr: 'Izvršni Apartman', tr: 'Executive Süit', sq: 'Suitë Ekzekutive' }), image: 'img/rooms/executive.webp' },
    { name: ml({ en: 'Presidential Suite', mk: 'Претседателски Апартман', sr: 'Predsednički Apartman', tr: 'Prezidential Süit', sq: 'Suitë Presidenciale' }), image: 'img/rooms/presidental.webp' },
]);
const roomAmenities = computed(() => [
    ml({ en: 'Free WiFi', mk: 'Бесплатен WiFi', sr: 'Besplatan WiFi', tr: 'Ücretsiz WiFi', sq: 'WiFi Falas' }),
    ml({ en: 'Smart TV', mk: 'Паметен Телевизор', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV Smart' }),
    ml({ en: 'Air Conditioning', mk: 'Клима Уред', sr: 'Klima Uređaj', tr: 'Klima', sq: 'Kondicioner' }),
    ml({ en: 'Safe Box', mk: 'Сеф', sr: 'Sef', tr: 'Kasa', sq: 'Kasafortë' }),
    ml({ en: 'Mini Bar', mk: 'Мини Бар', sr: 'Mini Bar', tr: 'Mini Bar', sq: 'Mini Bar' }),
    ml({ en: 'Premium Bedding', mk: 'Премиум Постелнина', sr: 'Premium Posteljina', tr: 'Premium Yatak Takımı', sq: 'Çarçafë Premium' }),
]);

// 05 Events
const venues = computed(() => [
    {
        name: ml({ en: 'Congress Center', mk: 'Конгресен Центар', sr: 'Kongresni Centar', tr: 'Kongre Merkezi', sq: 'Qendra e Kongreseve' }),
        text: ml({ en: 'State-of-the-art facilities for conferences, seminars, and business meetings', mk: 'Врвни капацитети за конференции, семинари и деловни состаноци', sr: 'Vrhunski kapaciteti za konferencije, seminare i poslovne sastanke', tr: 'Konferanslar, seminerler ve iş toplantıları için son teknoloji tesisler', sq: 'Ambiente moderne për konferenca, seminare dhe takime biznesi' }),
        image: 'img/congress/kongres-sala-banner.webp',
        href: '/congress-center',
    },
    {
        name: ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }),
        text: ml({ en: 'Perfect venue for weddings, anniversaries, and special occasions', mk: 'Совршено место за свадби, годишнини и специјални прилики', sr: 'Savršeno mesto za venčanja, godišnjice i posebne prilike', tr: 'Düğünler, yıldönümleri ve özel günler için mükemmel mekan', sq: 'Vendi perfekt për dasma, përvjetorë dhe raste të veçanta' }),
        image: 'img/celebrations/celebrations-banner.webp',
        href: '/celebrations',
    },
]);
const eventServices = computed(() => [
    ml({ en: 'AV Equipment', mk: 'АВ Опрема', sr: 'AV Oprema', tr: 'Görsel-İşitsel Ekipman', sq: 'Pajisje AV' }),
    ml({ en: 'Catering', mk: 'Кетеринг', sr: 'Ketering', tr: 'Catering', sq: 'Katering' }),
    ml({ en: 'Event Planning', mk: 'Организација на Настани', sr: 'Organizacija Događaja', tr: 'Etkinlik Planlama', sq: 'Planifikim Eventesh' }),
    ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodim' }),
]);

const A = computed(() => ({
    text: ml({ en: 'Our team is available 24/7 for your needs', mk: 'Нашиот тим е достапен 24/7 за вашите потреби', sr: 'Naš tim je dostupan 24/7 za vaše potrebe', tr: 'Ekibimiz ihtiyaçlarınız için 7/24 hizmetinizdedir', sq: 'Ekipa jonë është në dispozicion 24/7 për nevojat tuaja' }),
    call: ml({ en: 'Call Reception', mk: 'Јавете се на Рецепција', sr: 'Pozovite Recepciju', tr: 'Resepsiyonu Arayın', sq: 'Telefononi Recepsionin' }),
    mail: ml({ en: 'Send Email', mk: 'Испратете Е-пошта', sr: 'Pošaljite Email', tr: 'E-posta Gönderin', sq: 'Dërgoni Email' }),
    thanks: ml({ en: 'Thank you for choosing', mk: 'Ви благодариме што го избравте', sr: 'Hvala vam što ste izabrali', tr: 'Seçtiğiniz için teşekkür ederiz', sq: 'Faleminderit që zgjodhët' }),
    wish: ml({ en: 'We wish you a pleasant stay', mk: 'Ви посакуваме пријатен престој', sr: 'Želimo vam prijatan boravak', tr: 'Keyifli bir konaklama dileriz', sq: 'Ju dëshirojmë një qëndrim të këndshëm' }),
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
        :hide-booking-section="true"
    >
        <PageHero
            src="img/spa/DSC_4700-scaled.webp"
            :alt="ch.spa.title"
            :label="T.amenities"
            :title="T.welcome"
            :lead="T.tagline"
            size="tall"
            position="50% 62%"
        >
            <template #aside>
                <p class="am-stars" :aria-label="`${stars.length} ★`">{{ stars }}</p>
                <a href="#am-index" class="a-scroll-cue a-label">
                    <span class="a-scroll-cue__line" aria-hidden="true"></span>
                    {{ ml(S.discover) }}
                </a>
            </template>
        </PageHero>

        <!-- Quick services + contents -->
        <section id="am-index" class="a-section a-section--tight a-tone-paper am-top" :aria-label="T.amenities">
            <div class="a-wrap">
                <ul v-reveal:stagger class="am-quick">
                    <li v-for="item in quick" :key="item.icon" class="am-quick__item">
                        <svg class="am-quick__icon" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
                            <template v-if="item.icon === 'wifi'"><path d="M4 12.5a17 17 0 0 1 24 0M8.2 16.8a11 11 0 0 1 15.6 0M12.4 21a5 5 0 0 1 7.2 0" /><circle cx="16" cy="25" r="1.2" fill="currentColor" /></template>
                            <template v-else-if="item.icon === 'parking'"><rect x="5.5" y="5.5" width="21" height="21" rx="2" /><path d="M12.5 23V9.5h4.6a3.8 3.8 0 0 1 0 7.6h-4.6" /></template>
                            <template v-else-if="item.icon === 'clock'"><circle cx="16" cy="16" r="11" /><path d="M16 9.5V16l4.5 3" /></template>
                            <template v-else><path d="M16 4.5 26 8v7.5c0 6.2-4.3 10.6-10 12-5.7-1.4-10-5.8-10-12V8l10-3.5Z" /><path d="m11.5 16 3.2 3.2 6-6.4" /></template>
                        </svg>
                        <span class="am-quick__label">{{ item.label }}</span>
                    </li>
                </ul>

                <nav class="am-index" :aria-label="T.contents">
                    <p class="a-label">{{ T.contents }}</p>
                    <ol>
                        <li v-for="(chapter, i) in chapters" :key="chapter.id">
                            <a :href="`#am-${chapter.id}`"><span class="a-index">{{ indexLabel(i + 1) }}</span> {{ chapter.title }}</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- 01 Spa & Wellness -->
        <section id="am-spa" class="a-section a-tone-paper am-ch am-spa" aria-labelledby="am-spa-title">
            <div class="a-wrap a-grid am-spa__grid">
                <div class="a-col am-spa__text">
                    <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.spa.n }}</span> <span class="a-label">{{ ch.spa.label }}</span></p>
                    <Heading id="am-spa-title" :text="ch.spa.title" class="am-ch__title" />
                    <ul v-reveal:stagger class="am-list">
                        <li v-for="item in spaFeatures" :key="item">{{ item }}</li>
                    </ul>
                    <div v-reveal="120"><Hours :items="spaHours" /></div>
                    <div v-reveal="180" class="am-actions">
                        <ALink href="/contacts" class="a-btn a-btn--solid">{{ t('activities.book_appointment') }} <Icon name="arrow" /></ALink>
                        <TextLink href="/activities#spa">{{ ml(S.discover) }}<span class="a-sr"> — {{ ch.spa.title }}</span></TextLink>
                    </div>
                </div>
                <div class="a-col am-spa__media">
                    <ImageFrame src="img/spa/26991eb2-5b77-4586-8283-1e6d42e61df8-scaled.webp" :alt="ml({ en: 'Indoor Pool', mk: 'Затворен Базен', sr: 'Zatvoreni Bazen', tr: 'Kapalı Havuz', sq: 'Pishinë e Mbyllur' })" ratio="5/4" sizes="(min-width: 900px) 52vw, 100vw" parallax />
                    <div class="am-spa__pair">
                        <ImageFrame src="img/spa/4c57de08-be2f-4d4b-984f-3dda85a7b5ae-scaled.webp" :alt="ml({ en: 'Sauna & Hammam', mk: 'Сауна и Хамам', sr: 'Sauna i Hamam', tr: 'Sauna ve Hamam', sq: 'Sauna dhe Hamam' })" ratio="4/5" position="40% 50%" sizes="(min-width: 900px) 24vw, 50vw" />
                        <ImageFrame src="img/spa/spa_3.webp" :alt="ml({ en: 'Massages', mk: 'Масажи', sr: 'Masaže', tr: 'Masajlar', sq: 'Masazhe' })" ratio="4/5" sizes="(min-width: 900px) 24vw, 50vw" />
                    </div>
                </div>
            </div>
        </section>

        <!-- 02 Sport & Recreation -->
        <section id="am-sport" class="a-section a-tone-stone am-ch am-sport" aria-labelledby="am-sport-title">
            <div class="a-wrap">
                <div class="a-grid am-head">
                    <div class="a-col am-head__main">
                        <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.sport.n }}</span> <span class="a-label">{{ ch.sport.label }}</span></p>
                        <Heading id="am-sport-title" :text="ch.sport.title" class="am-ch__title" />
                    </div>
                    <div v-reveal="120" class="a-col am-head__aside">
                        <Hours :items="sportHours" />
                        <TextLink href="/activities#book-court">{{ t('activities.book_court') }}</TextLink>
                    </div>
                </div>
                <ul class="am-sport__images">
                    <li v-for="(image, i) in sportImages" :key="image.src">
                        <ImageFrame :src="image.src" :alt="image.label" ratio="4/5" sizes="(min-width: 900px) 30vw, 100vw">
                            <template #caption><span class="a-index">{{ indexLabel(i + 1) }}</span> <span class="am-cap">{{ image.label }}</span></template>
                        </ImageFrame>
                    </li>
                </ul>
                <ul v-reveal:stagger class="am-list am-list--cols am-sport__list">
                    <li v-for="item in sportFeatures" :key="item">{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- 03 Dining -->
        <section id="am-dining" class="a-section a-tone-paper am-ch am-dining" aria-labelledby="am-dining-title">
            <div class="a-wrap">
                <div class="a-grid am-head">
                    <div class="a-col am-head__main">
                        <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.dining.n }}</span> <span class="a-label">{{ ch.dining.label }}</span></p>
                        <Heading id="am-dining-title" :text="ch.dining.title" class="am-ch__title" />
                    </div>
                </div>
                <div class="am-dining__cards">
                    <article v-for="(place, i) in restaurants" :key="place.href" class="am-place" :aria-labelledby="`am-place-${i}`">
                        <ALink :href="place.href" class="am-place__media" tabindex="-1" aria-hidden="true">
                            <ImageFrame :src="place.image" :alt="place.name" :ratio="place.ratio" sizes="(min-width: 900px) 40vw, 100vw" />
                        </ALink>
                        <div class="am-place__body">
                            <h3 :id="`am-place-${i}`" class="a-h3">{{ place.name }}</h3>
                            <p class="a-muted">{{ place.text }}</p>
                            <p class="am-place__time"><span class="a-label">{{ T.daily }}</span> <span class="a-num">{{ place.time }}</span></p>
                            <TextLink :href="place.href">{{ ml(S.discover) }}<span class="a-sr"> — {{ place.name }}</span></TextLink>
                        </div>
                    </article>
                </div>
                <ul v-reveal:stagger class="am-list am-list--cols am-list--4 am-dining__list">
                    <li v-for="item in diningFeatures" :key="item">{{ item }}</li>
                </ul>
                <ul class="am-food" :aria-label="ch.dining.title">
                    <li v-for="(src, i) in food" :key="src">
                        <ImageFrame :src="src" :alt="`${ch.dining.title} — ${ml(S.photo)} ${i + 1}`" ratio="1/1" sizes="(min-width: 900px) 20vw, 45vw" :reveal="i % 2 ? 'fade' : 'clip'" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- 04 Rooms & Suites -->
        <section id="am-rooms" class="a-section a-tone-cypress am-ch am-rooms" aria-labelledby="am-rooms-title">
            <div class="a-wrap">
                <div class="a-grid am-head">
                    <div class="a-col am-head__main">
                        <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.rooms.n }}</span> <span class="a-label">{{ ch.rooms.label }}</span></p>
                        <Heading id="am-rooms-title" :text="ch.rooms.title" class="am-ch__title" />
                    </div>
                    <div v-reveal="120" class="a-col am-head__aside">
                        <TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink>
                    </div>
                </div>
                <ul class="am-rooms__cards">
                    <li v-for="(room, i) in roomCards" :key="room.image" class="am-room">
                        <ImageFrame :src="room.image" :alt="room.name" ratio="3/4" sizes="(min-width: 900px) 30vw, 80vw" />
                        <p class="am-room__name"><span class="a-index">{{ indexLabel(i + 1) }}</span> <span class="a-h4">{{ room.name }}</span></p>
                    </li>
                </ul>
                <ul v-reveal:stagger class="am-tags" :aria-label="ch.rooms.title">
                    <li v-for="item in roomAmenities" :key="item">{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- 05 Events & Conferences -->
        <section id="am-events" class="a-section a-tone-stone am-ch am-events" aria-labelledby="am-events-title">
            <div class="a-wrap">
                <div class="a-grid am-head">
                    <div class="a-col am-head__main">
                        <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.events.n }}</span> <span class="a-label">{{ ch.events.label }}</span></p>
                        <Heading id="am-events-title" :text="ch.events.title" class="am-ch__title" />
                    </div>
                </div>
                <div class="am-venues">
                    <article v-for="(venue, i) in venues" :key="venue.href" class="a-grid am-venue" :class="{ 'is-flipped': i % 2 === 1 }" :aria-labelledby="`am-venue-${i}`">
                        <div class="a-col am-venue__media">
                            <ImageFrame :src="venue.image" :alt="venue.name" ratio="3/2" sizes="(min-width: 900px) 56vw, 100vw" />
                        </div>
                        <div class="a-col am-venue__text">
                            <h3 :id="`am-venue-${i}`" class="a-h2">{{ venue.name }}</h3>
                            <p class="a-muted">{{ venue.text }}</p>
                            <TextLink :href="venue.href">{{ ml(S.discover) }}<span class="a-sr"> — {{ venue.name }}</span></TextLink>
                        </div>
                    </article>
                </div>
                <ul v-reveal:stagger class="am-list am-list--cols am-list--4 am-events__list">
                    <li v-for="item in eventServices" :key="item">{{ item }}</li>
                </ul>
            </div>
        </section>

        <!-- Need assistance? -->
        <section id="am-assistance" class="a-section a-tone-paper am-help" aria-labelledby="am-help-title">
            <div class="a-wrap a-grid am-help__grid">
                <div class="a-col am-help__head">
                    <p v-reveal class="am-ch__kicker"><span class="a-index">{{ ch.assistance.n }}</span> <span class="a-label">{{ ch.assistance.label }}</span></p>
                    <Heading id="am-help-title" :text="ch.assistance.title" size="h1" class="am-ch__title" />
                    <p v-reveal="120" class="a-lead a-muted">{{ A.text }}</p>
                </div>
                <div class="a-col am-help__lines">
                    <a v-reveal :href="phoneHref" class="am-line am-line--big">
                        <span class="a-label">{{ A.call }}</span>
                        <span class="am-line__value">{{ phone }}</span>
                        <Icon name="arrow" />
                    </a>
                    <a v-reveal="80" :href="`mailto:${email}`" class="am-line">
                        <span class="a-label">{{ A.mail }}</span>
                        <span class="am-line__value am-line__value--sm">{{ email }}</span>
                        <Icon name="arrow" />
                    </a>
                    <div v-reveal="140" class="am-line am-line--static">
                        <span class="a-label">{{ t('contact.address') }}</span>
                        <span class="am-line__value am-line__value--sm">{{ address }}</span>
                    </div>
                    <a v-reveal="200" :href="websiteHref" class="am-line" rel="noopener">
                        <span class="a-label">{{ ml({ en: 'Website', mk: 'Веб-страница', sr: 'Veb-sajt', tr: 'Web sitesi', sq: 'Faqja e internetit' }) }}</span>
                        <span class="am-line__value am-line__value--sm">{{ website }}</span>
                        <Icon name="arrow" />
                    </a>
                </div>
            </div>

            <div v-reveal class="a-wrap am-sign">
                <span class="am-sign__rule" aria-hidden="true"></span>
                <p class="a-label">{{ A.thanks }}</p>
                <p class="am-sign__name">{{ site.site_name || 'Alexandar Palace' }}</p>
                <p class="a-muted">{{ A.wish }}</p>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.am-stars { letter-spacing: .3em; font-size: .875rem; color: var(--a-bronze-light); }
@media (max-width: 899px) { .am-stars, .a-scroll-cue { display: none; } }

/* Quick services + index */
.am-top { padding-bottom: 0; }
.am-quick { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--a-rule-strong); }
.am-quick__item { display: flex; align-items: center; gap: 16px; padding: 22px 0; border-bottom: 1px solid var(--a-rule); }
.am-quick__item:nth-child(odd) { padding-right: 16px; }
.am-quick__item:nth-child(even) { padding-left: 16px; border-left: 1px solid var(--a-rule); }
.am-quick__icon { width: 30px; height: 30px; flex: none; color: var(--a-accent); }
.am-quick__label { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: clamp(1.0625rem, 1rem + .5vw, 1.5rem); line-height: 1.15; }
@media (min-width: 900px) {
    .am-quick { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .am-quick__item { padding: 30px 24px; border-bottom: 0; }
    .am-quick__item:nth-child(odd), .am-quick__item:nth-child(even) { padding-left: 24px; padding-right: 24px; }
    .am-quick__item:first-child { padding-left: 0; }
    .am-quick__item + .am-quick__item { border-left: 1px solid var(--a-rule); }
}

.am-index { display: grid; gap: 14px; margin-top: clamp(48px, 5vw, 80px); }
.am-index ol { display: flex; flex-wrap: wrap; gap: 4px 0; }
.am-index li { flex: none; }
.am-index a { display: inline-flex; align-items: baseline; gap: 8px; padding: 6px 22px 6px 0; margin-right: 22px; color: var(--a-fg); font-size: var(--a-fs-small); border-right: 1px solid var(--a-rule); transition: color .3s; }
.am-index li:last-child a { border-right: 0; }
.am-index a:hover { color: var(--a-accent); }
@media (max-width: 899px) {
    .am-index ol { flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; margin-inline: calc(-1 * var(--a-gutter)); padding-inline: var(--a-gutter); }
    .am-index ol::-webkit-scrollbar { display: none; }
    .am-index a { white-space: nowrap; }
}

/* Chapters */
.am-ch__kicker { display: flex; align-items: baseline; gap: 14px; }
.am-ch__title { margin-top: 18px; }
.am-head { row-gap: 32px; align-items: end; }
.am-head__aside { display: grid; gap: 20px; justify-items: start; }
@media (min-width: 900px) {
    .am-head__main { grid-column: 1 / span 6; }
    .am-head__aside { grid-column: 8 / span 5; }
}

.am-list { display: grid; border-top: 1px solid var(--a-rule-strong); width: 100%; }
.am-list li { display: flex; align-items: baseline; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--a-rule); font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: 1.1875rem; line-height: 1.25; }
.am-list li::before { content: ''; flex: none; width: 14px; height: 1px; background: var(--a-accent); transform: translateY(-.3em); }
@media (min-width: 640px) {
    .am-list--cols { grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: var(--a-gap); }
}
@media (min-width: 1100px) {
    .am-list--cols { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .am-list--4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
.am-dining__list, .am-events__list { margin-top: clamp(56px, 6vw, 104px); }

.am-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 28px; margin-top: 4px; }
.am-cap { font-size: var(--a-fs-small); }

/* 01 Spa */
.am-spa { padding-top: clamp(72px, 7vw, 128px); }
.am-spa__grid { row-gap: 56px; }
.am-spa__text { display: grid; gap: 26px; align-content: start; }
.am-spa__text .am-ch__title { margin-top: -8px; }
.am-spa__pair { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); margin-top: var(--a-gap); }
.am-spa__pair > :last-child { margin-top: clamp(32px, 5vw, 80px); }
@media (min-width: 900px) {
    .am-spa__text { grid-column: 1 / span 4; position: sticky; top: calc(var(--a-header-h) + 32px); align-self: start; }
    .am-spa__media { grid-column: 6 / span 7; }
    .am-spa__pair { width: 78%; margin-left: auto; }
}

/* 02 Sport */
.am-sport__images { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 32px var(--a-gap); margin-top: clamp(48px, 5vw, 88px); }
.am-sport__images li:nth-child(1) { grid-column: 1 / -1; }
.am-sport__images li:nth-child(2) { grid-column: 1 / span 3; }
.am-sport__images li:nth-child(3) { grid-column: 4 / span 3; margin-top: 48px; }
.am-sport__images :deep(.a-frame__caption) { display: flex; gap: 10px; align-items: baseline; }
@media (max-width: 899px) { .am-sport__images li:nth-child(1) :deep(.a-frame__box) { aspect-ratio: 4 / 3; } }
@media (min-width: 900px) {
    .am-sport__images { grid-template-columns: repeat(12, minmax(0, 1fr)); align-items: start; }
    .am-sport__images li:nth-child(1) { grid-column: 1 / span 5; }
    .am-sport__images li:nth-child(2) { grid-column: 6 / span 3; margin-top: clamp(80px, 9vw, 160px); }
    .am-sport__images li:nth-child(3) { grid-column: 10 / span 3; margin-top: clamp(24px, 3vw, 48px); }
}
.am-sport__list { margin-top: clamp(48px, 5vw, 88px); }

/* 03 Dining */
.am-dining__cards { display: grid; gap: 64px var(--a-gap); margin-top: clamp(48px, 5vw, 88px); }
.am-place { display: grid; gap: 22px; align-content: start; }
.am-place__media { display: block; }
.am-place__media :deep(.a-frame__layer) { transition: transform 1.4s var(--a-ease); }
.am-place__media:hover :deep(.a-frame__layer) { transform: scale(1.03); }
.am-place__body { display: grid; gap: 12px; justify-items: start; }
.am-place__time { display: flex; align-items: baseline; gap: 12px; }
.am-place__time .a-num { font-size: 1.375rem; }
@media (min-width: 900px) {
    .am-dining__cards { grid-template-columns: repeat(12, minmax(0, 1fr)); }
    .am-place:nth-child(1) { grid-column: 1 / span 6; }
    .am-place:nth-child(2) { grid-column: 8 / span 5; margin-top: clamp(96px, 12vw, 200px); }
}
.am-food { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--a-gap); margin-top: clamp(64px, 7vw, 120px); }
@media (min-width: 900px) {
    .am-food { grid-template-columns: repeat(4, minmax(0, 1fr)); width: 75%; }
    .am-food li:nth-child(even) { margin-top: 48px; }
}

/* 04 Rooms */
.am-rooms__cards { display: grid; grid-auto-flow: column; grid-auto-columns: min(72vw, 300px); gap: var(--a-gap); margin-top: clamp(48px, 5vw, 88px); overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; margin-inline: calc(-1 * var(--a-gutter)); padding-inline: var(--a-gutter); scroll-padding-inline: var(--a-gutter); }
.am-rooms__cards::-webkit-scrollbar { display: none; }
.am-room { display: grid; gap: 16px; align-content: start; scroll-snap-align: start; }
.am-room__name { display: flex; gap: 12px; align-items: baseline; }
@media (min-width: 900px) {
    .am-rooms__cards { grid-auto-flow: row; grid-template-columns: repeat(3, minmax(0, 1fr)); overflow: visible; margin-inline: 0; padding-inline: 0; }
    .am-room:nth-child(2) { margin-top: clamp(48px, 6vw, 112px); }
}
.am-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-top: clamp(48px, 5vw, 88px); }
.am-tags li { padding: 10px 18px; border: 1px solid var(--a-rule-strong); border-radius: 999px; font-size: var(--a-fs-small); }

/* 05 Events */
.am-venues { margin-top: clamp(56px, 6vw, 104px); }
.am-venue { row-gap: 28px; align-items: center; }
.am-venue + .am-venue { margin-top: clamp(72px, 8vw, 144px); }
.am-venue__text { display: grid; gap: 18px; justify-items: start; }
.am-venue__text .a-muted { max-width: 28em; }
@media (min-width: 900px) {
    .am-venue__media { grid-column: 1 / span 7; grid-row: 1; }
    .am-venue__text { grid-column: 9 / span 4; grid-row: 1; }
    .is-flipped .am-venue__media { grid-column: 6 / span 7; }
    .is-flipped .am-venue__text { grid-column: 1 / span 4; }
}

/* Assistance */
.am-help__grid { row-gap: 48px; align-items: start; }
.am-help__head { display: grid; gap: 20px; align-content: start; }
.am-help__head .am-ch__title { margin-top: 0; }
.am-help__lines { display: grid; border-top: 1px solid var(--a-rule-strong); }
.am-line { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: end; gap: 8px 20px; padding: 22px 0; border-bottom: 1px solid var(--a-rule); color: var(--a-fg); }
.am-line .a-label { grid-column: 1 / -1; }
.am-line__value { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: var(--a-fs-h3); line-height: 1.1; overflow-wrap: anywhere; }
.am-line--big .am-line__value { font-size: clamp(2rem, 1.4rem + 2.6vw, 3.75rem); }
.am-line__value--sm { font-size: var(--a-fs-h4); }
.am-line .a-arrow { margin-bottom: .5em; transition: transform .5s var(--a-ease); }
.am-line:hover .a-arrow { transform: translateX(6px); }
.am-line--static { cursor: default; }
@media (min-width: 900px) {
    .am-help__head { grid-column: 1 / span 5; }
    .am-help__lines { grid-column: 7 / span 6; }
}

.am-sign { display: grid; justify-items: center; gap: 10px; margin-top: clamp(96px, 10vw, 176px); text-align: center; }
.am-sign__rule { width: 1px; height: 64px; background: var(--a-rule-strong); margin-bottom: 18px; }
.am-sign__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: var(--a-fs-h1); line-height: 1; letter-spacing: -.015em; }
</style>
