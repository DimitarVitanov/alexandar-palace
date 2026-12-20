<script setup>
// Design A · Amenities — the guest directory (also the target of the QR code on /amenities/qr).
// Same props as classic Amenities (AmenitiesController@index) and the same content: quick services,
// spa, sport, dining, rooms, events, contact and the closing note. Hours come from the site
// settings (site.hours) with classic's values as fallback.
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import ImageCard from '@/Designs/A/Components/ImageCard.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { usePhotos } from '@/Designs/A/lib/photos';
import { useCopy, formatNumber } from '@/Designs/A/lib/copy';
import { img } from '@/Designs/A/lib/media';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({
    amenities: { type: Object, default: () => ({}) },
    contact: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
    rooms: { type: Array, default: () => [] },
});

const { t } = useI18n();
const { ml, locale } = useLocale();
const site = useSite();
const photo = usePhotos();
const copy = useCopy();
const num = (n) => formatNumber(n, locale.value);

// config/designs.php → heroes.a.Amenities
const HERO = 'img/library/spa-pool-lights.webp';

const hours = computed(() => {
    const h = site.value.hours || {};
    return {
        spaWeek: h.spa_weekdays || '06:00 – 22:00',
        spaWeekend: h.spa_weekends || '06:00 – 22:00',
        courts: h.sport_courts || '08:00 – 22:00',
        fitnessWeek: h.fitness_weekdays || '06:30 – 22:00',
        fitnessWeekend: h.fitness_weekends || '09:00 – 20:00',
        restaurant: h.restaurant || '07:00 – 23:00',
        tennis: h.tennis_restaurant || '10:00 – 22:00',
        breakfast: h.breakfast || '',
    };
});
const days = computed(() => ({
    every: ml({ en: 'Every day', mk: 'Секој ден', sr: 'Svakog dana', tr: 'Her gün', sq: 'Çdo ditë' }),
    week: ml({ en: 'Monday – Friday', mk: 'Понеделник – петок', sr: 'Ponedeljak – petak', tr: 'Pazartesi – Cuma', sq: 'E hënë – e premte' }),
    weekend: ml({ en: 'Saturday – Sunday', mk: 'Сабота – недела', sr: 'Subota – nedelja', tr: 'Cumartesi – Pazar', sq: 'E shtunë – e diel' }),
}));

// Contacts: the site settings first, the page's own `contact` prop as fallback
const reach = computed(() => {
    const c = site.value.contact || {};
    const phone = c.phone || props.contact?.phone || '+389 2 3092 392';
    return {
        phone,
        phoneHref: c.phone_href || `tel:${phone.replace(/[^\d+]/g, '')}`,
        email: c.email || props.contact?.email || 'info@aleksandarpalace.com.mk',
        emailSpa: c.email_spa || '',
        address: c.address || props.contact?.address || '',
        website: props.contact?.website || '',
    };
});

const index = computed(() => [
    { id: 'a-dir-spa', label: ml({ en: 'Spa', mk: 'Спа', sr: 'Spa', tr: 'Spa', sq: 'Spa' }) },
    { id: 'a-dir-sport', label: ml({ en: 'Sport', mk: 'Спорт', sr: 'Sport', tr: 'Spor', sq: 'Sport' }) },
    { id: 'a-dir-dining', label: ml({ en: 'Dining', mk: 'Ресторани', sr: 'Restorani', tr: 'Yeme-içme', sq: 'Ushqimi' }) },
    { id: 'a-dir-rooms', label: ml({ en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhomat' }) },
    { id: 'a-dir-events', label: ml({ en: 'Events', mk: 'Настани', sr: 'Događaji', tr: 'Etkinlikler', sq: 'Evente' }) },
    { id: 'a-dir-contact', label: ml({ en: 'Contact', mk: 'Контакт', sr: 'Kontakt', tr: 'İletişim', sq: 'Kontakt' }) },
]);

const quick = computed(() => [
    { icon: 'wifi', title: ml({ en: 'Free Wi-Fi', mk: 'Бесплатен Wi-Fi', sr: 'Besplatan Wi-Fi', tr: 'Ücretsiz Wi-Fi', sq: 'Wi-Fi falas' }), text: ml({ en: 'Throughout the hotel', mk: 'Низ целиот хотел', sr: 'U celom hotelu', tr: 'Otelin her yerinde', sq: 'Në të gjithë hotelin' }) },
    { icon: 'parking', title: ml({ en: 'Free parking', mk: 'Бесплатен паркинг', sr: 'Besplatan parking', tr: 'Ücretsiz otopark', sq: 'Parking falas' }), text: ml({ en: 'Private, for hotel guests', mk: 'Приватен, за гостите на хотелот', sr: 'Privatni, za goste hotela', tr: 'Otel misafirlerine özel', sq: 'Privat, për mysafirët e hotelit' }) },
    { icon: 'clock', title: ml({ en: 'Service 24/7', mk: 'Услуга 24/7', sr: 'Usluga 24/7', tr: '7/24 hizmet', sq: 'Shërbim 24/7' }), text: ml({ en: 'Reception open day and night', mk: 'Рецепцијата работи деноноќно', sr: 'Recepcija radi danonoćno', tr: 'Resepsiyon gece gündüz açık', sq: 'Recepsioni i hapur ditë e natë' }) },
    { icon: 'shield', title: ml({ en: 'Safe & secure', mk: 'Безбедност', sr: 'Bezbednost', tr: 'Güvenlik', sq: 'Siguri' }), text: ml({ en: 'A safe in every room', mk: 'Сеф во секоја соба', sr: 'Sef u svakoj sobi', tr: 'Her odada kasa', sq: 'Kasafortë në çdo dhomë' }) },
]);

const spaFeatures = computed(() => [
    { icon: 'pool', title: ml({ en: 'Indoor pool', mk: 'Внатрешен базен', sr: 'Unutrašnji bazen', tr: 'Kapalı havuz', sq: 'Pishinë e brendshme' }) },
    { icon: 'steam', title: ml({ en: 'Sauna & hammam', mk: 'Сауна и хамам', sr: 'Sauna i hamam', tr: 'Sauna ve hamam', sq: 'Saunë dhe hamam' }) },
    { icon: 'massage', title: ml({ en: 'Massages', mk: 'Масажи', sr: 'Masaže', tr: 'Masajlar', sq: 'Masazhe' }) },
    { icon: 'flower', title: ml({ en: 'Treatments', mk: 'Третмани', sr: 'Tretmani', tr: 'Bakımlar', sq: 'Trajtime' }) },
]);

const sportCards = computed(() => [
    { image: photo('tennisCourts', '(min-width: 900px) 33vw, 80vw'), position: '50% 60%', title: ml({ en: 'Tennis courts', mk: 'Тениски терени', sr: 'Teniski tereni', tr: 'Tenis kortları', sq: 'Fusha tenisi' }) },
    { image: photo('basketball', '(min-width: 900px) 33vw, 80vw'), position: '50% 55%', title: ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }) },
    // 440 × 550 original: the card is never wider than that
    { image: { src: '/assets/paradise/img/activities/Fitness3-440x550.webp', width: 440, height: 550, alt: ml({ en: 'The fitness center', mk: 'Фитнес центарот', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Qendra e fitnesit' }) }, position: '50% 50%', title: ml({ en: 'Fitness center', mk: 'Фитнес центар', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Qendër fitnesi' }) },
]);
const sportList = computed(() => [
    ml({ en: '4 professional tennis courts', mk: '4 професионални тениски терени', sr: '4 profesionalna teniska terena', tr: '4 profesyonel tenis kortu', sq: '4 fusha profesionale tenisi' }),
    ml({ en: '2 basketball courts', mk: '2 кошаркарски терени', sr: '2 košarkaška terena', tr: '2 basketbol sahası', sq: '2 fusha basketbolli' }),
    ml({ en: 'Football pitch', mk: 'Фудбалско игралиште', sr: 'Fudbalski teren', tr: 'Futbol sahası', sq: 'Fushë futbolli' }),
    ml({ en: 'Modern fitness center', mk: 'Модерен фитнес центар', sr: 'Moderan fitnes centar', tr: 'Modern fitness merkezi', sq: 'Qendër moderne fitnesi' }),
    ml({ en: 'Personal trainers available', mk: 'Достапни лични тренери', sr: 'Dostupni lični treneri', tr: 'Kişisel antrenörler mevcuttur', sq: 'Trajnerë personalë në dispozicion' }),
]);

const venues = computed(() => [
    {
        href: '/restaurant',
        name: ml({ en: 'Main restaurant', mk: 'Главен ресторан', sr: 'Glavni restoran', tr: 'Ana restoran', sq: 'Restoranti kryesor' }),
        text: ml({ en: 'International and local cuisine', mk: 'Интернационална и локална кујна', sr: 'Internacionalna i lokalna kuhinja', tr: 'Uluslararası ve yerel mutfak', sq: 'Kuzhinë ndërkombëtare dhe vendase' }),
        hours: hours.value.restaurant,
    },
    {
        href: '/tennis-restaurant',
        name: ml({ en: 'Tennis restaurant', mk: 'Ресторан на Тениско', sr: 'Teniski restoran', tr: 'Tenis restoranı', sq: 'Restoranti i tenisit' }),
        text: ml({ en: 'Casual dining and drinks', mk: 'Опуштено јадење и пијалаци', sr: 'Opušteni obroci i pića', tr: 'Rahat yemek ve içecekler', sq: 'Ushqim i shtruar dhe pije' }),
        hours: hours.value.tennis,
    },
]);
const diningFeatures = computed(() => [
    { icon: 'sunrise', title: ml({ en: 'Breakfast buffet', mk: 'Појадок на шведска маса', sr: 'Švedski sto za doručak', tr: 'Açık büfe kahvaltı', sq: 'Bufe mëngjesi' }), text: hours.value.breakfast },
    { icon: 'cocktail', title: ml({ en: 'Pool bar', mk: 'Бар до базенот', sr: 'Bar kod bazena', tr: 'Havuz barı', sq: 'Bar pranë pishinës' }) },
    { icon: 'bell', title: ml({ en: 'Room service 24h', mk: 'Room service 24ч', sr: 'Room service 24h', tr: '24 saat oda servisi', sq: 'Shërbim në dhomë 24 orë' }) },
    { icon: 'cup', title: ml({ en: 'Lobby lounge', mk: 'Лоби бар', sr: 'Lobi bar', tr: 'Lobi barı', sq: 'Salloni i lobit' }) },
]);
// 400 × 340 originals, shown at that size or smaller
const desserts = [1, 2, 3, 4].map((n) => ({ src: `/assets/paradise/img/tennis-restaurant/slatko-${n}-400x340.webp`, width: 400, height: 340 }));
const dessertAlt = computed(() => ml({ en: 'A dessert from our kitchen', mk: 'Десерт од нашата кујна', sr: 'Desert iz naše kuhinje', tr: 'Mutfağımızdan bir tatlı', sq: 'Një ëmbëlsirë nga kuzhina jonë' }));

const roomByslug = (slug) => props.rooms.find((r) => r.slug === slug);
const roomCards = computed(() => [
    { slug: 'single-room', image: { src: '/assets/paradise/img/rooms/single-room.webp', width: 600, height: 1000 }, position: '50% 60%', name: ml({ en: 'Single room', mk: 'Еднокреветна соба', sr: 'Jednokrevetna soba', tr: 'Tek kişilik oda', sq: 'Dhomë teke' }) },
    { slug: 'executive-suite', image: photo('executiveLounge', '(min-width: 900px) 33vw, 80vw'), position: '45% 50%', name: ml({ en: 'Executive Suite', mk: 'Извршен апартман', sr: 'Izvršni apartman', tr: 'Executive Süit', sq: 'Suitë Ekzekutive' }) },
    { slug: 'presidential-suite', image: photo('presidentialLiving', '(min-width: 900px) 33vw, 80vw'), position: '55% 50%', name: ml({ en: 'Presidential Suite', mk: 'Претседателски апартман', sr: 'Predsednički apartman', tr: 'Başkanlık Süiti', sq: 'Suitë Presidenciale' }) },
].map((card) => {
    const room = roomByslug(card.slug);
    const name = room?.name || card.name;
    return { ...card, name, href: room ? `/rooms/${room.slug}` : '/rooms', image: { ...card.image, alt: card.image.alt || name } };
}));
const roomAmenities = computed(() => [
    { icon: 'wifi', title: ml({ en: 'Free Wi-Fi', mk: 'Бесплатен Wi-Fi', sr: 'Besplatan Wi-Fi', tr: 'Ücretsiz Wi-Fi', sq: 'Wi-Fi falas' }) },
    { icon: 'tv', title: ml({ en: 'Smart TV', mk: 'Паметен телевизор', sr: 'Smart TV', tr: 'Akıllı TV', sq: 'TV smart' }) },
    { icon: 'snow', title: ml({ en: 'Air conditioning', mk: 'Клима уред', sr: 'Klima uređaj', tr: 'Klima', sq: 'Kondicioner' }) },
    { icon: 'safe', title: ml({ en: 'Safe box', mk: 'Сеф', sr: 'Sef', tr: 'Kasa', sq: 'Kasafortë' }) },
    { icon: 'minibar', title: ml({ en: 'Mini bar', mk: 'Мини бар', sr: 'Mini bar', tr: 'Mini bar', sq: 'Mini bar' }) },
    { icon: 'bed', title: ml({ en: 'Premium bedding', mk: 'Премиум постелнина', sr: 'Premium posteljina', tr: 'Premium yatak takımı', sq: 'Çarçafë premium' }) },
]);

const eventServices = computed(() => [
    ml({ en: 'AV equipment', mk: 'АВ опрема', sr: 'AV oprema', tr: 'Görsel-işitsel ekipman', sq: 'Pajisje AV' }),
    ml({ en: 'Catering', mk: 'Кетеринг', sr: 'Ketering', tr: 'Catering', sq: 'Katering' }),
    ml({ en: 'Event planning', mk: 'Организација на настани', sr: 'Organizacija događaja', tr: 'Etkinlik planlama', sq: 'Planifikim eventesh' }),
    ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodim' }),
]);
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
            position="50% 62%"
            :alt="ml({ en: 'The indoor pool in the spa', mk: 'Внатрешниот базен во спа центарот', sr: 'Unutrašnji bazen u spa centru', tr: 'Spa’daki kapalı havuz', sq: 'Pishina e brendshme në spa' })"
            :label="ml({ en: 'Guest directory', mk: 'Водич за гости', sr: 'Vodič za goste', tr: 'Misafir rehberi', sq: 'Udhëzuesi për mysafirët' })"
            :title="ml({ en: 'Welcome to Aleksandar Palace', mk: 'Добредојдовте во Александар Палас', sr: 'Dobrodošli u Aleksandar Palace', tr: 'Aleksandar Palace’a hoş geldiniz', sq: 'Mirë se vini në Aleksandar Palace' })"
            :text="ml({ en: 'Hotel services, opening hours and contacts for your stay.', mk: 'Хотелски услуги, работно време и контакти за вашиот престој.', sr: 'Hotelske usluge, radno vreme i kontakti za vaš boravak.', tr: 'Konaklamanız için otel hizmetleri, çalışma saatleri ve iletişim bilgileri.', sq: 'Shërbimet e hotelit, oraret dhe kontaktet për qëndrimin tuaj.' })"
            :crumbs="[{ label: ml({ en: 'Hotel amenities', mk: 'Хотелски содржини', sr: 'Hotelski sadržaji', tr: 'Otel olanakları', sq: 'Lehtësitë e hotelit' }) }]"
        />

        <!-- Quick services (overlaps the hero) -->
        <div class="a-overlap a-amen-quickwrap">
            <div class="a-container">
                <ul class="a-amen-quick">
                    <li v-for="q in quick" :key="q.icon">
                        <Icon :name="q.icon" :size="30" :stroke="1.15" />
                        <div><strong>{{ q.title }}</strong><small>{{ q.text }}</small></div>
                    </li>
                </ul>
                <nav class="a-amen-index" :aria-label="ml({ en: 'On this page', mk: 'На оваа страница', sr: 'Na ovoj stranici', tr: 'Bu sayfada', sq: 'Në këtë faqe' })">
                    <a v-for="item in index" :key="item.id" :href="`#${item.id}`">{{ item.label }}</a>
                </nav>
            </div>
        </div>

        <!-- Spa & wellness -->
        <section id="a-dir-spa" class="a-section a-amen-first a-bg-ivory" aria-labelledby="a-amen-spa-title">
            <div class="a-container">
                <div class="a-split">
                    <div class="a-duo" v-reveal>
                        <div class="a-duo__large">
                            <img v-defer v-bind="photo('spaCascade', '(min-width: 1024px) 40vw, 82vw')" loading="lazy" decoding="async" style="object-position: 70% 50%">
                        </div>
                        <div class="a-duo__small">
                            <img v-defer v-bind="photo('spaRelax', '(min-width: 1024px) 22vw, 46vw')" loading="lazy" decoding="async" style="object-position: 60% 50%">
                        </div>
                    </div>
                    <div v-reveal="1">
                        <p class="a-label">{{ ml({ en: 'Relax & unwind', mk: 'Релаксирајте се', sr: 'Opustite se', tr: 'Rahatlayın', sq: 'Relaksohuni' }) }}</p>
                        <h2 id="a-amen-spa-title" class="a-h2">{{ ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' }) }}</h2>
                        <p class="a-lead" style="margin-top: 24px">{{ ml({
                            en: 'An indoor pool, sauna and hammam, together with massages and facial and body treatments.',
                            mk: 'Внатрешен базен, сауна и хамам, заедно со масажи и третмани за лице и тело.',
                            sr: 'Unutrašnji bazen, sauna i hamam, uz masaže i tretmane za lice i telo.',
                            tr: 'Kapalı havuz, sauna ve hamamın yanı sıra masajlar, yüz ve vücut bakımları.',
                            sq: 'Pishinë e brendshme, saunë dhe hamam, së bashku me masazhe dhe trajtime për fytyrën dhe trupin.',
                        }) }}</p>
                        <ul class="a-amen-feats">
                            <li v-for="f in spaFeatures" :key="f.icon"><Icon :name="f.icon" :size="30" :stroke="1.15" /><span>{{ f.title }}</span></li>
                        </ul>
                        <dl class="a-amen-hours">
                            <div><dt>{{ days.week }}</dt><dd>{{ hours.spaWeek }}</dd></div>
                            <div><dt>{{ days.weekend }}</dt><dd>{{ hours.spaWeekend }}</dd></div>
                        </dl>
                        <div class="a-actions" style="margin-top: 36px">
                            <Button href="/activities#spa" variant="outline" arrow>{{ ml({ en: 'Spa & treatments', mk: 'Спа и третмани', sr: 'Spa i tretmani', tr: 'Spa ve bakımlar', sq: 'Spa dhe trajtime' }) }}</Button>
                            <Button v-if="reach.emailSpa" :href="`mailto:${reach.emailSpa}`" variant="link" icon="mail">{{ reach.emailSpa }}</Button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sport & recreation -->
        <section id="a-dir-sport" class="a-section a-bg-white" aria-labelledby="a-amen-sport-title">
            <div class="a-container">
                <SectionHeading align="split" :label="ml({ en: 'Stay active', mk: 'Останете активни', sr: 'Ostanite aktivni', tr: 'Aktif kalın', sq: 'Qëndroni aktivë' })">
                    <template #title><span id="a-amen-sport-title">{{ ml({ en: 'Sport & recreation', mk: 'Спорт и рекреација', sr: 'Sport i rekreacija', tr: 'Spor ve rekreasyon', sq: 'Sport dhe rekreacion' }) }}</span></template>
                    <template #actions><Button href="/activities#book-court" variant="link" arrow>{{ ml({ en: 'Book a court', mk: 'Резервирајте терен', sr: 'Rezervišite teren', tr: 'Kort rezervasyonu', sq: 'Rezervoni një fushë' }) }}</Button></template>
                </SectionHeading>
                <div class="a-exp">
                    <div v-for="(c, i) in sportCards" :key="c.title" v-reveal="i">
                        <ImageCard :image="c.image" :position="c.position" :title="c.title" />
                    </div>
                </div>
                <div class="a-amen-sportfoot">
                    <ul class="a-amen-checks" v-reveal>
                        <li v-for="item in sportList" :key="item"><Icon name="check" :size="18" :stroke="1.6" />{{ item }}</li>
                    </ul>
                    <dl class="a-amen-hours a-amen-hours--3" v-reveal="1">
                        <div><dt>{{ ml({ en: 'Courts', mk: 'Терени', sr: 'Tereni', tr: 'Kortlar', sq: 'Fushat' }) }} · {{ days.every }}</dt><dd>{{ hours.courts }}</dd></div>
                        <div><dt>{{ ml({ en: 'Fitness', mk: 'Фитнес', sr: 'Fitnes', tr: 'Fitness', sq: 'Fitnes' }) }} · {{ days.week }}</dt><dd>{{ hours.fitnessWeek }}</dd></div>
                        <div><dt>{{ ml({ en: 'Fitness', mk: 'Фитнес', sr: 'Fitnes', tr: 'Fitness', sq: 'Fitnes' }) }} · {{ days.weekend }}</dt><dd>{{ hours.fitnessWeekend }}</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Dining -->
        <section id="a-dir-dining" class="a-section a-bg-ivory" aria-labelledby="a-amen-dining-title">
            <div class="a-container">
                <SectionHeading align="split" :label="ml({ en: 'Food & drink', mk: 'Храна и пијалаци', sr: 'Hrana i piće', tr: 'Yeme içme', sq: 'Ushqim dhe pije' })" :text="ml({ en: 'From breakfast to a late dinner, in the restaurant or on the terrace by the tennis courts.', mk: 'Од појадок до доцна вечера, во ресторанот или на терасата покрај тениските терени.', sr: 'Od doručka do kasne večere, u restoranu ili na terasi pored teniskih terena.', tr: 'Kahvaltıdan geç akşam yemeğine, restoranda ya da tenis kortlarının yanındaki terasta.', sq: 'Nga mëngjesi deri te darka e vonë, në restorant ose në tarracën pranë fushave të tenisit.' })">
                    <template #title><span id="a-amen-dining-title">{{ ml({ en: 'Dining at the hotel', mk: 'Ресторани во хотелот', sr: 'Restorani u hotelu', tr: 'Otelde yemek', sq: 'Ushqimi në hotel' }) }}</span></template>
                </SectionHeading>
                <figure class="a-amen-pano" v-reveal>
                    <img v-defer v-bind="img('img/tennis-restaurant/tennis-court-banner.webp', '(min-width: 1240px) 1240px, 100vw')" :alt="ml({ en: 'The terrace of the tennis-court restaurant', mk: 'Терасата на ресторанот на Тениско', sr: 'Terasa restorana kod teniskih terena', tr: 'Tenis kortu restoranının terası', sq: 'Tarraca e restorantit pranë fushave të tenisit' })" width="1920" height="500" loading="lazy" decoding="async">
                </figure>
                <div class="a-amen-venues">
                    <article v-for="(v, i) in venues" :key="v.href" class="a-amen-venue" v-reveal="i">
                        <div>
                            <h3 class="a-amen-venue__name"><Link :href="v.href" class="a-stretched">{{ v.name }}</Link></h3>
                            <p class="a-amen-venue__text">{{ v.text }}</p>
                        </div>
                        <p class="a-amen-venue__hours"><Icon name="clock" :size="18" :stroke="1.3" />{{ v.hours }}</p>
                    </article>
                </div>
                <ul class="a-amen-strip">
                    <li v-for="(f, i) in diningFeatures" :key="f.icon" v-reveal="i">
                        <Icon :name="f.icon" :size="34" :stroke="1.15" />
                        <strong>{{ f.title }}</strong>
                        <small v-if="f.text">{{ f.text }}</small>
                    </li>
                </ul>
                <div class="a-amen-desserts">
                    <figure v-for="(d, i) in desserts" :key="d.src" v-reveal="i">
                        <img v-defer v-bind="d" :alt="dessertAlt" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- Rooms -->
        <section id="a-dir-rooms" class="a-section a-bg-white" aria-labelledby="a-amen-rooms-title">
            <div class="a-container">
                <SectionHeading align="split" :label="ml({ en: 'Comfort', mk: 'Удобност', sr: 'Udobnost', tr: 'Konfor', sq: 'Rehati' })">
                    <template #title><span id="a-amen-rooms-title">{{ ml({ en: 'Rooms & suites', mk: 'Соби и апартмани', sr: 'Sobe i apartmani', tr: 'Odalar ve süitler', sq: 'Dhoma dhe suita' }) }}</span></template>
                    <template #actions><Button href="/rooms" variant="link" arrow>{{ t('home.view_all_rooms') }}</Button></template>
                </SectionHeading>
                <div class="a-exp">
                    <div v-for="(r, i) in roomCards" :key="r.slug" v-reveal="i">
                        <ImageCard :image="r.image" :position="r.position" :title="r.name" :href="r.href" :link-label="copy.viewDetails" />
                    </div>
                </div>
                <ul class="a-amen-strip a-amen-strip--6">
                    <li v-for="(a, i) in roomAmenities" :key="a.icon" v-reveal="i % 3">
                        <Icon :name="a.icon" :size="32" :stroke="1.15" />
                        <strong>{{ a.title }}</strong>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Events -->
        <section id="a-dir-events" class="a-section a-bg-navy" aria-labelledby="a-amen-events-title">
            <div class="a-container">
                <SectionHeading align="center" tone="light" :label="ml({ en: 'Celebrate with us', mk: 'Прославете со нас', sr: 'Proslavite sa nama', tr: 'Bizimle kutlayın', sq: 'Festoni me ne' })">
                    <template #title><span id="a-amen-events-title">{{ ml({ en: 'Events & conferences', mk: 'Настани и конференции', sr: 'Događaji i konferencije', tr: 'Etkinlikler ve konferanslar', sq: 'Evente dhe konferenca' }) }}</span></template>
                </SectionHeading>
                <div class="a-amen-events">
                    <div v-reveal>
                        <ImageCard
                            :image="photo('congress', '(min-width: 900px) 50vw, 100vw')"
                            ratio="4 / 3"
                            :label="ml({ en: `Up to ${num(1500)} guests`, mk: `До ${num(1500)} гости`, sr: `Do ${num(1500)} gostiju`, tr: `${num(1500)} kişiye kadar`, sq: `Deri në ${num(1500)} të ftuar` })"
                            :title="ml({ en: 'Congress center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre merkezi', sq: 'Qendra e kongreseve' })"
                            :text="ml({ en: 'Conferences, seminars and business meetings, with a main hall that divides into four.', mk: 'Конференции, семинари и деловни средби, со главна сала што се дели на четири.', sr: 'Konferencije, seminari i poslovni sastanci, sa glavnom salom koja se deli na četiri.', tr: 'Konferanslar, seminerler ve iş toplantıları; dörde bölünebilen ana salon.', sq: 'Konferenca, seminare dhe takime biznesi, me sallë kryesore që ndahet në katër.' })"
                            href="/congress-center"
                            :link-label="copy.discover"
                        />
                    </div>
                    <div v-reveal="1">
                        <ImageCard
                            :image="photo('banquet', '(min-width: 900px) 50vw, 100vw')"
                            ratio="4 / 3"
                            :label="ml({ en: 'Up to 750 guests', mk: 'До 750 гости', sr: 'Do 750 gostiju', tr: '750 kişiye kadar', sq: 'Deri në 750 të ftuar' })"
                            :title="ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' })"
                            :text="ml({ en: 'Weddings, anniversaries and special occasions in our banquet hall.', mk: 'Свадби, годишнини и посебни прилики во нашата банкетна сала.', sr: 'Venčanja, godišnjice i posebne prilike u našoj banket sali.', tr: 'Ziyafet salonumuzda düğünler, yıldönümleri ve özel günler.', sq: 'Dasma, përvjetorë dhe raste të veçanta në sallën tonë të banketeve.' })"
                            href="/celebrations"
                            :link-label="copy.discover"
                        />
                    </div>
                </div>
                <ul class="a-amen-services">
                    <li v-for="s in eventServices" :key="s"><Icon name="check" :size="18" :stroke="1.6" />{{ s }}</li>
                </ul>
            </div>
        </section>

        <!-- Contact & closing note -->
        <section id="a-dir-contact" class="a-section a-bg-ivory" aria-labelledby="a-amen-contact-title">
            <div class="a-container">
                <div class="a-panel a-panel--center a-amen-help" v-reveal>
                    <p class="a-label a-label--ruled">{{ copy.reception247 }}</p>
                    <h2 id="a-amen-contact-title" class="a-panel__title">{{ ml({ en: 'Need assistance?', mk: 'Ви треба помош?', sr: 'Potrebna vam je pomoć?', tr: 'Yardıma mı ihtiyacınız var?', sq: 'Keni nevojë për ndihmë?' }) }}</h2>
                    <p class="a-panel__text">{{ ml({ en: 'Our team is available 24/7 for anything you need during your stay.', mk: 'Нашиот тим е достапен 24/7 за сè што ви треба за време на престојот.', sr: 'Naš tim je dostupan 24/7 za sve što vam je potrebno tokom boravka.', tr: 'Ekibimiz konaklamanız boyunca ihtiyacınız olan her şey için 7/24 hizmetinizde.', sq: 'Ekipi ynë është në dispozicion 24/7 për çdo gjë që ju nevojitet gjatë qëndrimit.' }) }}</p>
                    <div class="a-panel__contacts">
                        <a :href="reach.phoneHref"><Icon name="phone" :size="22" :stroke="1.3" />{{ reach.phone }}</a>
                        <a :href="`mailto:${reach.email}`"><Icon name="mail" :size="22" :stroke="1.3" />{{ reach.email }}</a>
                    </div>
                    <div class="a-actions a-actions--center">
                        <Button :href="reach.phoneHref" variant="gold" icon="phone">{{ ml({ en: 'Call reception', mk: 'Јавете се на рецепција', sr: 'Pozovite recepciju', tr: 'Resepsiyonu arayın', sq: 'Telefononi recepsionin' }) }}</Button>
                        <Button :href="`mailto:${reach.email}`" variant="outline" icon="mail">{{ ml({ en: 'Send an email', mk: 'Испратете е-пошта', sr: 'Pošaljite e-poštu', tr: 'E-posta gönderin', sq: 'Dërgoni email' }) }}</Button>
                    </div>
                    <ul class="a-amen-details">
                        <li v-if="reach.address"><Icon name="pin" :size="18" :stroke="1.3" />{{ reach.address }}</li>
                        <li v-if="reach.website"><Icon name="globe" :size="18" :stroke="1.3" />{{ reach.website }}</li>
                    </ul>
                </div>

                <div class="a-amen-signoff" v-reveal>
                    <span class="a-amen-signoff__rule" aria-hidden="true"></span>
                    <p class="a-amen-signoff__small">{{ ml({ en: 'Thank you for choosing', mk: 'Ви благодариме што го избравте', sr: 'Hvala vam što ste izabrali', tr: 'Bizi seçtiğiniz için teşekkür ederiz', sq: 'Faleminderit që zgjodhët' }) }}</p>
                    <p class="a-amen-signoff__name">{{ ml({ en: 'Aleksandar Palace', mk: 'Александар Палас', sr: 'Aleksandar Palace', tr: 'Aleksandar Palace', sq: 'Aleksandar Palace' }) }}</p>
                    <p class="a-amen-signoff__small">{{ ml({ en: 'We wish you a pleasant stay', mk: 'Ви посакуваме пријатен престој', sr: 'Želimo vam prijatan boravak', tr: 'Keyifli bir konaklama dileriz', sq: 'Ju dëshirojmë një qëndrim të këndshëm' }) }}</p>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
/* Amenities (Design A) — the guest directory. Shared pieces live in resources/css/designs/a.css */
.a-amen-quickwrap { background: linear-gradient(180deg, transparent var(--a-overlap), var(--a-ivory) var(--a-overlap)); }
.a-amen-quick {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin: 0;
    padding: 0;
    list-style: none;
    background: #fff;
    box-shadow: var(--a-shadow-card);
    border-top: 2px solid var(--a-gold);
}
.a-amen-quick li {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 20px 16px;
    border-bottom: 1px solid var(--a-line);
}
.a-amen-quick li:nth-child(odd) { border-right: 1px solid var(--a-line); }
.a-amen-quick li:nth-last-child(-n + 2) { border-bottom: 0; }
.a-amen-quick .a-icon { flex: none; color: var(--a-gold); }
.a-amen-quick strong {
    display: block;
    font-family: var(--a-serif);
    font-weight: 400;
    font-size: clamp(1.0625rem, 0.95rem + 0.5vw, 1.3125rem);
    line-height: 1.25;
    color: var(--a-navy);
}
.a-amen-quick small {
    display: block;
    margin-top: 4px;
    font-size: 0.8125rem;
    line-height: 1.4;
    color: var(--a-muted);
}
@media (max-width: 639px) {
    .a-amen-quick li { flex-direction: column; align-items: flex-start; gap: 10px; }
}
@media (min-width: 1024px) {
    .a-amen-quick { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .a-amen-quick li { padding: 30px 28px; border-bottom: 0; }
    .a-amen-quick li + li { border-left: 1px solid var(--a-line); }
    .a-amen-quick li:nth-child(odd) { border-right: 0; }
}
.a-amen-index {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 6px 0;
    padding: 34px 0 0;
}
.a-amen-index a {
    display: inline-flex;
    align-items: center;
    padding: 6px 4px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--a-navy);
    background: linear-gradient(var(--a-gold), var(--a-gold)) left calc(100% - 2px) / 0 1px no-repeat;
    transition: background-size 0.5s var(--a-ease), color 0.3s;
}
.a-amen-index a:hover { background-size: 100% 1px; color: var(--a-gold-ink); }
@media (max-width: 639px) {
    .a-amen-index { display: grid; grid-template-columns: repeat(3, auto); justify-content: center; gap: 4px 28px; padding-top: 28px; }
    .a-amen-index a { justify-content: center; }
    .a-amen-index a + a::before { display: none; }
}
.a-amen-index a + a::before {
    content: '';
    width: 4px;
    height: 4px;
    margin: 0 16px 0 12px;
    border-radius: 50%;
    background: var(--a-gold);
}
.a-section.a-amen-first { padding-top: calc(var(--a-section) * 0.7); }
.a-site [id^='a-dir-'] { scroll-margin-top: calc(var(--a-header-h) + 12px); }

.a-amen-feats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 24px;
    max-width: 480px;
    margin: 32px 0 0;
    padding: 0;
    list-style: none;
}
.a-amen-feats li {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--a-navy);
}
.a-amen-feats .a-icon { flex: none; color: var(--a-gold); }
.a-amen-hours {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin: 32px 0 0;
    border-top: 1px solid var(--a-sand);
}
.a-amen-hours > div { padding: 20px 16px 0 0; min-width: 0; }
.a-amen-hours > div + div { padding-left: 20px; border-left: 1px solid var(--a-sand); }
.a-amen-hours dt {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-amen-hours dd {
    margin: 8px 0 0;
    font-family: var(--a-serif);
    font-size: clamp(1.375rem, 1.2rem + 0.7vw, 1.875rem);
    line-height: 1.1;
    color: var(--a-navy);
    white-space: nowrap;
}

/* sport */
.a-amen-sportfoot {
    display: grid;
    gap: 40px;
    margin-top: clamp(48px, 6vw, 80px);
    padding-top: clamp(32px, 4vw, 48px);
    border-top: 1px solid var(--a-line);
}
.a-amen-checks {
    display: grid;
    gap: 14px;
    margin: 0;
    padding: 0;
    list-style: none;
}
.a-amen-checks li {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 0.9875rem;
    color: var(--a-text);
}
.a-amen-checks .a-icon { flex: none; color: var(--a-gold); }
.a-amen-hours--3 { margin-top: 0; grid-template-columns: minmax(0, 1fr); border-top: 0; }
.a-amen-hours--3 > div,
.a-amen-hours--3 > div + div { padding: 16px 0; border-left: 0; border-bottom: 1px solid var(--a-line); display: flex; justify-content: space-between; align-items: baseline; gap: 16px; }
.a-amen-hours--3 > div:first-child { padding-top: 0; }
.a-amen-hours--3 dd { margin: 0; font-size: 1.375rem; }
@media (min-width: 900px) {
    .a-amen-sportfoot { grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 64px; align-items: start; }
    .a-amen-checks { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 32px; }
}

/* dining */
.a-amen-pano {
    margin: 0;
    aspect-ratio: 16 / 8;
    overflow: hidden;
    background: var(--a-ivory-deep);
}
.a-amen-pano img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 50% 60%;
}
@media (min-width: 900px) {
    .a-amen-pano { aspect-ratio: 1920 / 500; }
}
.a-amen-venues {
    display: grid;
    background: #fff;
    box-shadow: var(--a-shadow-soft);
}
.a-amen-venue {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px 24px;
    padding: clamp(24px, 3vw, 36px) clamp(22px, 3vw, 40px);
    border-top: 1px solid var(--a-line);
    transition: background 0.4s var(--a-ease);
}
.a-amen-venue:first-child { border-top: 0; }
.a-amen-venue:hover { background: #fdfcf9; }
.a-amen-venue__name {
    font-size: var(--a-fs-h4);
    line-height: 1.25;
}
.a-amen-venue__name a { transition: color 0.3s; }
.a-amen-venue:hover .a-amen-venue__name a { color: var(--a-gold-ink); }
.a-amen-venue__text {
    margin-top: 4px !important;
    font-size: 0.9375rem;
    color: var(--a-muted);
}
.a-amen-venue__hours {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: var(--a-serif);
    font-size: 1.25rem;
    color: var(--a-navy);
    white-space: nowrap;
}
.a-amen-venue__hours .a-icon { color: var(--a-gold); }
@media (min-width: 900px) {
    .a-amen-venues { grid-template-columns: repeat(2, minmax(0, 1fr)); margin: -56px 40px 0; position: relative; z-index: 1; }
    .a-amen-venue { border-top: 0; }
    .a-amen-venue + .a-amen-venue { border-left: 1px solid var(--a-line); }
}
.a-amen-strip {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin: clamp(40px, 5vw, 64px) 0 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid var(--a-sand);
    border-left: 1px solid var(--a-sand);
}
.a-amen-strip li {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 28px 12px;
    text-align: center;
    border-right: 1px solid var(--a-sand);
    border-bottom: 1px solid var(--a-sand);
}
.a-amen-strip .a-icon { color: var(--a-gold); }
.a-amen-strip strong {
    font-family: var(--a-serif);
    font-weight: 400;
    font-size: 1.125rem;
    line-height: 1.3;
    color: var(--a-navy);
}
.a-amen-strip small { font-size: 0.8125rem; color: var(--a-muted); }
@media (min-width: 900px) {
    .a-amen-strip { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .a-amen-strip li { padding: 36px 16px; }
}
.a-bg-white .a-amen-strip,
.a-bg-white .a-amen-strip li { border-color: var(--a-line); }
.a-amen-strip--6 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
@media (min-width: 900px) {
    .a-amen-strip--6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
}
@media (max-width: 899px) {
    .a-amen-strip--6 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
.a-amen-desserts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    max-width: 1240px;
    margin: clamp(24px, 3vw, 32px) auto 0;
}
.a-amen-desserts figure {
    margin: 0;
    aspect-ratio: 400 / 340;
    overflow: hidden;
    background: var(--a-ivory-deep);
}
.a-amen-desserts img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1.4s var(--a-ease);
}
.a-amen-desserts figure:hover img { transform: scale(1.05); }
@media (min-width: 900px) {
    .a-amen-desserts { grid-template-columns: repeat(4, minmax(0, 300px)); justify-content: space-between; gap: 20px; }
}

/* events */
.a-amen-events {
    display: grid;
    gap: 20px;
}
@media (min-width: 900px) {
    .a-amen-events { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; }
}
@media (max-width: 639px) {
    .a-amen-events .a-image-card { aspect-ratio: 4 / 5; }
}
/* wide cards: a deeper shade so the label and text stay readable on bright photos */
.a-amen-events .a-image-card__shade {
    background: linear-gradient(0deg, rgba(8, 15, 26, 0.92) 0%, rgba(8, 15, 26, 0.66) 42%, rgba(8, 15, 26, 0.08) 78%);
}
.a-amen-services {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px 40px;
    margin: clamp(40px, 5vw, 56px) 0 0;
    padding: 28px 0 0;
    list-style: none;
    border-top: 1px solid rgba(179, 147, 97, 0.3);
}
.a-amen-services li {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #fff;
}
.a-amen-services .a-icon { color: var(--a-gold-light); }

/* contact & sign-off */
.a-amen-help .a-label { margin-bottom: 18px; }
.a-amen-help .a-actions { margin-top: 0; }
.a-amen-details {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px 32px;
    margin: 32px 0 0;
    padding: 24px 0 0;
    list-style: none;
    border-top: 1px solid var(--a-line);
    font-size: 0.875rem;
    color: var(--a-muted);
}
.a-amen-details li { display: inline-flex; align-items: center; gap: 10px; }
.a-amen-details .a-icon { color: var(--a-gold); flex: none; }
.a-amen-signoff {
    margin-top: clamp(64px, 8vw, 104px);
    text-align: center;
}
.a-amen-signoff__rule {
    display: block;
    width: 1px;
    height: 56px;
    margin: 0 auto 28px;
    background: linear-gradient(180deg, transparent, var(--a-gold));
}
.a-amen-signoff__small {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-amen-signoff__name {
    margin: 14px 0 !important;
    font-family: var(--a-serif);
    font-size: clamp(2.25rem, 1.7rem + 2.4vw, 3.75rem);
    line-height: 1.1;
    color: var(--a-navy);
}
</style>
