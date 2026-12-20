<script setup>
// Home · a sequence of full-screen chapters: opening (spa pool, Ken Burns), a short statement,
// five photo chapters, the room slider, and a closing call over the hotel at twilight.
import { computed } from 'vue';
import Layout from '../Layout.vue';
import ScrollHint from '../Components/ScrollHint.vue';
import Chapter from '../Components/Chapter.vue';
import RoomSlider from '../Components/RoomSlider.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import StayPlanner from '../Components/StayPlanner.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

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

const heroImg = useHero();
const { t, ml, s, site, siteName, onlineBooking } = useB();

const sizes = computed(() => props.rooms.map((r) => Number(r.square_meters)).filter((n) => n > 0));
const sizeRange = computed(() => (sizes.value.length ? `${Math.min(...sizes.value)}\u2060–\u2060${Math.max(...sizes.value)}\u00a0m²` : ''));

const copy = computed(() => ({
    heroAlt: ml({ en: 'The indoor pool and water cascade in the hotel spa', mk: 'Затворениот базен со водопад во хотелскиот спа центар', sr: 'Zatvoreni bazen sa kaskadom u hotelskom spa centru', tr: 'Otel spa merkezindeki kapalı havuz ve su şelalesi', sq: 'Pishina e mbyllur me ujëvarë në spa-në e hotelit' }),
    heroLine: ml({ en: 'Beside the city park, on the banks of the Vardar.', mk: 'Покрај Градскиот парк, на брегот на Вардар.', sr: 'Pored Gradskog parka, na obali Vardara.', tr: 'Şehir Parkı\'nın yanında, Vardar kıyısında.', sq: 'Pranë Parkut të Qytetit, në bregun e Vardarit.' }),
    heroCaption: ml({ en: 'The spa · Indoor pool', mk: 'Спа · Затворен базен', sr: 'Spa · Zatvoreni bazen', tr: 'Spa · Kapalı havuz', sq: 'Spa · Pishinë e mbyllur' }),
    welcome: ml({ en: 'Welcome', mk: 'Добредојдовте', sr: 'Dobrodošli', tr: 'Hoş geldiniz', sq: 'Mirë se vini' }),
    statement: [
        ml({ en: 'Rooms, spa and sport,', mk: 'Соби, спа и спорт,', sr: 'Sobe, spa i sport,', tr: 'Odalar, spa ve spor,', sq: 'Dhoma, spa dhe sport,' }),
        ml({ en: 'beside Skopje’s city park', mk: 'покрај Градскиот парк во Скопје', sr: 'pored Gradskog parka u Skoplju', tr: 'Üsküp Şehir Parkı\'nın yanında', sq: 'pranë Parkut të Qytetit të Shkupit' }),
    ],
    intro: ml({
        en: 'On the right bank of the Vardar, about 3 km from the centre: rooms and suites, a spa with an indoor pool, tennis courts and a congress centre for up to 1,500 guests.',
        mk: 'На десниот брег на Вардар, околу 3 km од центарот: соби и апартмани, спа со затворен базен, тениски терени и конгресен центар за до 1.500 гости.',
        sr: 'Na desnoj obali Vardara, oko 3 km od centra: sobe i apartmani, spa sa zatvorenim bazenom, teniski tereni i kongresni centar za do 1.500 gostiju.',
        tr: 'Vardar\'ın sağ kıyısında, merkeze yaklaşık 3 km: odalar ve süitler, kapalı havuzlu spa, tenis kortları ve 1.500 kişilik kongre merkezi.',
        sq: 'Në bregun e djathtë të Vardarit, rreth 3 km nga qendra: dhoma dhe suita, spa me pishinë të mbyllur, fusha tenisi dhe qendër kongresesh për deri në 1.500 të ftuar.',
    }),
    sliderTitle: ml({ en: 'Choose your room', mk: 'Изберете соба', sr: 'Izaberite sobu', tr: 'Odanızı seçin', sq: 'Zgjidhni dhomën' }),
    closingTitle: ml({ en: 'Plan your stay', mk: 'Планирајте го престојот', sr: 'Isplanirajte boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin' }),
    closingAlt: ml({ en: 'Hotel Alexandar Palace lit at twilight', mk: 'Хотел Александар Палас осветлен во самрак', sr: 'Hotel Alexandar Palace osvetljen u sumrak', tr: 'Alacakaranlıkta ışıklandırılmış Alexandar Palace Otel', sq: 'Hotel Alexandar Palace i ndriçuar në muzg' }),
}));

const chapters = computed(() => [
    {
        image: 'img/library/suite-presidential-lounge.webp',
        alt: ml({ en: 'The lounge of the Presidential Suite, with a crystal chandelier', mk: 'Дневниот простор на Претседателскиот апартман со кристален лустер', sr: 'Salon Predsedničkog apartmana sa kristalnim lusterom', tr: 'Kristal avizeli Başkanlık Süiti salonu', sq: 'Salloni i Suitës Presidenciale me llambadar kristali' }),
        label: ml({ en: 'Stay', mk: 'Престој', sr: 'Boravak', tr: 'Konaklama', sq: 'Qëndrimi' }),
        title: t('nav.rooms'),
        text: ml({
            en: `From the Single Room to the Presidential Suite${sizeRange.value ? `, ${sizeRange.value}` : ''}.`,
            mk: `Од единечна соба до Претседателскиот апартман${sizeRange.value ? `, ${sizeRange.value}` : ''}.`,
            sr: `Od jednokrevetne sobe do Predsedničkog apartmana${sizeRange.value ? `, ${sizeRange.value}` : ''}.`,
            tr: `Tek kişilik odadan Başkanlık Süiti'ne${sizeRange.value ? `, ${sizeRange.value}` : ''}.`,
            sq: `Nga dhoma teke te Suita Presidenciale${sizeRange.value ? `, ${sizeRange.value}` : ''}.`,
        }),
        links: [{ href: '/rooms', label: t('home.view_all_rooms') }],
        align: 'left',
        position: '50% 50%',
        mobilePosition: '30% 50%',
    },
    {
        image: 'img/library/spa-pool-lights.webp',
        alt: ml({ en: 'The indoor pool under warm wall lights', mk: 'Затворениот базен под топли ѕидни светла', sr: 'Zatvoreni bazen pod toplim zidnim svetlima', tr: 'Sıcak duvar ışıkları altında kapalı havuz', sq: 'Pishina e mbyllur nën dritat e ngrohta të murit' }),
        label: ml({ en: 'Unwind', mk: 'Опуштање', sr: 'Opuštanje', tr: 'Rahatlama', sq: 'Çlodhje' }),
        title: ml({ en: 'Spa & Wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve Wellness', sq: 'Spa dhe mirëqenie' }),
        text: ml({ en: 'An indoor pool, sauna, hammam and massage, with a fitness studio alongside.', mk: 'Затворен базен, сауна, хамам и масажа, со фитнес центар веднаш до нив.', sr: 'Zatvoreni bazen, sauna, hamam i masaža, uz fitnes centar.', tr: 'Kapalı havuz, sauna, hamam ve masaj; hemen yanında fitness salonu.', sq: 'Pishinë e mbyllur, saunë, hamam dhe masazh, me palestër aty pranë.' }),
        links: [{ href: '/amenities', label: ml({ en: 'Discover the spa', mk: 'Откријте го спа центарот', sr: 'Otkrijte spa centar', tr: 'Spa\'yı keşfedin', sq: 'Zbuloni spa-në' }) }],
        align: 'center',
        position: '50% 60%',
        mobilePosition: '42% 50%',
    },
    {
        image: 'img/library/terrace-cocktail.webp',
        alt: ml({ en: 'A cocktail on a marble table on the terrace restaurant', mk: 'Коктел на мермерна маса во ресторанот со тераса', sr: 'Koktel na mermernom stolu u restoranu sa terasom', tr: 'Teras restoranında mermer masada bir kokteyl', sq: 'Një koktej mbi tryezë mermeri në restorantin me tarracë' }),
        label: ml({ en: 'Dine', mk: 'Гастрономија', sr: 'Gastronomija', tr: 'Lezzet', sq: 'Gastronomi' }),
        title: ml({ en: 'Restaurant & Terrace', mk: 'Ресторан и тераса', sr: 'Restoran i terasa', tr: 'Restoran ve Teras', sq: 'Restoranti dhe tarraca' }),
        text: ml({ en: 'À la carte dining indoors, and a terrace restaurant beside the tennis courts.', mk: 'А ла карт ресторан и ресторан со тераса покрај тениските терени.', sr: 'À la carte restoran i restoran sa terasom pored teniskih terena.', tr: 'À la carte restoran ve tenis kortlarının yanında teraslı restoran.', sq: 'Restorant à la carte dhe restorant me tarracë pranë fushave të tenisit.' }),
        links: [
            { href: '/restaurant', label: ml({ en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restoranti' }) },
            { href: '/tennis-restaurant', label: t('nav.tennis_restaurant') },
        ],
        align: 'split',
        position: '50% 50%',
        mobilePosition: '50% 62%',
    },
    {
        image: 'img/celebrations/celebrations-banner.webp',
        alt: ml({ en: 'The banquet hall set for a wedding', mk: 'Банкетната сала подготвена за свадба', sr: 'Banket sala postavljena za venčanje', tr: 'Düğün için hazırlanmış balo salonu', sq: 'Salla e banketeve e shtruar për një dasmë' }),
        label: ml({ en: 'Gather', mk: 'Средби', sr: 'Okupljanja', tr: 'Buluşmalar', sq: 'Takime' }),
        title: ml({ en: 'Meetings & Celebrations', mk: 'Конференции и прослави', sr: 'Konferencije i proslave', tr: 'Toplantılar ve Kutlamalar', sq: 'Takime dhe festime' }),
        text: ml({ en: 'A congress centre for up to 1,500 people, and banquets for up to 750 guests.', mk: 'Конгресен центар за до 1.500 луѓе и банкети за до 750 гости.', sr: 'Kongresni centar za do 1.500 ljudi i banketi za do 750 gostiju.', tr: '1.500 kişiye kadar kongre merkezi ve 750 misafire kadar ziyafetler.', sq: 'Qendër kongresesh për deri në 1.500 persona dhe bankete për deri në 750 të ftuar.' }),
        links: [
            { href: '/congress-center', label: t('nav.congress') },
            { href: '/celebrations', label: t('nav.celebrations') },
        ],
        align: 'center',
        position: '50% 50%',
        mobilePosition: '50% 50%',
    },
    {
        image: 'img/activities/teniszaweb.webp',
        alt: ml({ en: 'Grass tennis court with the mountains behind', mk: 'Тениски терен со трева и планините во позадина', sr: 'Teniski teren sa travom i planinama u pozadini', tr: 'Arkasında dağlar olan çim tenis kortu', sq: 'Fushë tenisi me bar dhe malet në sfond' }),
        label: ml({ en: 'Play', mk: 'Рекреација', sr: 'Rekreacija', tr: 'Rekreasyon', sq: 'Rekreacion' }),
        title: t('home.activities_sport'),
        text: ml({ en: 'Tennis courts, a basketball court and a football pitch within the hotel grounds.', mk: 'Тениски терени, кошаркарско игралиште и фудбалски терен во рамките на хотелот.', sr: 'Teniski tereni, košarkaški teren i fudbalski teren u okviru hotela.', tr: 'Otel arazisinde tenis kortları, basketbol sahası ve futbol sahası.', sq: 'Fusha tenisi, fushë basketbolli dhe fushë futbolli brenda hotelit.' }),
        links: [{ href: '/activities', label: t('nav.activities') }],
        align: 'right',
        position: '50% 62%',
        mobilePosition: '50% 60%',
    },
]);
</script>

<template>
    <Layout
        :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
        :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls"
        hide-booking-section header-intro
    >
        <!-- 1 · Opening -->
        <section class="b-hero" aria-labelledby="b-home-title" style="--b-pos: 50% 55%; --b-pos-m: 78% 50%">
            <div class="b-hero__media">
                <img v-bind="heroImg(asset('img/library/spa-pool-cascade.webp'))" :alt="copy.heroAlt" class="b-hero__img b-kenburns" decoding="async">
            </div>
            <div class="b-hero__shade" aria-hidden="true"></div>
            <div class="b-hero__content">
                <p class="b-label b-label--ink">{{ s.hotelSkopje }}</p>
                <h1 id="b-home-title" class="b-opening__title">
                    <span v-for="word in siteName.split(' ')" :key="word">{{ word }}</span>
                </h1>
                <span class="b-rule" aria-hidden="true"></span>
                <p class="b-hero__text">{{ copy.heroLine }}</p>
            </div>
            <p class="b-hero__caption" aria-hidden="true">{{ copy.heroCaption }}</p>
            <ScrollHint />
        </section>

        <!-- 2 · Introduction -->
        <section class="b-intro" aria-labelledby="b-intro-title">
            <div v-reveal class="b-container b-container--narrow b-stagger">
                <p class="b-label">{{ copy.welcome }}</p>
                <h2 id="b-intro-title" class="b-intro__statement" style="margin-top: 26px">
                    <span v-for="line in copy.statement" :key="line">{{ line }}</span>
                </h2>
                <span class="b-rule b-rule--center" aria-hidden="true" style="margin-block: 40px"></span>
                <p class="b-lead">{{ copy.intro }}</p>
            </div>
        </section>

        <!-- 3 · Chapters -->
        <Chapter v-for="chapter in chapters" :key="chapter.image" v-bind="chapter" />

        <!-- 4 · Rooms -->
        <RoomSlider :rooms="rooms" :label="t('nav.rooms')" :title="copy.sliderTitle" />

        <!-- 5 · Closing -->
        <ClosingCall image="img/library/hotel-twilight.webp" :alt="copy.closingAlt" :label="siteName" :title="copy.closingTitle" position="50% 50%" layout="frame">
            <template v-if="onlineBooking" #planner><StayPlanner id-prefix="home-plan" /></template>
            <div class="b-actions b-actions--center">
                <Button v-if="onlineBooking" href="/booking" variant="link">{{ s.bookStay }}</Button>
                <Button v-else href="/contacts" variant="sand">{{ s.sendEnquiry }}</Button>
                <Button href="/rooms" variant="link">{{ t('nav.rooms') }}</Button>
            </div>
        </ClosingCall>
    </Layout>
</template>
