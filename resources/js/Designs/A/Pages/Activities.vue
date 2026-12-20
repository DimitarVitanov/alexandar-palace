<script setup>
// Design A · Activities (sport + spa). Same props as classic Activities (ActivitiesController@index)
// and the same court booking: GET /activities/available-slots, POST /activities/book, same fields,
// time-based pricing from @/utils/courtPricing. Split hero: the sport photo is the server-preloaded
// LCP image at "(max-width: 768px) 100vw, 50vw" (App\Support\HeroImage).
import { ref, computed, nextTick, watch, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '@/Designs/A/Layout.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import ImageCard from '@/Designs/A/Components/ImageCard.vue';
import GalleryStrip from '@/Designs/A/Components/GalleryStrip.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Field from '@/Designs/A/Components/Field.vue';
import Alert from '@/Designs/A/Components/Alert.vue';
import Button from '@/Designs/A/Components/Button.vue';
import Icon from '@/Designs/A/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { usePhotos, PHOTOS } from '@/Designs/A/lib/photos';
import { useCopy, formatDate } from '@/Designs/A/lib/copy';
import { img, useHeroImage } from '@/Designs/A/lib/media';
import { vReveal } from '@/Designs/A/lib/reveal';
import { calculatePrice, getPriceOption, toMinutes, toTime } from '@/utils/courtPricing';

const props = defineProps({
    seo: { type: Object, default: () => ({}) },
    courts: { type: Object, default: () => ({}) },
});

const { t } = useI18n();
const page = usePage();
const { locale, ml } = useLocale();
const site = useSite();
const photo = usePhotos();
const copy = useCopy();
const hero = useHeroImage();

// i18n strings are stored in Title Case; show them in sentence case like the rest of the design
const sentence = (text) => (text ? text.charAt(0) + text.slice(1).toLocaleLowerCase(locale.value) : '');

// ---------------------------------------------------------------- hero & tabs
const HERO_SIZES = '(max-width: 768px) 100vw, 50vw';
const sportHero = computed(() => hero('img/activities/teniszaweb.webp', HERO_SIZES));
const spaHero = computed(() => img(PHOTOS.spaCascade.path, HERO_SIZES));

const activeTab = ref('sport');
const tabsEl = ref(null);
const scrollToEl = (el) => {
    if (!el) return;
    const header = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--a-header-h'), 10) || 80;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - header - 16, behavior: reduce ? 'auto' : 'smooth' });
};
const select = (tab, scroll = false) => {
    activeTab.value = tab;
    if (scroll) nextTick(() => scrollToEl(tabsEl.value));
};
const onTabKey = (e) => {
    if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
    e.preventDefault();
    const next = activeTab.value === 'sport' ? 'spa' : 'sport';
    select(e.key === 'Home' ? 'sport' : e.key === 'End' ? 'spa' : next);
    nextTick(() => document.getElementById(`a-act-tab-${activeTab.value}`)?.focus());
};
const goToBooking = () => {
    activeTab.value = 'sport';
    nextTick(() => scrollToEl(document.getElementById('book-court')));
};
onMounted(() => {
    // /activities#spa opens the spa tab; #book-court jumps to the booking form
    const hash = window.location.hash;
    if (hash === '#spa') activeTab.value = 'spa';
    if (hash === '#book-court') setTimeout(goToBooking, 300);
});

// ---------------------------------------------------------------- court booking (as classic)
const successAlert = ref(null);

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    name: '',
    email: '',
    phone: '',
    booking_date: '',
    start_time: '',
    end_time: '',
    court_type: 'tennis',
    court_number: 1,
    price_option: props.courts?.tennis?.[0]?.price_options?.[0]?.key ?? null,
    players: 2,
    message: '',
});

const availableSlots = ref([]);
const loadingSlots = ref(false);

// Courts of the selected type
const courtsForType = computed(() => {
    if (!props.courts || !form.court_type) return [];
    return props.courts[form.court_type] || [];
});

const selectedCourt = computed(() => courtsForType.value.find((c) => c.court_number === form.court_number) || null);
const priceOptions = computed(() => selectedCourt.value?.price_options || []);
const selectedOption = computed(() => getPriceOption(selectedCourt.value, form.price_option));

// Court number follows the court type, the pricing option follows the court
watch(() => form.court_type, () => {
    const courts = courtsForType.value;
    if (courts.length > 0) {
        form.court_number = courts[0].court_number;
    }
});

watch(selectedCourt, () => {
    form.price_option = priceOptions.value[0]?.key ?? null;
});

// Court type, court, option or date changed: reset the time and fetch the free slots
watch([() => form.court_type, () => form.court_number, () => form.price_option, () => form.booking_date], async () => {
    form.start_time = '';
    form.end_time = '';
    if (form.court_type && form.court_number && form.booking_date) {
        await fetchAvailableSlots();
    } else {
        availableSlots.value = [];
    }
});

const fetchAvailableSlots = async () => {
    loadingSlots.value = true;
    try {
        const params = new URLSearchParams({
            court_type: form.court_type,
            court_number: form.court_number,
            date: form.booking_date,
        });
        if (form.price_option) params.set('price_option', form.price_option);
        const response = await fetch(`/activities/available-slots?${params}`);
        const data = await response.json();
        availableSlots.value = data.slots || [];
    } catch (error) {
        console.error('Failed to fetch slots:', error);
        availableSlots.value = [];
    }
    loadingSlots.value = false;
};

const slotDuration = computed(() => selectedCourt.value?.slot_duration || 60);

// End times reachable from the selected start without crossing an unavailable hour
const endTimeOptions = computed(() => {
    if (!form.start_time) return [];
    const options = [];
    let from = toMinutes(form.start_time);
    while (availableSlots.value.includes(toTime(from))) {
        from += slotDuration.value;
        options.push(toTime(from));
    }
    return options;
});

const selectTimeSlot = (slot) => {
    form.start_time = slot;
    form.end_time = endTimeOptions.value[0] || '';
};

const price = computed(() => calculatePrice(selectedOption.value, form.start_time, form.end_time));

const formatPrice = (amount) => {
    const value = Number(amount).toLocaleString('de-DE', { maximumFractionDigits: 2 });
    return ml({ en: `${value} MKD`, mk: `${value} ден.`, sr: `${value} MKD`, tr: `${value} MKD`, sq: `${value} MKD` });
};

// Hourly rates of the selected court/option, e.g. "until 15:00 · 400 / until 19:00 · 500 / after 19:00 · 600"
const rateList = computed(() => {
    const bands = selectedOption.value?.bands || [];
    return bands.map((band, index) => {
        let label = '';
        if (band.until) {
            label = ml({ en: `until ${band.until}`, mk: `до ${band.until}`, sr: `do ${band.until}`, tr: `${band.until}'e kadar`, sq: `deri në ${band.until}` });
        } else if (index > 0) {
            const after = bands[index - 1].until;
            label = ml({ en: `after ${after}`, mk: `по ${after}`, sr: `posle ${after}`, tr: `${after}'den sonra`, sq: `pas ${after}` });
        }
        return { label, price: formatPrice(band.price) };
    });
});

const submitBooking = () => {
    form.post('/activities/book', {
        // as classic (back to the top, then the success notice scrolls into view), but stay put on errors
        preserveScroll: (next) => Object.keys(next.props.errors || {}).length > 0,
        onSuccess: () => {
            form.reset();
            nextTick(() => {
                if (successAlert.value) {
                    successAlert.value.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        },
    });
};

const successMessage = computed(() => page.props.flash?.success);
const hasErrors = computed(() => Object.keys(form.errors).length > 0);
const today = new Date().toISOString().split('T')[0];

const courtName = (court) => ml(court.name_translations) || court.name || ml({ en: `Court #${court.court_number}`, mk: `Терен бр. ${court.court_number}`, sr: `Teren br. ${court.court_number}`, tr: `Kort #${court.court_number}`, sq: `Fusha nr. ${court.court_number}` });
const typeLabels = computed(() => ({
    tennis: ml({ en: 'Tennis court', mk: 'Тениски терен', sr: 'Teniski teren', tr: 'Tenis kortu', sq: 'Fushë tenisi' }),
    basketball: ml({ en: 'Basketball court', mk: 'Кошаркарски терен', sr: 'Košarkaški teren', tr: 'Basketbol sahası', sq: 'Fushë basketbolli' }),
    football: ml({ en: 'Football pitch', mk: 'Фудбалско игралиште', sr: 'Fudbalski teren', tr: 'Futbol sahası', sq: 'Fushë futbolli' }),
}));
const summaryCourt = computed(() => (selectedCourt.value ? courtName(selectedCourt.value) : typeLabels.value[form.court_type]));
const summaryOption = computed(() => (priceOptions.value.length > 1 && selectedOption.value ? ml(selectedOption.value.label) : ''));

// ---------------------------------------------------------------- content
const hours = computed(() => ({
    courts: site.value.hours?.sport_courts || '08:00 – 22:00',
    fitnessWeek: site.value.hours?.fitness_weekdays || '06:30 – 22:00',
    fitnessWeekend: site.value.hours?.fitness_weekends || '09:00 – 20:00',
    spaWeek: site.value.hours?.spa_weekdays || '06:00 – 22:00',
    spaWeekend: site.value.hours?.spa_weekends || '09:00 – 20:00',
}));
const days = computed(() => ({
    every: ml({ en: 'Every day', mk: 'Секој ден', sr: 'Svakog dana', tr: 'Her gün', sq: 'Çdo ditë' }),
    week: ml({ en: 'Monday – Friday', mk: 'Понеделник – петок', sr: 'Ponedeljak – petak', tr: 'Pazartesi – Cuma', sq: 'E hënë – e premte' }),
    weekend: ml({ en: 'Saturday – Sunday', mk: 'Сабота – недела', sr: 'Subota – nedelja', tr: 'Cumartesi – Pazar', sq: 'E shtunë – e diel' }),
}));

const courtCards = computed(() => [
    {
        key: 'tennisRacket', position: '50% 62%',
        title: ml({ en: 'Tennis', mk: 'Тенис', sr: 'Tenis', tr: 'Tenis', sq: 'Tenis' }),
        text: ml({ en: '4 Plexicushion courts and 1 court with artificial grass', mk: '4 терени со Plexicushion подлога и 1 терен со вештачка трева', sr: '4 terena sa Plexicushion podlogom i 1 teren sa veštačkom travom', tr: '4 Plexicushion kort ve 1 suni çim kort', sq: '4 fusha Plexicushion dhe 1 fushë me bar artificial' }),
    },
    {
        key: 'basketball', position: '50% 55%',
        title: ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }),
        text: ml({ en: '2 basket courts and 1 basketball court', mk: '2 терени за баскет и 1 кошаркарски терен', sr: '2 terena za basket i 1 košarkaški teren', tr: '2 basket sahası ve 1 basketbol sahası', sq: '2 fusha basketi dhe 1 fushë basketbolli' }),
    },
    {
        key: 'football', position: '50% 60%',
        title: ml({ en: 'Football', mk: 'Фудбал', sr: 'Fudbal', tr: 'Futbol', sq: 'Futboll' }),
        text: ml({ en: 'A football pitch for team games', mk: 'Фудбалско игралиште за екипни игри', sr: 'Fudbalski teren za ekipne igre', tr: 'Takım oyunları için futbol sahası', sq: 'Fushë futbolli për lojëra ekipore' }),
    },
]);

// Small fitness photos (440 × 550): never shown wider than their own size
const GYM = {
    main: { path: 'img/activities/Fitness3-440x550.webp', alt: { en: 'Strength machines in the fitness center', mk: 'Справи за сила во фитнес центарот', sr: 'Sprave za snagu u fitnes centru', tr: 'Fitness merkezinde kuvvet aletleri', sq: 'Pajisje force në qendrën e fitnesit' } },
    side: { path: 'img/activities/Fitness2-440x550.webp', alt: { en: 'Cardio area of the fitness center', mk: 'Кардио зоната во фитнес центарот', sr: 'Kardio zona fitnes centra', tr: 'Fitness merkezinin kardiyo alanı', sq: 'Zona kardio e qendrës së fitnesit' } },
    row: [
        { path: 'img/activities/slika-9-440x550.webp', alt: { en: 'Cross trainers', mk: 'Елиптични тренажери', sr: 'Eliptični trenažeri', tr: 'Eliptik bisikletler', sq: 'Trajnues eliptikë' } },
        { path: 'img/activities/slika-10-440x550.webp', alt: { en: 'Strength training station', mk: 'Справа за тренинг со тегови', sr: 'Sprava za trening snage', tr: 'Kuvvet antrenmanı istasyonu', sq: 'Stacion stërvitjeje force' } },
        { path: 'img/activities/image00003-440x550.webp', alt: { en: 'Training room with mirrors', mk: 'Сала за вежбање со огледала', sr: 'Sala za vežbanje sa ogledalima', tr: 'Aynalı antrenman salonu', sq: 'Sallë stërvitjeje me pasqyra' } },
    ],
};
const gymImg = (p) => ({ src: `/assets/paradise/${p.path}`, alt: ml(p.alt), width: 440, height: 550 });

const sportFeatures = [
    { icon: 'user', key: 'personal_instructor' },
    { icon: 'heart', key: 'cardio_equipment' },
    { icon: 'fitness', key: 'strength_training' },
    { icon: 'area', key: 'stretching_room' },
    { icon: 'leaf', key: 'supervised_nutrition' },
    { icon: 'calendar', key: 'exercise_program' },
    { icon: 'capsule', key: 'food_supplements' },
    { icon: 'cup', key: 'juice_coffee_bar' },
    { icon: 'key', key: 'locker_facilities' },
    { icon: 'steam', key: 'sauna' },
    { icon: 'massage', key: 'massage' },
];

const spaFeatures = computed(() => [
    { icon: 'pool', title: ml({ en: 'Indoor pool', mk: 'Внатрешен базен', sr: 'Unutrašnji bazen', tr: 'Kapalı havuz', sq: 'Pishinë e brendshme' }) },
    { icon: 'steam', title: ml({ en: 'Sauna', mk: 'Сауна', sr: 'Sauna', tr: 'Sauna', sq: 'Saunë' }) },
    { icon: 'bath', title: ml({ en: 'Hammam', mk: 'Хамам', sr: 'Hamam', tr: 'Hamam', sq: 'Hamam' }) },
    { icon: 'massage', title: ml({ en: 'Massage', mk: 'Масажа', sr: 'Masaža', tr: 'Masaj', sq: 'Masazh' }) },
]);

const treatments = computed(() => [
    { icon: 'bath', title: t('activities.hammam'), text: t('activities.hammam_desc') },
    { icon: 'massage', title: sentence(t('activities.classical_massages')), text: t('activities.massages_desc') },
    { icon: 'flower', title: sentence(t('activities.facial_body')), text: t('activities.treatments_desc') },
]);

const spaGallery = ['spaLights', 'spaRelax', 'spaWide', 'spaLoungers', 'spaCascade'];
</script>

<template>
    <Layout
        :title="seo?.title || t('activities.page_title')"
        :description="seo?.description"
        :keywords="seo?.keywords"
        :image="seo?.image"
        :canonical="seo?.canonical"
        :schema="seo?.schema"
        :alternate-urls="seo?.alternateUrls"
    >
        <!-- Split hero: sport | spa -->
        <section class="a-hero a-hero--page a-hero--tall a-act-hero" aria-labelledby="a-act-title">
            <div class="a-hero__media a-act-split">
                <div class="a-act-split__half" :class="{ 'is-active': activeTab === 'sport' }" @click="select('sport', true)">
                    <div class="a-act-split__frame">
                        <img class="a-act-split__img" v-bind="sportHero" :alt="ml(PHOTOS.tennisCourts.alt)" width="1707" height="2560" decoding="async" style="object-position: 50% 58%">
                    </div>
                </div>
                <div class="a-act-split__half" :class="{ 'is-active': activeTab === 'spa' }" @click="select('spa', true)">
                    <div class="a-act-split__frame">
                        <img class="a-act-split__img" v-bind="spaHero" :alt="ml(PHOTOS.spaCascade.alt)" width="2400" height="1600" decoding="async" style="object-position: 62% 50%">
                    </div>
                </div>
            </div>
            <div class="a-hero__shade a-act-hero__shade" aria-hidden="true"></div>
            <div class="a-hero__content">
                <nav class="a-crumbs" aria-label="Breadcrumb">
                    <ol>
                        <li><Link href="/">{{ copy.home }}</Link></li>
                        <li><span aria-current="page">{{ t('nav.activities') }}</span></li>
                    </ol>
                </nav>
                <p class="a-label a-label--light a-label--ruled a-hero__label">{{ ml({ en: 'Courts · Fitness · Spa', mk: 'Терени · Фитнес · Спа', sr: 'Tereni · Fitnes · Spa', tr: 'Kortlar · Fitness · Spa', sq: 'Fusha · Fitnes · Spa' }) }}</p>
                <h1 id="a-act-title" class="a-hero__title">{{ ml({ en: 'Sport & wellness', mk: 'Спорт и велнес', sr: 'Sport i velnes', tr: 'Spor ve wellness', sq: 'Sport dhe mirëqenie' }) }}</h1>
                <p class="a-hero__text">{{ ml({
                    en: 'Tennis, basketball and football courts, a fitness center and a spa with indoor pool, sauna and hammam.',
                    mk: 'Тениски, кошаркарски и фудбалски терени, фитнес центар и спа со внатрешен базен, сауна и хамам.',
                    sr: 'Teniski, košarkaški i fudbalski tereni, fitnes centar i spa sa unutrašnjim bazenom, saunom i hamamom.',
                    tr: 'Tenis, basketbol ve futbol sahaları, fitness merkezi ve kapalı havuzlu, saunalı ve hamamlı spa.',
                    sq: 'Fusha tenisi, basketbolli dhe futbolli, qendër fitnesi dhe spa me pishinë të brendshme, saunë dhe hamam.',
                }) }}</p>
            </div>
        </section>

        <!-- Tabs (overlap the hero) -->
        <div ref="tabsEl" class="a-overlap a-act-tabwrap">
            <div class="a-container">
                <div class="a-act-tabs" role="tablist" :aria-label="t('nav.activities')" @keydown="onTabKey">
                    <button
                        id="a-act-tab-sport" type="button" role="tab" class="a-act-tabs__tab"
                        :class="{ 'is-active': activeTab === 'sport' }" :aria-selected="activeTab === 'sport'" aria-controls="a-act-panel-sport"
                        :tabindex="activeTab === 'sport' ? 0 : -1" @click="select('sport')"
                    >
                        <Icon name="tennis" :size="34" :stroke="1.15" class="a-act-tabs__icon" />
                        <span class="a-act-tabs__text">
                            <strong>{{ ml({ en: 'Sport & fitness', mk: 'Спорт и фитнес', sr: 'Sport i fitnes', tr: 'Spor ve fitness', sq: 'Sport dhe fitnes' }) }}</strong>
                            <small>{{ ml({ en: 'Courts, gym and court booking', mk: 'Терени, теретана и резервации', sr: 'Tereni, teretana i rezervacije', tr: 'Kortlar, spor salonu, rezervasyon', sq: 'Fusha, palestër dhe rezervime' }) }}</small>
                        </span>
                    </button>
                    <button
                        id="a-act-tab-spa" type="button" role="tab" class="a-act-tabs__tab"
                        :class="{ 'is-active': activeTab === 'spa' }" :aria-selected="activeTab === 'spa'" aria-controls="a-act-panel-spa"
                        :tabindex="activeTab === 'spa' ? 0 : -1" @click="select('spa')"
                    >
                        <Icon name="spa" :size="34" :stroke="1.15" class="a-act-tabs__icon" />
                        <span class="a-act-tabs__text">
                            <strong>{{ ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' }) }}</strong>
                            <small>{{ ml({ en: 'Pool, sauna, hammam, massage', mk: 'Базен, сауна, хамам, масажа', sr: 'Bazen, sauna, hamam, masaža', tr: 'Havuz, sauna, hamam, masaj', sq: 'Pishinë, saunë, hamam, masazh' }) }}</small>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================================ SPORT -->
        <div v-show="activeTab === 'sport'" id="a-act-panel-sport" class="a-act-panel" role="tabpanel" aria-labelledby="a-act-tab-sport">
            <!-- Courts intro + hours -->
            <section class="a-section a-section--after-overlap a-bg-ivory" aria-labelledby="a-courts-title">
                <div class="a-container">
                    <div class="a-split a-split--wide">
                        <div v-reveal>
                            <p class="a-label">{{ t('activities.tennis_club') }}</p>
                            <h2 id="a-courts-title" class="a-h2">{{ ml({ en: 'Open-air courts beside the hotel', mk: 'Терени на отворено, веднаш до хотелот', sr: 'Tereni na otvorenom, odmah pored hotela', tr: 'Otelin hemen yanında açık hava kortları', sq: 'Fusha në ajër të hapur, pranë hotelit' }) }}</h2>
                            <p class="a-lead" style="margin-top: 28px">{{ t('activities.courts_desc') }}</p>
                            <p class="a-text" style="margin-top: 18px">{{ t('activities.courts_desc2') }}</p>
                            <p class="a-text">{{ t('activities.courts_desc3') }}</p>
                            <div class="a-actions" style="margin-top: 40px">
                                <Button variant="gold" arrow @click="goToBooking">{{ sentence(t('activities.book_court')) }}</Button>
                                <Button href="/tennis-restaurant" variant="link" arrow>{{ t('nav.tennis_restaurant') }}</Button>
                            </div>
                        </div>
                        <aside class="a-aside" v-reveal="1" aria-labelledby="a-hours-title">
                            <p class="a-label a-label--light">{{ ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari i punës' }) }}</p>
                            <h3 id="a-hours-title" class="a-aside__title">{{ ml({ en: 'Courts & fitness', mk: 'Терени и фитнес', sr: 'Tereni i fitnes', tr: 'Kortlar ve fitness', sq: 'Fushat dhe fitnesi' }) }}</h3>
                            <ul class="a-aside__list a-act-hourlist">
                                <li><span><b>{{ ml({ en: 'Courts', mk: 'Терени', sr: 'Tereni', tr: 'Kortlar', sq: 'Fushat' }) }}</b>{{ days.every }}</span><strong>{{ hours.courts }}</strong></li>
                                <li><span><b>{{ ml({ en: 'Fitness', mk: 'Фитнес', sr: 'Fitnes', tr: 'Fitness', sq: 'Fitnes' }) }}</b>{{ days.week }}</span><strong>{{ hours.fitnessWeek }}</strong></li>
                                <li><span><b>{{ ml({ en: 'Fitness', mk: 'Фитнес', sr: 'Fitnes', tr: 'Fitness', sq: 'Fitnes' }) }}</b>{{ days.weekend }}</span><strong>{{ hours.fitnessWeekend }}</strong></li>
                            </ul>
                            <Button variant="gold" block arrow @click="goToBooking">{{ sentence(t('activities.book_court')) }}</Button>
                            <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="a-aside__phone"><Icon name="phone" :size="20" :stroke="1.3" />{{ site.contact.phone }}</a>
                        </aside>
                    </div>
                </div>
            </section>

            <!-- The courts -->
            <section class="a-section a-bg-white" aria-labelledby="a-courtcards-title">
                <div class="a-container">
                    <SectionHeading
                        align="split"
                        :label="ml({ en: 'The courts', mk: 'Терените', sr: 'Tereni', tr: 'Kortlar', sq: 'Fushat' })"
                        :text="ml({ en: 'Choose a court, a date and an hour, and send your booking request online.', mk: 'Изберете терен, датум и час и испратете барање за резервација онлајн.', sr: 'Izaberite teren, datum i sat i pošaljite zahtev za rezervaciju onlajn.', tr: 'Bir kort, tarih ve saat seçin, rezervasyon talebinizi online gönderin.', sq: 'Zgjidhni fushën, datën dhe orën dhe dërgoni kërkesën për rezervim online.' })"
                    >
                        <template #title><span id="a-courtcards-title">{{ ml({ en: 'Tennis, basketball and football', mk: 'Тенис, кошарка и фудбал', sr: 'Tenis, košarka i fudbal', tr: 'Tenis, basketbol ve futbol', sq: 'Tenis, basketboll dhe futboll' }) }}</span></template>
                    </SectionHeading>
                    <div class="a-exp">
                        <div v-for="(c, i) in courtCards" :key="c.key" v-reveal="i">
                            <ImageCard :image="photo(c.key, '(min-width: 900px) 33vw, 80vw')" :position="c.position" :title="c.title" :text="c.text" />
                        </div>
                    </div>
                    <p class="a-center" style="margin-top: 56px">
                        <Button variant="outline" arrow @click="goToBooking">{{ sentence(t('activities.book_court')) }}</Button>
                    </p>
                </div>
            </section>

            <!-- Fitness -->
            <section class="a-section a-bg-ivory" aria-labelledby="a-fitness-title">
                <div class="a-container">
                    <div class="a-split a-split--even">
                        <div class="a-act-gym" v-reveal>
                            <div class="a-act-gym__main"><img v-defer v-bind="gymImg(GYM.main)" loading="lazy" decoding="async"></div>
                            <div class="a-act-gym__side"><img v-defer v-bind="gymImg(GYM.side)" loading="lazy" decoding="async"></div>
                        </div>
                        <div v-reveal="1">
                            <p class="a-label">{{ t('activities.fitness_title') }}</p>
                            <h2 id="a-fitness-title" class="a-h2">{{ ml({ en: 'Train with Cybex and Technogym', mk: 'Тренирајте со Cybex и Technogym', sr: 'Trenirajte uz Cybex i Technogym', tr: 'Cybex ve Technogym ile antrenman', sq: 'Stërvituni me Cybex dhe Technogym' }) }}</h2>
                            <p class="a-lead" style="margin-top: 28px">{{ t('activities.fitness_desc') }}</p>
                            <p class="a-text" style="margin-top: 18px">{{ t('activities.fitness_desc2') }}</p>
                            <dl class="a-act-hours">
                                <div><dt>{{ days.week }}</dt><dd>{{ hours.fitnessWeek }}</dd></div>
                                <div><dt>{{ days.weekend }}</dt><dd>{{ hours.fitnessWeekend }}</dd></div>
                            </dl>
                        </div>
                    </div>
                </div>
            </section>

            <!-- What we offer -->
            <section class="a-section a-bg-white" aria-labelledby="a-offer-title">
                <div class="a-container">
                    <SectionHeading align="center" :label="t('activities.what_we_offer')">
                        <template #title><span id="a-offer-title">{{ ml({ en: 'In the fitness center', mk: 'Во фитнес центарот', sr: 'U fitnes centru', tr: 'Fitness merkezinde', sq: 'Në qendrën e fitnesit' }) }}</span></template>
                    </SectionHeading>
                    <div class="a-act-showcase">
                        <figure v-for="(p, i) in GYM.row" :key="p.path" v-reveal="i">
                            <img v-defer v-bind="gymImg(p)" loading="lazy" decoding="async">
                        </figure>
                    </div>
                    <ul class="a-amenities a-act-offer">
                        <li v-for="(f, i) in sportFeatures" :key="f.key" v-reveal="i % 4"><Icon :name="f.icon" :size="24" :stroke="1.2" />{{ sentence(t(`activities.${f.key}`)) }}</li>
                    </ul>
                </div>
            </section>

            <!-- Court booking -->
            <section id="book-court" class="a-section a-bg-navy a-act-book" aria-labelledby="a-book-title">
                <div class="a-container">
                    <SectionHeading align="center" tone="light" :label="copy.reservations" :text="t('activities.book_court_desc')">
                        <template #title><span id="a-book-title">{{ sentence(t('activities.book_court')) }}</span></template>
                    </SectionHeading>

                    <div class="a-act-book__panel">
                        <div v-if="successMessage" ref="successAlert" class="a-act-book__ok">
                            <Alert tone="success">{{ successMessage }}</Alert>
                        </div>

                        <div class="a-act-book__grid">
                            <form id="a-court-form" class="a-act-book__form" @submit.prevent="submitBooking">
                                <Honeypot v-model="form.website" />

                                <!-- 01 court -->
                                <div class="a-act-step" role="group" aria-labelledby="a-step-1">
                                    <h3 id="a-step-1" class="a-act-step__title"><span>01</span>{{ ml({ en: 'Court', mk: 'Терен', sr: 'Teren', tr: 'Kort', sq: 'Fusha' }) }}</h3>
                                    <div class="a-form-grid">
                                        <Field id="booking-field-4" :label="`${t('activities.court_type')} *`" :error="form.errors.court_type">
                                            <div class="a-select">
                                                <select id="booking-field-4" v-model="form.court_type" required>
                                                    <option value="tennis">{{ typeLabels.tennis }}</option>
                                                    <option value="basketball">{{ typeLabels.basketball }}</option>
                                                    <option value="football">{{ typeLabels.football }}</option>
                                                </select>
                                            </div>
                                        </Field>
                                        <Field v-if="courtsForType.length > 1" id="booking-field-5" :label="`${ml({ en: 'Select court', mk: 'Изберете терен', sr: 'Izaberite teren', tr: 'Kort seçin', sq: 'Zgjidhni fushën' })} *`" :error="form.errors.court_number">
                                            <div class="a-select">
                                                <select id="booking-field-5" v-model="form.court_number" required>
                                                    <option v-for="court in courtsForType" :key="court.id" :value="court.court_number">{{ courtName(court) }}</option>
                                                </select>
                                            </div>
                                        </Field>
                                        <Field v-if="priceOptions.length > 1" id="booking-field-6" :label="`${ml({ en: 'Option', mk: 'Опција', sr: 'Opcija', tr: 'Seçenek', sq: 'Opsioni' })} *`">
                                            <div class="a-select">
                                                <select id="booking-field-6" v-model="form.price_option" required>
                                                    <option v-for="option in priceOptions" :key="option.key" :value="option.key">{{ ml(option.label) }}</option>
                                                </select>
                                            </div>
                                        </Field>
                                    </div>
                                    <p v-if="courtsForType.length <= 1 && form.errors.court_number" class="a-field__error" role="alert">{{ form.errors.court_number }}</p>
                                    <div v-if="rateList.length" class="a-act-rates">
                                        <span class="a-act-rates__label"><Icon name="clock" :size="16" :stroke="1.4" />{{ ml({ en: 'Price per hour', mk: 'Цена за 1 час', sr: 'Cena za 1 sat', tr: 'Saatlik ücret', sq: 'Çmimi për 1 orë' }) }}</span>
                                        <span v-for="(rate, index) in rateList" :key="index" class="a-act-rates__item">
                                            <template v-if="rate.label">{{ rate.label }} · </template><strong>{{ rate.price }}</strong>
                                        </span>
                                    </div>
                                </div>

                                <!-- 02 date & time -->
                                <div class="a-act-step" role="group" aria-labelledby="a-step-2">
                                    <h3 id="a-step-2" class="a-act-step__title"><span>02</span>{{ ml({ en: 'Date & time', mk: 'Датум и време', sr: 'Datum i vreme', tr: 'Tarih ve saat', sq: 'Data dhe ora' }) }}</h3>
                                    <div class="a-form-grid">
                                        <Field id="booking-field-7" :label="`${t('activities.date')} *`" :error="form.errors.booking_date">
                                            <input id="booking-field-7" v-model="form.booking_date" type="date" class="a-input" :min="today" required>
                                        </Field>
                                    </div>
                                    <p v-if="!form.booking_date" class="a-act-hint">{{ ml({ en: 'Choose a date to see the free hours.', mk: 'Изберете датум за да ги видите слободните термини.', sr: 'Izaberite datum da biste videli slobodne termine.', tr: 'Boş saatleri görmek için bir tarih seçin.', sq: 'Zgjidhni një datë për të parë oraret e lira.' }) }}</p>

                                    <div v-if="form.booking_date" class="a-act-times">
                                        <p class="a-field__label" id="a-slot-from">{{ ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }) }} *</p>
                                        <p v-if="loadingSlots" class="a-act-loading" role="status">
                                            <span class="a-act-spinner" aria-hidden="true"></span>{{ ml({ en: 'Loading available slots...', mk: 'Се вчитуваат достапни термини...', sr: 'Učitavanje dostupnih termina...', tr: 'Uygun saatler yükleniyor...', sq: 'Duke ngarkuar orarët e disponueshëm...' }) }}
                                        </p>
                                        <Alert v-else-if="availableSlots.length === 0" tone="warning">{{ ml({ en: 'No available slots for this date. Please select another date.', mk: 'Нема достапни термини за овој датум. Ве молиме изберете друг датум.', sr: 'Nema dostupnih termina za ovaj datum. Molimo izaberite drugi datum.', tr: 'Bu tarih için uygun saat bulunmamaktadır. Lütfen başka bir tarih seçin.', sq: 'Nuk ka orare të disponueshme për këtë datë. Ju lutemi zgjidhni një datë tjetër.' }) }}</Alert>
                                        <div v-else class="a-act-slots" role="group" aria-labelledby="a-slot-from">
                                            <button v-for="slot in availableSlots" :key="slot" type="button" class="a-act-slot" :class="{ 'is-active': form.start_time === slot }" :aria-pressed="form.start_time === slot" @click="selectTimeSlot(slot)">{{ slot }}</button>
                                        </div>
                                        <p v-if="form.errors.start_time" class="a-field__error" role="alert">{{ form.errors.start_time }}</p>

                                        <template v-if="form.start_time && endTimeOptions.length">
                                            <p class="a-field__label a-act-times__until" id="a-slot-until">{{ ml({ en: 'Until', mk: 'До', sr: 'Do', tr: 'Bitiş', sq: 'Deri' }) }} *</p>
                                            <div class="a-act-slots" role="group" aria-labelledby="a-slot-until">
                                                <button v-for="slot in endTimeOptions" :key="slot" type="button" class="a-act-slot" :class="{ 'is-active': form.end_time === slot }" :aria-pressed="form.end_time === slot" @click="form.end_time = slot">{{ slot }}</button>
                                            </div>
                                        </template>
                                        <p v-if="form.errors.end_time" class="a-field__error" role="alert">{{ form.errors.end_time }}</p>
                                    </div>
                                </div>

                                <!-- 03 details -->
                                <div class="a-act-step" role="group" aria-labelledby="a-step-3">
                                    <h3 id="a-step-3" class="a-act-step__title"><span>03</span>{{ ml({ en: 'Your details', mk: 'Ваши податоци', sr: 'Vaši podaci', tr: 'Bilgileriniz', sq: 'Të dhënat tuaja' }) }}</h3>
                                    <div class="a-form-grid">
                                        <Field id="booking-field-1" :label="`${t('activities.your_name')} *`" :error="form.errors.name">
                                            <input id="booking-field-1" v-model="form.name" type="text" class="a-input" autocomplete="name" required>
                                        </Field>
                                        <Field id="booking-field-2" :label="`${t('activities.your_email')} *`" :error="form.errors.email">
                                            <input id="booking-field-2" v-model="form.email" type="email" class="a-input" autocomplete="email" required>
                                        </Field>
                                        <Field id="booking-field-3" :label="t('activities.phone')" :error="form.errors.phone">
                                            <input id="booking-field-3" v-model="form.phone" type="tel" class="a-input" autocomplete="tel">
                                        </Field>
                                        <Field id="booking-field-8" :label="`${t('activities.number_of_players')} *`" :error="form.errors.players">
                                            <input id="booking-field-8" v-model="form.players" type="number" class="a-input" min="1" :max="selectedCourt?.max_players || 22" required>
                                        </Field>
                                        <Field id="booking-field-9" :label="t('activities.message')" :error="form.errors.message" full>
                                            <textarea id="booking-field-9" v-model="form.message" class="a-textarea" rows="3"></textarea>
                                        </Field>
                                    </div>
                                </div>
                            </form>

                            <!-- Summary + submit -->
                            <aside class="a-act-summary" aria-labelledby="a-summary-title">
                                <p class="a-label">{{ copy.reservations }}</p>
                                <h3 id="a-summary-title" class="a-act-summary__title">{{ ml({ en: 'Your booking', mk: 'Вашата резервација', sr: 'Vaša rezervacija', tr: 'Rezervasyonunuz', sq: 'Rezervimi juaj' }) }}</h3>
                                <ul class="a-act-summary__list">
                                    <li><span>{{ ml({ en: 'Court', mk: 'Терен', sr: 'Teren', tr: 'Kort', sq: 'Fusha' }) }}</span><strong>{{ summaryCourt }}<template v-if="summaryOption"><br><em>{{ summaryOption }}</em></template></strong></li>
                                    <li><span>{{ t('activities.date') }}</span><strong>{{ form.booking_date ? formatDate(form.booking_date, locale, 'long') : '—' }}</strong></li>
                                    <li><span>{{ ml({ en: 'Time', mk: 'Време', sr: 'Vreme', tr: 'Saat', sq: 'Ora' }) }}</span><strong>{{ form.start_time && form.end_time ? `${form.start_time} – ${form.end_time}` : '—' }}</strong></li>
                                    <li><span>{{ ml({ en: 'Players', mk: 'Играчи', sr: 'Igrači', tr: 'Oyuncu', sq: 'Lojtarë' }) }}</span><strong>{{ form.players || '—' }}</strong></li>
                                </ul>
                                <ul v-if="price && price.lines.length > 1" class="a-act-summary__lines">
                                    <li v-for="line in price.lines" :key="line.from"><span>{{ line.from }} – {{ line.to }} × {{ formatPrice(line.rate) }}</span><span>{{ formatPrice(line.amount) }}</span></li>
                                </ul>
                                <p class="a-act-summary__total">
                                    <span>{{ ml({ en: 'Total price', mk: 'Вкупна цена', sr: 'Ukupna cena', tr: 'Toplam fiyat', sq: 'Çmimi total' }) }}</span>
                                    <strong>{{ price ? formatPrice(price.total) : '—' }}</strong>
                                </p>
                                <Alert v-if="hasErrors" tone="error" class="a-act-summary__errors">
                                    <template v-for="(error, key) in form.errors" :key="key">{{ error }}<br></template>
                                </Alert>
                                <Button type="submit" form="a-court-form" variant="gold" size="lg" block arrow :disabled="form.processing">
                                    {{ form.processing ? t('activities.sending') : sentence(t('activities.submit_booking')) }}
                                </Button>
                                <p class="a-act-summary__note">{{ ml({ en: 'Our team will get back to you to confirm the booking.', mk: 'Нашиот тим ќе ве контактира за да ја потврди резервацијата.', sr: 'Naš tim će vas kontaktirati da potvrdi rezervaciju.', tr: 'Ekibimiz rezervasyonu onaylamak için size dönüş yapacaktır.', sq: 'Ekipi ynë do t’ju kontaktojë për të konfirmuar rezervimin.' }) }}</p>
                            </aside>
                        </div>
                    </div>
                </div>
            </section>

            <CtaBand
                :label="ml({ en: 'Sport & wellness', mk: 'Спорт и велнес', sr: 'Sport i velnes', tr: 'Spor ve wellness', sq: 'Sport dhe mirëqenie' })"
                :title="ml({ en: 'Prefer to book by phone?', mk: 'Повеќе сакате да резервирате по телефон?', sr: 'Radije rezervišete telefonom?', tr: 'Telefonla rezervasyon mu tercih edersiniz?', sq: 'Preferoni të rezervoni me telefon?' })"
                :text="ml({ en: 'Our reception is open 24/7 and happy to help with the courts, the gym and the spa.', mk: 'Нашата рецепција е отворена 24/7 и со задоволство ќе ви помогне за терените, теретаната и спа центарот.', sr: 'Naša recepcija radi 24/7 i rado će vam pomoći oko terena, teretane i spa centra.', tr: 'Resepsiyonumuz 7/24 açıktır; kortlar, spor salonu ve spa için memnuniyetle yardımcı olur.', sq: 'Recepsioni ynë është i hapur 24/7 dhe ju ndihmon me kënaqësi për fushat, palestrën dhe spa-n.' })"
            >
                <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="gold" icon="phone">{{ site.contact.phone }}</Button>
                <Button href="/contacts" variant="light">{{ copy.contactUs }}</Button>
            </CtaBand>
        </div>

        <!-- ============================================================ SPA -->
        <div v-show="activeTab === 'spa'" id="a-act-panel-spa" class="a-act-panel" role="tabpanel" aria-labelledby="a-act-tab-spa">
            <section class="a-section a-section--after-overlap a-bg-ivory" aria-labelledby="a-spa-title">
                <div class="a-container">
                    <div class="a-split">
                        <div v-reveal>
                            <p class="a-label">{{ ml({ en: 'Spa & wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve wellness', sq: 'Spa dhe mirëqenie' }) }}</p>
                            <h2 id="a-spa-title" class="a-h2">{{ ml({ en: 'A quiet retreat inside the hotel', mk: 'Тивко засолниште во самиот хотел', sr: 'Mirno utočište u samom hotelu', tr: 'Otelin içinde sakin bir kaçış', sq: 'Një strehë e qetë brenda hotelit' }) }}</h2>
                            <p class="a-lead" style="margin-top: 28px">{{ t('activities.spa_intro') }}</p>
                            <ul class="a-act-spafeat">
                                <li v-for="f in spaFeatures" :key="f.icon + f.title"><Icon :name="f.icon" :size="30" :stroke="1.15" /><span>{{ f.title }}</span></li>
                            </ul>
                            <dl class="a-act-hours">
                                <div><dt>{{ days.week }}</dt><dd>{{ hours.spaWeek }}</dd></div>
                                <div><dt>{{ days.weekend }}</dt><dd>{{ hours.spaWeekend }}</dd></div>
                            </dl>
                        </div>
                        <div class="a-duo" v-reveal="2">
                            <div class="a-duo__large">
                                <img v-defer v-bind="photo('spaRelax', '(min-width: 1024px) 44vw, 82vw')" loading="lazy" decoding="async" style="object-position: 62% 50%">
                            </div>
                            <div class="a-duo__small">
                                <img v-defer v-bind="photo('spaLoungers', '(min-width: 1024px) 25vw, 46vw')" loading="lazy" decoding="async" style="object-position: 40% 50%">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Treatments over a full-bleed photo -->
            <section class="a-act-treat" aria-labelledby="a-treat-title">
                <div class="a-act-treat__media">
                    <img v-defer v-bind="photo('spaCascade', '100vw')" alt="" loading="lazy" decoding="async">
                </div>
                <div class="a-container a-act-treat__inner">
                    <SectionHeading align="center" tone="light" :label="t('activities.our_services')">
                        <template #title><span id="a-treat-title">{{ ml({ en: 'Hammam, massage and body care', mk: 'Хамам, масажа и нега на телото', sr: 'Hamam, masaža i nega tela', tr: 'Hamam, masaj ve vücut bakımı', sq: 'Hamam, masazh dhe kujdes për trupin' }) }}</span></template>
                    </SectionHeading>
                    <div class="a-act-treat__grid">
                        <article v-for="(s, i) in treatments" :key="s.icon" class="a-act-treat__card" v-reveal="i">
                            <Icon :name="s.icon" :size="40" :stroke="1.1" />
                            <h3>{{ s.title }}</h3>
                            <span class="a-rule a-rule--gold" aria-hidden="true"></span>
                            <p>{{ s.text }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="a-section a-bg-white" :aria-label="t('nav.gallery')">
                <div class="a-container">
                    <GalleryStrip
                        :photos="spaGallery"
                        :label="t('nav.gallery')"
                        :title="ml({ en: 'Inside the spa', mk: 'Во спа центарот', sr: 'U spa centru', tr: 'Spa’nın içinden', sq: 'Brenda spa-s' })"
                    >
                        <template #actions>
                            <Button href="/amenities" variant="link" arrow>{{ ml({ en: 'Guest directory', mk: 'Водич за гости', sr: 'Vodič za goste', tr: 'Misafir rehberi', sq: 'Udhëzuesi për mysafirët' }) }}</Button>
                        </template>
                    </GalleryStrip>
                </div>
            </section>

            <CtaBand
                :label="ml({ en: 'Spa reservations', mk: 'Резервации за спа', sr: 'Spa rezervacije', tr: 'Spa rezervasyonu', sq: 'Rezervime spa' })"
                :title="ml({ en: 'Book a treatment', mk: 'Закажете третман', sr: 'Zakažite tretman', tr: 'Bir bakım için randevu alın', sq: 'Rezervoni një trajtim' })"
                :text="ml({ en: 'Call us or write to the spa team and we will find a time that suits you.', mk: 'Јавете ни се или пишете му на спа тимот и ќе најдеме термин што ви одговара.', sr: 'Pozovite nas ili pišite spa timu i naći ćemo termin koji vam odgovara.', tr: 'Bizi arayın ya da spa ekibine yazın, size uygun bir saat bulalım.', sq: 'Na telefononi ose shkruani ekipit të spa-s dhe do të gjejmë një orar që ju përshtatet.' })"
            >
                <Button href="/contacts" variant="gold" arrow>{{ sentence(t('activities.book_appointment')) }}</Button>
                <Button v-if="site.contact?.email_spa" :href="`mailto:${site.contact.email_spa}`" variant="light" icon="mail">{{ site.contact.email_spa }}</Button>
                <Button v-else-if="site.contact?.phone" :href="site.contact.phone_href" variant="light" icon="phone">{{ site.contact.phone }}</Button>
            </CtaBand>
        </div>
    </Layout>
</template>

<style>
/* Activities (Design A) — page-specific parts. Shared pieces live in resources/css/designs/a.css */

/* split hero */
.a-act-split {
    display: grid;
    grid-template-rows: 1fr 1fr;
}
.a-act-split__half {
    position: relative;
    overflow: hidden;
    cursor: pointer;
    background: var(--a-navy);
}
.a-act-split__frame {
    position: absolute;
    inset: 0;
    animation: a-settle 9s var(--a-ease) both;
}
.a-act-split__img {
    display: block;
    width: 100%;
    height: 100%;
    max-width: none !important;
    object-fit: cover;
    transition: transform 1.6s var(--a-ease), filter 0.9s var(--a-ease);
}
.a-act-split::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    top: 50%;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(205, 178, 127, 0.75) 20%, rgba(205, 178, 127, 0.75) 80%, transparent);
    pointer-events: none;
}
.a-act-hero__shade {
    background:
        radial-gradient(ellipse 60% 55% at 50% 50%, rgba(8, 15, 26, 0.55) 0%, rgba(8, 15, 26, 0) 100%),
        linear-gradient(180deg, rgba(8, 15, 26, 0.6) 0%, rgba(8, 15, 26, 0) 26%),
        linear-gradient(0deg, rgba(8, 15, 26, 0.7) 0%, rgba(8, 15, 26, 0) 40%),
        rgba(8, 15, 26, 0.18);
}
@media (min-width: 769px) {
    .a-act-split {
        grid-template-rows: none;
        grid-template-columns: 1fr 1fr;
    }
    .a-act-split::after {
        left: 50%;
        right: auto;
        top: 0;
        bottom: 0;
        width: 1px;
        height: auto;
        background: linear-gradient(180deg, transparent, rgba(205, 178, 127, 0.7) 22%, rgba(205, 178, 127, 0.7) 78%, transparent);
    }
    .a-act-split:hover .a-act-split__img { filter: brightness(0.78); }
    .a-act-split .a-act-split__half:hover .a-act-split__img { filter: none; transform: scale(1.035); }
}

/* tabs overlapping the hero (the wrapper is ivory below the hero's edge, like the next section) */
.a-act-tabwrap { background: linear-gradient(180deg, transparent var(--a-overlap), var(--a-ivory) var(--a-overlap)); }
.a-act-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: #fff;
    box-shadow: var(--a-shadow-card);
    border-top: 2px solid var(--a-gold);
}
.a-act-tabs__tab {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 20px 16px;
    border: 0;
    background: var(--a-ivory);
    color: var(--a-muted);
    font: inherit;
    text-align: left;
    cursor: pointer;
    transition: background 0.5s var(--a-ease), color 0.5s var(--a-ease);
}
.a-act-tabs__tab + .a-act-tabs__tab { border-left: 1px solid var(--a-line); }
.a-act-tabs__tab::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 2px;
    background: var(--a-navy);
    transform: scaleX(0);
    transition: transform 0.7s var(--a-ease);
}
.a-act-tabs__tab:hover { background: #fff; color: var(--a-navy); }
.a-act-tabs__tab.is-active { background: #fff; color: var(--a-navy); }
.a-act-tabs__tab.is-active::after { transform: scaleX(1); }
.a-act-tabs__icon { flex: none; color: var(--a-gold); }
.a-act-tabs__text { display: grid; gap: 4px; min-width: 0; }
.a-act-tabs__text strong {
    font-family: var(--a-serif);
    font-weight: 400;
    font-size: clamp(1.0625rem, 0.9rem + 0.8vw, 1.625rem);
    line-height: 1.2;
    color: inherit;
}
.a-act-tabs__text small {
    font-size: 0.8125rem;
    line-height: 1.4;
    color: var(--a-muted);
}
@media (max-width: 639px) {
    .a-act-tabs__tab { flex-direction: column; align-items: flex-start; gap: 10px; padding: 18px 16px 20px; }
    .a-act-tabs__icon { width: 28px; height: 28px; }
    .a-act-tabs__text small { display: none; }
}
@media (min-width: 1024px) {
    .a-act-tabs__tab { padding: 30px 40px; gap: 22px; }
}

/* panels fade in when shown */
.a-act-panel { animation: a-act-in 0.8s var(--a-ease) both; }
@keyframes a-act-in {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: none; }
}

/* hours aside */
.a-act-hourlist li { align-items: baseline; }
.a-act-hourlist li span b {
    display: block;
    font-weight: 600;
    color: #fff;
}
.a-act-hourlist li strong {
    font-family: var(--a-serif);
    font-weight: 400 !important;
    font-size: 1.125rem;
    white-space: nowrap;
    color: var(--a-gold-light) !important;
}
.a-act-hours {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    margin: 36px 0 0;
    border-top: 1px solid var(--a-sand);
}
.a-act-hours > div { padding: 20px 16px 0 0; }
.a-act-hours > div + div { padding-left: 20px; border-left: 1px solid var(--a-sand); }
.a-act-hours dt {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--a-gold-ink);
}
.a-act-hours dd {
    margin: 8px 0 0;
    font-family: var(--a-serif);
    font-size: clamp(1.375rem, 1.2rem + 0.7vw, 1.875rem);
    line-height: 1.1;
    color: var(--a-navy);
    white-space: nowrap;
}

/* fitness photos (440px originals: never wider than that) */
.a-act-gym {
    position: relative;
    width: 100%;
    max-width: 520px;
    margin-inline: auto;
    padding-bottom: 18%;
}
.a-act-gym__main {
    position: relative;
    width: 78%;
    max-width: 400px;
    margin-left: auto;
    aspect-ratio: 4 / 5;
    background: var(--a-ivory-deep);
}
.a-act-gym__main::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 56%;
    height: 50%;
    border: 1px solid var(--a-gold);
    z-index: -1;
}
.a-act-gym__side {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 46%;
    max-width: 240px;
    aspect-ratio: 4 / 5;
    border: 10px solid var(--a-ivory);
    background: var(--a-ivory-deep);
    box-shadow: var(--a-shadow-soft);
}
.a-act-gym img,
.a-act-showcase img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.a-act-gym { isolation: isolate; }
@media (max-width: 639px) {
    .a-act-gym__main::before { top: -12px; right: -10px; }
    .a-act-gym__side { border-width: 6px; }
}
.a-act-showcase {
    display: flex;
    gap: 16px;
    margin: 0 calc(-1 * var(--a-gutter)) clamp(48px, 6vw, 80px);
    padding-inline: var(--a-gutter);
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
}
.a-act-showcase::-webkit-scrollbar { display: none; }
.a-act-showcase figure {
    flex: 0 0 min(64vw, 300px);
    margin: 0;
    aspect-ratio: 4 / 5;
    overflow: hidden;
    background: var(--a-ivory-deep);
    scroll-snap-align: start;
}
@media (min-width: 900px) {
    .a-act-showcase {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 360px));
        justify-content: center;
        gap: 24px;
        margin-inline: 0;
        padding-inline: 0;
        overflow: visible;
    }
    .a-act-showcase figure:nth-child(2) { transform: translateY(32px); }
    .a-act-showcase { padding-bottom: 32px; }
}
.a-act-offer li { font-size: 0.9375rem; }

/* booking */
.a-section.a-act-book { padding-bottom: calc(var(--a-section) * 1.05); }
.a-act-book__panel :is(h2, h3, h4) { color: var(--a-navy); }
.a-act-book__panel {
    background: #fff;
    color: var(--a-text);
    box-shadow: 0 50px 90px -50px rgba(0, 0, 0, 0.6);
    border-top: 2px solid var(--a-gold);
}
.a-act-book__ok { padding: clamp(20px, 3vw, 32px) clamp(20px, 4vw, 48px) 0; }
.a-act-book__grid { display: grid; }
.a-act-book__form { padding: clamp(24px, 4vw, 48px); min-width: 0; }
@media (min-width: 1024px) {
    .a-act-book__grid { grid-template-columns: minmax(0, 1fr) 400px; }
    .a-act-summary {
        position: sticky;
        top: calc(var(--a-header-h) + 24px);
        align-self: start;
    }
}
.a-act-step { min-width: 0; }
.a-act-step + .a-act-step {
    margin-top: 40px;
    padding-top: 36px;
    border-top: 1px solid var(--a-line);
}
.a-act-step__title {
    display: flex;
    align-items: baseline;
    gap: 14px;
    margin-bottom: 26px !important;
    font-family: var(--a-serif);
    font-size: var(--a-fs-h4);
    color: var(--a-navy);
}
.a-act-step__title span {
    font-family: var(--a-sans);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    color: var(--a-gold-ink);
}
.a-act-rates {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    padding: 14px 16px;
    background: var(--a-ivory);
    border-left: 2px solid var(--a-gold);
    font-size: 0.875rem;
    color: var(--a-muted);
}
.a-act-rates__label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-right: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--a-navy);
}
.a-act-rates__label .a-icon { color: var(--a-gold); }
.a-act-rates__item {
    padding: 4px 12px;
    background: #fff;
    border: 1px solid var(--a-line);
    white-space: nowrap;
}
.a-act-rates__item strong { font-weight: 600; color: var(--a-navy); }
.a-act-hint {
    margin-top: 16px !important;
    font-size: 0.9375rem;
    color: var(--a-muted);
}
.a-act-times { margin-top: 28px; }
.a-act-times .a-act-times__until { margin-top: 28px; }
.a-act-slots {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(64px, 1fr));
    gap: 8px;
}
.a-act-slot {
    min-height: 46px;
    padding: 0 6px;
    border: 1px solid #d8d0c3;
    border-radius: var(--a-radius);
    background: #fff;
    color: var(--a-navy);
    font: 600 0.9375rem/1 var(--a-sans);
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    transition: background 0.35s var(--a-ease), color 0.35s var(--a-ease), border-color 0.35s var(--a-ease);
}
.a-act-slot:hover { border-color: var(--a-gold); }
.a-act-slot.is-active {
    background: var(--a-navy);
    border-color: var(--a-navy);
    color: #fff;
}
.a-act-loading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    color: var(--a-muted);
    font-size: 0.9375rem;
}
.a-act-spinner {
    width: 18px;
    height: 18px;
    border: 1.5px solid var(--a-line-strong);
    border-top-color: var(--a-gold);
    border-radius: 50%;
    animation: a-act-spin 0.9s linear infinite;
}
@keyframes a-act-spin { to { transform: rotate(360deg); } }
.a-act-summary {
    padding: clamp(28px, 4vw, 40px);
    background: var(--a-ivory);
    border-top: 1px solid var(--a-line);
}
@media (min-width: 1024px) {
    .a-act-summary { border-top: 0; border-left: 1px solid var(--a-line); margin: 0; min-height: 100%; }
}
.a-act-summary .a-label { margin-bottom: 12px; }
.a-act-summary__title {
    font-size: var(--a-fs-h3);
    line-height: 1.2;
}
.a-act-summary__list {
    display: grid;
    margin: 24px 0 0;
    padding: 0;
    list-style: none;
    border-top: 1px solid var(--a-sand);
}
.a-act-summary__list li {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 16px;
    padding: 14px 0;
    border-bottom: 1px solid var(--a-sand);
    font-size: 0.9375rem;
}
.a-act-summary__list span { color: var(--a-muted); }
.a-act-summary__list strong {
    font-weight: 600;
    color: var(--a-navy);
    text-align: right;
}
.a-act-summary__list em {
    font-style: normal;
    font-weight: 400;
    font-size: 0.8125rem;
    color: var(--a-muted);
}
.a-act-summary__lines {
    display: grid;
    gap: 6px;
    margin: 16px 0 0;
    padding: 0;
    list-style: none;
    font-size: 0.8125rem;
    color: var(--a-muted);
}
.a-act-summary__lines li { display: flex; justify-content: space-between; gap: 12px; }
.a-act-summary__total {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 16px;
    margin: 22px 0 26px !important;
}
.a-act-summary__total span {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--a-navy);
}
.a-act-summary__total strong {
    font-family: var(--a-serif);
    font-weight: 400;
    font-size: clamp(1.75rem, 1.5rem + 1vw, 2.25rem);
    line-height: 1;
    color: var(--a-gold-ink);
    white-space: nowrap;
}
.a-act-summary__errors { margin-bottom: 20px; }
.a-act-summary__note {
    margin-top: 16px !important;
    font-size: 0.8125rem;
    line-height: 1.6;
    color: var(--a-muted);
    text-align: center;
}

/* spa */
.a-act-spafeat {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 24px;
    margin: 36px 0 0;
    padding: 0;
    list-style: none;
}
.a-act-spafeat li {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--a-navy);
}
.a-act-spafeat .a-icon { flex: none; color: var(--a-gold); }
@media (min-width: 1280px) {
    .a-act-spafeat { max-width: 460px; }
}
.a-act-treat {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding-block: var(--a-section);
    background: var(--a-navy);
    color: var(--a-on-dark);
}
.a-act-treat__media {
    position: absolute;
    inset: -8% 0;
    z-index: -2;
}
.a-act-treat__media img {
    display: block;
    width: 100%;
    height: 100%;
    max-width: none;
    object-fit: cover;
}
.a-act-treat::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(180deg, rgba(8, 15, 26, 0.78) 0%, rgba(8, 15, 26, 0.62) 50%, rgba(8, 15, 26, 0.86) 100%);
}
@supports (animation-timeline: view()) {
    @media (prefers-reduced-motion: no-preference) {
        .a-act-treat__media {
            animation: a-parallax linear both;
            animation-timeline: view();
            animation-range: cover 0% cover 100%;
        }
    }
}
.a-act-treat__grid {
    display: grid;
    gap: 16px;
}
@media (min-width: 900px) {
    .a-act-treat__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
}
.a-act-treat__card {
    padding: clamp(32px, 3.5vw, 48px) clamp(24px, 3vw, 40px);
    background: rgba(10, 20, 34, 0.62);
    border: 1px solid rgba(205, 178, 127, 0.32);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    transition: border-color 0.6s var(--a-ease), background 0.6s var(--a-ease);
}
.a-act-treat__card:hover { border-color: rgba(205, 178, 127, 0.7); background: rgba(10, 20, 34, 0.74); }
.a-act-treat__card .a-icon { color: var(--a-gold-light); }
.a-act-treat__card h3 {
    margin-top: 24px !important;
    font-size: var(--a-fs-h4);
    line-height: 1.25;
    color: #fff !important;
}
.a-act-treat__card .a-rule { margin: 20px 0; width: 40px; }
.a-act-treat__card p {
    font-size: 0.9375rem;
    line-height: 1.75;
    color: var(--a-on-dark);
}
</style>
