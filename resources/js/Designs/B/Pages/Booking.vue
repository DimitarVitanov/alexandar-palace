<script setup>
import { computed, ref, watch } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { effectivePrice } from '@/utils/roomPrice';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { responsiveImage } from '@/composables/useResponsiveImage';
import Layout from '../Layout.vue';
import { useB, formatPrice as fmt } from '../composables/useB';
import { vReveal } from '../directives';
import PageHero from '../Components/PageHero.vue';
import Field from '../Components/Field.vue';
import Btn from '../Components/Btn.vue';
import Icon from '../Components/Icon.vue';
import SunMark from '../Components/SunMark.vue';
import Frame from '../Components/Frame.vue';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    selectedRoomId: Number,
    bookingDefaults: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const { ml, page, site, onlineBooking, comingSoon, L } = useB();

// Texts (same as classic Pages/Booking.vue)
const T = computed(() => ({
    hotelName: ml({ en: 'Alexandar Palace Hotel', mk: 'Александар Палас Хотел', sr: 'Hotel Alexandar Palace', tr: 'Alexandar Palace Otel', sq: 'Hoteli Alexandar Palace' }),
    requestReservation: ml({ en: 'Request a Reservation', mk: 'Барање за резервација', sr: 'Zahtev za rezervaciju', tr: 'Rezervasyon Talebi', sq: 'Kërkesë për Rezervim' }),
    heroSubtitle: ml({ en: 'We will review your request and reply as soon as possible.', mk: 'Ќе го разгледаме вашето барање и ќе одговориме што е можно поскоро.', sr: 'Razmotrićemo vaš zahtev i odgovoriti u najkraćem mogućem roku.', tr: 'Talebinizi inceleyip en kısa sürede yanıt vereceğiz.', sq: 'Do ta shqyrtojmë kërkesën tuaj dhe do të përgjigjemi sa më shpejt të jetë e mundur.' }),
    yourStay: ml({ en: 'Your stay', mk: 'Вашиот престој', sr: 'Vaš boravak', tr: 'Konaklamanız', sq: 'Qëndrimi juaj' }),
    fromPerNight: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
    perNight: ml({ en: 'per night', mk: 'по ноќ', sr: 'po noći', tr: 'gecelik', sq: 'për natë' }),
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
    optional: ml({ en: 'optional', mk: 'опционално', sr: 'opciono', tr: 'isteğe bağlı', sq: 'opsionale' }),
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
    stay: ml({ en: 'Stay', mk: 'Престој', sr: 'Boravak', tr: 'Konaklama', sq: 'Qëndrimi' }),
    contactDetails: ml({ en: 'Contact details', mk: 'Податоци за контакт', sr: 'Kontakt podaci', tr: 'İletişim bilgileri', sq: 'Të dhënat e kontaktit' }),
    totalRooms: ml({ en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhomat' }),
}));

// ---- Form: same route, fields and checks as classic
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

const today = new Date().toISOString().split('T')[0];
const selectedRoom = computed(() => props.rooms.find((room) => room.id === Number(form.room_id)));
const maxGuests = computed(() => (selectedRoom.value?.max_guests || 10) * Math.max(1, form.rooms_count || 1));
const totalGuests = computed(() => (form.adults || 0) + (form.children || 0));
const guestsExceedMax = computed(() => selectedRoom.value && totalGuests.value > maxGuests.value);

// Availability (GET /api/rooms/{id}/availability, like classic)
const availabilityStatus = ref({ available: true, message: '', checking: false });
const checkAvailability = async () => {
    if (!form.room_id || !form.check_in || !form.check_out) {
        availabilityStatus.value = { available: true, message: '', checking: false };
        return;
    }
    availabilityStatus.value.checking = true;
    const startTime = Date.now();
    const settle = async () => {
        const elapsed = Date.now() - startTime;
        if (elapsed < 1000) await new Promise((resolve) => setTimeout(resolve, 1000 - elapsed));
    };
    try {
        const response = await fetch(`/api/rooms/${form.room_id}/availability?check_in=${form.check_in}&check_out=${form.check_out}&rooms_count=${form.rooms_count || 1}`);
        const data = await response.json();
        await settle();
        availabilityStatus.value = { ...data, checking: false };
    } catch (error) {
        await settle();
        availabilityStatus.value = { available: false, message: ml({ en: 'Error checking availability', mk: 'Грешка при проверка на достапност', sr: 'Greška prilikom provere dostupnosti', tr: 'Müsaitlik kontrol edilirken hata oluştu', sq: 'Gabim gjatë kontrollimit të disponueshmërisë' }), checking: false };
    }
};
watch([() => form.room_id, () => form.check_in, () => form.check_out, () => form.rooms_count], checkAvailability, { immediate: true });
const roomNotAvailable = computed(() => !availabilityStatus.value.available && !availabilityStatus.value.checking);

const nights = computed(() => {
    if (!form.check_in || !form.check_out) return 0;
    const difference = Math.round((new Date(`${form.check_out}T00:00:00`) - new Date(`${form.check_in}T00:00:00`)) / 86400000);
    return difference > 0 ? difference : 0;
});
const totalPrice = computed(() => (!selectedRoom.value || !nights.value ? 0 : effectivePrice(selectedRoom.value) * nights.value * Math.max(1, form.rooms_count || 1)));
const formatPrice = (price) => Number(price).toFixed(2);

const submit = () => {
    form.post('/bookings', { preserveScroll: true });
};

// Hero follows the selected room (the server preloads the room from ?room=)
const heroImg = computed(() => responsiveImage(selectedRoom.value?.featured_image || 'img/about-us-modified.webp'));
const success = computed(() => onlineBooking.value && page.props.flash?.success);
</script>

<template>
    <Layout
        :title="seo.title"
        :description="seo.description"
        :keywords="seo.keywords"
        :image="seo.image"
        :canonical="seo.canonical"
        :schema="seo.schema"
        :alternateUrls="seo.alternateUrls"
        :hideBookingSection="true"
    >
        <PageHero
            :img="heroImg"
            :alt="ml({ en: 'Reservation', mk: 'Резервација', sr: 'Rezervacija', tr: 'Rezervasyon', sq: 'Rezervim' })"
            :title="onlineBooking ? T.requestReservation : comingSoon.title"
            :eyebrow="T.hotelName"
            :lead="onlineBooking ? T.heroSubtitle : comingSoon.text"
            size="short"
            max="9rem"
            :min-chars-wide="12"
        >
            <template #meta><span v-if="site.hotel?.checkin_time">{{ T.checkIn }} {{ site.hotel.checkin_time }} · {{ T.checkOut }} {{ site.hotel.checkout_time }}</span></template>
        </PageHero>

        <!-- Online booking off: call / write -->
        <section v-if="!onlineBooking" class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap">
                <div class="b-bk-off">
                    <div class="b-bk-off__intro">
                        <p class="b-label b-muted"><span class="b-dot b-dot--pulse"></span>&nbsp; {{ T.hotelName }}</p>
                        <h2 class="b-h2">{{ comingSoon.title }}</h2>
                        <p class="b-lead b-soft">{{ comingSoon.text }}</p>
                        <div class="b-feature__actions">
                            <Btn href="/contacts" :label="comingSoon.contact" />
                            <Btn href="/rooms" variant="ghost" :label="T.exploreRooms" />
                        </div>
                    </div>
                    <div class="b-bento b-bk-off__tiles">
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href" class="b-tile b-tile--sun b-bk-tile">
                            <div class="b-tile__top"><span class="b-label">{{ comingSoon.phoneLabel }}</span><span class="b-tile__go"><Icon name="phone" /></span></div>
                            <p class="b-tile__big">{{ site.contact.phone }}</p>
                        </a>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`" class="b-tile b-tile--line b-bk-tile">
                            <div class="b-tile__top"><span class="b-label">{{ L.enquire }}</span><span class="b-tile__go"><Icon name="mail" /></span></div>
                            <p class="b-bk-tile__mail">{{ site.contact.email }}</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Request sent -->
        <section v-else-if="success" class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap b-bk-done">
                <div class="b-bk-done__sun" aria-hidden="true"><SunMark /></div>
                <p class="b-label b-muted">{{ T.hotelName }}</p>
                <h2 class="b-h1">{{ T.requestOnItsWay }}</h2>
                <p class="b-lead">{{ $page.props.flash.success }}</p>
                <p class="b-soft">{{ T.teamWillReview }}</p>
                <Btn href="/rooms" variant="ghost" :label="T.exploreRooms" />
            </div>
        </section>

        <!-- Request form -->
        <section v-else class="b-section b-section--after-hero b-tone-night">
            <div class="b-wrap b-grid b-bk">
                <aside class="b-bk__summary" :aria-label="T.yourStay">
                    <div class="b-bk-sum b-tone-concrete">
                        <p class="b-label b-muted">{{ T.yourStay }}</p>
                        <template v-if="selectedRoom">
                            <Frame :src="selectedRoom.featured_image" :alt="selectedRoom.name" ratio="16 / 10" sizes="(min-width: 1024px) 30vw, 100vw" round />
                            <div>
                                <h3 class="b-h3">{{ selectedRoom.name }}</h3>
                                <p class="b-label" style="margin-top: 8px"><span class="b-chip b-chip--sun">{{ T.fromPerNight }} €{{ formatPrice(effectivePrice(selectedRoom)) }}</span> &nbsp;{{ T.perNight }}</p>
                            </div>
                        </template>
                        <p v-else class="b-h3 b-muted">{{ T.selectRoom }}</p>
                        <dl v-if="selectedRoom && nights > 0" class="b-bk-sum__rows">
                            <div><dt>{{ T.totalRooms }}</dt><dd>{{ form.rooms_count }}</dd></div>
                            <div><dt>{{ T.nights }}</dt><dd>{{ nights }}</dd></div>
                            <div><dt>{{ T.ratePerNight }}</dt><dd>€{{ formatPrice(effectivePrice(selectedRoom)) }}</dd></div>
                            <div class="is-total"><dt>{{ T.estimatedTotal }}</dt><dd>€{{ formatPrice(totalPrice) }}</dd></div>
                        </dl>
                        <p class="b-bk-sum__note">{{ T.reservationNote }}</p>
                    </div>
                </aside>

                <div class="b-bk__form">
                    <p class="b-label b-muted"><span class="b-index">(01)</span>&nbsp; {{ T.reservationDetails }}</p>
                    <h2 class="b-h2" style="margin: 16px 0 clamp(36px, 5vw, 64px)">{{ T.planYourStay }}</h2>

                    <form class="b-form" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />

                        <fieldset class="b-fieldset">
                            <legend class="b-fieldset__legend"><span class="b-index">01</span>{{ T.stay }}</legend>
                            <Field id="room_id" :label="T.roomOrSuite" :error="form.errors.room_id" v-slot="f">
                                <select id="room_id" v-model="form.room_id" class="b-input" required v-bind="f.attrs">
                                    <option value="" disabled>{{ T.selectRoom }}</option>
                                    <option v-for="room in rooms" :key="room.id" :value="room.id">{{ room.name }} — {{ T.fromPerNight }} €{{ fmt(effectivePrice(room)) }}/{{ L.night }}</option>
                                </select>
                            </Field>
                            <div class="b-form__row b-form__row--2">
                                <Field id="check_in" :label="T.checkIn" :error="form.errors.check_in" v-slot="f">
                                    <input id="check_in" v-model="form.check_in" type="date" class="b-input" :min="today" required v-bind="f.attrs">
                                </Field>
                                <Field id="check_out" :label="T.checkOut" :error="form.errors.check_out" v-slot="f">
                                    <input id="check_out" v-model="form.check_out" type="date" class="b-input" :min="form.check_in || today" required v-bind="f.attrs">
                                </Field>
                            </div>
                            <div class="b-form__row b-form__row--2">
                                <Field id="rooms_count" :label="T.roomsCount" :error="form.errors.rooms_count" v-slot="f">
                                    <input id="rooms_count" v-model.number="form.rooms_count" type="number" min="1" max="100" inputmode="numeric" class="b-input" required v-bind="f.attrs">
                                </Field>
                            </div>
                            <p v-if="roomNotAvailable" class="b-alert b-alert--error" role="alert"><Icon name="alert" />{{ T.notAvailable }}</p>
                            <p v-else-if="availabilityStatus.checking" class="b-alert b-alert--info" role="status"><Icon name="loader" />{{ T.checkingAvailability }}</p>
                        </fieldset>

                        <fieldset class="b-fieldset">
                            <legend class="b-fieldset__legend"><span class="b-index">02</span>{{ L.guests }}</legend>
                            <div class="b-form__row b-form__row--2">
                                <Field id="adults" :label="T.adults" :error="form.errors.adults" v-slot="f">
                                    <input id="adults" v-model.number="form.adults" type="number" min="1" :max="maxGuests" inputmode="numeric" class="b-input" required v-bind="f.attrs" :aria-invalid="guestsExceedMax || form.errors.adults ? 'true' : undefined">
                                </Field>
                                <Field id="children" :label="T.children" :error="form.errors.children" v-slot="f">
                                    <input id="children" v-model.number="form.children" type="number" min="0" :max="maxGuests - 1" inputmode="numeric" class="b-input" required v-bind="f.attrs" :aria-invalid="guestsExceedMax || form.errors.children ? 'true' : undefined">
                                </Field>
                            </div>
                            <p v-if="guestsExceedMax" class="b-alert b-alert--warn" role="alert">
                                <Icon name="alert" />
                                {{ ml({
                                    en: `The selected room can accommodate a maximum of ${maxGuests} guests. You have selected ${totalGuests} guests.`,
                                    mk: `Избраната соба може да прими максимум ${maxGuests} гости. Моментално имате избрано ${totalGuests} гости.`,
                                    sr: `Izabrana soba može da primi maksimalno ${maxGuests} gostiju. Trenutno ste izabrali ${totalGuests} gostiju.`,
                                    tr: `Seçilen oda en fazla ${maxGuests} misafir alabilir. Şu anda ${totalGuests} misafir seçtiniz.`,
                                    sq: `Dhoma e zgjedhur mund të akomodojë maksimumi ${maxGuests} mysafirë. Aktualisht keni zgjedhur ${totalGuests} mysafirë.`,
                                }) }}
                            </p>
                        </fieldset>

                        <fieldset class="b-fieldset">
                            <legend class="b-fieldset__legend"><span class="b-index">03</span>{{ T.contactDetails }}</legend>
                            <div class="b-form__row b-form__row--2">
                                <Field id="name" :label="T.firstName" :error="form.errors.name" v-slot="f">
                                    <input id="name" v-model="form.name" type="text" autocomplete="given-name" class="b-input" required v-bind="f.attrs">
                                </Field>
                                <Field id="last_name" :label="T.lastName" :error="form.errors.last_name" v-slot="f">
                                    <input id="last_name" v-model="form.last_name" type="text" autocomplete="family-name" class="b-input" required v-bind="f.attrs">
                                </Field>
                                <Field id="email" :label="T.email" :error="form.errors.email" v-slot="f">
                                    <input id="email" v-model="form.email" type="email" autocomplete="email" class="b-input" required v-bind="f.attrs">
                                </Field>
                                <Field id="phone" :label="T.phone" :error="form.errors.phone" v-slot="f">
                                    <input id="phone" v-model="form.phone" type="tel" autocomplete="tel" class="b-input" required v-bind="f.attrs">
                                </Field>
                            </div>
                            <Field id="passport_id" :label="T.passportId" :error="form.errors.passport_id" v-slot="f">
                                <input id="passport_id" v-model="form.passport_id" type="text" autocomplete="off" class="b-input" required v-bind="f.attrs">
                            </Field>
                            <Field id="special_requests" :label="T.specialRequests" :optional="`(${T.optional})`" :error="form.errors.special_requests" v-slot="f">
                                <textarea id="special_requests" v-model="form.special_requests" class="b-input" rows="4" :placeholder="T.specialRequestsPlaceholder" v-bind="f.attrs"></textarea>
                            </Field>
                        </fieldset>

                        <div class="b-feature__actions" style="margin-top: 8px">
                            <Btn type="submit" size="lg" :label="form.processing ? T.sendingRequest : T.sendRequest" :disabled="form.processing || guestsExceedMax || roomNotAvailable || availabilityStatus.checking" />
                            <Link href="/rooms" class="b-more"><Icon name="arrow-left" class="b-more__icon" /> {{ T.backToRooms }}</Link>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </Layout>
</template>

<style>
.b-bk { row-gap: clamp(40px, 6vw, 64px); }
@media (min-width: 1024px) {
    .b-bk__form { grid-column: 1 / span 7; grid-row: 1; }
    .b-bk__summary { grid-column: 9 / -1; grid-row: 1; position: sticky; top: calc(var(--b-header-h) + 24px); align-self: start; }
}
.b-bk-sum { display: grid; gap: 22px; padding: clamp(20px, 2.4vw, 32px); border-radius: var(--b-r-lg); background: var(--b-bg); }
.b-bk-sum__rows { display: grid; border-top: 1px solid var(--b-line); }
.b-bk-sum__rows > div { display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--b-line); font-family: var(--b-font-mono); font-size: 0.8125rem; letter-spacing: 0.04em; text-transform: uppercase; }
.b-bk-sum__rows dt { color: var(--b-fg-muted); }
.b-bk-sum__rows .is-total { align-items: center; padding-top: 16px; }
.b-bk-sum__rows .is-total dd { padding: 6px 12px; border-radius: var(--b-r-pill); background: var(--b-sun); color: var(--b-night); font-weight: 600; font-size: 1rem; }
.b-bk-sum__note { color: var(--b-fg-muted); font-size: var(--b-fs-small); line-height: 1.55; }

.b-bk-off { display: grid; gap: clamp(40px, 6vw, 88px); }
@media (min-width: 1024px) { .b-bk-off { grid-template-columns: minmax(0, 6fr) minmax(0, 6fr); align-items: end; } }
.b-bk-off__intro { display: grid; gap: 22px; justify-items: start; }
.b-bk-off__tiles { grid-template-columns: minmax(0, 1fr); grid-auto-rows: auto; }
.b-bk-off__tiles .b-tile { grid-column: auto; min-height: 220px; }
.b-bk-tile .b-tile__big { font-size: clamp(1.4rem, 8.4cqi, 3.4rem); }
.b-bk-tile__mail { font-family: var(--b-font-display); font-size: clamp(0.95rem, 4.6cqi, 1.7rem); font-weight: 500; letter-spacing: -0.03em; overflow-wrap: anywhere; }
@media (hover: hover) { .b-bk-tile:hover .b-tile__go { transform: rotate(-12deg) scale(1.06); } }

.b-bk-done { display: grid; justify-items: center; gap: 22px; max-width: 900px; text-align: center; }
.b-bk-done .b-h1 { max-width: 14ch; }
.b-bk-done__sun { width: 120px; height: 120px; color: var(--b-sun); animation: b-sunrise 1.6s var(--b-ease-out) both; }
.b-bk-done__sun .b-sun { width: 100%; height: 100%; animation: b-spin 30s linear infinite; }
@keyframes b-sunrise { from { opacity: 0; transform: translateY(60px) scale(0.6); } }
</style>
