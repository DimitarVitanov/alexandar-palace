<script setup>
// Activities · split hero (tennis court | spa pool, 50vw each, the tennis photo is the preloaded LCP),
// then two tabs like classic. Sport: courts, a full-height triptych, the fitness centre and the court
// booking (GET /activities/available-slots, POST /activities/book: same fields, rules and success
// state as classic, priced per hour by @/utils/courtPricing). Spa: pool, treatments, a closing call.
import { ref, computed, watch, nextTick, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import Frame from '../Components/Frame.vue';
import Field from '../Components/Field.vue';
import Stepper from '../Components/Stepper.vue';
import Rail from '../Components/Rail.vue';
import Lightbox from '../Components/Lightbox.vue';
import ScrollHint from '../Components/ScrollHint.vue';
import { useHero, responsiveImage } from '@/composables/useResponsiveImage';
import { calculatePrice, getPriceOption, toMinutes, toTime } from '@/utils/courtPricing';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';
import { LIBRARY, formatDate } from '../media';

const props = defineProps({
    seo: { type: Object, default: () => ({}) },
    courts: { type: [Object, Array], default: () => ({}) },
});

const page = usePage();
const heroImg = useHero();
const { t, ml, locale, s, site, siteName } = useB();
const libAlt = (src) => ml(LIBRARY.find((p) => p.src === src)?.alt || {});
const reduced = () => window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

// ───────────── Tabs (classic: Sport | SPA) ─────────────
const tab = ref('sport');
const tabsEl = ref(null);
const choose = (key, scroll = false) => {
    tab.value = key;
    if (typeof history !== 'undefined') history.replaceState(history.state, '', `#${key}`);
    if (scroll) nextTick(() => tabsEl.value?.scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth', block: 'start' }));
};
const onTabKey = (e) => {
    if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
    e.preventDefault();
    const next = tab.value === 'sport' ? 'spa' : 'sport';
    choose(e.key === 'Home' ? 'sport' : e.key === 'End' ? 'spa' : next);
    nextTick(() => document.getElementById(`b-tab-${tab.value}`)?.focus());
};
onMounted(() => {
    const hash = window.location.hash;
    if (hash === '#spa') tab.value = 'spa';
    if (hash === '#spa' || hash === '#sport') nextTick(() => tabsEl.value?.scrollIntoView({ block: 'start' }));
    if (hash === '#book-court') nextTick(() => document.getElementById('book-court')?.scrollIntoView({ block: 'start' }));
});

// ───────────── Court booking (logic as classic Activities.vue) ─────────────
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

watch(() => form.court_type, () => {
    const courts = courtsForType.value;
    if (courts.length > 0) form.court_number = courts[0].court_number;
});
watch(selectedCourt, () => {
    form.price_option = priceOptions.value[0]?.key ?? null;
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

watch([() => form.court_type, () => form.court_number, () => form.price_option, () => form.booking_date], async () => {
    form.start_time = '';
    form.end_time = '';
    if (form.court_type && form.court_number && form.booking_date) {
        await fetchAvailableSlots();
    } else {
        availableSlots.value = [];
    }
});

// A changed date or time clears its old validation message
watch(() => form.booking_date, () => form.clearErrors('booking_date'));
watch(() => [form.start_time, form.end_time], () => form.clearErrors('start_time', 'end_time'));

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
// "until 15:00 — 400 MKD / until 19:00 — 500 MKD / after 19:00 — 600 MKD"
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

const maxPlayers = computed(() => selectedCourt.value?.max_players || 22);
watch(maxPlayers, (max) => {
    if (form.players > max) form.players = max;
});

// Only show the flash message after this form was sent (the footer newsletter also flashes)
const courtSent = ref(false);
const sentMessage = computed(() => (courtSent.value ? page.props.flash?.success : ''));
const okEl = ref(null);
const submitBooking = () => {
    form.post('/activities/book', {
        preserveScroll: true,
        onSuccess: () => {
            courtSent.value = true;
            form.reset();
            nextTick(() => okEl.value?.scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth', block: 'center' }));
        },
        onError: () => nextTick(() => {
            document.querySelector('#book-court [aria-invalid="true"], #book-court .b-field__error')
                ?.scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth', block: 'center' });
        }),
    });
};
const err = (key) => form.errors[key] || '';

const pad = (n) => String(n).padStart(2, '0');
const now = new Date();
const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;

const courtName = (court) => ml(court?.name_translations) || court?.name
    || ml({ en: `Court #${court?.court_number}`, mk: `Терен бр. ${court?.court_number}`, sr: `Teren br. ${court?.court_number}`, tr: `Kort #${court?.court_number}`, sq: `Fusha nr. ${court?.court_number}` });

// Lowest hourly rate of a court type ("from 400 MKD / hour" on the type cards)
const fromPrice = (type) => {
    const list = props.courts?.[type] || [];
    const prices = list.flatMap((c) => (c.price_options?.length
        ? c.price_options.flatMap((o) => (o.bands || []).map((b) => Number(b.price)))
        : c.price_per_slot != null ? [Number(c.price_per_slot)] : []));
    return prices.length ? Math.min(...prices) : null;
};

const courtTypes = computed(() => [
    { key: 'tennis', label: t('activities.tennis_court'), photo: 'img/library/sport-tennis-racket.webp' },
    { key: 'basketball', label: t('activities.basketball_court'), photo: 'img/library/sport-basketball.webp' },
    { key: 'football', label: t('activities.football_field'), photo: 'img/library/sport-football.webp' },
].map((type) => ({ ...type, from: fromPrice(type.key) })));
const currentType = computed(() => courtTypes.value.find((type) => type.key === form.court_type) || courtTypes.value[0]);

const bookType = (key) => {
    form.court_type = key;
    nextTick(() => document.getElementById('book-court')?.scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth', block: 'start' }));
};

// ───────────── Content ─────────────
const sentence = (text) => (text ? text.charAt(0).toLocaleUpperCase(locale.value) + text.slice(1).toLocaleLowerCase(locale.value) : '');
const sportFeatures = ['personal_instructor', 'cardio_equipment', 'strength_training', 'stretching_room', 'supervised_nutrition', 'exercise_program', 'food_supplements', 'juice_coffee_bar', 'locker_facilities', 'sauna', 'massage'];

const hours = computed(() => ({
    courts: site.value.hours?.sport_courts || '08:00 – 22:00',
    fitnessWeek: site.value.hours?.fitness_weekdays || '06:30 – 22:00',
    fitnessWeekend: site.value.hours?.fitness_weekends || '09:00 – 20:00',
    spaWeek: site.value.hours?.spa_weekdays || '06:00 – 22:00',
    spaWeekend: site.value.hours?.spa_weekends || '09:00 – 20:00',
}));

const courtCounts = computed(() => [
    { n: 4, label: t('activities.tennis_courts') },
    { n: 1, label: t('activities.tennis_court_grass') },
    { n: 2, label: t('activities.basket_courts') },
    { n: 1, label: t('activities.basketball_court') },
    { n: 1, label: t('activities.football_pitch') },
]);

const copy = computed(() => ({
    sportAlt: ml({ en: 'Grass tennis court with the mountains behind', mk: 'Тениски терен со трева и планините во позадина', sr: 'Teniski teren sa travom i planinama u pozadini', tr: 'Arkasında dağlar olan çim tenis kortu', sq: 'Fushë tenisi me bar dhe malet në sfond' }),
    spaAlt: libAlt('img/library/spa-pool-cascade.webp'),
    heroLine: ml({ en: 'Courts, a fitness centre and a spa, within the hotel grounds.', mk: 'Терени, фитнес центар и спа, во кругот на хотелот.', sr: 'Tereni, fitnes centar i spa, u krugu hotela.', tr: 'Otel arazisinde kortlar, fitness merkezi ve spa.', sq: 'Fusha, palestër dhe spa, brenda hotelit.' }),
    tabs: ml({ en: 'Sport or spa', mk: 'Спорт или спа', sr: 'Sport ili spa', tr: 'Spor veya spa', sq: 'Sport apo spa' }),
    courtsLead: ml({
        en: 'Five tennis courts, basketball courts and a football pitch in the hotel grounds, open every day.',
        mk: 'Пет тениски терени, кошаркарски терени и фудбалско игралиште во кругот на хотелот, отворени секој ден.',
        sr: 'Pet teniskih terena, košarkaški tereni i fudbalski teren u krugu hotela, otvoreni svakog dana.',
        tr: 'Otel arazisinde beş tenis kortu, basketbol sahaları ve bir futbol sahası; her gün açık.',
        sq: 'Pesë fusha tenisi, fusha basketbolli dhe një fushë futbolli brenda hotelit, të hapura çdo ditë.',
    }),
    courtsText: ml({
        en: 'Reserve a court online below. After the game, the tennis-court restaurant is right beside the courts.',
        mk: 'Резервирајте терен подолу. По играта, ресторанот на тениско е веднаш до теренот.',
        sr: 'Rezervišite teren ispod. Posle igre, restoran na teniskim terenima je odmah pored.',
        tr: 'Kortunuzu aşağıdan ayırtın. Maçtan sonra tenis kortu restoranı hemen yanı başınızda.',
        sq: 'Rezervoni një fushë më poshtë. Pas lojës, restoranti i tenisit është menjëherë pranë fushave.',
    }),
    hours: ml({ en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari' }),
    trioLabel: ml({ en: 'The courts', mk: 'Терените', sr: 'Tereni', tr: 'Kortlar', sq: 'Fushat' }),
    tennis: ml({ en: 'Tennis', mk: 'Тенис', sr: 'Tenis', tr: 'Tenis', sq: 'Tenis' }),
    basketball: ml({ en: 'Basketball', mk: 'Кошарка', sr: 'Košarka', tr: 'Basketbol', sq: 'Basketboll' }),
    football: ml({ en: 'Football', mk: 'Фудбал', sr: 'Fudbal', tr: 'Futbol', sq: 'Futboll' }),
    fitnessLead: ml({
        en: 'Cybex and Technogym equipment, personal and group training, lockers, and a juice and coffee bar.',
        mk: 'Опрема Cybex и Technogym, персонални и групни тренинзи, гардероби и бар за сокови и кафе.',
        sr: 'Oprema Cybex i Technogym, personalni i grupni treninzi, garderobe i bar za sokove i kafu.',
        tr: 'Cybex ve Technogym ekipmanları, kişisel ve grup antrenmanları, soyunma dolapları, meyve suyu ve kahve barı.',
        sq: 'Pajisje Cybex dhe Technogym, stërvitje personale dhe në grup, dollapë, si dhe bar me lëngje e kafe.',
    }),
    fitnessPhotos: ml({ en: 'The fitness centre', mk: 'Фитнес центарот', sr: 'Fitnes centar', tr: 'Fitness merkezi', sq: 'Palestra' }),
    reservations: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyon', sq: 'Rezervime' }),
    legendCourt: ml({ en: 'Court', mk: 'Терен', sr: 'Teren', tr: 'Kort', sq: 'Fusha' }),
    legendTime: ml({ en: 'Date & time', mk: 'Датум и време', sr: 'Datum i vreme', tr: 'Tarih ve saat', sq: 'Data dhe ora' }),
    legendDetails: ml({ en: 'Your details', mk: 'Ваши податоци', sr: 'Vaši podaci', tr: 'Bilgileriniz', sq: 'Të dhënat tuaja' }),
    selectCourt: ml({ en: 'Select Court', mk: 'Изберете Терен', sr: 'Izaberite Teren', tr: 'Kort Seçin', sq: 'Zgjidhni Fushën' }),
    option: ml({ en: 'Option', mk: 'Опција', sr: 'Opcija', tr: 'Seçenek', sq: 'Opsioni' }),
    pricePerHour: ml({ en: 'Price per hour', mk: 'Цена за 1 час', sr: 'Cena za 1 sat', tr: 'Saatlik ücret', sq: 'Çmimi për 1 orë' }),
    from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
    until: ml({ en: 'Until', mk: 'До', sr: 'Do', tr: 'Bitiş', sq: 'Deri' }),
    loading: ml({ en: 'Loading available slots...', mk: 'Се вчитуваат достапни термини...', sr: 'Učitavanje dostupnih termina...', tr: 'Uygun saatler yükleniyor...', sq: 'Duke ngarkuar orarët e disponueshëm...' }),
    noSlots: ml({ en: 'No available slots for this date. Please select another date.', mk: 'Нема достапни термини за овој датум. Ве молиме изберете друг датум.', sr: 'Nema dostupnih termina za ovaj datum. Molimo izaberite drugi datum.', tr: 'Bu tarih için uygun saat bulunmamaktadır. Lütfen başka bir tarih seçin.', sq: 'Nuk ka orare të disponueshme për këtë datë. Ju lutemi zgjidhni një datë tjetër.' }),
    chooseDate: ml({ en: 'Choose a date to see the free hours.', mk: 'Изберете датум за да ги видите слободните термини.', sr: 'Izaberite datum da biste videli slobodne termine.', tr: 'Boş saatleri görmek için bir tarih seçin.', sq: 'Zgjidhni një datë për të parë oraret e lira.' }),
    selected: ml({ en: 'Selected', mk: 'Избрано', sr: 'Izabrano', tr: 'Seçilen', sq: 'Zgjedhur' }),
    total: ml({ en: 'Total price', mk: 'Вкупна цена', sr: 'Ukupna cena', tr: 'Toplam fiyat', sq: 'Çmimi total' }),
    perHourFrom: (p) => ml({ en: `from ${p} / hour`, mk: `од ${p} / час`, sr: `od ${p} / sat`, tr: `saatlik ${p} itibarıyla`, sq: `nga ${p} / orë` }),
    summary: ml({ en: 'Your booking', mk: 'Вашата резервација', sr: 'Vaša rezervacija', tr: 'Rezervasyonunuz', sq: 'Rezervimi juaj' }),
    time: ml({ en: 'Time', mk: 'Време', sr: 'Vreme', tr: 'Saat', sq: 'Ora' }),
    optional: ml({ en: 'optional', mk: 'по избор', sr: 'opciono', tr: 'isteğe bağlı', sq: 'opsionale' }),
    note: ml({ en: 'This is a booking request: we will reply by e-mail to confirm it.', mk: 'Ова е барање за резервација: ќе ви одговориме по е-пошта за да ја потврдиме.', sr: 'Ovo je zahtev za rezervaciju: odgovorićemo vam e-poštom da je potvrdimo.', tr: 'Bu bir rezervasyon talebidir: onaylamak için size e-posta ile dönüş yapacağız.', sq: 'Kjo është një kërkesë për rezervim: do t\'ju përgjigjemi me email për ta konfirmuar.' }),
    sent: ml({ en: 'Request sent', mk: 'Барањето е испратено', sr: 'Zahtev je poslat', tr: 'Talep gönderildi', sq: 'Kërkesa u dërgua' }),
    afterTitle: ml({ en: 'After the game', mk: 'По играта', sr: 'Posle igre', tr: 'Maçtan sonra', sq: 'Pas lojës' }),
    afterText: ml({ en: 'Lunch on the terrace by the courts, or the pool and sauna in the spa.', mk: 'Ручек на терасата покрај теренот, или базенот и сауната во спа центарот.', sr: 'Ručak na terasi pored terena, ili bazen i sauna u spa centru.', tr: 'Kortların yanındaki terasta öğle yemeği ya da spa\'da havuz ve sauna.', sq: 'Drekë në tarracën pranë fushave, ose pishina dhe sauna në spa.' }),
    theSpa: ml({ en: 'The spa', mk: 'Спа центарот', sr: 'Spa centar', tr: 'Spa', sq: 'Spa' }),
    spaLabel: ml({ en: 'Spa & Wellness', mk: 'Спа и велнес', sr: 'Spa i velnes', tr: 'Spa ve Wellness', sq: 'Spa dhe mirëqenie' }),
    spaTitle: ml({ en: 'Warmth, water and quiet', mk: 'Топлина, вода и тишина', sr: 'Toplina, voda i tišina', tr: 'Sıcaklık, su ve sessizlik', sq: 'Ngrohtësi, ujë dhe qetësi' }),
    spaLead: ml({ en: 'An indoor pool, a sauna, a hammam and massage rooms, inside the hotel.', mk: 'Затворен базен, сауна, хамам и простории за масажа, во самиот хотел.', sr: 'Zatvoreni bazen, sauna, hamam i sobe za masažu, u samom hotelu.', tr: 'Otelin içinde kapalı havuz, sauna, hamam ve masaj odaları.', sq: 'Pishinë e mbyllur, saunë, hamam dhe dhoma masazhi, brenda hotelit.' }),
    spaText: ml({ en: 'Natural stone, warm wood and cotton robes: an hour here, or a whole afternoon.', mk: 'Природен камен, топло дрво и памучни бањарки: еден час или цело попладне.', sr: 'Prirodni kamen, toplo drvo i pamučni bademantili: jedan sat ili celo popodne.', tr: 'Doğal taş, sıcak ahşap ve pamuklu bornozlar: burada bir saat ya da bütün bir öğleden sonra.', sq: 'Gur natyral, dru i ngrohtë dhe rroba pambuku: një orë këtu, ose një pasdite e tërë.' }),
    spaEmail: ml({ en: 'Spa e-mail', mk: 'Е-пошта на спа', sr: 'E-pošta spa centra', tr: 'Spa e-postası', sq: 'Email i spa-së' }),
    poolTitle: ml({ en: 'The indoor pool', mk: 'Затворениот базен', sr: 'Zatvoreni bazen', tr: 'Kapalı havuz', sq: 'Pishina e mbyllur' }),
    poolText: ml({ en: 'A water cascade, warm lights and loungers along the water.', mk: 'Водопад, топли светла и лежалки покрај водата.', sr: 'Kaskada, topla svetla i ležaljke uz vodu.', tr: 'Su şelalesi, sıcak ışıklar ve su kenarında şezlonglar.', sq: 'Ujëvarë, drita të ngrohta dhe shezlongë pranë ujit.' }),
    poolAlt: libAlt('img/library/spa-pool-lights.webp'),
    spaCtaTitle: ml({ en: 'Reserve a treatment', mk: 'Закажете третман', sr: 'Zakažite tretman', tr: 'Bir bakım ayırtın', sq: 'Rezervoni një trajtim' }),
    spaCtaText: ml({ en: 'Write to us or call the hotel to book a massage or a treatment.', mk: 'Пишете ни или јавете се во хотелот за да закажете масажа или третман.', sr: 'Pišite nam ili pozovite hotel da zakažete masažu ili tretman.', tr: 'Masaj veya bakım randevusu için bize yazın ya da oteli arayın.', sq: 'Na shkruani ose telefononi hotelin për të rezervuar një masazh ose trajtim.' }),
    spaCtaAlt: libAlt('img/library/spa-pool-cascade.webp'),
    closingAlt: libAlt('img/about-us-modified.webp'),
}));

const trio = computed(() => [
    { key: 'tennis', name: copy.value.tennis, src: 'img/library/sport-tennis-racket.webp', alt: libAlt('img/library/sport-tennis-racket.webp'), position: '50% 70%' },
    { key: 'basketball', name: copy.value.basketball, src: 'img/library/sport-basketball.webp', alt: libAlt('img/library/sport-basketball.webp'), position: '40% 60%' },
    { key: 'football', name: copy.value.football, src: 'img/library/sport-football.webp', alt: libAlt('img/library/sport-football.webp'), position: '50% 60%' },
]);

const fitnessPhotos = ['img/activities/Fitness3-440x550.webp', 'img/activities/slika-9-440x550.webp', 'img/activities/image00003-440x550.webp', 'img/activities/slika-10-440x550.webp', 'img/activities/Fitness2-440x550.webp'];

const services = computed(() => [
    {
        title: t('activities.hammam'),
        text: ml({ en: 'The traditional Turkish bath: warm stone, steam and foam.', mk: 'Традиционалната турска бања: топол камен, пареа и пена.', sr: 'Tradicionalno tursko kupatilo: topao kamen, para i pena.', tr: 'Geleneksel Türk hamamı: sıcak taş, buhar ve köpük.', sq: 'Banja tradicionale turke: gur i ngrohtë, avull dhe shkumë.' }),
        src: 'img/spa/spa-banner-new-e1639394449773.webp', w: 1814, h: 499, position: '50% 50%',
        alt: ml({ en: 'The hammam', mk: 'Хамамот', sr: 'Hamam', tr: 'Hamam', sq: 'Hamami' }),
    },
    {
        title: t('activities.classical_massages'),
        text: ml({ en: 'Relaxing and sports massage, and body treatments with honey, chocolate or aromatherapy.', mk: 'Релакс и спортска масажа, и третмани за тело со мед, чоколадо или ароматерапија.', sr: 'Relaks i sportska masaža, i tretmani tela sa medom, čokoladom ili aromaterapijom.', tr: 'Rahatlatıcı ve spor masajı; bal, çikolata veya aromaterapi ile vücut bakımları.', sq: 'Masazh relaksues dhe sportiv, si dhe trajtime trupi me mjaltë, çokollatë ose aromaterapi.' }),
        src: 'img/spa/spa_3.webp', w: 500, h: 330, position: '50% 50%',
        alt: ml({ en: 'A massage room', mk: 'Соба за масажа', sr: 'Soba za masažu', tr: 'Masaj odası', sq: 'Dhomë masazhi' }),
    },
    {
        title: t('activities.facial_body'),
        text: ml({ en: 'Facial and body treatments chosen for your skin type.', mk: 'Третмани за лице и тело избрани според вашиот тип на кожа.', sr: 'Tretmani lica i tela prilagođeni vašem tipu kože.', tr: 'Cilt tipinize göre seçilen yüz ve vücut bakımları.', sq: 'Trajtime për fytyrën dhe trupin sipas llojit të lëkurës suaj.' }),
        src: 'img/library/spa-loungers.webp', w: 1600, h: 900, position: '30% 50%',
        alt: libAlt('img/library/spa-loungers.webp'),
    },
]);

// Spa photos (diptych + lightbox)
const spaPhotos = computed(() => ['img/library/spa-pool-wide.webp', 'img/library/spa-relax.webp', 'img/library/spa-pool-cascade.webp', 'img/library/spa-pool-lights.webp', 'img/library/spa-loungers.webp']
    .map((src) => ({ src, alt: libAlt(src) })));
const lightbox = ref(null);
</script>

<template>
    <Layout
        :title="seo?.title || t('activities.page_title')" :description="seo?.description" :keywords="seo?.keywords" :image="seo?.image"
        :canonical="seo?.canonical" :schema="seo?.schema" :alternate-urls="seo?.alternateUrls"
    >
        <!-- Split hero: Sport | Spa (each half 50vw; the tennis photo is the preloaded LCP image) -->
        <section class="b-split" aria-labelledby="b-act-title">
            <a href="#sport" class="b-split__half b-split__half--sport" @click.prevent="choose('sport', true)">
                <span class="b-split__media">
                    <img v-bind="heroImg(asset('img/activities/teniszaweb.webp'))" :alt="copy.sportAlt" class="b-split__img b-kenburns" width="1707" height="2560" decoding="async">
                </span>
                <span class="b-split__shade" aria-hidden="true"></span>
                <span class="b-split__cap">
                    <span class="b-label b-label--ink">{{ t('activities.sport_desc') }}</span>
                    <span class="b-split__name">{{ t('activities.sport') }}</span>
                    <span class="b-split__more" aria-hidden="true">{{ s.discover }}</span>
                </span>
            </a>
            <a href="#spa" class="b-split__half b-split__half--spa" @click.prevent="choose('spa', true)">
                <span class="b-split__media b-split__media--second">
                    <img v-bind="responsiveImage('img/library/spa-pool-cascade.webp', '(max-width: 768px) 100vw, 50vw')" :alt="copy.spaAlt" class="b-split__img b-kenburns" width="2400" height="1600" fetchpriority="low" decoding="async">
                </span>
                <span class="b-split__shade" aria-hidden="true"></span>
                <span class="b-split__cap">
                    <span class="b-label b-label--ink">{{ t('activities.spa_tab_desc') }}</span>
                    <span class="b-split__name">{{ t('activities.spa') }}</span>
                    <span class="b-split__more" aria-hidden="true">{{ s.discover }}</span>
                </span>
            </a>
            <div class="b-split__title">
                <p class="b-label b-label--ink">{{ siteName }}</p>
                <h1 id="b-act-title" class="b-h1">{{ t('nav.activities') }}</h1>
                <span class="b-rule b-rule--center" aria-hidden="true"></span>
                <p class="b-split__line">{{ copy.heroLine }}</p>
            </div>
            <ScrollHint />
        </section>

        <!-- Tabs -->
        <div ref="tabsEl" class="b-acttabs" role="tablist" :aria-label="copy.tabs">
            <button v-for="item in [{ key: 'sport', name: t('activities.sport'), desc: t('activities.sport_desc') }, { key: 'spa', name: t('activities.spa'), desc: t('activities.spa_tab_desc') }]"
                    :id="`b-tab-${item.key}`" :key="item.key" type="button" role="tab" class="b-acttabs__tab"
                    :aria-selected="tab === item.key ? 'true' : 'false'" :aria-controls="`b-panel-${item.key}`" :tabindex="tab === item.key ? 0 : -1"
                    @click="choose(item.key)" @keydown="onTabKey">
                <span class="b-acttabs__name">{{ item.name }}</span>
                <span class="b-acttabs__desc">{{ item.desc }}</span>
            </button>
        </div>

        <!-- ═════════════ Sport ═════════════ -->
        <div v-show="tab === 'sport'" id="b-panel-sport" class="b-actpanel" role="tabpanel" aria-labelledby="b-tab-sport">
            <!-- Courts -->
            <section class="b-section" aria-labelledby="b-courts-title">
                <div class="b-container b-actintro">
                    <div>
                        <SectionTitle id="b-courts-title" :label="t('activities.tennis_club')" :title="t('activities.courts_title')" :text="copy.courtsLead" />
                        <p v-reveal class="b-text b-reveal" style="max-width: 520px; margin-top: 18px">{{ copy.courtsText }}</p>
                        <div v-reveal="{ delay: 150 }" class="b-actions b-reveal" style="margin-top: 36px">
                            <Button href="#book-court" native variant="sand">{{ t('activities.book_court') }}</Button>
                        </div>
                    </div>
                    <div v-reveal="{ delay: 120 }" class="b-reveal">
                        <ul class="b-ledger">
                            <li v-for="row in courtCounts" :key="row.label">
                                <span class="b-ledger__n">{{ row.n }}</span>
                                <span class="b-ledger__t">{{ row.label }}</span>
                            </li>
                        </ul>
                        <dl class="b-specs" style="margin-top: 36px">
                            <div><dt>{{ t('activities.everyday') }}</dt><dd>{{ hours.courts }}</dd></div>
                        </dl>
                    </div>
                </div>
            </section>

            <!-- Triptych -->
            <section class="b-triptych" :aria-label="copy.trioLabel">
                <Frame v-for="(item, i) in trio" :key="item.key" :src="item.src" :alt="item.alt" :position="item.position"
                       sizes="(min-width: 768px) 34vw, 80vw" width="1600" height="2400" reveal class="b-triptych__item"
                       :style="{ '--b-delay': `${i * 140}ms` }">
                    <figcaption class="b-triptych__cap">
                        <span class="b-triptych__name">{{ item.name }}</span>
                        <button type="button" class="b-link" @click="bookType(item.key)">{{ t('activities.book_court') }}</button>
                    </figcaption>
                </Frame>
            </section>

            <!-- Fitness -->
            <section class="b-section b-section--coal" aria-labelledby="b-fitness-title">
                <div class="b-container b-actintro">
                    <SectionTitle id="b-fitness-title" :label="t('activities.premium_fitness')" :title="t('activities.fitness_title')" :text="copy.fitnessLead" />
                    <div v-reveal="{ delay: 120 }" class="b-reveal b-acthours">
                        <p class="b-label">{{ copy.hours }}</p>
                        <dl class="b-specs">
                            <div><dt>{{ t('activities.monday_friday') }}</dt><dd>{{ hours.fitnessWeek }}</dd></div>
                            <div><dt>{{ t('activities.saturday_sunday') }}</dt><dd>{{ hours.fitnessWeekend }}</dd></div>
                        </dl>
                    </div>
                </div>
                <div class="b-actrail">
                    <Rail :label="copy.fitnessPhotos">
                        <li v-for="(src, i) in fitnessPhotos" :key="src" class="b-fitphoto">
                            <img v-defer :src="asset(src)" :alt="`${copy.fitnessPhotos} · ${s.photo} ${i + 1}`" width="440" height="550" loading="lazy" decoding="async">
                        </li>
                    </Rail>
                </div>
                <div class="b-container">
                    <div class="b-actoffer">
                        <SectionTitle :label="t('activities.what_we_offer')" :title="t('activities.our_facilities')" size="h3" :level="3" :rule="false" />
                        <ul v-reveal class="b-amenities b-stagger" style="margin-top: 0">
                            <li v-for="key in sportFeatures" :key="key">{{ sentence(t(`activities.${key}`)) }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Court booking -->
            <section id="book-court" class="b-section b-court" aria-labelledby="b-court-title">
                <div class="b-container">
                    <SectionTitle id="b-court-title" :label="copy.reservations" :title="t('activities.book_court')" :text="t('activities.book_court_desc')" />

                    <div v-if="sentMessage" ref="okEl" class="b-court__ok" role="status">
                        <svg class="b-seal" viewBox="0 0 120 120" aria-hidden="true">
                            <circle cx="60" cy="60" r="56" />
                            <path d="M40 61l14 14 27-30" />
                        </svg>
                        <div>
                            <p class="b-label">{{ copy.sent }}</p>
                            <p class="b-lead" style="margin-top: 10px; color: var(--b-ink)">{{ sentMessage }}</p>
                        </div>
                    </div>

                    <form class="b-booking b-court__grid" novalidate @submit.prevent="submitBooking">
                        <Honeypot v-model="form.website" />
                        <div class="b-court__main">
                            <!-- Court -->
                            <fieldset class="b-fieldset">
                                <legend class="b-label">{{ copy.legendCourt }}</legend>
                                <div class="b-choices b-choices--types" role="radiogroup" :aria-label="t('activities.court_type')">
                                    <label v-for="type in courtTypes" :key="type.key" class="b-choice">
                                        <input v-model="form.court_type" type="radio" name="court_type" :value="type.key" class="b-choice__input">
                                        <span class="b-choice__box">
                                            <span class="b-choice__name">{{ type.label }}</span>
                                            <span v-if="type.from !== null" class="b-choice__meta">{{ copy.perHourFrom(formatPrice(type.from)) }}</span>
                                        </span>
                                    </label>
                                </div>
                                <p v-if="err('court_type')" class="b-field__error" style="margin-top: 10px">{{ err('court_type') }}</p>

                                <div v-if="courtsForType.length > 1" class="b-court__group">
                                    <p id="b-court-number" class="b-field__label">{{ copy.selectCourt }}</p>
                                    <div class="b-choices" role="radiogroup" aria-labelledby="b-court-number">
                                        <label v-for="court in courtsForType" :key="court.id" class="b-choice b-choice--chip">
                                            <input v-model="form.court_number" type="radio" name="court_number" :value="court.court_number" class="b-choice__input">
                                            <span class="b-choice__box">{{ courtName(court) }}</span>
                                        </label>
                                    </div>
                                </div>
                                <p v-if="err('court_number')" class="b-field__error" style="margin-top: 10px">{{ err('court_number') }}</p>

                                <div v-if="priceOptions.length > 1" class="b-court__group">
                                    <p id="b-court-option" class="b-field__label">{{ copy.option }}</p>
                                    <div class="b-choices" role="radiogroup" aria-labelledby="b-court-option">
                                        <label v-for="option in priceOptions" :key="option.key" class="b-choice b-choice--chip">
                                            <input v-model="form.price_option" type="radio" name="price_option" :value="option.key" class="b-choice__input">
                                            <span class="b-choice__box">{{ ml(option.label) }}</span>
                                        </label>
                                    </div>
                                </div>

                                <div v-if="rateList.length" class="b-rates">
                                    <span class="b-field__label">{{ copy.pricePerHour }}</span>
                                    <ul>
                                        <li v-for="(rate, index) in rateList" :key="index"><span v-if="rate.label">{{ rate.label }}</span><strong>{{ rate.price }}</strong></li>
                                    </ul>
                                </div>
                            </fieldset>

                            <!-- Date & time -->
                            <fieldset class="b-fieldset">
                                <legend class="b-label">{{ copy.legendTime }}</legend>
                                <div class="b-form">
                                    <Field id="court_date" :label="t('activities.date')" :error="err('booking_date')" v-slot="f">
                                        <input id="court_date" v-model="form.booking_date" type="date" class="b-input b-court__date" :min="today" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                    </Field>

                                    <div class="b-field">
                                        <p id="b-court-from" class="b-field__label">{{ copy.from }}</p>
                                        <p v-if="!form.booking_date" class="b-meta b-court__hint">{{ copy.chooseDate }}</p>
                                        <p v-else-if="loadingSlots" class="b-meta b-court__hint" role="status"><span class="b-court__spin" aria-hidden="true"></span>{{ copy.loading }}</p>
                                        <p v-else-if="availableSlots.length === 0" class="b-note" role="status">{{ copy.noSlots }}</p>
                                        <div v-else class="b-slots" role="group" aria-labelledby="b-court-from">
                                            <button v-for="slot in availableSlots" :key="slot" type="button" class="b-slot"
                                                    :aria-pressed="form.start_time === slot ? 'true' : 'false'" @click="selectTimeSlot(slot)">{{ slot }}</button>
                                        </div>
                                        <p v-if="err('start_time')" class="b-field__error">{{ err('start_time') }}</p>
                                    </div>

                                    <div v-if="form.start_time && endTimeOptions.length" class="b-field">
                                        <p id="b-court-until" class="b-field__label">{{ copy.until }}</p>
                                        <div class="b-slots" role="group" aria-labelledby="b-court-until">
                                            <button v-for="slot in endTimeOptions" :key="slot" type="button" class="b-slot"
                                                    :aria-pressed="form.end_time === slot ? 'true' : 'false'" @click="form.end_time = slot">{{ slot }}</button>
                                        </div>
                                    </div>
                                    <p v-if="err('end_time')" class="b-field__error">{{ err('end_time') }}</p>
                                </div>
                            </fieldset>

                            <!-- Details -->
                            <fieldset class="b-fieldset">
                                <legend class="b-label">{{ copy.legendDetails }}</legend>
                                <div class="b-form b-form--2">
                                    <Field id="court_name" :label="t('activities.your_name')" :error="err('name')" v-slot="f">
                                        <input id="court_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                    </Field>
                                    <Field id="court_email" :label="t('activities.your_email')" :error="err('email')" v-slot="f">
                                        <input id="court_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                    </Field>
                                    <Field id="court_phone" :label="t('activities.phone')" :optional="copy.optional" :error="err('phone')" v-slot="f">
                                        <input id="court_phone" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                    </Field>
                                    <div>
                                        <Stepper id="court_players" v-model="form.players" :min="1" :max="maxPlayers" :label="t('activities.number_of_players')" />
                                        <p v-if="err('players')" class="b-field__error" style="margin-top: 6px">{{ err('players') }}</p>
                                    </div>
                                    <Field id="court_message" :label="t('activities.message')" :optional="copy.optional" :error="err('message')" span v-slot="f">
                                        <textarea id="court_message" v-model="form.message" class="b-input" rows="3" :aria-invalid="f.invalid" :aria-describedby="f.errorId"></textarea>
                                    </Field>
                                </div>
                            </fieldset>

                            <!-- Phones: the total right above the button -->
                            <dl v-if="price" class="b-specs b-court__mobiletotal">
                                <div><dt>{{ copy.selected }}</dt><dd>{{ form.start_time }} – {{ form.end_time }}</dd></div>
                                <div class="b-summary__total"><dt>{{ copy.total }}</dt><dd>{{ formatPrice(price.total) }}</dd></div>
                            </dl>

                            <div class="b-actions b-court__submit">
                                <Button type="submit" variant="sand" :disabled="form.processing">{{ form.processing ? t('activities.sending') : t('activities.submit_booking') }}</Button>
                            </div>
                        </div>

                        <!-- Summary -->
                        <aside class="b-booking__summary b-court__aside" :aria-label="copy.summary">
                            <div class="b-summary">
                                <p class="b-label">{{ copy.summary }}</p>
                                <Frame :key="currentType.key" :src="currentType.photo" alt="" ratio="3 / 2" position="50% 62%" sizes="(min-width: 1024px) 30vw, 100vw" />
                                <h3 class="b-summary__name">{{ selectedCourt ? courtName(selectedCourt) : currentType.label }}</h3>
                                <p v-if="selectedOption && priceOptions.length > 1" class="b-meta">{{ ml(selectedOption.label) }}</p>
                                <dl class="b-specs" style="margin-top: 24px">
                                    <div v-if="form.booking_date"><dt>{{ t('activities.date') }}</dt><dd>{{ formatDate(form.booking_date, locale) }}</dd></div>
                                    <div v-if="form.start_time"><dt>{{ copy.time }}</dt><dd>{{ form.start_time }}<template v-if="form.end_time"> – {{ form.end_time }}</template></dd></div>
                                    <div><dt>{{ t('activities.number_of_players') }}</dt><dd>{{ form.players }}</dd></div>
                                    <template v-if="price && price.lines.length > 1">
                                        <div v-for="line in price.lines" :key="line.from" class="b-court__line">
                                            <dt>{{ line.from }} – {{ line.to }} × {{ formatPrice(line.rate) }}</dt><dd>{{ formatPrice(line.amount) }}</dd>
                                        </div>
                                    </template>
                                    <div v-if="price" class="b-summary__total"><dt>{{ copy.total }}</dt><dd>{{ formatPrice(price.total) }}</dd></div>
                                </dl>
                                <p class="b-summary__note">{{ copy.note }}</p>
                            </div>
                        </aside>
                    </form>
                </div>
            </section>

            <ClosingCall class="b-actclose" image="img/about-us-modified.webp" :alt="copy.closingAlt" :label="siteName" :title="copy.afterTitle" :text="copy.afterText"
                         :contacts="false" position="50% 60%" layout="frame">
                <div class="b-actions b-actions--center">
                    <Button href="/tennis-restaurant" variant="sand">{{ t('nav.tennis_restaurant') }}</Button>
                    <Button variant="link" @click="choose('spa', true)">{{ copy.theSpa }}</Button>
                </div>
            </ClosingCall>
        </div>

        <!-- ═════════════ Spa ═════════════ -->
        <div v-show="tab === 'spa'" id="b-panel-spa" class="b-actpanel" role="tabpanel" aria-labelledby="b-tab-spa">
            <section class="b-section" aria-labelledby="b-spa-title">
                <div class="b-container b-actintro">
                    <div>
                        <SectionTitle id="b-spa-title" :label="copy.spaLabel" :title="copy.spaTitle" :text="copy.spaLead" />
                        <p v-reveal class="b-text b-reveal" style="max-width: 520px; margin-top: 18px">{{ copy.spaText }}</p>
                    </div>
                    <div v-reveal="{ delay: 120 }" class="b-reveal b-acthours">
                        <p class="b-label">{{ copy.hours }}</p>
                        <dl class="b-specs">
                            <div><dt>{{ t('activities.monday_friday') }}</dt><dd>{{ hours.spaWeek }}</dd></div>
                            <div><dt>{{ t('activities.saturday_sunday') }}</dt><dd>{{ hours.spaWeekend }}</dd></div>
                            <div v-if="site.contact?.email_spa"><dt>{{ copy.spaEmail }}</dt><dd><a :href="`mailto:${site.contact.email_spa}`" class="b-underline">{{ site.contact.email_spa }}</a></dd></div>
                        </dl>
                    </div>
                </div>
            </section>

            <Chapter image="img/library/spa-pool-lights.webp" :alt="copy.poolAlt" :label="t('activities.spa')" :title="copy.poolTitle" :text="copy.poolText"
                     align="left" position="50% 60%" mobile-position="22% 50%" />

            <section class="b-section" aria-labelledby="b-spa-services">
                <div class="b-container">
                    <SectionTitle id="b-spa-services" :label="t('activities.our_services')" :title="t('activities.spa_services_title')" align="center" />
                    <div class="b-cards b-services">
                        <article v-for="(item, i) in services" :key="item.title" v-reveal="{ delay: i * 120 }" class="b-reveal b-service">
                            <Frame :src="item.src" :alt="item.alt" :position="item.position" :width="item.w" :height="item.h" ratio="4 / 3" sizes="(min-width: 768px) 30vw, 100vw" />
                            <h3 class="b-roomcard__name">{{ item.title }}</h3>
                            <p class="b-text">{{ item.text }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="b-duo" :aria-label="`${t('activities.spa')} · ${s.gallery}`">
                <button v-for="(photo, i) in spaPhotos.slice(0, 2)" :key="photo.src" type="button" class="b-duo__item" :aria-label="`${s.openPhoto}: ${photo.alt}`" @click="lightbox = i">
                    <Frame :src="photo.src" :alt="photo.alt" sizes="(min-width: 768px) 50vw, 100vw" width="2400" height="1600" zoom />
                </button>
            </section>
            <Lightbox v-model:index="lightbox" :images="spaPhotos" />

            <ClosingCall image="img/library/spa-pool-cascade.webp" :alt="copy.spaCtaAlt" position="70% 50%" :label="copy.spaLabel" :title="copy.spaCtaTitle" :text="copy.spaCtaText" :contacts="false">
                <div class="b-actions b-actions--center">
                    <Button href="/contacts" variant="sand">{{ t('activities.book_appointment') }}</Button>
                    <Button v-if="site.contact?.phone" :href="site.contact.phone_href" variant="link">{{ site.contact.phone }}</Button>
                    <Button v-if="site.contact?.email_spa" :href="`mailto:${site.contact.email_spa}`" variant="link">{{ site.contact.email_spa }}</Button>
                </div>
            </ClosingCall>
        </div>
    </Layout>
</template>

<style>
/* ───────────── Activities (design B) ───────────── */

/* Split hero: two halves (stacked on phones), title on the seam */
.b-site .b-split {
    position: relative;
    isolation: isolate;
    height: 100vh;
    height: 100svh;
    min-height: 600px;
    display: grid;
    grid-template-rows: 1fr 1fr;
    overflow: hidden;
    background: var(--b-black);
}
@media (min-width: 769px) {
    .b-site .b-split {
        grid-template-rows: none;
        grid-template-columns: 1fr 1fr;
    }
}
.b-site .b-split__half {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    color: var(--b-ink);
}
.b-site .b-split__media {
    position: absolute;
    inset: 0;
    z-index: -2;
    overflow: hidden;
}
/* The second photo stays 2px short so it can never outgrow the first as the LCP candidate */
.b-site .b-split__media--second {
    inset: 0 0 2px 0;
}
.b-site .b-split__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform-origin: 50% 60%;
    transition: filter var(--b-t3) var(--b-ease);
}
.b-site .b-split__half--sport .b-split__img {
    object-position: 50% 62%;
}
.b-site .b-split__half--spa .b-split__img {
    object-position: 62% 50%;
}
.b-site .b-split__shade {
    position: absolute;
    inset: 0;
    z-index: -1;
    transition: opacity var(--b-t3) var(--b-ease);
}
.b-site .b-split__half--sport .b-split__shade {
    background:
        linear-gradient(180deg, rgba(12, 11, 10, 0.55) 0%, rgba(12, 11, 10, 0.05) 28%, rgba(12, 11, 10, 0.5) 72%, rgba(12, 11, 10, 0.9) 100%);
}
.b-site .b-split__half--spa .b-split__shade {
    background:
        linear-gradient(0deg, rgba(12, 11, 10, 0.88) 0%, rgba(12, 11, 10, 0.1) 40%, rgba(12, 11, 10, 0.55) 100%);
}
@media (min-width: 769px) {
    .b-site .b-split__half--sport .b-split__shade,
    .b-site .b-split__half--spa .b-split__shade {
        background:
            radial-gradient(ellipse 70% 40% at var(--b-seam, 100%) 50%, rgba(12, 11, 10, 0.55) 0%, rgba(12, 11, 10, 0) 100%),
            linear-gradient(180deg, rgba(12, 11, 10, 0.5) 0%, rgba(12, 11, 10, 0.08) 24%, rgba(12, 11, 10, 0.18) 60%, rgba(12, 11, 10, 0.86) 100%);
    }
    .b-site .b-split__half--spa {
        --b-seam: 0%;
    }
}
.b-site .b-split__half::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    background: var(--b-black);
    opacity: 0;
    transition: opacity var(--b-t3) var(--b-ease);
    pointer-events: none;
}
@media (hover: hover) {
    .b-site .b-split:has(.b-split__half:hover) .b-split__half:not(:hover)::after {
        opacity: 0.38;
    }
}
.b-site .b-split__cap {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: auto;
    padding: 0 var(--b-gutter) calc(34px + var(--b-switcher-room));
    animation: b-rise var(--b-t4) var(--b-ease) 0.9s both;
}
.b-site .b-split__half--sport .b-split__cap {
    margin: 0;
    padding-top: calc(var(--b-header-h) + 28px);
}
.b-site .b-split__name {
    font-size: clamp(24px, 2.6vw, 38px);
    font-weight: 300;
    line-height: 1.15;
    letter-spacing: 0.22em;
    text-transform: uppercase;
}
.b-site .b-split__more {
    display: none;
}
@media (min-width: 769px) {
    .b-site .b-split__half--sport .b-split__cap,
    .b-site .b-split__cap {
        margin-top: auto;
        padding: 0 var(--b-gutter) calc(clamp(40px, 7vh, 72px) + var(--b-switcher-room));
    }
    .b-site .b-split__half--spa .b-split__cap {
        margin-left: auto;
        align-items: flex-end;
        text-align: right;
    }
    .b-site .b-split__more {
        display: inline-flex;
        align-items: center;
        gap: 16px;
        margin-top: 8px;
        font-size: 11px;
        font-weight: 450;
        letter-spacing: var(--b-track-btn);
        text-transform: uppercase;
        transition: color var(--b-t1) var(--b-ease);
    }
    .b-site .b-split__more::after {
        content: '';
        width: 36px;
        height: 1px;
        background: currentColor;
        transition: width var(--b-t2) var(--b-ease);
    }
    .b-site .b-split__half:hover .b-split__more,
    .b-site .b-split__half:focus-visible .b-split__more {
        color: var(--b-sand);
    }
    .b-site .b-split__half:hover .b-split__more::after {
        width: 64px;
    }
}
.b-site .b-split__half:focus-visible {
    outline-offset: -6px;
}
/* Title on the seam */
.b-site .b-split__title {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 0 var(--b-gutter);
    text-align: center;
    pointer-events: none;
    text-shadow: 0 1px 28px rgba(0, 0, 0, 0.35);
}
.b-site .b-split__title > * {
    animation: b-rise var(--b-t4) var(--b-ease) both;
}
.b-site .b-split__title > :nth-child(1) { animation-delay: 250ms; }
.b-site .b-split__title > :nth-child(2) { animation-delay: 400ms; }
.b-site .b-split__title > :nth-child(3) { animation-delay: 550ms; }
.b-site .b-split__title > :nth-child(4) { animation-delay: 700ms; }
.b-site .b-split__title .b-label {
    margin-bottom: 18px;
}
.b-site .b-split__title .b-rule {
    margin: 24px auto;
}
.b-site .b-split__line {
    max-width: 420px;
    font-size: var(--b-fs-lead);
    font-weight: 300;
    line-height: 1.6;
}
@media (max-width: 768px) {
    .b-site .b-split__title {
        background: radial-gradient(ellipse 90% 24% at 50% 50%, rgba(12, 11, 10, 0.62) 0%, rgba(12, 11, 10, 0) 100%);
    }
    .b-site .b-split__line {
        display: none;
    }
    .b-site .b-split .b-scrollhint {
        display: none;
    }
}
/* the seam itself: a thin sand line that grows from the middle */
.b-site .b-split::after {
    content: '';
    position: absolute;
    z-index: 1;
    background: linear-gradient(90deg, rgba(191, 174, 148, 0), var(--b-sand) 30%, var(--b-sand) 70%, rgba(191, 174, 148, 0));
    left: 0;
    right: 0;
    top: 50%;
    height: 1px;
    opacity: 0.55;
    pointer-events: none;
    animation: b-seam-x var(--b-t4) var(--b-ease-curtain) 0.3s both;
}
@media (min-width: 769px) {
    .b-site .b-split::after {
        left: 50%;
        right: auto;
        top: 0;
        bottom: 0;
        width: 1px;
        height: auto;
        background: linear-gradient(180deg, rgba(191, 174, 148, 0) 6%, rgba(191, 174, 148, 0.7) 22%, rgba(191, 174, 148, 0) 38%, rgba(191, 174, 148, 0) 62%, rgba(191, 174, 148, 0.7) 78%, rgba(191, 174, 148, 0) 94%);
        opacity: 1;
        animation-name: b-seam-y;
    }
}
@keyframes b-seam-x {
    from { transform: scaleX(0); }
    to { transform: scaleX(1); }
}
@keyframes b-seam-y {
    from { transform: scaleY(0); }
    to { transform: scaleY(1); }
}

/* Tabs */
.b-site .b-acttabs {
    display: flex;
    justify-content: center;
    gap: clamp(8px, 4vw, 72px);
    padding: clamp(36px, 5vw, 64px) var(--b-gutter) 0;
    border-bottom: 1px solid var(--b-line);
    scroll-margin-top: var(--b-header-h);
}
.b-site .b-acttabs__tab {
    position: relative;
    flex: 0 1 340px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 12px 8px 28px;
    text-align: center;
    color: var(--b-ink-3);
    transition: color var(--b-t1) var(--b-ease);
}
.b-site .b-acttabs__tab::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: -1px;
    height: 1px;
    background: var(--b-sand);
    transform: scaleX(0);
    transition: transform var(--b-t2) var(--b-ease);
}
.b-site .b-acttabs__tab[aria-selected='true'] {
    color: var(--b-ink);
}
.b-site .b-acttabs__tab[aria-selected='true']::after {
    transform: scaleX(1);
}
.b-site .b-acttabs__tab:hover {
    color: var(--b-ink);
}
.b-site .b-acttabs__tab:focus-visible {
    outline-offset: -2px;
}
.b-site .b-acttabs__name {
    font-size: clamp(20px, 2.2vw, 30px);
    font-weight: 300;
    line-height: 1.2;
    letter-spacing: 0.24em;
    margin-right: -0.24em;
    text-transform: uppercase;
}
.b-site .b-acttabs__desc {
    font-size: 10.5px;
    font-weight: 450;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: var(--b-ink-3);
}
.b-site .b-acttabs__tab[aria-selected='true'] .b-acttabs__desc {
    color: var(--b-sand);
}
.b-site .b-actpanel {
    animation: b-fade var(--b-t2) var(--b-ease) both;
}

/* Intro grid: text | facts */
.b-site .b-actintro {
    display: grid;
    gap: 56px;
}
@media (min-width: 1024px) {
    .b-site .b-actintro {
        grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
        gap: clamp(64px, 9vw, 160px);
        align-items: end;
    }
}
.b-site .b-acthours .b-label {
    margin-bottom: 18px;
}
.b-site .b-ledger {
    border-top: 1px solid var(--b-line);
}
.b-site .b-ledger li {
    display: grid;
    grid-template-columns: 64px 1fr;
    align-items: baseline;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid var(--b-line);
}
.b-site .b-ledger__n {
    font-size: clamp(30px, 2.8vw, 40px);
    font-weight: 300;
    line-height: 1;
    color: var(--b-sand);
    font-variant-numeric: tabular-nums;
}
.b-site .b-ledger__t {
    font-size: 12px;
    font-weight: 450;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--b-ink);
}

/* Triptych: three portrait photos edge to edge (swipe on phones) */
.b-site .b-triptych {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-padding-inline: var(--b-gutter);
    padding-inline: var(--b-gutter);
    scrollbar-width: none;
}
.b-site .b-triptych::-webkit-scrollbar {
    display: none;
}
.b-site .b-triptych__item {
    flex: 0 0 78vw;
    height: 66svh;
    min-height: 440px;
    scroll-snap-align: start;
}
.b-site .b-triptych__item img {
    transition: transform 1.8s var(--b-ease);
}
.b-site .b-triptych__item::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 0;
    background: linear-gradient(0deg, rgba(12, 11, 10, 0.86) 0%, rgba(12, 11, 10, 0.2) 36%, rgba(12, 11, 10, 0) 60%);
    pointer-events: none;
}
.b-site .b-triptych__cap {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    padding: 0 28px 24px;
}
.b-site .b-triptych__name {
    font-size: clamp(22px, 2.3vw, 34px);
    font-weight: 300;
    line-height: 1.2;
    letter-spacing: 0.2em;
    text-transform: uppercase;
}
@media (min-width: 768px) {
    .b-site .b-triptych {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        overflow: visible;
        padding: 0;
    }
    .b-site .b-triptych__item {
        height: 100svh;
        max-height: 1000px;
        min-height: 560px;
    }
    .b-site .b-triptych__cap {
        padding: 0 clamp(28px, 3vw, 48px) clamp(36px, 5vh, 56px);
    }
    .b-site .b-triptych__item:hover img {
        transform: scale(1.04);
    }
}

/* Fitness photos (440 × 550 originals: never shown larger) */
.b-site .b-actrail {
    margin-top: clamp(64px, 8vw, 112px);
}
.b-site .b-fitphoto {
    width: min(400px, 72vw);
    aspect-ratio: 4 / 5;
    overflow: hidden;
    background: var(--b-coal-2);
}
.b-site .b-fitphoto img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    pointer-events: none;
}
.b-site .b-actoffer {
    display: grid;
    gap: 36px;
    margin-top: clamp(72px, 9vw, 128px);
}
@media (min-width: 1024px) {
    .b-site .b-actoffer {
        grid-template-columns: minmax(0, 4fr) minmax(0, 8fr);
        gap: clamp(56px, 7vw, 120px);
        align-items: start;
    }
}

/* Court booking */
.b-site .b-court {
    scroll-margin-top: var(--b-header-h);
}
.b-site .b-court .b-stitle {
    margin-bottom: clamp(48px, 6vw, 80px);
}
.b-site .b-court__ok {
    display: flex;
    align-items: center;
    gap: 28px;
    margin-bottom: 56px;
    padding: 28px 32px;
    border: 1px solid var(--b-line-sand);
    background: rgba(191, 174, 148, 0.06);
    scroll-margin-top: calc(var(--b-header-h) + 24px);
}
.b-site .b-court__ok .b-seal {
    flex: none;
    width: 64px;
    height: 64px;
    margin: 0;
}
.b-site .b-court__group {
    margin-top: 32px;
}
.b-site .b-court__group .b-field__label {
    display: block;
    margin-bottom: 14px;
}
.b-site .b-choices {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.b-site .b-choices--types {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
}
@media (min-width: 640px) {
    .b-site .b-choices--types {
        grid-template-columns: repeat(3, 1fr);
    }
}
.b-site .b-choice {
    position: relative;
    display: block;
    cursor: pointer;
}
.b-site .b-choice__input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}
.b-site .b-choice__box {
    display: flex;
    flex-direction: column;
    gap: 6px;
    height: 100%;
    padding: 20px 22px;
    border: 1px solid var(--b-line-2);
    transition:
        border-color var(--b-t1) var(--b-ease),
        background-color var(--b-t1) var(--b-ease),
        color var(--b-t1) var(--b-ease);
}
.b-site .b-choice__name {
    font-size: 13px;
    font-weight: 450;
    letter-spacing: 0.2em;
    text-transform: uppercase;
}
.b-site .b-choice__meta {
    font-size: 13.5px;
    color: var(--b-ink-3);
    letter-spacing: 0.02em;
}
.b-site .b-choice:hover .b-choice__box {
    border-color: rgba(244, 239, 232, 0.6);
}
.b-site .b-choice__input:checked + .b-choice__box {
    border-color: var(--b-sand);
    background: rgba(191, 174, 148, 0.09);
}
.b-site .b-choice__input:checked + .b-choice__box .b-choice__name {
    color: var(--b-sand);
}
.b-site .b-choice__input:focus-visible + .b-choice__box {
    outline: 1px solid var(--b-sand);
    outline-offset: 4px;
}
.b-site .b-choice--chip .b-choice__box {
    padding: 12px 20px;
    font-size: 14.5px;
    letter-spacing: 0.04em;
}
.b-site .b-choice--chip .b-choice__input:checked + .b-choice__box {
    color: var(--b-ink);
}
.b-site .b-rates {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 10px 28px;
    margin-top: 32px;
    padding-top: 22px;
    border-top: 1px solid var(--b-line);
}
.b-site .b-rates ul {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 28px;
    font-size: 15px;
    color: var(--b-ink-2);
}
.b-site .b-rates li span {
    margin-right: 10px;
}
.b-site .b-rates strong {
    font-weight: 400;
    color: var(--b-ink);
}
.b-site .b-court__date {
    max-width: 320px;
}
.b-site .b-court__hint {
    padding: 12px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}
.b-site .b-court__spin {
    width: 14px;
    height: 14px;
    border: 1px solid var(--b-line-2);
    border-top-color: var(--b-sand);
    border-radius: 50%;
    animation: b-spin 0.9s linear infinite;
}
@keyframes b-spin {
    to { transform: rotate(360deg); }
}
.b-site .b-slots {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(84px, 1fr));
    gap: 8px;
    margin-top: 6px;
}
.b-site .b-slot {
    min-height: 48px;
    border: 1px solid var(--b-line-2);
    font-size: 15px;
    letter-spacing: 0.06em;
    font-variant-numeric: tabular-nums;
    color: var(--b-ink);
    transition:
        border-color var(--b-t1) var(--b-ease),
        background-color var(--b-t1) var(--b-ease),
        color var(--b-t1) var(--b-ease);
}
.b-site .b-slot:hover {
    border-color: var(--b-sand);
    color: var(--b-sand);
}
.b-site .b-slot[aria-pressed='true'] {
    background: var(--b-sand);
    border-color: var(--b-sand);
    color: var(--b-black);
}
.b-site .b-court__submit {
    margin-top: 48px;
}
.b-site .b-court__mobiletotal {
    margin-top: 48px;
}
.b-site .b-court__line dt {
    letter-spacing: 0.06em;
    text-transform: none;
    font-size: 13.5px;
}
.b-site .b-court__line dd {
    font-size: 15px;
    color: var(--b-ink-2);
}
.b-site .b-court__aside {
    display: none;
}
@media (min-width: 1024px) {
    .b-site .b-court__aside {
        display: block;
    }
    .b-site .b-court__mobiletotal {
        display: none;
    }
}
.b-site .b-court .b-summary .b-frame {
    margin-top: 4px;
}

/* Sport closing: the hotel by day; darker sky so the line stays legible, actions centred */
.b-site .b-actclose .b-chapter__shade {
    background:
        linear-gradient(180deg, rgba(12, 11, 10, 0.86) 0%, rgba(12, 11, 10, 0.55) 30%, rgba(12, 11, 10, 0.2) 46%, rgba(12, 11, 10, 0.3) 60%, rgba(12, 11, 10, 0.88) 82%, rgba(12, 11, 10, 0.95) 100%);
}
@media (min-width: 1024px) {
    .b-site .b-actclose .b-closing__bottom {
        justify-content: center;
    }
}

/* Spa services and photo pair */
.b-site .b-services {
    margin-top: clamp(48px, 6vw, 80px);
}
.b-site .b-service .b-frame {
    max-width: 500px;
}
.b-site .b-service .b-roomcard__name {
    margin: 26px 0 12px;
}
.b-site .b-duo {
    display: grid;
    gap: 6px;
}
@media (min-width: 768px) {
    .b-site .b-duo {
        grid-template-columns: 1fr 1fr;
    }
}
.b-site .b-duo__item {
    display: block;
    cursor: zoom-in;
}
.b-site .b-duo__item .b-frame {
    aspect-ratio: 4 / 3;
}
@media (min-width: 768px) {
    .b-site .b-duo__item .b-frame {
        aspect-ratio: auto;
        height: min(80svh, 760px);
    }
}
</style>
