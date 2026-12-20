<script setup>
// Activities: sport (courts, fitness, court booking) and spa, as two chapters behind tabs like the
// classic page. The hero is a split diptych: the server preloads teniszaweb.webp with
// "(max-width: 768px) 100vw, 50vw", so the sport photo is full width on phones and half width above.
// Court booking keeps the classic flow exactly: GET /activities/available-slots, POST /activities/book,
// the same fields, utils/courtPricing.js for the price, server errors under the fields, flash success.
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import { calculatePrice, getPriceOption, toMinutes, toTime } from '@/utils/courtPricing';
import Layout from '../Layout.vue';
import ALink from '../Components/ALink.vue';
import DateField from '../Components/DateField.vue';
import Field from '../Components/Field.vue';
import Heading from '../Components/Heading.vue';
import Hours from '../Components/Hours.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import Notice from '../Components/Notice.vue';
import Rail from '../Components/Rail.vue';
import SectionHead from '../Components/SectionHead.vue';
import Stepper from '../Components/Stepper.vue';
import TextLink from '../Components/TextLink.vue';
import { formatDay, indexLabel, todayISO } from '../lib/format';
import { media } from '../lib/media';
import { prefersReducedMotion, vReveal } from '../lib/motion';

const props = defineProps({
    seo: { type: Object, default: () => ({}) },
    courts: { type: [Object, Array], default: () => ({}) },
});

const { t } = useI18n();
const { locale, ml } = useLocale();
const site = useSite();
const page = usePage();

/* ---------------------------------------------------------------- Hero */
const SPLIT = '(max-width: 768px) 100vw, 50vw';
const hero = useHero();
const sportImg = computed(() => (page.props.lcp ? hero('img/activities/teniszaweb.webp') : { ...media('img/activities/teniszaweb.webp', SPLIT), fetchpriority: 'high' }));
const spaImg = media('img/spa/DSC_4700-scaled.webp', SPLIT);

/* ---------------------------------------------------------------- Tabs (sport | spa) */
const activeTab = ref('sport');
const tabsEl = ref(null);
const tabs = computed(() => [
    { key: 'sport', name: t('activities.sport'), desc: t('activities.sport_desc') },
    { key: 'spa', name: t('activities.spa'), desc: t('activities.spa_tab_desc') },
]);

const choose = (key, scroll = false) => {
    activeTab.value = key;
    if (typeof window !== 'undefined') {
        const url = `${window.location.pathname}${window.location.search}${key === 'spa' ? '#spa' : ''}`;
        window.history.replaceState(window.history.state, '', url);
    }
    if (scroll) nextTick(() => tabsEl.value?.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' }));
};

// Arrow keys move between the two tabs (WAI-ARIA tabs pattern)
const onTabKey = (event) => {
    if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
    event.preventDefault();
    const next = activeTab.value === 'sport' ? 'spa' : 'sport';
    const key = event.key === 'Home' ? 'sport' : event.key === 'End' ? 'spa' : next;
    choose(key);
    nextTick(() => document.getElementById(`tab-${key}`)?.focus());
};

// /activities#spa opens the spa chapter (the Amenities page links here)
onMounted(() => {
    if (window.location.hash === '#spa') {
        activeTab.value = 'spa';
        nextTick(() => tabsEl.value?.scrollIntoView({ block: 'start' }));
    }
});

/* ---------------------------------------------------------------- Court booking (classic logic) */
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

const courtsForType = computed(() => {
    if (!props.courts || !form.court_type) return [];
    return props.courts[form.court_type] || [];
});
const selectedCourt = computed(() => courtsForType.value.find((c) => c.court_number === form.court_number) || null);
const priceOptions = computed(() => selectedCourt.value?.price_options || []);
const selectedOption = computed(() => getPriceOption(selectedCourt.value, form.price_option));

// Update court number when court type changes, and the pricing option when the court changes
watch(() => form.court_type, () => {
    const courts = courtsForType.value;
    if (courts.length > 0) form.court_number = courts[0].court_number;
});
watch(selectedCourt, () => {
    form.price_option = priceOptions.value[0]?.key ?? null;
});

// Court, option or date changed: clear the time and fetch the free slots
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

// Hourly rates of the selected court/option, e.g. "until 15:00 — 400 / until 19:00 — 500 / after 19:00 — 600"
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

// The players stepper never offers more than the court allows (the server checks it too)
const maxPlayers = computed(() => selectedCourt.value?.max_players || 22);
watch(maxPlayers, (max) => {
    if (form.players > max) form.players = max;
});

const successAlert = ref(null);
const successMessage = computed(() => page.props.flash?.success);

const submitBooking = () => {
    form.post('/activities/book', {
        preserveScroll: false,
        onSuccess: () => {
            form.reset();
            nextTick(() => {
                successAlert.value?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        },
    });
};

const err = (field) => form.errors[field] || '';
const aria = (field) => ({ 'aria-invalid': err(field) ? 'true' : null, 'aria-describedby': err(field) ? `court-${field}-error` : null });

const courtTypes = computed(() => [
    { value: 'tennis', label: t('activities.tennis_court') },
    { value: 'basketball', label: t('activities.basketball_court') },
    { value: 'football', label: t('activities.football_field') },
]);
const courtName = (court) => ml(court.name_translations) || court.name || ml({ en: `Court #${court.court_number}`, mk: `Терен бр. ${court.court_number}`, sr: `Teren br. ${court.court_number}`, tr: `Kort #${court.court_number}`, sq: `Fusha nr. ${court.court_number}` });
const bookingDay = computed(() => (form.booking_date ? formatDay(form.booking_date, locale.value, { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) : ''));

/* ---------------------------------------------------------------- Content */
const hours = computed(() => site.value.hours || {});
const courtHours = computed(() => [{ days: t('activities.everyday'), time: hours.value.sport_courts || '08:00 – 22:00' }]);
const fitnessHours = computed(() => [
    { days: t('activities.monday_friday'), time: hours.value.fitness_weekdays || '06:30 – 22:00' },
    { days: t('activities.saturday_sunday'), time: hours.value.fitness_weekends || '09:00 – 20:00' },
]);
const spaHours = computed(() => [
    { days: t('activities.monday_friday'), time: hours.value.spa_weekdays || '06:00 – 22:00' },
    { days: t('activities.saturday_sunday'), time: hours.value.spa_weekends || '09:00 – 20:00' },
]);

// The classic page's court list
const courtList = computed(() => [
    { n: '4', label: t('activities.tennis_courts') },
    { n: '1', label: t('activities.tennis_court_grass') },
    { n: '2', label: t('activities.basket_courts') },
    { n: '1', label: t('activities.basketball_court') },
    { n: '', label: t('activities.football_pitch') },
]);

const sportFeatures = ['personal_instructor', 'cardio_equipment', 'strength_training', 'stretching_room', 'supervised_nutrition', 'exercise_program', 'food_supplements', 'juice_coffee_bar', 'locker_facilities', 'sauna', 'massage'];

const gym = computed(() => [
    { src: 'img/activities/slika-9-440x550.webp', alt: t('activities.cardio_equipment') },
    { src: 'img/activities/slika-10-440x550.webp', alt: t('activities.strength_training') },
    { src: 'img/activities/image00003-440x550.webp', alt: t('activities.fitness_title') },
]);

const spaWellness = computed(() => ml({ en: 'SPA & Wellness', mk: 'СПА и Велнес', sr: 'SPA i Wellness', tr: 'SPA ve Wellness', sq: 'SPA dhe Wellness' }));
const spaServices = computed(() => [
    { title: t('activities.hammam'), text: t('activities.hammam_desc'), image: 'img/spa/spa-banner-new-e1639394449773.webp', position: '30% 50%' },
    { title: t('activities.classical_massages'), text: t('activities.massages_desc'), image: 'img/spa/spa_3.webp', position: '50% 50%' },
    { title: t('activities.facial_body'), text: t('activities.treatments_desc'), image: 'img/spa/873e369b-5891-4821-890e-efe4baecc851-scaled.webp', position: '60% 50%' },
]);
const spaGallery = computed(() => [
    { src: 'img/spa/9b59dce9-a19c-4190-a02d-cf60d3867e73-scaled.webp', alt: spaWellness.value },
    { src: 'img/spa/c96990e3-ab05-4df6-bf05-7594be3c1c63-2-scaled.webp', alt: t('activities.spa_title') },
    { src: 'img/spa/4c57de08-be2f-4d4b-984f-3dda85a7b5ae-scaled.webp', alt: t('activities.sauna') },
]);

const ctaImage = media('img/activities/athlete-holding-racket-ball-scaled-e1638379849163.webp', '100vw');

const L = computed(() => ({
    dateTime: ml({ en: 'Date & time', mk: 'Датум и време', sr: 'Datum i vreme', tr: 'Tarih ve saat', sq: 'Data dhe ora' }),
    details: ml({ en: 'Your details', mk: 'Ваши податоци', sr: 'Vaši podaci', tr: 'Bilgileriniz', sq: 'Të dhënat tuaja' }),
    selectCourt: ml({ en: 'Select Court', mk: 'Изберете Терен', sr: 'Izaberite Teren', tr: 'Kort Seçin', sq: 'Zgjidhni Fushën' }),
    option: ml({ en: 'Option', mk: 'Опција', sr: 'Opcija', tr: 'Seçenek', sq: 'Opsioni' }),
    perHour: ml({ en: 'Price per hour', mk: 'Цена за 1 час', sr: 'Cena za 1 sat', tr: 'Saatlik ücret', sq: 'Çmimi për 1 orë' }),
    from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
    until: ml({ en: 'Until', mk: 'До', sr: 'Do', tr: 'Bitiş', sq: 'Deri' }),
    selected: ml({ en: 'Selected', mk: 'Избрано', sr: 'Izabrano', tr: 'Seçilen', sq: 'Zgjedhur' }),
    total: ml({ en: 'Total price', mk: 'Вкупна цена', sr: 'Ukupna cena', tr: 'Toplam fiyat', sq: 'Çmimi total' }),
    loading: ml({ en: 'Loading available slots...', mk: 'Се вчитуваат достапни термини...', sr: 'Učitavanje dostupnih termina...', tr: 'Uygun saatler yükleniyor...', sq: 'Duke ngarkuar orarët e disponueshëm...' }),
    noSlots: ml({ en: 'No available slots for this date. Please select another date.', mk: 'Нема достапни термини за овој датум. Ве молиме изберете друг датум.', sr: 'Nema dostupnih termina za ovaj datum. Molimo izaberite drugi datum.', tr: 'Bu tarih için uygun saat bulunmamaktadır. Lütfen başka bir tarih seçin.', sq: 'Nuk ka orare të disponueshme për këtë datë. Ju lutemi zgjidhni një datë tjetër.' }),
    pickDate: ml({ en: 'Choose a date to see the free hours.', mk: 'Изберете датум за да ги видите слободните термини.', sr: 'Izaberite datum da biste videli slobodne termine.', tr: 'Boş saatleri görmek için bir tarih seçin.', sq: 'Zgjidhni një datë për të parë oraret e lira.' }),
    chapter: ml({ en: 'Chapter', mk: 'Поглавје', sr: 'Poglavlje', tr: 'Bölüm', sq: 'Kapitulli' }),
}));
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
        <section class="a-hero act-hero" aria-labelledby="act-title">
            <a href="#sport" class="act-hero__half is-sport" :class="{ 'is-current': activeTab === 'sport' }" @click.prevent="choose('sport', true)">
                <img class="act-hero__img a-hero__img" v-bind="sportImg" :alt="t('activities.tennis_court')" width="1707" height="2560">
                <span class="act-hero__cap">
                    <span class="a-index act-hero__idx">01</span>
                    <span class="act-hero__name">{{ t('activities.sport') }}</span>
                    <span class="a-label act-hero__desc">{{ t('activities.sport_desc') }}</span>
                </span>
            </a>
            <a href="#spa" class="act-hero__half is-spa" :class="{ 'is-current': activeTab === 'spa' }" @click.prevent="choose('spa', true)">
                <img class="act-hero__img a-hero__img" v-bind="spaImg" :alt="spaWellness" width="2560" height="1707" decoding="async">
                <span class="act-hero__cap">
                    <span class="a-index act-hero__idx">02</span>
                    <span class="act-hero__name">{{ t('activities.spa') }}</span>
                    <span class="a-label act-hero__desc">{{ t('activities.spa_tab_desc') }}</span>
                </span>
            </a>
            <div class="act-hero__title">
                <p class="a-label act-hero__label">{{ t('activities.hero_subtitle') }}</p>
                <Heading id="act-title" as="h1" size="display" :text="t('activities.hero_title')" reveal="load" />
            </div>
        </section>

        <!-- Chapter switch -->
        <!-- id="spa": /activities#spa lands here (Inertia and the browser scroll to it) and opens the spa chapter -->
        <div id="spa" ref="tabsEl" class="a-tone-paper act-tabs-wrap">
            <div class="a-wrap">
                <div class="act-tabs" role="tablist" :aria-label="t('activities.hero_title')" @keydown="onTabKey">
                    <button
                        v-for="(tab, i) in tabs"
                        :id="`tab-${tab.key}`"
                        :key="tab.key"
                        type="button"
                        role="tab"
                        class="act-tab"
                        :class="{ 'is-active': activeTab === tab.key }"
                        :aria-selected="activeTab === tab.key ? 'true' : 'false'"
                        :aria-controls="`panel-${tab.key}`"
                        :tabindex="activeTab === tab.key ? 0 : -1"
                        @click="choose(tab.key)"
                    >
                        <span class="a-index">{{ indexLabel(i + 1) }}</span>
                        <span class="act-tab__name">{{ tab.name }}</span>
                        <span class="a-label act-tab__desc">{{ tab.desc }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================== SPORT ============================== -->
        <div v-show="activeTab === 'sport'" id="panel-sport" role="tabpanel" aria-labelledby="tab-sport" tabindex="-1" class="act-panel">
            <!-- Courts -->
            <section class="a-section a-tone-paper act-courts" aria-labelledby="courts-title">
                <div class="a-wrap a-grid act-courts__grid">
                    <div class="a-col act-courts__text">
                        <p v-reveal class="a-label">{{ t('activities.tennis_club') }}</p>
                        <Heading id="courts-title" :text="t('activities.courts_title')" class="act-courts__title" />
                        <p v-reveal class="a-lead act-courts__lead">{{ t('activities.courts_desc') }}</p>
                        <p v-reveal="80" class="a-muted">{{ t('activities.courts_desc2') }}</p>
                        <div v-reveal="200" class="act-courts__hours">
                            <Hours :items="courtHours" />
                        </div>
                    </div>
                    <div class="a-col act-courts__media">
                        <ImageFrame src="img/activities/teniski-teren-scaled.webp" :alt="t('activities.tennis_courts')" ratio="4/5" sizes="(min-width: 900px) 40vw, 100vw" parallax />
                        <ImageFrame class="act-courts__inset" src="img/activities/kosarkarski-teren-scaled.webp" :alt="t('activities.basketball_court')" ratio="3/4" sizes="(min-width: 900px) 20vw, 50vw" />
                    </div>
                </div>

                <!-- The courts, as a ledger of figures -->
                <div class="a-wrap">
                    <ul v-reveal:stagger class="act-ledger" :aria-label="t('activities.courts_title')">
                        <li v-for="(court, i) in courtList" :key="i" class="act-ledger__item">
                            <span class="a-num act-ledger__n" aria-hidden="true">{{ court.n ? indexLabel(court.n) : '—' }}</span>
                            <span class="act-ledger__label"><span v-if="court.n" class="a-sr">{{ court.n }} </span>{{ court.label }}</span>
                        </li>
                    </ul>
                </div>

                <!-- After the game: the pitch, and the restaurant inside the complex -->
                <div class="a-wrap a-grid act-pitch">
                    <div class="a-col act-pitch__media">
                        <ImageFrame src="img/activities/edited5-scaled.webp" :alt="t('activities.football_pitch')" ratio="4/5" sizes="(min-width: 900px) 34vw, 100vw">
                            <template #caption><span class="a-label">{{ t('activities.football_pitch') }}</span></template>
                        </ImageFrame>
                    </div>
                    <div class="a-col act-pitch__text">
                        <span class="act-pitch__rule" aria-hidden="true"></span>
                        <p v-reveal class="a-h3 act-pitch__quote">{{ t('activities.courts_desc3') }}</p>
                        <div v-reveal="120"><TextLink href="/tennis-restaurant">{{ t('nav.tennis_restaurant') }}</TextLink></div>
                    </div>
                </div>
            </section>

            <!-- Fitness -->
            <section class="a-section a-tone-stone act-fit" aria-labelledby="fit-title">
                <div class="a-wrap a-grid act-fit__grid">
                    <div class="a-col act-fit__media">
                        <ImageFrame src="img/activities/Fitness3-440x550.webp" :alt="t('activities.fitness_title')" ratio="4/5" sizes="(min-width: 900px) 34vw, 100vw" />
                        <ImageFrame class="act-fit__inset" src="img/activities/Fitness2-440x550.webp" :alt="t('activities.cardio_equipment')" ratio="4/5" sizes="(min-width: 900px) 18vw, 50vw" />
                    </div>
                    <div class="a-col act-fit__text">
                        <p v-reveal class="a-label">{{ t('activities.premium_fitness') }}</p>
                        <Heading id="fit-title" :text="t('activities.fitness_title')" class="act-fit__title" />
                        <p v-reveal class="a-lead">{{ t('activities.fitness_desc') }}</p>
                        <p v-reveal="80" class="a-muted">{{ t('activities.fitness_desc2') }}</p>
                        <div v-reveal="160" class="act-fit__hours"><Hours :items="fitnessHours" /></div>
                    </div>
                </div>
            </section>

            <!-- Facilities -->
            <section class="a-section a-tone-cypress act-feat" aria-labelledby="feat-title">
                <div class="a-wrap a-grid act-feat__grid">
                    <div class="a-col act-feat__head">
                        <p v-reveal class="a-label">{{ t('activities.what_we_offer') }}</p>
                        <Heading id="feat-title" :text="t('activities.our_facilities')" class="act-feat__title" />
                    </div>
                    <ol v-reveal:stagger class="a-col act-feat__list">
                        <li v-for="(key, i) in sportFeatures" :key="key">
                            <span class="a-index">{{ indexLabel(i + 1) }}</span>
                            <span class="act-feat__name">{{ t(`activities.${key}`) }}</span>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- Gym, a quiet triptych -->
            <section class="a-section a-section--tight a-tone-paper act-gym" :aria-label="t('activities.fitness_title')">
                <Rail class="act-gym__rail" :label="t('activities.fitness_title')">
                    <li v-for="(image, i) in gym" :key="image.src">
                        <ImageFrame :src="image.src" :alt="image.alt" ratio="4/5" sizes="(min-width: 900px) 30vw, 78vw">
                            <template #caption><span class="a-index">{{ indexLabel(i + 1) }}</span> <span class="a-label">{{ image.alt }}</span></template>
                        </ImageFrame>
                    </li>
                </Rail>
            </section>

            <!-- Court booking -->
            <section id="book-court" class="a-section a-tone-stone act-book" aria-labelledby="book-title">
                <div class="a-wrap a-grid act-book__grid">
                    <div class="a-col act-book__intro">
                        <div class="act-book__sticky">
                            <p v-reveal class="a-label">{{ t('activities.tennis_club') }}</p>
                            <Heading id="book-title" :text="t('activities.book_court')" class="act-book__title" />
                            <p v-reveal="80" class="a-muted act-book__desc">{{ t('activities.book_court_desc') }}</p>
                            <div v-reveal="140" class="act-book__hours"><Hours :items="courtHours" /></div>
                            <a v-if="site.contact?.phone" v-reveal="200" :href="site.contact.phone_href" class="act-book__phone">
                                <span class="a-label">{{ t('activities.phone') }}</span>
                                <span class="a-h4">{{ site.contact.phone }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="a-col act-book__main">
                        <div v-if="successMessage" ref="successAlert" class="act-book__success">
                            <Notice tone="success">{{ successMessage }}</Notice>
                        </div>

                        <form class="act-form" @submit.prevent="submitBooking">
                            <Honeypot v-model="form.website" />

                            <!-- 01 Court -->
                            <fieldset class="a-fieldset act-step">
                                <legend class="a-label a-label--fg act-step__legend"><span class="a-index">01</span> {{ t('activities.court_type') }}</legend>

                                <div class="act-choices act-choices--types" role="radiogroup" :aria-label="t('activities.court_type')">
                                    <label v-for="(type, i) in courtTypes" :key="type.value" class="act-choice act-choice--type" :class="{ 'is-on': form.court_type === type.value }">
                                        <input v-model="form.court_type" class="a-sr" type="radio" name="court_type" :value="type.value" required>
                                        <span class="a-index">{{ indexLabel(i + 1) }}</span>
                                        <span class="act-choice__name">{{ type.label }}</span>
                                    </label>
                                </div>
                                <p v-if="err('court_type')" id="court-court_type-error" class="a-field__error" role="alert">{{ err('court_type') }}</p>

                                <div v-if="courtsForType.length > 1" class="act-sub">
                                    <p :id="'court-number-label'" class="a-field__label">{{ L.selectCourt }} *</p>
                                    <div class="act-choices" role="radiogroup" aria-labelledby="court-number-label">
                                        <label v-for="court in courtsForType" :key="court.id" class="act-choice act-choice--chip" :class="{ 'is-on': form.court_number === court.court_number }">
                                            <input v-model="form.court_number" class="a-sr" type="radio" name="court_number" :value="court.court_number" required>
                                            <span>{{ courtName(court) }}</span>
                                        </label>
                                    </div>
                                </div>
                                <p v-if="err('court_number')" id="court-court_number-error" class="a-field__error" role="alert">{{ err('court_number') }}</p>

                                <div v-if="priceOptions.length > 1" class="act-sub">
                                    <p id="court-option-label" class="a-field__label">{{ L.option }} *</p>
                                    <div class="act-choices" role="radiogroup" aria-labelledby="court-option-label">
                                        <label v-for="option in priceOptions" :key="option.key" class="act-choice act-choice--chip" :class="{ 'is-on': form.price_option === option.key }">
                                            <input v-model="form.price_option" class="a-sr" type="radio" name="price_option" :value="option.key" required>
                                            <span>{{ ml(option.label) }}</span>
                                        </label>
                                    </div>
                                </div>

                                <div v-if="rateList.length" class="act-rates">
                                    <p class="a-field__label">{{ L.perHour }}</p>
                                    <ul>
                                        <li v-for="(rate, index) in rateList" :key="index">
                                            <span v-if="rate.label" class="a-muted">{{ rate.label }}</span>
                                            <span class="a-num">{{ rate.price }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </fieldset>

                            <!-- 02 Date & time -->
                            <fieldset class="a-fieldset act-step">
                                <legend class="a-label a-label--fg act-step__legend"><span class="a-index">02</span> {{ L.dateTime }}</legend>

                                <div class="a-field act-date">
                                    <DateField id="court-booking_date" v-model="form.booking_date" :label="`${t('activities.date')} *`" :min="todayISO()" required :invalid="!!err('booking_date')" :describedby="err('booking_date') ? 'court-booking_date-error' : null" />
                                    <p v-if="err('booking_date')" id="court-booking_date-error" class="a-field__error" role="alert">{{ err('booking_date') }}</p>
                                </div>

                                <p v-if="!form.booking_date" class="a-small a-muted act-hint">{{ L.pickDate }}</p>

                                <div v-if="form.booking_date" class="act-slots-block">
                                    <p id="court-from-label" class="a-field__label">{{ L.from }} *</p>
                                    <div v-if="loadingSlots" class="act-loading" role="status">
                                        <span class="act-loading__line" aria-hidden="true"></span>
                                        <span class="a-small a-muted">{{ L.loading }}</span>
                                    </div>
                                    <Notice v-else-if="availableSlots.length === 0" tone="warn">{{ L.noSlots }}</Notice>
                                    <div v-else class="act-slots" role="group" aria-labelledby="court-from-label">
                                        <button
                                            v-for="slot in availableSlots"
                                            :key="slot"
                                            type="button"
                                            class="act-slot"
                                            :class="{ 'is-on': form.start_time === slot }"
                                            :aria-pressed="form.start_time === slot ? 'true' : 'false'"
                                            @click="selectTimeSlot(slot)"
                                        >{{ slot }}</button>
                                    </div>
                                    <p v-if="err('start_time')" id="court-start_time-error" class="a-field__error" role="alert">{{ err('start_time') }}</p>
                                </div>

                                <div v-if="form.start_time && endTimeOptions.length" class="act-slots-block">
                                    <p id="court-until-label" class="a-field__label">{{ L.until }} *</p>
                                    <div class="act-slots" role="group" aria-labelledby="court-until-label">
                                        <button
                                            v-for="slot in endTimeOptions"
                                            :key="slot"
                                            type="button"
                                            class="act-slot"
                                            :class="{ 'is-on': form.end_time === slot }"
                                            :aria-pressed="form.end_time === slot ? 'true' : 'false'"
                                            @click="form.end_time = slot"
                                        >{{ slot }}</button>
                                    </div>
                                    <p v-if="err('end_time')" id="court-end_time-error" class="a-field__error" role="alert">{{ err('end_time') }}</p>
                                </div>

                                <!-- Selected time & price -->
                                <div v-if="form.start_time && form.end_time" class="act-ticket" aria-live="polite">
                                    <div class="act-ticket__head">
                                        <p class="a-label">{{ L.selected }}</p>
                                        <p class="act-ticket__time a-num">{{ form.start_time }} – {{ form.end_time }}</p>
                                        <p class="a-small a-muted">
                                            {{ bookingDay }}<template v-if="selectedCourt"> · {{ courtName(selectedCourt) }}</template><template v-if="priceOptions.length > 1 && selectedOption"> · {{ ml(selectedOption.label) }}</template>
                                        </p>
                                    </div>
                                    <dl v-if="price" class="act-ticket__lines">
                                        <template v-if="price.lines.length > 1">
                                            <div v-for="line in price.lines" :key="line.from">
                                                <dt>{{ line.from }} – {{ line.to }} × {{ formatPrice(line.rate) }}</dt>
                                                <dd>{{ formatPrice(line.amount) }}</dd>
                                            </div>
                                        </template>
                                        <div class="is-total">
                                            <dt>{{ L.total }}</dt>
                                            <dd>{{ formatPrice(price.total) }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </fieldset>

                            <!-- 03 Details -->
                            <fieldset class="a-fieldset act-step">
                                <legend class="a-label a-label--fg act-step__legend"><span class="a-index">03</span> {{ L.details }}</legend>
                                <div class="a-form a-form--2">
                                    <Field id="court-name" :label="`${t('activities.your_name')} *`" :error="err('name')">
                                        <input id="court-name" v-model="form.name" class="a-input" type="text" autocomplete="name" required v-bind="aria('name')">
                                    </Field>
                                    <Field id="court-email" :label="`${t('activities.your_email')} *`" :error="err('email')">
                                        <input id="court-email" v-model="form.email" class="a-input" type="email" autocomplete="email" required v-bind="aria('email')">
                                    </Field>
                                    <Field id="court-phone" :label="t('activities.phone')" :error="err('phone')">
                                        <input id="court-phone" v-model="form.phone" class="a-input" type="tel" autocomplete="tel" v-bind="aria('phone')">
                                    </Field>
                                    <div class="a-field">
                                        <Stepper id="court-players" v-model="form.players" :label="`${t('activities.number_of_players')} *`" :min="1" :max="maxPlayers" :invalid="!!err('players')" />
                                        <p v-if="err('players')" id="court-players-error" class="a-field__error" role="alert">{{ err('players') }}</p>
                                    </div>
                                    <Field id="court-message" :label="t('activities.message')" :error="err('message')" class="a-span-2">
                                        <textarea id="court-message" v-model="form.message" class="a-input" rows="3" v-bind="aria('message')"></textarea>
                                    </Field>
                                </div>
                            </fieldset>

                            <div class="act-submit">
                                <button type="submit" class="a-btn a-btn--solid" :disabled="form.processing">
                                    {{ form.processing ? t('activities.sending') : t('activities.submit_booking') }}
                                    <Icon name="arrow" />
                                </button>
                                <p v-if="price" class="act-submit__total"><span class="a-label">{{ L.total }}</span> <span class="a-num">{{ formatPrice(price.total) }}</span></p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Come visit -->
            <section class="act-band" aria-labelledby="visit-title">
                <div class="act-band__media a-parallax" aria-hidden="true">
                    <div class="a-frame__layer">
                        <img v-defer v-bind="ctaImage" alt="" loading="lazy" decoding="async" width="1920" height="739">
                    </div>
                </div>
                <div class="a-wrap act-band__content">
                    <p v-reveal class="a-label act-band__label">{{ t('activities.hero_subtitle') }}</p>
                    <Heading id="visit-title" :text="t('activities.come_visit')" size="h1" />
                    <p v-reveal="160" class="a-lead act-band__lead">{{ t('activities.spend_quality_time') }}</p>
                    <div v-reveal="240" class="act-band__actions">
                        <a href="#book-court" class="a-btn a-btn--light">{{ t('activities.book_court') }} <Icon name="arrow" /></a>
                        <ALink href="/contacts" class="a-link">{{ t('nav.contact') }} <Icon name="arrow" /></ALink>
                    </div>
                </div>
            </section>
        </div>

        <!-- ============================== SPA ============================== -->
        <div v-show="activeTab === 'spa'" id="panel-spa" role="tabpanel" aria-labelledby="tab-spa" tabindex="-1" class="act-panel">
            <!-- Intro -->
            <section class="a-section a-tone-paper act-spa" aria-labelledby="spa-title">
                <div class="a-wrap a-grid act-spa__grid">
                    <div class="a-col act-spa__text">
                        <p v-reveal class="a-label">{{ spaWellness }}</p>
                        <Heading id="spa-title" :text="t('activities.spa_title')" class="act-spa__title" />
                        <p v-reveal class="a-lead">{{ t('activities.spa_intro') }}</p>
                        <div v-reveal="140" class="act-spa__hours"><Hours :items="spaHours" /></div>
                    </div>
                    <div class="a-col act-spa__media">
                        <ImageFrame src="img/spa/26991eb2-5b77-4586-8283-1e6d42e61df8-scaled.webp" :alt="spaWellness" ratio="4/5" position="62% 50%" sizes="(min-width: 900px) 42vw, 100vw" parallax />
                        <ImageFrame class="act-spa__inset" src="img/spa/spa_2.webp" :alt="t('activities.hammam')" ratio="1/1" sizes="(min-width: 900px) 18vw, 50vw" />
                    </div>
                </div>
            </section>

            <!-- Treatments -->
            <section class="a-section a-tone-stone act-treat" aria-labelledby="treat-title">
                <div class="a-wrap">
                    <SectionHead :label="t('activities.our_services')" :title="t('activities.spa_services_title')" heading-id="treat-title" />
                    <div class="a-grid act-treat__list">
                        <article v-for="(service, i) in spaServices" :key="service.title" class="a-col act-treat__item" :aria-labelledby="`treat-${i}`">
                            <ImageFrame :src="service.image" :alt="service.title" ratio="4/5" :position="service.position" sizes="(min-width: 900px) 30vw, 100vw" />
                            <p class="a-index">{{ indexLabel(i + 1) }}</p>
                            <h3 :id="`treat-${i}`" class="a-h3">{{ service.title }}</h3>
                            <p class="a-muted">{{ service.text }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Spa photographs -->
            <section class="act-spa-gal a-tone-paper" :aria-label="spaWellness">
                <ul class="act-spa-gal__list">
                    <li v-for="(image, i) in spaGallery" :key="image.src">
                        <ImageFrame :src="image.src" :alt="image.alt" :ratio="i === 1 ? '4/5' : '3/4'" sizes="(min-width: 769px) 34vw, 100vw" :reveal="i === 1 ? 'clip' : 'fade'" />
                    </li>
                </ul>
            </section>

            <!-- Book a treatment -->
            <section class="a-section a-tone-cypress act-spa-cta" aria-labelledby="spa-cta-title">
                <div class="a-wrap a-grid act-spa-cta__grid">
                    <div class="a-col act-spa-cta__head">
                        <p v-reveal class="a-label">{{ spaWellness }}</p>
                        <Heading id="spa-cta-title" :text="t('activities.spa_cta_title')" size="h1" class="act-spa-cta__title" />
                    </div>
                    <div class="a-col act-spa-cta__body">
                        <p v-reveal class="a-lead">{{ t('activities.spa_cta_desc') }}</p>
                        <div v-reveal="120" class="act-spa-cta__actions">
                            <ALink href="/contacts" class="a-btn a-btn--solid">{{ t('activities.book_appointment') }} <Icon name="arrow" /></ALink>
                        </div>
                        <dl v-reveal="200" class="act-spa-cta__lines">
                            <div v-if="site.contact?.phone">
                                <dt class="a-label">{{ t('activities.phone') }}</dt>
                                <dd><a :href="site.contact.phone_href" class="a-h4">{{ site.contact.phone }}</a></dd>
                            </div>
                            <div v-if="site.contact?.email_spa || site.contact?.email">
                                <dt class="a-label">{{ t('contact.email_label') }}</dt>
                                <dd><a :href="`mailto:${site.contact.email_spa || site.contact.email}`" class="a-inline-link">{{ site.contact.email_spa || site.contact.email }}</a></dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>
        </div>
    </Layout>
</template>

<style scoped>
/* ---------------- Split hero ---------------- */
.act-hero { display: grid; grid-template-rows: 1fr 1fr; height: 92vh; height: 92svh; min-height: 620px; }
.act-hero::after { display: none; }
.act-hero__half { position: relative; display: block; overflow: hidden; isolation: isolate; color: var(--a-paper); background: var(--a-cypress-deep); }
.act-hero__half::after {
    content: ''; position: absolute; inset: 0; z-index: 0; pointer-events: none;
    background: linear-gradient(to top, rgba(18, 17, 14, .55) 0%, rgba(18, 17, 14, .12) 45%, rgba(18, 17, 14, .1) 100%);
    transition: background-color .8s var(--a-ease);
}
.act-hero__half.is-sport::after { background: linear-gradient(to bottom, rgba(18, 17, 14, .5) 0%, rgba(18, 17, 14, .1) 30%, rgba(18, 17, 14, .16) 62%, rgba(18, 17, 14, .5) 100%); }
.act-hero__img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 1.6s var(--a-ease); }
.act-hero__half.is-sport .act-hero__img { object-position: 50% 62%; }
.act-hero__half.is-spa .act-hero__img { object-position: 46% 60%; }
.act-hero__cap {
    position: absolute; z-index: 1; left: var(--a-gutter); right: var(--a-gutter);
    display: grid; grid-template-columns: auto 1fr; align-items: baseline; column-gap: 14px; row-gap: 4px;
}
.act-hero__half.is-sport .act-hero__cap { top: calc(var(--a-header-h) + 14px); }
.act-hero__half.is-spa .act-hero__cap { bottom: calc(24px + var(--a-switcher, 0px)); }
.act-hero__idx { color: var(--a-bronze-light); }
.act-hero__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.625rem, 1.3rem + 1.4vw, 2.75rem); line-height: 1; }
.act-hero__desc { grid-column: 2; color: rgba(245, 241, 234, .86); }
.act-hero__title {
    position: absolute; z-index: 2; left: 0; right: 0; top: 50%; transform: translateY(-50%);
    display: grid; justify-items: center; gap: 12px; padding-inline: var(--a-gutter);
    text-align: center; pointer-events: none;
}
.act-hero__title :deep(h1) { text-shadow: 0 2px 40px rgba(18, 17, 14, .35); }
.act-hero__label { color: rgba(245, 241, 234, .9); }
.act-hero__half:focus-visible { outline-offset: -6px; }

@media (min-width: 769px) {
    .act-hero { grid-template-rows: none; grid-template-columns: 1fr 1fr; height: 100vh; height: 100svh; min-height: 600px; }
    .act-hero__half.is-sport::after, .act-hero__half::after { background: linear-gradient(to top, rgba(18, 17, 14, .62) 0%, rgba(18, 17, 14, .18) 36%, rgba(18, 17, 14, .12) 70%, rgba(18, 17, 14, .42) 100%); }
    .act-hero__half.is-sport .act-hero__cap, .act-hero__half.is-spa .act-hero__cap { top: auto; bottom: calc(clamp(36px, 2.4vw + 26px, 64px) + var(--a-switcher, 0px)); }
    .act-hero__half.is-spa .act-hero__cap { left: clamp(24px, 3vw, 56px); }
    .act-hero__half.is-sport .act-hero__cap { right: clamp(24px, 3vw, 56px); }
    .act-hero__half + .act-hero__half { border-left: 1px solid rgba(245, 241, 234, .28); }
    .act-hero__title { top: 46%; }
}
@media (min-width: 769px) and (hover: hover) {
    .act-hero__half:hover .act-hero__img { transform: scale(1.035); }
    .act-hero:has(.act-hero__half:hover) .act-hero__half:not(:hover)::after { background-color: rgba(18, 17, 14, .28); }
}
@media (max-width: 768px) {
    /* Phones: a stacked diptych with the title on the seam; the chapter names live in the tabs right below */
    .act-hero__half + .act-hero__half { border-top: 1px solid rgba(245, 241, 234, .32); }
    .act-hero__half.is-sport::after { background: linear-gradient(to bottom, rgba(18, 17, 14, .46) 0%, rgba(18, 17, 14, .06) 34%, rgba(18, 17, 14, .1) 60%, rgba(18, 17, 14, .58) 100%); }
    .act-hero__half.is-spa::after { background: linear-gradient(to bottom, rgba(18, 17, 14, .58) 0%, rgba(18, 17, 14, .14) 38%, rgba(18, 17, 14, .08) 70%, rgba(18, 17, 14, .3) 100%); }
    .act-hero__cap { position: absolute !important; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
    .act-hero__title { top: 50%; gap: 8px; transform: translateY(calc(-50% - 12px)); }
    .act-hero__title :deep(h1) { font-size: clamp(3.25rem, 2rem + 6vw, 5rem); }
}

/* ---------------- Tabs ---------------- */
.act-tabs-wrap { scroll-margin-top: 12px; padding-top: clamp(28px, 3vw, 48px); }
.act-tabs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: var(--a-gap); }
.act-tab {
    position: relative; display: grid; grid-template-columns: auto 1fr; align-items: baseline; column-gap: 12px; row-gap: 6px;
    padding: 22px 0 24px; text-align: left; color: var(--a-fg-muted); cursor: pointer;
    border-top: 1px solid var(--a-rule); transition: color .5s var(--a-ease);
}
.act-tab::before {
    content: ''; position: absolute; left: 0; right: 0; top: -1px; height: 2px; background: var(--a-fg);
    transform: scaleX(0); transform-origin: 0 50%; transition: transform .8s var(--a-ease);
}
.act-tab.is-active { color: var(--a-fg); }
.act-tab.is-active::before { transform: scaleX(1); }
.act-tab:hover { color: var(--a-fg); }
.act-tab__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: clamp(1.75rem, 1.3rem + 2vw, 3.5rem); line-height: 1; }
.act-tab__desc { grid-column: 2; color: inherit; opacity: .9; }
.act-tab .a-index { color: var(--a-accent); }
@media (max-width: 639px) {
    .act-tab { grid-template-columns: 1fr; }
    .act-tab__desc { grid-column: 1; }
}
.act-panel:focus { outline: none; }

/* ---------------- Courts ---------------- */
.act-courts__grid { row-gap: 48px; }
.act-courts__text { display: grid; gap: 20px; align-content: start; }
.act-courts__title { margin-bottom: 8px; }
.act-courts__lead { margin-top: 8px; }
.act-courts__hours { margin-top: 16px; max-width: 26em; }
.act-courts__media { position: relative; }
.act-courts__inset { width: 52%; margin: -30% 0 0 auto; position: relative; z-index: 1; border: 8px solid var(--a-paper); background: var(--a-paper); }
@media (min-width: 900px) {
    .act-courts__text { grid-column: 1 / span 5; padding-top: clamp(24px, 4vw, 72px); }
    .act-courts__media { grid-column: 7 / span 5; }
    .act-courts__inset { position: absolute; width: 46%; left: -22%; bottom: -12%; margin: 0; border-width: 12px; }
}

.act-ledger { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 var(--a-gap); margin-top: clamp(72px, 9vw, 160px); border-top: 1px solid var(--a-rule-strong); }
.act-ledger__item { display: grid; gap: 10px; align-content: start; padding: 22px 0 26px; border-bottom: 1px solid var(--a-rule); }
.act-ledger__n { font-size: clamp(2.75rem, 2rem + 3vw, 5.5rem); line-height: .9; color: var(--a-fg); }
.act-ledger__label { font-size: var(--a-fs-small); line-height: 1.4; color: var(--a-fg-muted); max-width: 14em; }
.act-ledger__item:last-child { grid-column: 1 / -1; }
@media (min-width: 900px) {
    .act-ledger { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    .act-ledger__item { padding: 28px 24px 8px 0; border-bottom: 0; }
    .act-ledger__item + .act-ledger__item { padding-left: 24px; border-left: 1px solid var(--a-rule); }
    .act-ledger__item:last-child { grid-column: auto; }
}

.act-pitch { row-gap: 40px; margin-top: clamp(72px, 8vw, 144px); align-items: end; }
.act-pitch__text { display: grid; gap: 28px; justify-items: start; align-content: center; }
.act-pitch__rule { width: 48px; height: 1px; background: var(--a-accent); }
.act-pitch__quote { max-width: 18em; font-weight: 300; }
@media (max-width: 899px) {
    .act-pitch__media { grid-column: 1 / span 5; }
}
@media (min-width: 900px) {
    .act-pitch { align-items: center; }
    .act-pitch__media { grid-column: 2 / span 4; }
    .act-pitch__text { grid-column: 7 / span 5; }
}

/* ---------------- Fitness ---------------- */
.act-fit__grid { row-gap: 56px; align-items: center; }
.act-fit__media { position: relative; }
.act-fit__media > :first-child { width: 80%; }
.act-fit__inset { width: 50%; margin: -42% 0 0 auto; position: relative; z-index: 1; border: 8px solid var(--a-stone); background: var(--a-stone); }
.act-fit__text { display: grid; gap: 20px; align-content: start; }
.act-fit__title { margin-bottom: 8px; }
.act-fit__hours { margin-top: 16px; }
@media (min-width: 900px) {
    .act-fit__media { grid-column: 1 / span 6; padding-bottom: 12%; }
    .act-fit__media > :first-child { width: 72%; }
    .act-fit__inset { position: absolute; right: 0; bottom: 0; width: 44%; margin: 0; border-width: 12px; }
    .act-fit__text { grid-column: 8 / span 5; }
}

/* ---------------- Facilities ---------------- */
.act-feat__grid { row-gap: 48px; }
.act-feat__title { margin-top: 18px; }
.act-feat__list { display: grid; gap: 0 var(--a-gap); }
.act-feat__list li { display: flex; align-items: baseline; gap: 16px; padding: 18px 0; border-top: 1px solid var(--a-rule); }
.act-feat__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: var(--a-fs-h4); line-height: 1.2; }
@media (min-width: 640px) { .act-feat__list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (min-width: 900px) {
    .act-feat__head { grid-column: 1 / span 4; }
    .act-feat__list { grid-column: 6 / span 7; }
}

/* ---------------- Gym rail ---------------- */
.act-gym :deep(.a-frame__caption) { display: flex; gap: 12px; align-items: baseline; }
@media (min-width: 900px) {
    .act-gym__rail :deep(.a-rail__track) { --rail-w: calc((min(100vw, var(--a-maxw)) - 2 * var(--a-gutter) - 2 * var(--a-gap)) / 3); }
    .act-gym__rail :deep(.a-rail__track > li:nth-child(2)) { padding-top: clamp(40px, 5vw, 96px); }
    .act-gym__rail :deep(.a-rail__foot) { display: none; }
}

/* ---------------- Booking ---------------- */
.act-book__grid { row-gap: 48px; align-items: start; }
.act-book__sticky { display: grid; gap: 18px; align-content: start; }
.act-book__title { margin-bottom: 6px; }
.act-book__desc { max-width: 26em; }
.act-book__hours { margin-top: 12px; }
.act-book__phone { display: grid; gap: 6px; margin-top: 8px; color: var(--a-fg); }
@media (min-width: 900px) {
    .act-book__intro { grid-column: 1 / span 4; align-self: stretch; }
    .act-book__sticky { position: sticky; top: calc(var(--a-header-h) + 32px); }
    .act-book__main { grid-column: 6 / span 7; }
}
.act-book__success { margin-bottom: 40px; scroll-margin: 120px; }

.act-form { display: grid; gap: clamp(48px, 5vw, 72px); }
.act-step { display: grid; gap: 24px; }
.act-step__legend { display: flex; align-items: baseline; gap: 14px; width: 100%; padding-bottom: 14px; margin-bottom: 22px; border-bottom: 1px solid var(--a-fg); }
.act-sub { display: grid; gap: 12px; }

.act-choices { display: flex; flex-wrap: wrap; gap: 10px; }
.act-choices--types { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0; border: 1px solid var(--a-rule-strong); }
.act-choice { position: relative; cursor: pointer; transition: background-color .4s var(--a-ease), color .4s var(--a-ease), border-color .4s; }
.act-choice--type { display: grid; gap: 18px; align-content: space-between; min-height: 116px; padding: 16px 16px 18px; }
.act-choice--type + .act-choice--type { border-left: 1px solid var(--a-rule-strong); }
.act-choice__name { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: clamp(1.125rem, 1rem + .6vw, 1.5rem); line-height: 1.12; }
.act-choice--type:hover { background: rgba(30, 28, 25, .04); }
.act-choice--type.is-on { background: var(--a-ink); color: var(--a-paper); }
.act-choice--type.is-on .a-index { color: var(--a-bronze-light); }
.act-choice--chip { display: inline-flex; align-items: center; min-height: 44px; padding: 0 18px; border: 1px solid var(--a-rule-strong); font-size: var(--a-fs-small); }
.act-choice--chip:hover { border-color: var(--a-fg); }
.act-choice--chip.is-on { background: var(--a-ink); border-color: var(--a-ink); color: var(--a-paper); }
.act-choice:has(input:focus-visible) { outline: 2px solid var(--a-accent); outline-offset: 3px; }
@media (max-width: 639px) {
    /* Phones: the three court types as a list (long Macedonian names need the width) */
    .act-choices--types { grid-template-columns: 1fr; }
    .act-choice--type { grid-template-columns: auto 1fr; align-items: baseline; gap: 14px; min-height: 60px; padding: 16px 16px; }
    .act-choice--type + .act-choice--type { border-left: 0; border-top: 1px solid var(--a-rule-strong); }
}

.act-rates { display: grid; gap: 10px; padding: 18px 20px; background: rgba(30, 28, 25, .04); }
.act-rates ul { display: flex; flex-wrap: wrap; gap: 6px 28px; }
.act-rates li { display: flex; align-items: baseline; gap: 10px; }
.act-rates .a-num { font-size: 1.25rem; }

.act-date { max-width: 360px; }
.act-hint { margin-top: -6px; }
.act-slots-block { display: grid; gap: 12px; }
.act-slots { display: grid; grid-template-columns: repeat(auto-fill, minmax(76px, 1fr)); gap: 8px; }
.act-slot {
    min-height: 48px; padding: 0 6px; border: 1px solid var(--a-rule-strong); color: var(--a-fg); cursor: pointer;
    font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: 1.125rem; font-variant-numeric: tabular-nums lining-nums;
    transition: background-color .35s var(--a-ease), color .35s, border-color .35s;
}
.act-slot:hover { border-color: var(--a-fg); }
.act-slot.is-on { background: var(--a-ink); color: var(--a-paper); border-color: var(--a-ink); }
@media (max-width: 479px) { .act-slots { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

.act-loading { display: flex; align-items: center; gap: 14px; min-height: 48px; }
.act-loading__line { position: relative; width: 64px; height: 1px; overflow: hidden; background: var(--a-rule); }
.act-loading__line::after { content: ''; position: absolute; inset: 0; background: var(--a-fg); transform: translateX(-100%); animation: act-load 1.2s var(--a-ease-in-out) infinite; }
@keyframes act-load { to { transform: translateX(100%); } }

.act-ticket { display: grid; gap: 16px; padding: clamp(20px, 2.4vw, 32px); background: var(--a-paper); border-left: 2px solid var(--a-accent); }
.act-ticket__head { display: grid; gap: 4px; }
.act-ticket__time { font-size: clamp(2rem, 1.6rem + 1.6vw, 3rem); line-height: 1.05; margin-top: 4px; }
.act-ticket__lines { display: grid; border-top: 1px solid var(--a-rule); }
.act-ticket__lines > div { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid var(--a-rule); font-size: var(--a-fs-small); }
.act-ticket__lines dt { color: var(--a-fg-muted); }
.act-ticket__lines .is-total { border-bottom: 0; padding-top: 14px; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 340; font-size: 1.375rem; }
.act-ticket__lines .is-total dt { color: var(--a-fg); }

.act-submit { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px 36px; }
.act-submit__total { display: flex; align-items: baseline; gap: 12px; }
.act-submit__total .a-num { font-size: 1.5rem; }

/* ---------------- Come visit band ---------------- */
.act-band { position: relative; isolation: isolate; overflow: hidden; min-height: 480px; height: 68vh; height: 68svh; display: flex; align-items: flex-end; color: var(--a-paper); background: var(--a-cypress); }
.act-band__media { position: absolute; inset: 0; z-index: -2; overflow: hidden; }
.act-band__media img { width: 100%; height: 100%; object-fit: cover; object-position: 30% 50%; }
.act-band::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(18, 17, 14, .7), rgba(18, 17, 14, .1) 70%); }
@media (min-width: 900px) { .act-band { height: 82vh; height: 82svh; min-height: 560px; } }
.act-band__content { display: grid; gap: 20px; justify-items: start; padding-bottom: clamp(48px, 6vw, 112px); }
.act-band__label { color: rgba(245, 241, 234, .85); }
.act-band__lead { max-width: 24em; color: rgba(245, 241, 234, .9); }
.act-band__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 32px; margin-top: 12px; }
.act-band .a-link { color: var(--a-paper); }

/* ---------------- Spa ---------------- */
.act-spa__grid { row-gap: 56px; }
.act-spa__text { display: grid; gap: 22px; align-content: start; }
.act-spa__title { margin-bottom: 6px; }
.act-spa__hours { margin-top: 12px; max-width: 26em; }
.act-spa__media { position: relative; }
.act-spa__inset { width: 50%; margin: -24% auto 0 0; position: relative; z-index: 1; border: 8px solid var(--a-paper); background: var(--a-paper); }
@media (min-width: 900px) {
    .act-spa__text { grid-column: 1 / span 5; padding-top: clamp(24px, 4vw, 72px); }
    .act-spa__media { grid-column: 7 / span 6; }
    .act-spa__inset { position: absolute; width: 40%; left: -16%; bottom: -10%; margin: 0; border-width: 12px; }
}

.act-treat__list { row-gap: 64px; margin-top: clamp(48px, 5vw, 88px); }
.act-treat__item { display: grid; gap: 14px; align-content: start; }
.act-treat__item .a-index { margin-top: 10px; }
@media (min-width: 900px) {
    .act-treat__item { grid-column: span 4; }
    .act-treat__item:nth-child(2) { margin-top: clamp(48px, 6vw, 112px); }
}

.act-spa-gal { padding-block: var(--a-section); }
.act-spa-gal__list { display: grid; gap: var(--a-gap); padding-inline: var(--a-gutter); }
@media (min-width: 769px) {
    .act-spa-gal__list { grid-template-columns: 1fr 1.15fr 1fr; align-items: end; max-width: var(--a-maxw); margin-inline: auto; }
    .act-spa-gal__list li:nth-child(1) { margin-bottom: 18%; }
}
@media (max-width: 768px) {
    .act-spa-gal__list { grid-template-columns: repeat(6, minmax(0, 1fr)); row-gap: 24px; }
    .act-spa-gal__list li:nth-child(1) { grid-column: 1 / span 4; }
    .act-spa-gal__list li:nth-child(2) { grid-column: 2 / span 5; }
    .act-spa-gal__list li:nth-child(3) { grid-column: 1 / span 4; }
}

.act-spa-cta__grid { row-gap: 32px; align-items: end; }
.act-spa-cta__title { margin-top: 18px; }
.act-spa-cta__body { display: grid; gap: 28px; justify-items: start; }
.act-spa-cta__lines { display: grid; gap: 18px; width: 100%; padding-top: 22px; border-top: 1px solid var(--a-rule); }
.act-spa-cta__lines dd { margin-top: 4px; overflow-wrap: anywhere; }
.act-spa-cta__lines a { color: var(--a-fg); }
@media (min-width: 900px) {
    .act-spa-cta__head { grid-column: 1 / span 6; }
    .act-spa-cta__body { grid-column: 8 / span 5; }
}
</style>
