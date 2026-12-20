<script setup>
// Design A home: calm, photography-led, one idea per screen.
// Hero (presidential living room) → statement + facts → rooms spread → full-bleed pause (spa)
// → three chapters (spa, sport, dining) → meetings & celebrations → arrival.
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Heading from '../Components/Heading.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import TextLink from '../Components/TextLink.vue';
import ALink from '../Components/ALink.vue';
import Icon from '../Components/Icon.vue';
import StaySearch from '../Components/StaySearch.vue';
import { media } from '../lib/media';
import { vReveal } from '../lib/motion';
import { fromPrice, guestsLabel } from '../lib/rooms';
import { S } from '../lib/strings';

const props = defineProps({
    page: Object,
    sections: Object,
    rooms: { type: Array, default: () => [] },
    news: Array,
    testimonials: Array,
    settings: Object,
    seo: { type: Object, default: () => ({}) },
    lcp: Object,
});

const { t } = useI18n();
const { ml } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const site = useSite();

const name = computed(() => site.value.site_name || 'Alexandar Palace');

const copy = {
    hotel: { en: 'Hotel', mk: 'Хотел', sr: 'Hotel', tr: 'Otel', sq: 'Hotel' },
    headline: {
        en: 'A quiet address in Skopje.',
        mk: 'Мирна адреса во Скопје.',
        sr: 'Mirna adresa u Skoplju.',
        tr: 'Skopje’de sakin bir adres.',
        sq: 'Një adresë e qetë në Shkup.',
    },
    heroAlt: {
        en: 'Living room of the Presidential Suite: cream Chesterfield sofas, a crystal chandelier and daylight through sheer curtains',
        mk: 'Дневната соба на Претседателскиот апартман: крем Честерфилд фотелји, кристален лустер и дневна светлина низ завесите',
        sr: 'Dnevna soba Predsedničkog apartmana: krem Česterfild sofe, kristalni luster i dnevna svetlost kroz zavese',
        tr: 'Başkanlık Süiti’nin oturma odası: krem Chesterfield kanepeler, kristal avize ve tül perdelerden gelen gün ışığı',
        sq: 'Dhoma e ndenjes e Suitës Presidenciale: divanë Chesterfield krem, llambadar kristali dhe dritë dite përmes perdeve',
    },
    aboutLabel: { en: 'About the hotel', mk: 'За хотелот', sr: 'O hotelu', tr: 'Otel hakkında', sq: 'Rreth hotelit' },
    statement: {
        en: 'Rest, sport and celebration under one roof: rooms and suites full of daylight, a spa around an indoor pool, and courts with the mountains in view.',
        mk: 'Одмор, спорт и прослави под еден покрив: соби и апартмани полни со дневна светлина, спа со затворен базен и терени со поглед кон планините.',
        sr: 'Odmor, sport i proslave pod jednim krovom: sobe i apartmani puni dnevne svetlosti, spa sa zatvorenim bazenom i tereni s pogledom na planine.',
        tr: 'Dinlenme, spor ve kutlamalar tek çatı altında: gün ışığıyla dolu odalar ve süitler, kapalı havuzlu bir spa ve dağlara bakan kortlar.',
        sq: 'Pushim, sport dhe festime nën një çati: dhoma dhe suita plot dritë dite, spa me pishinë të brendshme dhe fusha me pamje nga malet.',
    },
    facts: [
        { en: 'Spa & indoor pool', mk: 'Спа и затворен базен', sr: 'Spa i zatvoreni bazen', tr: 'Spa ve kapalı havuz', sq: 'Spa dhe pishinë e brendshme' },
        { en: 'Congress centre for 1,500', mk: 'Конгресен центар за 1.500 луѓе', sr: 'Kongresni centar za 1.500 ljudi', tr: '1.500 kişilik kongre merkezi', sq: 'Qendër kongresesh për 1.500 veta' },
        { en: 'Celebrations for up to 750', mk: 'Прослави до 750 гости', sr: 'Proslave do 750 gostiju', tr: '750 kişiye kadar kutlamalar', sq: 'Festime deri në 750 të ftuar' },
        { en: 'Tennis, basketball & football', mk: 'Тенис, кошарка и фудбал', sr: 'Tenis, košarka i fudbal', tr: 'Tenis, basketbol ve futbol', sq: 'Tenis, basketboll dhe futboll' },
    ],
    roomsLead: {
        en: 'Quiet bedrooms in soft fabrics and daylight, and suites with a living room of their own.',
        mk: 'Мирни спални во меки ткаенини и дневна светлина, и апартмани со сопствена дневна соба.',
        sr: 'Mirne spavaće sobe u mekim tkaninama i dnevnoj svetlosti, i apartmani sa sopstvenom dnevnom sobom.',
        tr: 'Yumuşak kumaşlar ve gün ışığıyla sakin yatak odaları; kendi oturma odası olan süitler.',
        sq: 'Dhoma gjumi të qeta me pëlhura të buta e dritë dite, dhe suita me dhomë ndenjjeje më vete.',
    },
    roomsAlt: {
        en: 'Tufted headboard and pendant lamps in a guest room',
        mk: 'Тапациран узглавник и висечки ламби во хотелска соба',
        sr: 'Tapacirano uzglavlje i viseće lampe u hotelskoj sobi',
        tr: 'Bir odada kapitone yatak başlığı ve sarkıt lambalar',
        sq: 'Kokë shtrati e kapitonuar dhe llamba të varura në një dhomë',
    },
    pause: {
        en: 'Warm water, and time to yourself.',
        mk: 'Топла вода и време само за себе.',
        sr: 'Topla voda i vreme samo za sebe.',
        tr: 'Ilık su ve kendinize ayırdığınız zaman.',
        sq: 'Ujë i ngrohtë dhe kohë vetëm për veten.',
    },
    pauseLink: { en: 'Discover the spa', mk: 'Откријте го спа центарот', sr: 'Otkrijte spa centar', tr: 'Spa’yı keşfedin', sq: 'Zbuloni spa-në' },
    reserveOffline: {
        en: 'Online booking opens soon. Until then, reserve by phone or email.',
        mk: 'Онлајн резервациите наскоро. Дотогаш, резервирајте по телефон или е-пошта.',
        sr: 'Online rezervacije uskoro. Do tada rezervišite telefonom ili e-poštom.',
        tr: 'Online rezervasyon çok yakında. O zamana kadar telefon veya e-postayla rezervasyon yapabilirsiniz.',
        sq: 'Rezervimet online së shpejti. Deri atëherë, rezervoni me telefon ose email.',
    },
    meetTitle: { en: 'Meetings & celebrations', mk: 'Конференции и прослави', sr: 'Konferencije i proslave', tr: 'Toplantılar ve kutlamalar', sq: 'Takime dhe festime' },
};

// Rooms: the spread lists every room type; hovering one (desktop) shows its photo in the tall frame
const roomList = computed(() => props.rooms.filter((room) => room?.slug && room?.name));
const roomLine = (room) => [room.square_meters ? `${room.square_meters} m²` : null, room.max_guests ? guestsLabel(room.max_guests, ml) : null].filter(Boolean).join(' · ');
const active = ref(-1);
const previewOn = ref(false);
const startPreview = () => {
    if (!previewOn.value && window.matchMedia('(hover: hover) and (min-width: 900px)').matches) previewOn.value = true;
};
const previewSizes = '(min-width: 900px) 38vw, 100vw';

const pauseImage = media('img/library/spa-pool-lights.webp', '100vw');

// Three chapters: spa, sport, dining
const chapters = computed(() => [
    {
        id: 'spa',
        image: 'img/library/spa-loungers.webp',
        ratio: '16/10',
        sizes: '(min-width: 900px) 56vw, 100vw',
        alt: ml({ en: 'Wooden loungers in the spa relaxation room', mk: 'Дрвени лежалки во просторијата за релаксација во спа центарот', sr: 'Drvene ležaljke u prostoriji za opuštanje u spa centru', tr: 'Spa dinlenme odasında ahşap şezlonglar', sq: 'Shezlongë druri në dhomën e relaksit të spa-së' }),
        title: ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i wellness', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' }),
        text: ml({
            en: 'An indoor pool, sauna, hammam and massage, with heated loungers to rest on in between.',
            mk: 'Затворен базен, сауна, хамам и масажа, со загреани лежалки за одмор помеѓу нив.',
            sr: 'Zatvoreni bazen, sauna, hamam i masaža, sa grejanim ležaljkama za odmor između.',
            tr: 'Kapalı havuz, sauna, hamam ve masaj; aralarında dinlenmek için ısıtmalı şezlonglar.',
            sq: 'Pishinë e brendshme, saunë, hamam dhe masazh, me shezlongë të ngrohur për të pushuar mes tyre.',
        }),
        links: [{ href: '/activities#spa', label: ml({ en: 'Spa treatments', mk: 'Спа третмани', sr: 'Spa tretmani', tr: 'Spa bakımları', sq: 'Trajtimet spa' }) }],
    },
    {
        id: 'sport',
        image: 'img/activities/teniszaweb.webp',
        ratio: '4/5',
        position: '50% 62%',
        sizes: '(min-width: 900px) 46vw, 100vw',
        alt: ml({ en: 'Tennis court in front of the hotel, with mountains behind', mk: 'Тениски терен пред хотелот, со планините во позадина', sr: 'Teniski teren ispred hotela, s planinama u pozadini', tr: 'Otelin önündeki tenis kortu ve arkada dağlar', sq: 'Fushë tenisi para hotelit, me malet pas' }),
        title: ml({ en: 'Sport & fitness', mk: 'Спорт и фитнес', sr: 'Sport i fitnes', tr: 'Spor ve fitness', sq: 'Sport dhe fitnes' }),
        text: ml({
            en: 'Tennis courts with the mountains in view, a basketball court, a football pitch and a fitness centre for early mornings.',
            mk: 'Тениски терени со поглед кон планините, игралиште за кошарка, фудбалски терен и фитнес центар за раните утра.',
            sr: 'Teniski tereni s pogledom na planine, košarkaški teren, fudbalski teren i fitnes centar za rana jutra.',
            tr: 'Dağlara bakan tenis kortları, basketbol sahası, futbol sahası ve sabahın erken saatleri için bir fitness merkezi.',
            sq: 'Fusha tenisi me pamje nga malet, fushë basketbolli, fushë futbolli dhe qendër fitnesi për mëngjeset e hershme.',
        }),
        links: [{ href: '/activities#book-court', label: t('activities.book_court') }],
    },
    {
        id: 'dining',
        image: 'img/library/terrace-cocktail.webp',
        ratio: '4/5',
        position: '50% 70%',
        sizes: '(min-width: 900px) 40vw, 100vw',
        alt: ml({ en: 'A spritz on a marble table at the tennis-court restaurant', mk: 'Шприцер на мермерна маса во ресторанот на тениско', sr: 'Špricer na mermernom stolu u restoranu kod teniskih terena', tr: 'Tenis kortu restoranında mermer masada bir spritz', sq: 'Një spritz mbi tavolinë mermeri në restorantin e tenisit' }),
        title: ml({ en: 'Dining', mk: 'Ресторани', sr: 'Restorani', tr: 'Restoranlar', sq: 'Restorantet' }),
        text: ml({
            en: 'From breakfast to a late dinner at the restaurant, and long afternoons on the terrace beside the tennis courts.',
            mk: 'Од појадок до доцна вечера во ресторанот, и долги попладниња на терасата покрај тениските терени.',
            sr: 'Od doručka do kasne večere u restoranu, i duga popodneva na terasi pored teniskih terena.',
            tr: 'Restoranda kahvaltıdan geç akşam yemeğine, tenis kortlarının yanındaki terasta uzun öğleden sonralara.',
            sq: 'Nga mëngjesi deri te darka e vonë në restorant, dhe pasdite të gjata në tarracën pranë fushave të tenisit.',
        }),
        links: [
            { href: '/restaurant', label: t('restaurant.title') },
            { href: '/tennis-restaurant', label: t('nav.tennis_restaurant') },
        ],
    },
]);

// Meetings & celebrations: the two capacities the hotel states
const venues = computed(() => [
    {
        id: 'congress',
        href: '/congress-center',
        image: 'img/library/congress-hall.webp',
        alt: ml({ en: 'The congress hall set with rows of blue chairs', mk: 'Конгресната сала поставена со редови сини столици', sr: 'Kongresna sala sa redovima plavih stolica', tr: 'Sıra sıra mavi sandalyelerle düzenlenmiş kongre salonu', sq: 'Salla e kongreseve me rreshta karrigesh blu' }),
        title: t('nav.congress'),
        figure: ml({ en: '1,500', mk: '1.500', sr: '1.500', tr: '1.500', sq: '1.500' }),
        unit: t('congress.persons_conferences'),
        text: ml({
            en: 'A main hall that divides into four, and four meeting rooms for 10 to 60 people.',
            mk: 'Главна сала што се дели на четири, и четири сали за состаноци за 10 до 60 луѓе.',
            sr: 'Glavna sala koja se deli na četiri, i četiri sale za sastanke za 10 do 60 ljudi.',
            tr: 'Dörde bölünebilen bir ana salon ve 10–60 kişilik dört toplantı odası.',
            sq: 'Një sallë kryesore që ndahet në katër, dhe katër salla takimesh për 10 deri në 60 veta.',
        }),
        link: ml({ en: 'Plan an event', mk: 'Планирајте настан', sr: 'Planirajte događaj', tr: 'Etkinlik planlayın', sq: 'Planifikoni një event' }),
    },
    {
        id: 'celebrations',
        href: '/celebrations',
        image: 'img/celebrations/celebrations-banner.webp',
        alt: ml({ en: 'The banquet hall laid for a wedding', mk: 'Банкет салата подготвена за свадба', sr: 'Banket sala pripremljena za venčanje', tr: 'Düğün için hazırlanmış balo salonu', sq: 'Salla e banketeve e shtruar për dasmë' }),
        title: t('nav.celebrations'),
        figure: '750',
        unit: t('celebrations.guests'),
        text: ml({
            en: 'Weddings, anniversaries and family celebrations, in banquet halls arranged to your wishes.',
            mk: 'Свадби, годишнини и семејни прослави, во банкет сали уредени по ваша желба.',
            sr: 'Venčanja, godišnjice i porodične proslave, u banket salama uređenim po vašoj želji.',
            tr: 'Düğünler, yıl dönümleri ve aile kutlamaları; isteğinize göre düzenlenen balo salonlarında.',
            sq: 'Dasma, përvjetorë dhe festa familjare, në salla banketesh të rregulluara sipas dëshirës suaj.',
        }),
        link: ml({ en: 'Plan a celebration', mk: 'Планирајте прослава', sr: 'Planirajte proslavu', tr: 'Kutlama planlayın', sq: 'Planifikoni një festë' }),
    },
]);

// Arrival: facts from Admin → Settings (check-in/out) and the hotel's standing services
const arrivalFacts = computed(() => {
    const hotel = site.value.hotel || {};
    return [
        { label: ml(S.reception), value: ml({ en: 'Open 24/7', mk: 'Отворена 24/7', sr: 'Otvorena 24/7', tr: '24/7 açık', sq: 'E hapur 24/7' }) },
        hotel.checkin_time && { label: ml({ en: 'Check-in', mk: 'Пријавување', sr: 'Prijava', tr: 'Giriş', sq: 'Check-in' }), value: ml({ en: `from ${hotel.checkin_time}`, mk: `од ${hotel.checkin_time}`, sr: `od ${hotel.checkin_time}`, tr: `${hotel.checkin_time}’den itibaren`, sq: `nga ora ${hotel.checkin_time}` }) },
        hotel.checkout_time && { label: ml({ en: 'Check-out', mk: 'Одјавување', sr: 'Odjava', tr: 'Çıkış', sq: 'Check-out' }), value: ml({ en: `until ${hotel.checkout_time}`, mk: `до ${hotel.checkout_time}`, sr: `do ${hotel.checkout_time}`, tr: `${hotel.checkout_time}’e kadar`, sq: `deri në ${hotel.checkout_time}` }) },
        { label: ml({ en: 'Parking', mk: 'Паркинг', sr: 'Parking', tr: 'Otopark', sq: 'Parkimi' }), value: ml({ en: 'Private and free', mk: 'Приватен и бесплатен', sr: 'Privatan i besplatan', tr: 'Özel ve ücretsiz', sq: 'Privat dhe falas' }) },
    ].filter(Boolean);
});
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
        <!-- 1 · Hero -->
        <PageHero
            class="home-hero"
            src="img/library/suite-presidential-living.webp"
            position="56% 62%"
            :alt="ml(copy.heroAlt)"
            :label="`${ml(copy.hotel)} ${name}`"
            :title="ml(copy.headline)"
        >
            <template #actions>
                <TextLink href="/rooms">{{ t('nav.rooms') }}</TextLink>
            </template>
        </PageHero>

        <!-- 2 · Statement + facts -->
        <section class="a-section a-tone-paper home-statement" :aria-label="ml(copy.aboutLabel)">
            <div class="a-wrap">
                <p v-reveal class="home-statement__text">{{ ml(copy.statement) }}</p>
                <ul v-reveal:stagger class="home-facts">
                    <li v-for="(fact, i) in copy.facts" :key="i">{{ ml(fact) }}</li>
                </ul>
                <div v-reveal="160" class="home-statement__link">
                    <TextLink href="/about">{{ ml(copy.aboutLabel) }}</TextLink>
                </div>
            </div>
        </section>

        <!-- 3 · Rooms & suites -->
        <section v-if="roomList.length" class="a-section a-tone-stone home-rooms" aria-labelledby="rooms-title">
            <div class="a-wrap a-grid home-rooms__grid">
                <div class="a-col home-rooms__media">
                    <div class="home-rooms__frame">
                        <ImageFrame
                            src="img/library/bedroom-headboard-detail.webp"
                            :alt="ml(copy.roomsAlt)"
                            ratio="2/3"
                            :sizes="previewSizes"
                        />
                        <div v-if="previewOn" class="home-rooms__previews" aria-hidden="true">
                            <img
                                v-for="(room, i) in roomList"
                                :key="room.id || room.slug"
                                v-bind="media(room.featured_image, previewSizes)"
                                :class="{ 'is-active': active === i }"
                                alt=""
                                width="1200"
                                height="1800"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>
                </div>

                <div class="a-col home-rooms__body">
                    <Heading id="rooms-title" :text="t('home.rooms_title')" />
                    <p v-reveal="120" class="a-muted home-rooms__lead">{{ ml(copy.roomsLead) }}</p>
                    <ul class="home-rooms__list" @pointerenter="startPreview" @pointerleave="active = -1">
                        <li v-for="(room, i) in roomList" :key="room.id || room.slug" v-reveal="i * 60">
                            <ALink
                                :href="`/rooms/${room.slug}`"
                                class="home-room"
                                prefetch
                                @pointerenter="active = i"
                                @focus="startPreview(); active = i"
                                @blur="active = -1"
                            >
                                <h3 class="home-room__name">{{ room.name }}</h3>
                                <span class="home-room__meta">
                                    <span v-if="roomLine(room)" class="home-room__specs">{{ roomLine(room) }}</span>
                                    <span v-if="fromPrice(room, ml)" class="home-room__price">{{ fromPrice(room, ml) }}</span>
                                </span>
                                <Icon name="arrow" />
                            </ALink>
                        </li>
                    </ul>
                    <div class="home-rooms__all">
                        <TextLink href="/rooms">{{ t('home.view_all_rooms') }}</TextLink>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 · Pause -->
        <section class="home-pause" aria-labelledby="pause-title">
            <div class="home-pause__media a-parallax" aria-hidden="true">
                <div class="a-frame__layer">
                    <img v-defer v-bind="pauseImage" alt="" loading="lazy" decoding="async" width="1920" height="1280">
                </div>
            </div>
            <div class="a-wrap home-pause__content">
                <Heading id="pause-title" size="h1" :text="ml(copy.pause)" />
                <div v-reveal="240"><TextLink href="/amenities">{{ ml(copy.pauseLink) }}</TextLink></div>
            </div>
        </section>

        <!-- 5 · Spa, sport, dining -->
        <div class="a-section a-tone-paper home-chapters">
            <section
                v-for="chapter in chapters"
                :key="chapter.id"
                class="a-wrap a-grid home-chapter"
                :class="`home-chapter--${chapter.id}`"
                :aria-labelledby="`chapter-${chapter.id}`"
            >
                <div class="home-chapter__media">
                    <ImageFrame :src="chapter.image" :alt="chapter.alt" :ratio="chapter.ratio" :position="chapter.position" :sizes="chapter.sizes" />
                </div>
                <div class="home-chapter__text">
                    <Heading :id="`chapter-${chapter.id}`" :text="chapter.title" />
                    <p v-reveal="120" class="a-muted home-chapter__body">{{ chapter.text }}</p>
                    <div v-reveal="200" class="home-chapter__links">
                        <TextLink v-for="link in chapter.links" :key="link.href" :href="link.href">{{ link.label }}</TextLink>
                    </div>
                </div>
            </section>
        </div>

        <!-- 6 · Meetings & celebrations -->
        <section class="a-section a-tone-cypress home-meet" aria-labelledby="meet-title">
            <div class="a-wrap">
                <Heading id="meet-title" class="home-meet__title" :text="ml(copy.meetTitle)" />
                <div class="a-grid home-meet__grid">
                    <article v-for="venue in venues" :key="venue.id" class="home-meet__item" :class="`home-meet__item--${venue.id}`">
                        <ImageFrame :src="venue.image" :alt="venue.alt" ratio="4/3" sizes="(min-width: 900px) 46vw, 100vw" />
                        <div class="home-meet__info">
                            <p v-reveal class="home-meet__figure">
                                <span class="a-num">{{ venue.figure }}</span>
                                <span class="home-meet__unit">{{ venue.unit }}</span>
                            </p>
                            <div v-reveal="120" class="home-meet__copy">
                                <h3 class="a-h3">{{ venue.title }}</h3>
                                <p class="a-muted">{{ venue.text }}</p>
                                <TextLink :href="venue.href">{{ venue.link }}</TextLink>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 7 · Arrival -->
        <section class="a-section a-tone-stone home-arrival" aria-labelledby="arrival-title">
            <div class="a-wrap a-grid home-arrival__grid">
                <div class="home-arrival__media">
                    <ImageFrame
                        src="img/about-us-modified.webp"
                        :alt="ml({ en: 'The hotel seen across the lawn, with the mountains behind', mk: 'Хотелот гледан преку тревникот, со планините зад него', sr: 'Hotel viđen preko travnjaka, s planinama iza', tr: 'Çimenlerin ötesinden otel ve arkasındaki dağlar', sq: 'Hoteli parë përtej lëndinës, me malet pas' })"
                        position="40% 50%"
                        ratio="4/3"
                        sizes="(min-width: 900px) 54vw, 100vw"
                    />
                </div>
                <div class="home-arrival__text">
                    <Heading id="arrival-title" :text="ml(S.gettingHere)" />
                    <address v-if="site.contact?.address_lines?.length" v-reveal class="home-arrival__address">
                        <template v-for="(line, i) in site.contact.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                    </address>
                    <dl v-reveal="120" class="home-arrival__facts">
                        <div v-for="fact in arrivalFacts" :key="fact.label">
                            <dt>{{ fact.label }}</dt>
                            <dd>{{ fact.value }}</dd>
                        </div>
                    </dl>
                    <div v-reveal="180" class="home-arrival__links">
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-link a-link--plain"><Icon name="phone" /> {{ site.contact.phone }}</a>
                        <a v-if="site.contact?.map_url" :href="site.contact.map_url" target="_blank" rel="noopener" class="a-link">{{ ml(S.openMap) }}</a>
                    </div>
                    <div v-if="onlineBooking" v-reveal="240" class="home-arrival__book">
                        <StaySearch layout="stack" id-prefix="home-stay" />
                    </div>
                    <div v-else v-reveal="240" class="home-arrival__book">
                        <p class="a-muted a-small">{{ ml(copy.reserveOffline) }}</p>
                        <ALink href="/contacts" class="a-btn a-btn--solid">{{ comingSoon.contact }} <Icon name="arrow" /></ALink>
                    </div>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
/* 1 · Hero: a calmer headline than the inner-page display size */
.home-hero :deep(.a-hero__title) { font-size: clamp(2.6rem, 1.5rem + 4.3vw, 6.25rem); max-width: 9.5em; }
.home-hero :deep(.a-hero__actions) { margin-top: 32px; }

/* 2 · Statement */
.home-statement { padding-bottom: calc(var(--a-section) * .8); }
.home-statement__text {
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 300;
    font-size: clamp(1.625rem, 1.05rem + 2.25vw, 3.125rem);
    line-height: 1.2;
    letter-spacing: -.012em;
    text-wrap: pretty;
    max-width: 23em;
}
.home-facts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin-top: clamp(56px, 6vw, 104px);
    border-top: 1px solid var(--a-rule);
}
.home-facts li {
    padding: 18px 16px 18px 0;
    font-size: var(--a-fs-small);
    line-height: 1.4;
    letter-spacing: .01em;
    color: var(--a-fg);
}
.home-facts li:nth-child(even) { padding-left: 16px; border-left: 1px solid var(--a-rule); }
.home-facts li:nth-child(n + 3) { border-top: 1px solid var(--a-rule); }
.home-statement__link { margin-top: 40px; }
@media (min-width: 900px) {
    .home-statement__text { margin-left: calc((100% - 11 * var(--a-gap)) / 12 + var(--a-gap)); }
    .home-facts { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .home-facts li, .home-facts li:nth-child(even) { padding: 22px 24px; border-top: 0; }
    .home-facts li:first-child { padding-left: 0; }
    .home-facts li + li { border-left: 1px solid var(--a-rule); }
    .home-statement__link { margin-top: 48px; }
}

/* 3 · Rooms spread */
.home-rooms__grid { row-gap: 48px; }
.home-rooms__frame { position: relative; }
.home-rooms__previews { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
.home-rooms__previews img {
    position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
    opacity: 0; transform: scale(1.03);
    transition: opacity .7s var(--a-ease), transform 1.2s var(--a-ease);
}
.home-rooms__previews img.is-active { opacity: 1; transform: none; }
.home-rooms__body { display: grid; align-content: start; justify-items: start; }
.home-rooms__lead { margin-top: 20px; max-width: 30em; }
.home-rooms__list { width: 100%; margin-top: clamp(36px, 4vw, 56px); border-top: 1px solid var(--a-rule-strong); }
.home-rooms__list li { border-bottom: 1px solid var(--a-rule); }
.home-room {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    column-gap: 20px;
    row-gap: 6px;
    padding: 20px 0;
    color: var(--a-fg);
}
.home-room__name {
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 340;
    font-size: clamp(1.375rem, 1.2rem + .7vw, 2rem);
    line-height: 1.1;
    transition: transform .6s var(--a-ease);
}
.home-room__meta { grid-column: 1; display: flex; flex-wrap: wrap; gap: 2px 18px; font-size: var(--a-fs-small); color: var(--a-fg-muted); }
.home-room__price { color: var(--a-fg); }
.home-room .a-arrow { grid-column: 2; grid-row: 1 / span 2; opacity: .5; transition: transform .5s var(--a-ease), opacity .4s; }
.home-room:hover .a-arrow, .home-room:focus-visible .a-arrow { transform: translateX(6px); opacity: 1; }
.home-room:hover .home-room__name { transform: translateX(6px); }
.home-rooms__all { margin-top: 36px; }
@media (min-width: 900px) {
    .home-rooms__grid { align-items: start; }
    .home-rooms__media { grid-column: 1 / span 5; position: sticky; top: calc(var(--a-header-h) + 24px); }
    .home-rooms__body { grid-column: 7 / span 6; padding-top: clamp(8px, 3vw, 48px); }
    .home-room { grid-template-columns: minmax(0, 1fr) auto auto; padding: 26px 0; }
    .home-room__meta { grid-column: 2; grid-row: 1; flex-direction: column; align-items: flex-end; text-align: right; gap: 2px; }
    .home-room .a-arrow { grid-column: 3; grid-row: 1; }
    .home-room__name { grid-row: 1; }
}
@media (prefers-reduced-motion: reduce) {
    .home-room:hover .home-room__name { transform: none; }
}

/* 4 · Pause */
.home-pause { position: relative; isolation: isolate; overflow: hidden; min-height: 560px; height: 88vh; height: 88svh; display: flex; align-items: flex-end; color: var(--a-paper); background: var(--a-cypress); }
.home-pause__media { position: absolute; inset: 0; z-index: -2; overflow: hidden; }
.home-pause__media img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 60%; }
.home-pause::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(18, 17, 14, .6), rgba(18, 17, 14, .12) 52%, rgba(18, 17, 14, 0) 70%); }
.home-pause__content { padding-bottom: calc(clamp(48px, 6vw, 112px) + var(--a-switcher, 0px)); display: grid; gap: 28px; justify-items: start; }
.home-pause__content :deep(.a-h1) { max-width: 11em; }
.home-pause .a-link { color: var(--a-paper); }

/* 5 · Chapters */
.home-chapter { row-gap: 32px; }
.home-chapter > *, .home-arrival__grid > * { grid-column: 1 / -1; min-width: 0; }
.home-chapter + .home-chapter { margin-top: clamp(96px, 10vw, 184px); }
.home-chapter__text { display: grid; gap: 20px; justify-items: start; align-content: center; }
.home-chapter__body { max-width: 26em; }
.home-chapter__links { display: flex; flex-wrap: wrap; gap: 8px 32px; margin-top: 8px; }
@media (min-width: 900px) {
    .home-chapter__media, .home-chapter__text { grid-row: 1; }
    .home-chapter--spa .home-chapter__media { grid-column: 1 / span 7; }
    .home-chapter--spa .home-chapter__text { grid-column: 9 / span 4; }
    .home-chapter--sport .home-chapter__text { grid-column: 2 / span 4; }
    .home-chapter--sport .home-chapter__media { grid-column: 7 / span 5; }
    .home-chapter--dining .home-chapter__media { grid-column: 1 / span 5; }
    .home-chapter--dining .home-chapter__text { grid-column: 7 / span 4; }
}

/* 6 · Meetings & celebrations */
.home-meet__title { margin-bottom: clamp(48px, 5vw, 88px); }
.home-meet__grid { row-gap: 72px; }
.home-meet__item { grid-column: 1 / -1; display: grid; align-content: start; gap: 28px; }
.home-meet__info { display: grid; gap: 20px; }
.home-meet__figure { display: grid; gap: 10px; padding-top: 4px; }
.home-meet__figure .a-num { font-size: clamp(3.25rem, 2.3rem + 3.6vw, 6rem); line-height: .86; letter-spacing: -.02em; }
.home-meet__unit { font-size: var(--a-fs-small); color: var(--a-fg-muted); }
.home-meet__copy { display: grid; gap: 14px; justify-items: start; }
.home-meet__copy p { max-width: 28em; }
@media (min-width: 900px) {
    .home-meet__item--congress { grid-column: 1 / span 6; }
    .home-meet__item--celebrations { grid-column: 7 / span 6; margin-top: clamp(64px, 8vw, 144px); }
    .home-meet__info { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); column-gap: var(--a-gap); align-items: start; }
}

/* 7 · Arrival */
.home-arrival__grid { row-gap: 40px; }
.home-arrival__text { display: grid; gap: 28px; justify-items: start; align-content: start; }
.home-arrival__address { font-style: normal; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: var(--a-fs-lead); line-height: 1.3; }
.home-arrival__facts { width: 100%; border-top: 1px solid var(--a-rule-strong); }
.home-arrival__facts > div { display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--a-rule); font-size: var(--a-fs-small); }
.home-arrival__facts dt { color: var(--a-fg-muted); }
.home-arrival__facts dd { text-align: right; }
.home-arrival__links { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 28px; }
.home-arrival__links .a-icon { width: 16px; height: 16px; }
.home-arrival__book { width: 100%; display: grid; gap: 18px; justify-items: start; margin-top: 8px; }
@media (min-width: 900px) {
    .home-arrival__media { grid-column: 1 / span 7; grid-row: 1; }
    .home-arrival__text { grid-column: 9 / span 4; grid-row: 1; }
}
</style>
