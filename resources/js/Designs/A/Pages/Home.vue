<script setup>
// Design A · Home. Same props as the classic Home (HomeController@index).
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import HeroSlider from '@/Designs/A/Components/HeroSlider.vue';
import BookingBar from '@/Designs/A/Components/BookingBar.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import Carousel from '@/Designs/A/Components/Carousel.vue';
import RoomCard from '@/Designs/A/Components/RoomCard.vue';
import ParallaxBanner from '@/Designs/A/Components/ParallaxBanner.vue';
import IconFeature from '@/Designs/A/Components/IconFeature.vue';
import ImageCard from '@/Designs/A/Components/ImageCard.vue';
import GalleryStrip from '@/Designs/A/Components/GalleryStrip.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { usePhotos, PHOTOS } from '@/Designs/A/lib/photos';
import { useCopy, formatNumber } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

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
const { ml, locale } = useLocale();
const site = useSite();
const photo = usePhotos();
const copy = useCopy();
const num = (n) => formatNumber(n, locale.value);
const hotel = computed(() => site.value.hotel || {});
const stayLine = computed(() => {
    const i = hotel.value.checkin_time || '14:00';
    const o = hotel.value.checkout_time || '11:00';
    return ml({ en: `Check-in from ${i}, check-out until ${o}`, mk: `Пријавување од ${i}, одјавување до ${o}`, sr: `Prijava od ${i}, odjava do ${o}`, tr: `Giriş: ${i} itibarıyla, çıkış: ${o} saatine kadar`, sq: `Check-in nga ${i}, check-out deri në ${o}` });
});

// Hero slides: 1 = the preloaded twilight exterior (config/designs.php → heroes.a.Home)
const slides = computed(() => [
    { path: PHOTOS.twilight.path, alt: ml(PHOTOS.twilight.alt), position: '42% 60%', caption: ml({ en: 'The hotel at dusk', mk: 'Хотелот во самрак', sr: 'Hotel u sumrak', tr: 'Alacakaranlıkta otel', sq: 'Hoteli në muzg' }) },
    { path: PHOTOS.presidentialLiving.path, alt: ml(PHOTOS.presidentialLiving.alt), position: '50% 55%', caption: ml({ en: 'Presidential Suite', mk: 'Претседателски апартман', sr: 'Predsednički apartman', tr: 'Başkanlık Süiti', sq: 'Suita Presidenciale' }) },
    { path: PHOTOS.spaLights.path, alt: ml(PHOTOS.spaLights.alt), position: '50% 60%', caption: ml({ en: 'Spa & indoor pool', mk: 'Спа и внатрешен базен', sr: 'Spa i unutrašnji bazen', tr: 'Spa ve kapalı havuz', sq: 'Spa dhe pishina e brendshme' }) },
    { path: PHOTOS.banquet.path, alt: ml(PHOTOS.banquet.alt), position: '50% 55%', caption: ml({ en: 'Banquet hall', mk: 'Банкетна сала', sr: 'Banket sala', tr: 'Ziyafet salonu', sq: 'Salla e banketeve' }) },
]);

const facilities = computed(() => [
    { icon: 'pool', title: ml({ en: 'Spa & indoor pool', mk: 'Спа и внатрешен базен', sr: 'Spa i unutrašnji bazen', tr: 'Spa ve kapalı havuz', sq: 'Spa dhe pishinë e brendshme' }), text: ml({ en: 'Sauna, hammam and massage', mk: 'Сауна, хамам и масажа', sr: 'Sauna, hamam i masaža', tr: 'Sauna, hamam ve masaj', sq: 'Saunë, hamam dhe masazh' }) },
    { icon: 'fitness', title: ml({ en: 'Fitness center', mk: 'Фитнес центар', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Qendër fitnesi' }), text: ml({ en: 'Cybex and Technogym equipment', mk: 'Опрема Cybex и Technogym', sr: 'Oprema Cybex i Technogym', tr: 'Cybex ve Technogym ekipmanları', sq: 'Pajisje Cybex dhe Technogym' }) },
    { icon: 'tennis', title: ml({ en: 'Tennis & sport', mk: 'Тенис и спорт', sr: 'Tenis i sport', tr: 'Tenis ve spor', sq: 'Tenis dhe sport' }), text: ml({ en: 'Tennis and basketball courts, football pitch', mk: 'Тениски и кошаркарски терени, фудбалско игралиште', sr: 'Teniski i košarkaški tereni, fudbalski teren', tr: 'Tenis ve basketbol sahaları, futbol sahası', sq: 'Fusha tenisi e basketbolli, fushë futbolli' }) },
    { icon: 'restaurant', title: ml({ en: 'Restaurant & terrace', mk: 'Ресторан и тераса', sr: 'Restoran i terasa', tr: 'Restoran ve teras', sq: 'Restorant dhe tarracë' }), text: ml({ en: 'À la carte and the tennis-court terrace', mk: 'А ла карт и терасата кај тениските терени', sr: 'À la carte i terasa kod teniskih terena', tr: 'À la carte ve tenis kortu terası', sq: 'À la carte dhe tarraca pranë fushave të tenisit' }) },
    { icon: 'congress', title: ml({ en: 'Congress center', mk: 'Конгресен центар', sr: 'Kongresni centar', tr: 'Kongre merkezi', sq: 'Qendër kongresesh' }), text: ml({ en: `Up to ${num(1500)} guests, a hall divisible into four`, mk: `До ${num(1500)} гости, сала делива на четири`, sr: `Do ${num(1500)} gostiju, sala deljiva na četiri`, tr: `${num(1500)} kişiye kadar, dörde bölünebilen salon`, sq: `Deri në ${num(1500)} të ftuar, sallë që ndahet në katër` }) },
    { icon: 'parking', title: ml({ en: 'Free private parking', mk: 'Бесплатен приватен паркинг', sr: 'Besplatan privatni parking', tr: 'Ücretsiz özel otopark', sq: 'Parking privat falas' }), text: ml({ en: 'For all hotel guests', mk: 'За сите гости на хотелот', sr: 'Za sve goste hotela', tr: 'Tüm otel misafirleri için', sq: 'Për të gjithë mysafirët e hotelit' }) },
    { icon: 'reception', title: ml({ en: '24/7 reception', mk: 'Рецепција 24/7', sr: 'Recepcija 24/7', tr: '7/24 resepsiyon', sq: 'Recepsion 24/7' }), text: stayLine.value },
    { icon: 'wifi', title: ml({ en: 'Free Wi-Fi', mk: 'Бесплатен Wi-Fi', sr: 'Besplatan Wi-Fi', tr: 'Ücretsiz Wi-Fi', sq: 'Wi-Fi falas' }), text: ml({ en: 'Throughout the hotel and in all rooms', mk: 'Низ целиот хотел и во сите соби', sr: 'U celom hotelu i u svim sobama', tr: 'Otelin her yerinde ve tüm odalarda', sq: 'Në të gjithë hotelin dhe në të gjitha dhomat' }) },
]);

const experiences = computed(() => [
    {
        key: 'terrace', href: '/restaurant', position: '50% 60%',
        label: ml({ en: 'Dining', mk: 'Ресторани', sr: 'Restorani', tr: 'Yeme-içme', sq: 'Gastronomi' }),
        title: ml({ en: 'Restaurant & terrace', mk: 'Ресторан и тераса', sr: 'Restoran i terasa', tr: 'Restoran ve teras', sq: 'Restorant dhe tarracë' }),
        text: ml({ en: 'À la carte dining and drinks on the terrace', mk: 'А ла карт мени и пијалаци на терасата', sr: 'À la carte jelovnik i pića na terasi', tr: 'À la carte menü ve terasta içecekler', sq: 'Menu à la carte dhe pije në tarracë' }),
    },
    {
        key: 'congress', href: '/congress-center', position: '50% 50%',
        label: ml({ en: 'Meetings', mk: 'Состаноци', sr: 'Sastanci', tr: 'Toplantılar', sq: 'Takime' }),
        title: t('nav.congress'),
        text: ml({ en: `Up to ${num(1500)} guests`, mk: `До ${num(1500)} гости`, sr: `Do ${num(1500)} gostiju`, tr: `${num(1500)} kişiye kadar`, sq: `Deri në ${num(1500)} të ftuar` }),
    },
    {
        key: 'banquet', href: '/celebrations', position: '55% 50%',
        label: ml({ en: 'Celebrations', mk: 'Прослави', sr: 'Proslave', tr: 'Kutlamalar', sq: 'Festime' }),
        title: ml({ en: 'Weddings & banquets', mk: 'Свадби и банкети', sr: 'Venčanja i banketi', tr: 'Düğünler ve ziyafetler', sq: 'Dasma dhe banketë' }),
        text: ml({ en: 'Up to 750 guests', mk: 'До 750 гости', sr: 'Do 750 gostiju', tr: '750 kişiye kadar', sq: 'Deri në 750 të ftuar' }),
    },
]);

const gallery = ['presidentialSalon', 'spaRelax', 'tennisCourts', 'executiveLounge', 'bedroomLight', 'tennisRacket', 'spaLoungers', 'presidentialStudy'];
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
        <HeroSlider
            :slides="slides"
            :label="ml({ en: 'Aleksandar Palace · Skopje', mk: 'Александар Палас · Скопје', sr: 'Aleksandar Palace · Skoplje', tr: 'Aleksandar Palace · Üsküp', sq: 'Aleksandar Palace · Shkup' })"
            :title="ml({ en: 'Elegant stays on the banks of the Vardar', mk: 'Елегантен престој на брегот на Вардар', sr: 'Elegantan boravak na obali Vardara', tr: 'Vardar kıyısında zarif bir konaklama', sq: 'Qëndrim elegant në brigjet e Vardarit' })"
            :text="ml({ en: `Rooms and suites, a spa with indoor pool and a congress center for up to ${num(1500)} guests in Skopje.`, mk: `Соби и апартмани, спа со внатрешен базен и конгресен центар за до ${num(1500)} гости во Скопје.`, sr: `Sobe i apartmani, spa sa unutrašnjim bazenom i kongresni centar za do ${num(1500)} gostiju u Skoplju.`, tr: `Odalar ve süitler, kapalı havuzlu spa ve ${num(1500)} kişiye kadar kongre merkezi Üsküp’te.`, sq: `Dhoma dhe suita, spa me pishinë të brendshme dhe qendër kongresesh për deri në ${num(1500)} të ftuar në Shkup.` })"
        />

        <BookingBar />

        <!-- Welcome -->
        <section class="a-section a-section--after-overlap a-bg-ivory" aria-labelledby="a-welcome-title">
            <div class="a-container">
                <div class="a-split a-welcome">
                    <div class="a-welcome__text" v-reveal>
                        <p class="a-label a-label--ruled">{{ ml({ en: 'Welcome', mk: 'Добредојдовте', sr: 'Dobrodošli', tr: 'Hoş geldiniz', sq: 'Mirë se vini' }) }}</p>
                        <h2 id="a-welcome-title" class="a-h2">{{ ml({ en: 'Classic hospitality beside the city park', mk: 'Класично гостопримство покрај градскиот парк', sr: 'Klasično gostoprimstvo pored gradskog parka', tr: 'Şehir parkının yanında klasik misafirperverlik', sq: 'Mikpritje klasike pranë parkut të qytetit' }) }}</h2>
                        <p class="a-lead" style="margin-top: 28px">{{ ml({
                            en: 'Aleksandar Palace stands on the right bank of the Vardar, next to the city park and about 3 km from the center of Skopje.',
                            mk: 'Александар Палас се наоѓа на десниот брег на Вардар, до градскиот парк и на околу 3 км од центарот на Скопје.',
                            sr: 'Aleksandar Palace se nalazi na desnoj obali Vardara, pored gradskog parka i oko 3 km od centra Skoplja.',
                            tr: 'Aleksandar Palace, Vardar’ın sağ kıyısında, şehir parkının yanında ve Üsküp merkezine yaklaşık 3 km uzaklıktadır.',
                            sq: 'Aleksandar Palace ndodhet në bregun e djathtë të Vardarit, pranë parkut të qytetit dhe rreth 3 km nga qendra e Shkupit.',
                        }) }}</p>
                        <p class="a-text" style="margin-top: 18px">{{ ml({
                            en: 'Inside are elegant rooms and suites, a spa with indoor pool, sauna and hammam, a restaurant with a terrace, tennis courts and a congress center where the main hall divides into four.',
                            mk: 'Внатре ве очекуваат елегантни соби и апартмани, спа со внатрешен базен, сауна и хамам, ресторан со тераса, тениски терени и конгресен центар чија главна сала се дели на четири.',
                            sr: 'Unutra vas čekaju elegantne sobe i apartmani, spa sa unutrašnjim bazenom, saunom i hamamom, restoran sa terasom, teniski tereni i kongresni centar čija se glavna sala deli na četiri.',
                            tr: 'İçeride sizi zarif odalar ve süitler, kapalı havuzlu, saunalı ve hamamlı bir spa, teraslı restoran, tenis kortları ve ana salonu dörde bölünebilen bir kongre merkezi bekliyor.',
                            sq: 'Brenda ju presin dhoma dhe suita elegante, spa me pishinë të brendshme, saunë dhe hamam, restorant me tarracë, fusha tenisi dhe qendër kongresesh, salla kryesore e së cilës ndahet në katër.',
                        }) }}</p>
                        <ul class="a-stats">
                            <li class="a-stat"><span class="a-stat__num">{{ num(1500) }}</span><span class="a-stat__label">{{ ml({ en: 'guests in the congress center', mk: 'гости во конгресниот центар', sr: 'gostiju u kongresnom centru', tr: 'kişilik kongre merkezi', sq: 'të ftuar në qendrën e kongreseve' }) }}</span></li>
                            <li class="a-stat"><span class="a-stat__num">750</span><span class="a-stat__label">{{ ml({ en: 'guests at banquets', mk: 'гости на банкети', sr: 'gostiju na banketima', tr: 'kişilik ziyafet', sq: 'të ftuar në banket' }) }}</span></li>
                            <li class="a-stat"><span class="a-stat__num">24/7</span><span class="a-stat__label">{{ ml({ en: 'reception', mk: 'рецепција', sr: 'recepcija', tr: 'resepsiyon', sq: 'recepsion' }) }}</span></li>
                        </ul>
                        <Button href="/about" variant="outline" arrow>{{ ml({ en: 'Discover the hotel', mk: 'Откријте го хотелот', sr: 'Upoznajte hotel', tr: 'Oteli keşfedin', sq: 'Zbuloni hotelin' }) }}</Button>
                    </div>
                    <div class="a-duo" v-reveal="2">
                        <div class="a-duo__large">
                            <img v-defer v-bind="photo('presidentialLounge', '(min-width: 1024px) 44vw, 82vw')" loading="lazy" decoding="async" style="object-position: 40% 50%">
                        </div>
                        <div class="a-duo__small">
                            <img v-defer v-bind="photo('headboard', '(min-width: 1024px) 25vw, 46vw')" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rooms & suites -->
        <section v-if="rooms.length" class="a-section a-bg-white" aria-labelledby="a-rooms-title">
            <div class="a-container">
                <Carousel :label="t('home.rooms_title')" item="room">
                    <template #head>
                        <SectionHeading
                            :label="ml({ en: 'Accommodation', mk: 'Сместување', sr: 'Smeštaj', tr: 'Konaklama', sq: 'Akomodimi' })"
                            :text="ml({ en: 'From a quiet single room to the Presidential Suite with its own salon and dining room.', mk: 'Од тивка еднокреветна соба до Претседателскиот апартман со сопствен салон и трпезарија.', sr: 'Od mirne jednokrevetne sobe do Predsedničkog apartmana sa sopstvenim salonom i trpezarijom.', tr: 'Sakin bir tek kişilik odadan kendi salonu ve yemek odası olan Başkanlık Süiti’ne.', sq: 'Nga një dhomë teke e qetë deri te Suita Presidenciale me sallon dhe dhomë ngrënieje të vetën.' })"
                            align="split"
                        >
                            <template #title><span id="a-rooms-title">{{ t('home.rooms_title') }}</span></template>
                        </SectionHeading>
                    </template>
                    <div v-for="(room, i) in rooms" :key="room.id" class="a-carousel__item" v-reveal="i < 3 ? i : 0">
                        <RoomCard :room="room" sizes="(min-width: 1024px) 400px, (min-width: 640px) 50vw, 84vw" />
                    </div>
                </Carousel>
                <p class="a-center" style="margin-top: 56px">
                    <Button href="/rooms" variant="outline" arrow>{{ t('home.view_all_rooms') }}</Button>
                </p>
            </div>
        </section>

        <!-- Spa banner -->
        <ParallaxBanner
            :image="photo('spaCascade', '100vw')"
            position="50% 60%"
            :label="ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' })"
            :title="ml({ en: 'Water, warmth and quiet', mk: 'Вода, топлина и тишина', sr: 'Voda, toplina i tišina', tr: 'Su, sıcaklık ve sessizlik', sq: 'Ujë, ngrohtësi dhe qetësi' })"
            :text="ml({ en: 'An indoor pool, sauna, hammam and massage treatments, together with a fully equipped fitness center.', mk: 'Внатрешен базен, сауна, хамам и масажи, заедно со целосно опремен фитнес центар.', sr: 'Unutrašnji bazen, sauna, hamam i masaže, uz potpuno opremljen fitnes centar.', tr: 'Kapalı havuz, sauna, hamam ve masajlar, tam donanımlı bir fitness merkeziyle birlikte.', sq: 'Pishinë e brendshme, saunë, hamam dhe masazhe, së bashku me një qendër fitnesi plotësisht të pajisur.' })"
        >
            <Button href="/amenities" variant="gold" arrow>{{ ml({ en: 'Discover the spa', mk: 'Откријте го спа центарот', sr: 'Otkrijte spa centar', tr: 'Spa’yı keşfedin', sq: 'Zbuloni spa-n' }) }}</Button>
            <Button href="/activities" variant="light">{{ ml({ en: 'Sport & fitness', mk: 'Спорт и фитнес', sr: 'Sport i fitnes', tr: 'Spor ve fitness', sq: 'Sport dhe fitnes' }) }}</Button>
        </ParallaxBanner>

        <!-- Facilities -->
        <section class="a-section a-bg-ivory" aria-labelledby="a-facilities-title">
            <div class="a-container">
                <SectionHeading
                    align="center"
                    :label="ml({ en: 'Hotel facilities', mk: 'Хотелски содржини', sr: 'Hotelski sadržaji', tr: 'Otel olanakları', sq: 'Lehtësitë e hotelit' })"
                >
                    <template #title><span id="a-facilities-title">{{ ml({ en: 'Facilities for every kind of stay', mk: 'Содржини за секој вид престој', sr: 'Sadržaji za svaku vrstu boravka', tr: 'Her tür konaklama için olanaklar', sq: 'Lehtësi për çdo lloj qëndrimi' }) }}</span></template>
                </SectionHeading>
                <ul class="a-facilities">
                    <li v-for="(f, i) in facilities" :key="f.icon" v-reveal="i % 4">
                        <IconFeature :icon="f.icon" :title="f.title" :text="f.text" />
                    </li>
                </ul>
            </div>
        </section>

        <!-- Experiences -->
        <section class="a-section a-bg-white a-exp-wrap" aria-labelledby="a-exp-title">
            <div class="a-container">
                <SectionHeading
                    align="split"
                    :label="ml({ en: 'Experiences', mk: 'Доживувања', sr: 'Doživljaji', tr: 'Deneyimler', sq: 'Përvoja' })"
                    :text="ml({ en: 'From dinner on the terrace to a congress or a wedding, our team takes care of every detail.', mk: 'Од вечера на терасата до конгрес или свадба, нашиот тим се грижи за секој детал.', sr: 'Od večere na terasi do kongresa ili venčanja, naš tim brine o svakom detalju.', tr: 'Terasta bir akşam yemeğinden kongreye ya da düğüne, ekibimiz her ayrıntıyla ilgilenir.', sq: 'Nga darka në tarracë deri te një kongres apo dasmë, ekipi ynë kujdeset për çdo detaj.' })"
                >
                    <template #title><span id="a-exp-title">{{ ml({ en: 'Dine, meet and celebrate', mk: 'Вечерајте, состанувајте се, славете', sr: 'Večerajte, sastajte se, slavite', tr: 'Yemek, toplantı ve kutlama', sq: 'Darkoni, takohuni, festoni' }) }}</span></template>
                </SectionHeading>
                <div class="a-exp">
                    <div v-for="(x, i) in experiences" :key="x.key" v-reveal="i">
                        <ImageCard
                            :image="photo(x.key, '(min-width: 900px) 33vw, 80vw')"
                            :position="x.position"
                            :label="x.label"
                            :title="x.title"
                            :text="x.text"
                            :href="x.href"
                            :link-label="copy.discover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery strip -->
        <section class="a-section a-bg-ivory" aria-label="Gallery">
            <div class="a-container">
                <GalleryStrip
                    :photos="gallery"
                    :label="t('nav.gallery')"
                    :title="ml({ en: 'A closer look', mk: 'Одблиску', sr: 'Izbliza', tr: 'Daha yakından', sq: 'Më nga afër' })"
                >
                    <template #actions>
                        <Button href="/gallery" variant="link" arrow>{{ ml({ en: 'View the gallery', mk: 'Погледнете ја галеријата', sr: 'Pogledajte galeriju', tr: 'Galeriyi görün', sq: 'Shikoni galerinë' }) }}</Button>
                    </template>
                </GalleryStrip>
            </div>
        </section>

        <!-- Location -->
        <section class="a-location" aria-labelledby="a-location-title">
            <div class="a-location__media">
                <img v-defer v-bind="photo('exteriorDay', '(min-width: 1024px) 58vw, 100vw')" loading="lazy" decoding="async">
            </div>
            <div class="a-location__panel" v-reveal>
                <SectionHeading tone="light" :label="ml({ en: 'Location', mk: 'Локација', sr: 'Lokacija', tr: 'Konum', sq: 'Vendndodhja' })">
                    <template #title><span id="a-location-title">{{ ml({ en: 'Beside the city park, 3 km from the center', mk: 'До градскиот парк, 3 км од центарот', sr: 'Pored gradskog parka, 3 km od centra', tr: 'Şehir parkının yanında, merkeze 3 km', sq: 'Pranë parkut të qytetit, 3 km nga qendra' }) }}</span></template>
                </SectionHeading>
                <ul class="a-location__list">
                    <li>
                        <IconFeature layout="inline" tone="light" icon="pin" :title="copy.address">
                            <template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                        </IconFeature>
                    </li>
                    <li v-if="site.contact?.phone">
                        <IconFeature layout="inline" tone="light" icon="phone" :title="copy.phone">
                            <a :href="site.contact.phone_href">{{ site.contact.phone }}</a> · {{ copy.reception247 }}
                        </IconFeature>
                    </li>
                    <li v-if="site.contact?.email">
                        <IconFeature layout="inline" tone="light" icon="mail" :title="copy.email">
                            <a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a>
                        </IconFeature>
                    </li>
                    <li>
                        <IconFeature layout="inline" tone="light" icon="clock" :title="`${copy.checkIn} / ${copy.checkOut}`">
                            {{ stayLine }}
                        </IconFeature>
                    </li>
                </ul>
                <div class="a-actions">
                    <Button v-if="site.contact?.map_url" :href="site.contact.map_url" variant="gold" external arrow>{{ copy.directions }}</Button>
                    <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
                </div>
            </div>
        </section>
    </Layout>
</template>
