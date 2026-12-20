<script setup>
// Reservation request: same form, fields, availability check and POST /bookings as the classic page.
import { computed, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { effectivePrice } from '@/utils/roomPrice';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useSite } from '@/composables/useSite';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import ALink from '../Components/ALink.vue';
import DateField from '../Components/DateField.vue';
import Field from '../Components/Field.vue';
import Heading from '../Components/Heading.vue';
import Icon from '../Components/Icon.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import Notice from '../Components/Notice.vue';
import Stepper from '../Components/Stepper.vue';
import TextLink from '../Components/TextLink.vue';
import { addDays, formatDay, nightsBetween, todayISO } from '../lib/format';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    selectedRoomId: Number,
    bookingDefaults: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const page = usePage();
const { locale, ml } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const site = useSite();

// The classic page's texts
const t = computed(() => ({
    hotelName: ml({ en: 'Alexandar Palace Hotel', mk: 'Александар Палас Хотел', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hoteli Alexandar Palace' }),
    requestReservation: ml({ en: 'Request a Reservation', mk: 'Барање за резервација', sr: 'Zahtev za rezervaciju', tr: 'Rezervasyon Talebi', sq: 'Kërkesë për Rezervim' }),
    heroSubtitle: ml({ en: 'We will review your request and reply as soon as possible.', mk: 'Ќе го разгледаме вашето барање и ќе одговориме што е можно поскоро.', sr: 'Razmotrićemo vaš zahtev i odgovoriti u najkraćem mogućem roku.', tr: 'Talebinizi inceleyip en kısa sürede yanıt vereceğiz.', sq: 'Do ta shqyrtojmë kërkesën tuaj dhe do të përgjigjemi sa më shpejt të jetë e mundur.' }),
    yourStay: ml({ en: 'Your stay', mk: 'Вашиот престој', sr: 'Vaš boravak', tr: 'Konaklamanız', sq: 'Qëndrimi juaj' }),
    fromPerNight: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
    perNight: ml({ en: 'per night', mk: 'по ноќ', sr: 'po noći', tr: 'gecelik', sq: 'për natë' }),
    night: ml({ en: 'night', mk: 'ноќ', sr: 'noć', tr: 'gece', sq: 'natë' }),
    nights: ml({ en: 'Nights', mk: 'Ноќевања', sr: 'Noćenja', tr: 'Geceler', sq: 'Netë' }),
    ratePerNight: ml({ en: 'Rate per night', mk: 'Цена по ноќ', sr: 'Cena po noći', tr: 'Gecelik ücret', sq: 'Çmimi për natë' }),
    estimatedTotal: ml({ en: 'Estimated total', mk: 'Проценет вкупен износ', sr: 'Procenjeni ukupan iznos', tr: 'Tahmini toplam', sq: 'Totali i vlerësuar' }),
    reservationNote: ml({ en: 'Your reservation is not confirmed until you receive a confirmation email from our team.', mk: 'Вашата резервација не е потврдена додека не добиете потврда по е-пошта од нашиот тим.', sr: 'Vaša rezervacija nije potvrđena dok ne dobijete potvrdu putem e-pošte od našeg tima.', tr: 'Ekibimizden bir onay e-postası alana kadar rezervasyonunuz onaylanmış sayılmaz.', sq: 'Rezervimi juaj nuk konfirmohet derisa të merrni një email konfirmimi nga ekipi ynë.' }),
    reservationDetails: ml({ en: 'Reservation details', mk: 'Детали за резервација', sr: 'Detalji rezervacije', tr: 'Rezervasyon detayları', sq: 'Detajet e rezervimit' }),
    planYourStay: ml({ en: 'Plan your stay', mk: 'Планирајте го вашиот престој', sr: 'Isplanirajte svoj boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin tuaj' }),
    roomOrSuite: ml({ en: 'Room or Suite', mk: 'Соба или апартман', sr: 'Soba ili apartman', tr: 'Oda veya Süit', sq: 'Dhomë ose Suitë' }),
    selectRoom: ml({ en: 'Select a room or suite', mk: 'Изберете соба или апартман', sr: 'Izaberite sobu ili apartman', tr: 'Bir oda veya süit seçin', sq: 'Zgjidhni një dhomë ose suitë' }),
    checkIn: ml({ en: 'Check-in', mk: 'Пријавување', sr: 'Prijava', tr: 'Giriş', sq: 'Check-in' }),
    checkOut: ml({ en: 'Check-out', mk: 'Одјавување', sr: 'Odjava', tr: 'Çıkış', sq: 'Check-out' }),
    adults: ml({ en: 'Adults', mk: 'Возрасни', sr: 'Odrasli', tr: 'Yetişkinler', sq: 'Të rritur' }),
    children: ml({ en: 'Children', mk: 'Деца', sr: 'Deca', tr: 'Çocuklar', sq: 'Fëmijë' }),
    firstName: ml({ en: 'First name', mk: 'Име', sr: 'Ime', tr: 'Ad', sq: 'Emri' }),
    lastName: ml({ en: 'Last name', mk: 'Презиме', sr: 'Prezime', tr: 'Soyad', sq: 'Mbiemri' }),
    email: ml({ en: 'Email address', mk: 'Е-пошта', sr: 'E-adresa', tr: 'E-posta adresi', sq: 'Adresa e emailit' }),
    phone: ml({ en: 'Phone number', mk: 'Телефон', sr: 'Broj telefona', tr: 'Telefon numarası', sq: 'Numri i telefonit' }),
    passportId: ml({ en: 'Passport / ID number', mk: 'Пасош / број на лична карта', sr: 'Pasoš / broj lične karte', tr: 'Pasaport / Kimlik numarası', sq: 'Pasaportë / Numri i letërnjoftimit' }),
    specialRequests: ml({ en: 'Special requests', mk: 'Посебни барања', sr: 'Posebni zahtevi', tr: 'Özel istekler', sq: 'Kërkesa të veçanta' }),
    specialRequestsPlaceholder: ml({ en: 'Arrival time, accessibility requirements, or other requests', mk: 'Време на пристигнување, потреби за пристапност или други барања', sr: 'Vreme dolaska, zahtevi za pristupačnost ili druge napomene', tr: 'Varış saati, erişilebilirlik gereksinimleri veya diğer istekler', sq: 'Ora e mbërritjes, kërkesat për aksesueshmëri ose kërkesa të tjera' }),
    sendRequest: ml({ en: 'Send Reservation Request', mk: 'Испрати барање за резервација', sr: 'Pošalji zahtev za rezervaciju', tr: 'Rezervasyon Talebi Gönder', sq: 'Dërgo Kërkesën për Rezervim' }),
    sendingRequest: ml({ en: 'Sending request…', mk: 'Се испраќа барање...', sr: 'Slanje zahteva...', tr: 'Talep gönderiliyor...', sq: 'Duke dërguar kërkesën...' }),
    backToRooms: ml({ en: 'Back to Rooms', mk: 'Назад кон соби', sr: 'Nazad na sobe', tr: 'Odalara Dön', sq: 'Kthehu te Dhomat' }),
    requestOnItsWay: ml({ en: 'Your request is on its way', mk: 'Вашето барање е на пат', sr: 'Vaš zahtev je poslat', tr: 'Talebiniz iletiliyor', sq: 'Kërkesa juaj është duke u dërguar' }),
    teamWillReview: ml({ en: 'Our reservations team will review the details and contact you as soon as possible.', mk: 'Нашиот тим за резервации ќе ги разгледа деталите и ќе ве контактира што е можно поскоро.', sr: 'Naš tim za rezervacije će pregledati detalje i kontaktirati vas u najkraćem roku.', tr: 'Rezervasyon ekibimiz detayları inceleyip en kısa sürede sizinle iletişime geçecektir.', sq: 'Ekipi ynë i rezervimeve do t\'i shqyrtojë detajet dhe do t\'ju kontaktojë sa më shpejt të jetë e mundur.' }),
    exploreRooms: ml({ en: 'Explore Rooms & Suites', mk: 'Разгледајте соби и апартмани', sr: 'Istražite sobe i apartmane', tr: 'Odaları ve Süitleri Keşfedin', sq: 'Eksploroni Dhomat dhe Suitat' }),
    checkingAvailability: ml({ en: 'Checking availability...', mk: 'Проверка на достапност...', sr: 'Proverava se dostupnost...', tr: 'Müsaitlik kontrol ediliyor...', sq: 'Duke kontrolluar disponueshmërinë...' }),
    notAvailable: ml({ en: 'The selected room is not available for these dates. Please choose different dates or another room.', mk: 'Избраната соба не е достапна за овие датуми. Ве молиме изберете други датуми или друга соба.', sr: 'Izabrana soba nije dostupna za ove datume. Molimo izaberite druge datume ili drugu sobu.', tr: 'Seçilen oda bu tarihler için uygun değil. Lütfen başka tarihler veya başka bir oda seçin.', sq: 'Dhoma e zgjedhur nuk është e disponueshme për këto data. Ju lutemi zgjidhni data të tjera ose një dhomë tjetër.' }),
    roomsCount: ml({ en: 'Number of rooms', mk: 'Број на соби', sr: 'Broj soba', tr: 'Oda sayısı', sq: 'Numri i dhomave' }),
    totalRooms: ml({ en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhomat' }),
}));

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    room_id: props.selectedRoomId || '',
    rooms_count: 1,
    name: '',
    last_name: '',
    email: '',
    phone: '',
    passport_id: '',
    check_in: props.bookingDefaults.check_in || '',
    check_out: props.bookingDefaults.check_out || '',
    adults: props.bookingDefaults.adults || 1,
    children: props.bookingDefaults.children || 0,
    special_requests: '',
});

const selectedRoom = computed(() => props.rooms.find((room) => room.id === Number(form.room_id)));
const maxGuests = computed(() => (selectedRoom.value?.max_guests || 10) * Math.max(1, form.rooms_count || 1));
const totalGuests = computed(() => (form.adults || 0) + (form.children || 0));
const guestsExceedMax = computed(() => Boolean(selectedRoom.value) && totalGuests.value > maxGuests.value);

// Departure always after arrival
watch(() => form.check_in, (value) => {
    if (value && (!form.check_out || form.check_out <= value)) form.check_out = addDays(value, 1);
});

// Availability (GET /api/rooms/{id}/availability, as classic)
const availabilityStatus = ref({ available: true, message: '', checking: false });
const checkAvailability = async () => {
    if (!form.room_id || !form.check_in || !form.check_out) {
        availabilityStatus.value = { available: true, message: '', checking: false };
        return;
    }
    availabilityStatus.value.checking = true;
    const startTime = Date.now();
    const minDisplayTime = 1000;
    const wait = async () => {
        const elapsed = Date.now() - startTime;
        if (elapsed < minDisplayTime) await new Promise((resolve) => setTimeout(resolve, minDisplayTime - elapsed));
    };
    try {
        const response = await fetch(`/api/rooms/${form.room_id}/availability?check_in=${form.check_in}&check_out=${form.check_out}&rooms_count=${form.rooms_count || 1}`);
        const data = await response.json();
        await wait();
        availabilityStatus.value = { ...data, checking: false };
    } catch {
        await wait();
        availabilityStatus.value = { available: false, message: ml({ en: 'Error checking availability', mk: 'Грешка при проверка на достапност', sr: 'Greška prilikom provere dostupnosti', tr: 'Müsaitlik kontrol edilirken hata oluştu', sq: 'Gabim gjatë kontrollimit të disponueshmërisë' }), checking: false };
    }
};
watch([() => form.room_id, () => form.check_in, () => form.check_out, () => form.rooms_count], checkAvailability, { immediate: true });

const roomNotAvailable = computed(() => !availabilityStatus.value.available && !availabilityStatus.value.checking);
const nights = computed(() => nightsBetween(form.check_in, form.check_out));
const totalPrice = computed(() => (selectedRoom.value && nights.value ? effectivePrice(selectedRoom.value) * nights.value * Math.max(1, form.rooms_count || 1) : 0));
const formatPrice = (price) => Number(price).toFixed(2);

// Online booking off: Design A's wording for the reservation page
const soon = {
    title: { en: 'Reserve your stay', mk: 'Резервирајте престој', sr: 'Rezervišite boravak', tr: 'Konaklamanızı ayırtın', sq: 'Rezervoni qëndrimin' },
    lead: { en: 'Online booking opens soon. Until then, reserve by phone or email.', mk: 'Онлајн резервациите наскоро. Дотогаш, резервирајте по телефон или е-пошта.', sr: 'Online rezervacije uskoro. Do tada rezervišite telefonom ili e-poštom.', tr: 'Online rezervasyon çok yakında. O zamana kadar telefon veya e-postayla rezervasyon yapabilirsiniz.', sq: 'Rezervimet online së shpejti. Deri atëherë, rezervoni me telefon ose email.' },
    how: { en: 'By phone or email', mk: 'По телефон или е-пошта', sr: 'Telefonom ili e-poštom', tr: 'Telefonla veya e-postayla', sq: 'Me telefon ose email' },
    text: { en: 'Tell us your dates and guests; reception will confirm the room and the rate.', mk: 'Кажете ни ги датумите и бројот на гости; рецепцијата ќе ви ги потврди собата и цената.', sr: 'Recite nam datume i broj gostiju; recepcija će potvrditi sobu i cenu.', tr: 'Tarihlerinizi ve misafir sayısını bize bildirin; resepsiyon odayı ve fiyatı onaylasın.', sq: 'Na tregoni datat dhe numrin e mysafirëve; recepsioni do t’ju konfirmojë dhomën dhe çmimin.' },
};

const submit = () => {
    form.post('/bookings', { preserveScroll: true });
};

const err = (field) => form.errors[field] || '';
const aria = (field) => ({ 'aria-invalid': err(field) ? 'true' : null, 'aria-describedby': err(field) ? `${field}-error` : null });
const success = computed(() => page.props.flash?.success);
const stayDates = computed(() => (form.check_in && form.check_out ? `${formatDay(form.check_in, locale.value)} – ${formatDay(form.check_out, locale.value)}` : ''));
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
        :mobile-bar="false"
    >
        <PageHero
            src="img/about-us-modified.webp"
            :alt="ml({ en: 'Reservation', mk: 'Резервација', sr: 'Rezervacija', tr: 'Rezervasyon', sq: 'Rezervim' })"
            :label="t.hotelName"
            :title="onlineBooking ? t.requestReservation : ml(soon.title)"
            :lead="onlineBooking ? t.heroSubtitle : ml(soon.lead)"
            size="medium"
            position="50% 60%"
        />

        <!-- Coming soon -->
        <section v-if="!onlineBooking" class="a-section a-tone-paper" aria-labelledby="soon-title">
            <div class="a-wrap a-grid booking-soon">
                <div class="a-col" style="--W: 6">
                    <Heading id="soon-title" :text="ml(soon.how)" class="booking-soon__title" />
                </div>
                <div class="a-col booking-soon__body" style="--S: 8; --W: 5">
                    <p v-reveal class="a-lead">{{ ml(soon.text) }}</p>
                    <div v-reveal="120" class="booking-soon__lines">
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="booking-line">
                            <span class="a-label">{{ comingSoon.phoneLabel }}</span>
                            <span class="a-h3">{{ site.contact.phone }}</span>
                        </a>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`" class="booking-line">
                            <span class="a-label">{{ ml(S.general) }}</span>
                            <span class="a-h4">{{ site.contact.email }}</span>
                        </a>
                    </div>
                    <div v-reveal="200" class="booking-soon__actions">
                        <ALink href="/contacts" class="a-btn a-btn--solid">{{ comingSoon.contact }} <Icon name="arrow" /></ALink>
                        <TextLink href="/rooms">{{ t.exploreRooms }}</TextLink>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sent -->
        <section v-else-if="success" class="a-section a-tone-paper booking-done" aria-labelledby="done-title" role="status">
            <div class="a-wrap booking-done__inner">
                <div class="booking-seal" aria-hidden="true">
                    <svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="58" fill="none" stroke="currentColor" stroke-width="1" /><circle cx="60" cy="60" r="50" fill="none" stroke="currentColor" stroke-width=".6" opacity=".5" /></svg>
                    <span>A</span>
                </div>
                <p class="a-label">{{ t.hotelName }}</p>
                <Heading id="done-title" :text="t.requestOnItsWay" size="h1" />
                <p class="a-lead">{{ success }}</p>
                <p class="a-muted a-measure">{{ t.teamWillReview }}</p>
                <TextLink href="/rooms">{{ t.exploreRooms }}</TextLink>
            </div>
        </section>

        <!-- Form -->
        <section v-else class="a-section a-tone-paper" aria-labelledby="plan-title">
            <div class="a-wrap a-grid booking-grid">
                <div class="a-col booking-main">
                    <p class="a-label">{{ t.reservationDetails }}</p>
                    <Heading id="plan-title" :text="t.planYourStay" class="booking-main__title" />

                    <form class="booking-form" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />

                        <fieldset class="a-fieldset">
                            <legend class="a-label a-label--fg booking-legend">{{ ml(S.stayDetails) }}</legend>
                            <div class="a-form a-form--2">
                                <Field id="room_id" :label="t.roomOrSuite" :error="err('room_id')" class="a-span-2">
                                    <select id="room_id" v-model="form.room_id" class="a-input" required v-bind="aria('room_id')">
                                        <option value="" disabled>{{ t.selectRoom }}</option>
                                        <option v-for="room in rooms" :key="room.id" :value="room.id">{{ room.name }} — {{ t.fromPerNight }} €{{ formatPrice(effectivePrice(room)) }}/{{ t.night }}</option>
                                    </select>
                                </Field>
                                <div class="a-field">
                                    <DateField id="check_in" v-model="form.check_in" :label="t.checkIn" :min="todayISO()" required :invalid="!!err('check_in')" :describedby="err('check_in') ? 'check_in-error' : null" />
                                    <p v-if="err('check_in')" id="check_in-error" class="a-field__error" role="alert">{{ err('check_in') }}</p>
                                </div>
                                <div class="a-field">
                                    <DateField id="check_out" v-model="form.check_out" :label="t.checkOut" :min="form.check_in ? addDays(form.check_in, 1) : addDays(todayISO(), 1)" required :invalid="!!err('check_out')" :describedby="err('check_out') ? 'check_out-error' : null" />
                                    <p v-if="err('check_out')" id="check_out-error" class="a-field__error" role="alert">{{ err('check_out') }}</p>
                                </div>
                                <div class="a-span-2 booking-steppers">
                                    <div class="a-field">
                                        <Stepper id="rooms_count" v-model="form.rooms_count" :label="t.roomsCount" :min="1" :max="100" />
                                        <p v-if="err('rooms_count')" id="rooms_count-error" class="a-field__error" role="alert">{{ err('rooms_count') }}</p>
                                    </div>
                                    <div class="a-field">
                                        <Stepper id="adults" v-model="form.adults" :label="t.adults" :min="1" :max="Math.max(1, maxGuests)" :invalid="guestsExceedMax" />
                                        <p v-if="err('adults')" id="adults-error" class="a-field__error" role="alert">{{ err('adults') }}</p>
                                    </div>
                                    <div class="a-field">
                                        <Stepper id="children" v-model="form.children" :label="t.children" :min="0" :max="Math.max(0, maxGuests - 1)" :invalid="guestsExceedMax" />
                                        <p v-if="err('children')" id="children-error" class="a-field__error" role="alert">{{ err('children') }}</p>
                                    </div>
                                </div>
                                <Notice v-if="roomNotAvailable" tone="error" class="a-span-2">{{ t.notAvailable }}</Notice>
                                <Notice v-else-if="availabilityStatus.checking" class="a-span-2">{{ t.checkingAvailability }}</Notice>
                                <Notice v-if="guestsExceedMax" tone="warn" class="a-span-2">
                                    {{ ml({
                                        en: `The selected room can accommodate a maximum of ${maxGuests} guests. You have selected ${totalGuests} guests.`,
                                        mk: `Избраната соба може да прими максимум ${maxGuests} гости. Моментално имате избрано ${totalGuests} гости.`,
                                        sr: `Izabrana soba može da primi maksimalno ${maxGuests} gostiju. Trenutno ste izabrali ${totalGuests} gostiju.`,
                                        tr: `Seçilen oda en fazla ${maxGuests} misafir alabilir. Şu anda ${totalGuests} misafir seçtiniz.`,
                                        sq: `Dhoma e zgjedhur mund të akomodojë maksimumi ${maxGuests} mysafirë. Aktualisht keni zgjedhur ${totalGuests} mysafirë.`,
                                    }) }}
                                </Notice>
                            </div>
                        </fieldset>

                        <fieldset class="a-fieldset">
                            <legend class="a-label a-label--fg booking-legend">{{ ml(S.guestDetails) }}</legend>
                            <div class="a-form a-form--2">
                                <Field id="name" :label="t.firstName" :error="err('name')">
                                    <input id="name" v-model="form.name" class="a-input" type="text" autocomplete="given-name" required v-bind="aria('name')">
                                </Field>
                                <Field id="last_name" :label="t.lastName" :error="err('last_name')">
                                    <input id="last_name" v-model="form.last_name" class="a-input" type="text" autocomplete="family-name" required v-bind="aria('last_name')">
                                </Field>
                                <Field id="email" :label="t.email" :error="err('email')">
                                    <input id="email" v-model="form.email" class="a-input" type="email" autocomplete="email" required v-bind="aria('email')">
                                </Field>
                                <Field id="phone" :label="t.phone" :error="err('phone')">
                                    <input id="phone" v-model="form.phone" class="a-input" type="tel" autocomplete="tel" required v-bind="aria('phone')">
                                </Field>
                                <Field id="passport_id" :label="t.passportId" :error="err('passport_id')" class="a-span-2">
                                    <input id="passport_id" v-model="form.passport_id" class="a-input" type="text" autocomplete="off" required v-bind="aria('passport_id')">
                                </Field>
                                <Field id="special_requests" :label="t.specialRequests" :error="err('special_requests')" optional class="a-span-2">
                                    <textarea id="special_requests" v-model="form.special_requests" class="a-input" rows="4" :placeholder="t.specialRequestsPlaceholder" v-bind="aria('special_requests')"></textarea>
                                </Field>
                            </div>
                        </fieldset>

                        <div class="booking-submit">
                            <button type="submit" class="a-btn a-btn--solid" :disabled="form.processing || guestsExceedMax || roomNotAvailable || availabilityStatus.checking">
                                {{ form.processing ? t.sendingRequest : t.sendRequest }}
                                <Icon name="arrow" />
                            </button>
                            <TextLink href="/rooms" back>{{ t.backToRooms }}</TextLink>
                        </div>
                    </form>
                </div>

                <aside class="a-col booking-aside" :aria-label="t.yourStay">
                    <div class="booking-summary a-tone-stone">
                        <p class="a-label">{{ t.yourStay }}</p>
                        <template v-if="selectedRoom">
                            <ImageFrame :key="selectedRoom.id" :src="selectedRoom.featured_image" :alt="selectedRoom.name" ratio="3/2" sizes="(min-width: 900px) 30vw, 100vw" reveal="fade" class="booking-summary__img" />
                            <p class="a-h3 booking-summary__name">{{ selectedRoom.name }}</p>
                            <p class="a-muted a-small">{{ t.fromPerNight }} €{{ formatPrice(effectivePrice(selectedRoom)) }} {{ t.perNight }}</p>
                        </template>
                        <p v-else class="a-muted a-small booking-summary__empty">{{ ml(S.noRoomYet) }}</p>
                        <p v-if="stayDates" class="booking-summary__dates a-serif">{{ stayDates }}</p>
                        <dl v-if="selectedRoom && nights > 0" class="booking-summary__lines">
                            <div><dt>{{ t.totalRooms }}</dt><dd>{{ form.rooms_count }}</dd></div>
                            <div><dt>{{ t.nights }}</dt><dd>{{ nights }}</dd></div>
                            <div><dt>{{ t.ratePerNight }}</dt><dd>€{{ formatPrice(effectivePrice(selectedRoom)) }}</dd></div>
                            <div class="is-total"><dt>{{ t.estimatedTotal }}</dt><dd>€{{ formatPrice(totalPrice) }}</dd></div>
                        </dl>
                        <p class="a-small a-muted booking-summary__note">{{ t.reservationNote }}</p>
                    </div>
                </aside>
            </div>
        </section>
    </Layout>
</template>

<style scoped>
.booking-soon { row-gap: 32px; align-items: start; }
.booking-soon__title { margin-top: 18px; }
.booking-soon__body { display: grid; gap: 32px; justify-items: start; }
.booking-soon__lines { display: grid; gap: 20px; width: 100%; }
.booking-line { display: grid; gap: 6px; padding-top: 18px; border-top: 1px solid var(--a-rule); color: var(--a-fg); }
.booking-line .a-h4 { overflow-wrap: anywhere; }
.booking-soon__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 32px; }

.booking-done__inner { display: grid; gap: 22px; justify-items: center; text-align: center; max-width: 760px; }
.booking-done__inner .a-lead { max-width: 26em; }
.booking-seal { position: relative; width: 120px; height: 120px; display: grid; place-items: center; color: var(--a-accent); margin-bottom: 12px; animation: a-seal 1.2s var(--a-ease) both; }
.booking-seal svg { position: absolute; inset: 0; }
.booking-seal span { font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: 3.5rem; line-height: 1; color: var(--a-fg); }
@keyframes a-seal { from { opacity: 0; transform: scale(.92) rotate(-8deg); clip-path: circle(0% at 50% 50%); } to { opacity: 1; transform: none; clip-path: circle(75% at 50% 50%); } }

.booking-grid { row-gap: 56px; align-items: start; }
.booking-main__title { margin: 18px 0 clamp(40px, 5vw, 72px); }
.booking-form { display: grid; gap: clamp(48px, 5vw, 72px); }
.booking-legend { display: flex; align-items: baseline; gap: 14px; padding-bottom: 14px; margin-bottom: 8px; width: 100%; border-bottom: 1px solid var(--a-fg); }
.booking-steppers { display: grid; grid-template-columns: 1fr; gap: 4px var(--a-gap); }
@media (min-width: 640px) { .booking-steppers { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.booking-submit { display: flex; flex-wrap: wrap; align-items: center; gap: 20px 36px; }

.booking-summary { display: grid; gap: 14px; padding: clamp(24px, 3vw, 40px); }
.booking-summary__img { margin-top: 6px; }
.booking-summary__name { margin-top: 6px; }
.booking-summary__empty { max-width: 24em; }
.booking-summary__dates { font-size: 1.25rem; font-weight: 340; padding-top: 14px; border-top: 1px solid var(--a-rule); }
.booking-summary__lines { display: grid; border-top: 1px solid var(--a-rule); }
.booking-summary__lines > div { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid var(--a-rule); font-size: var(--a-fs-small); }
.booking-summary__lines dt { color: var(--a-fg-muted); }
.booking-summary__lines .is-total { border-bottom: 0; padding-top: 16px; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-size: 1.375rem; font-weight: 340; }
.booking-summary__lines .is-total dt { color: var(--a-fg); }
.booking-summary__note { padding-top: 14px; border-top: 1px solid var(--a-rule); }

@media (min-width: 900px) {
    .booking-main { grid-column: 1 / span 7; }
    .booking-aside { grid-column: 9 / span 4; position: sticky; top: calc(var(--a-header-h) + 24px); }
}
@media (max-width: 899px) {
    .booking-aside { order: -1; }
}
</style>
