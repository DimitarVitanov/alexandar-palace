<script setup>
// Reservation request · same form, fields, availability check and POST /bookings as classic.
// While online booking is off: the "coming soon / call us" state and the rooms slider.
import { computed, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Layout from '../Layout.vue';
import PageHero from '../Components/PageHero.vue';
import Field from '../Components/Field.vue';
import Frame from '../Components/Frame.vue';
import Button from '../Components/Button.vue';
import RoomSlider from '../Components/RoomSlider.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { effectivePrice } from '@/utils/roomPrice';
import { vReveal } from '../reveal';
import { useB, asset, formatPrice } from '../lib';

const props = defineProps({
    rooms: { type: Array, default: () => [] },
    selectedRoomId: Number,
    bookingDefaults: { type: Object, default: () => ({}) },
    seo: { type: Object, default: () => ({}) },
});

const page = usePage();
const heroImg = useHero();
const { ml, s, site, siteName, onlineBooking, comingSoon } = useB();

// Texts (from the classic page, plus a few for this layout)
const tx = computed(() => ({
    requestReservation: ml({ en: 'Request a Reservation', mk: 'Барање за резервација', sr: 'Zahtev za rezervaciju', tr: 'Rezervasyon Talebi', sq: 'Kërkesë për Rezervim' }),
    heroSubtitle: ml({ en: 'We will review your request and reply as soon as possible.', mk: 'Ќе го разгледаме вашето барање и ќе одговориме што е можно поскоро.', sr: 'Razmotrićemo vaš zahtev i odgovoriti u najkraćem mogućem roku.', tr: 'Talebinizi inceleyip en kısa sürede yanıt vereceğiz.', sq: 'Do ta shqyrtojmë kërkesën tuaj dhe do të përgjigjemi sa më shpejt të jetë e mundur.' }),
    yourStay: ml({ en: 'Your stay', mk: 'Вашиот престој', sr: 'Vaš boravak', tr: 'Konaklamanız', sq: 'Qëndrimi juaj' }),
    yourDetails: ml({ en: 'Your details', mk: 'Ваши податоци', sr: 'Vaši podaci', tr: 'Bilgileriniz', sq: 'Të dhënat tuaja' }),
    nights: ml({ en: 'Nights', mk: 'Ноќевања', sr: 'Noćenja', tr: 'Geceler', sq: 'Netë' }),
    ratePerNight: ml({ en: 'Rate per night', mk: 'Цена по ноќ', sr: 'Cena po noći', tr: 'Gecelik ücret', sq: 'Çmimi për natë' }),
    estimatedTotal: ml({ en: 'Estimated total', mk: 'Проценет вкупен износ', sr: 'Procenjeni ukupan iznos', tr: 'Tahmini toplam', sq: 'Totali i vlerësuar' }),
    reservationNote: ml({ en: 'Your reservation is not confirmed until you receive a confirmation email from our team.', mk: 'Вашата резервација не е потврдена додека не добиете потврда по е-пошта од нашиот тим.', sr: 'Vaša rezervacija nije potvrđena dok ne dobijete potvrdu putem e-pošte od našeg tima.', tr: 'Ekibimizden bir onay e-postası alana kadar rezervasyonunuz onaylanmış sayılmaz.', sq: 'Rezervimi juaj nuk konfirmohet derisa të merrni një email konfirmimi nga ekipi ynë.' }),
    reservationDetails: ml({ en: 'Reservation details', mk: 'Детали за резервација', sr: 'Detalji rezervacije', tr: 'Rezervasyon detayları', sq: 'Detajet e rezervimit' }),
    planYourStay: ml({ en: 'Plan your stay', mk: 'Планирајте го вашиот престој', sr: 'Isplanirajte svoj boravak', tr: 'Konaklamanızı planlayın', sq: 'Planifikoni qëndrimin tuaj' }),
    roomOrSuite: ml({ en: 'Room or Suite', mk: 'Соба или апартман', sr: 'Soba ili apartman', tr: 'Oda veya Süit', sq: 'Dhomë ose Suitë' }),
    selectRoom: ml({ en: 'Select a room or suite', mk: 'Изберете соба или апартман', sr: 'Izaberite sobu ili apartman', tr: 'Bir oda veya süit seçin', sq: 'Zgjidhni një dhomë ose suitë' }),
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
    available: ml({ en: 'Available for these dates.', mk: 'Достапно за овие датуми.', sr: 'Dostupno za ove datume.', tr: 'Bu tarihler için müsait.', sq: 'E lirë për këto data.' }),
    notAvailable: ml({ en: 'The selected room is not available for these dates. Please choose different dates or another room.', mk: 'Избраната соба не е достапна за овие датуми. Ве молиме изберете други датуми или друга соба.', sr: 'Izabrana soba nije dostupna za ove datume. Molimo izaberite druge datume ili drugu sobu.', tr: 'Seçilen oda bu tarihler için uygun değil. Lütfen başka tarihler veya başka bir oda seçin.', sq: 'Dhoma e zgjedhur nuk është e disponueshme për këto data. Ju lutemi zgjidhni data të tjera ose një dhomë tjetër.' }),
    roomsCount: ml({ en: 'Number of rooms', mk: 'Број на соби', sr: 'Broj soba', tr: 'Oda sayısı', sq: 'Numri i dhomave' }),
    totalRooms: ml({ en: 'Rooms', mk: 'Соби', sr: 'Sobe', tr: 'Odalar', sq: 'Dhomat' }),
    reservations: ml({ en: 'Reservations', mk: 'Резервации', sr: 'Rezervacije', tr: 'Rezervasyonlar', sq: 'Rezervime' }),
    heroAlt: ml({ en: 'Reservation', mk: 'Резервација', sr: 'Rezervacija', tr: 'Rezervasyon', sq: 'Rezervim' }),
    tooMany: (max, total) => ml({
        en: `The selected room can accommodate a maximum of ${max} guests. You have selected ${total} guests.`,
        mk: `Избраната соба може да прими максимум ${max} гости. Моментално имате избрано ${total} гости.`,
        sr: `Izabrana soba može da primi maksimalno ${max} gostiju. Trenutno ste izabrali ${total} gostiju.`,
        tr: `Seçilen oda en fazla ${max} misafir alabilir. Şu anda ${total} misafir seçtiniz.`,
        sq: `Dhoma e zgjedhur mund të akomodojë maksimumi ${max} mysafirë. Aktualisht keni zgjedhur ${total} mysafirë.`,
    }),
    errorChecking: ml({ en: 'Error checking availability', mk: 'Грешка при проверка на достапност', sr: 'Greška prilikom provere dostupnosti', tr: 'Müsaitlik kontrol edilirken hata oluştu', sq: 'Gabim gjatë kontrollimit të disponueshmërisë' }),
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

// Availability (same endpoint and minimum "checking" time as classic)
const availability = ref({ available: true, message: '', checking: false, checked: false });
const checkAvailability = async () => {
    if (!form.room_id || !form.check_in || !form.check_out) {
        availability.value = { available: true, message: '', checking: false, checked: false };
        return;
    }
    availability.value = { ...availability.value, checking: true };
    const started = Date.now();
    const settle = async () => {
        const elapsed = Date.now() - started;
        if (elapsed < 1000) await new Promise((r) => setTimeout(r, 1000 - elapsed));
    };
    try {
        const response = await fetch(`/api/rooms/${form.room_id}/availability?check_in=${form.check_in}&check_out=${form.check_out}&rooms_count=${form.rooms_count || 1}`);
        const data = await response.json();
        await settle();
        availability.value = { ...data, checking: false, checked: true };
    } catch {
        await settle();
        availability.value = { available: false, message: tx.value.errorChecking, checking: false, checked: true };
    }
};
watch([() => form.room_id, () => form.check_in, () => form.check_out, () => form.rooms_count], checkAvailability, { immediate: true });
const roomNotAvailable = computed(() => !availability.value.available && !availability.value.checking);

const nights = computed(() => {
    if (!form.check_in || !form.check_out) return 0;
    const diff = Math.round((new Date(`${form.check_out}T00:00:00`) - new Date(`${form.check_in}T00:00:00`)) / 86400000);
    return diff > 0 ? diff : 0;
});
const totalPrice = computed(() => (selectedRoom.value && nights.value ? effectivePrice(selectedRoom.value) * nights.value * Math.max(1, form.rooms_count || 1) : 0));
const money = (n) => Number(n).toFixed(2);
const today = new Date().toISOString().split('T')[0];

const submit = () => form.post('/bookings', { preserveScroll: true });
const err = (key) => form.errors[key] || '';
</script>

<template>
    <Layout
        :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
        :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls"
        :hide-booking-section="!onlineBooking"
    >
        <PageHero :image="heroImg(asset(selectedRoom?.featured_image || 'img/about-us-modified.webp'))" :alt="selectedRoom?.name || tx.heroAlt"
                  :label="siteName" :title="onlineBooking ? tx.requestReservation : comingSoon.title"
                  :text="onlineBooking ? tx.heroSubtitle : comingSoon.text" size="tall" />

        <!-- Online booking off: call or write -->
        <template v-if="!onlineBooking">
            <section class="b-section" aria-labelledby="b-booking-contact">
                <div v-reveal class="b-container b-container--narrow b-center b-stagger">
                    <p class="b-label">{{ tx.reservations }}</p>
                    <h2 id="b-booking-contact" class="b-h2" style="margin-top: 18px">{{ comingSoon.phoneLabel }}</h2>
                    <span class="b-rule b-rule--center" aria-hidden="true"></span>
                    <p v-if="site.contact?.phone"><a :href="site.contact.phone_href" class="b-bignum b-underline">{{ site.contact.phone }}</a></p>
                    <p v-if="site.contact?.email" style="margin-top: 14px"><a :href="`mailto:${site.contact.email}`" class="b-underline b-lead">{{ site.contact.email }}</a></p>
                    <p class="b-meta" style="margin-top: 18px">{{ s.reception247 }}</p>
                    <div class="b-actions b-actions--center" style="margin-top: 44px">
                        <Button href="/contacts" variant="sand">{{ comingSoon.contact }}</Button>
                        <Button href="/rooms">{{ tx.exploreRooms }}</Button>
                    </div>
                </div>
            </section>
            <RoomSlider :rooms="rooms" :label="tx.exploreRooms" :title="tx.planYourStay" />
        </template>

        <!-- Sent -->
        <section v-else-if="page.props.flash?.success" class="b-section" aria-labelledby="b-booking-sent">
            <div class="b-container b-container--narrow b-center">
                <svg class="b-seal" viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="56" />
                    <path d="M42 84 60 34l18 50M48 68h24" />
                </svg>
                <div v-reveal class="b-stagger">
                    <p class="b-label">{{ siteName }}</p>
                    <h2 id="b-booking-sent" class="b-h2" style="margin-top: 18px">{{ tx.requestOnItsWay }}</h2>
                    <span class="b-rule b-rule--center" aria-hidden="true"></span>
                    <p class="b-lead" role="status">{{ page.props.flash.success }}</p>
                    <p class="b-text" style="margin-top: 12px">{{ tx.teamWillReview }}</p>
                    <div class="b-actions b-actions--center" style="margin-top: 40px">
                        <Button href="/rooms">{{ tx.exploreRooms }}</Button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Request form -->
        <section v-else class="b-section" aria-labelledby="b-booking-form">
            <div class="b-container b-booking">
                <div class="b-booking__form">
                    <div v-reveal class="b-stagger" style="margin-bottom: 48px">
                        <p class="b-label">{{ tx.reservationDetails }}</p>
                        <h2 id="b-booking-form" class="b-h2" style="margin-top: 18px">{{ tx.planYourStay }}</h2>
                    </div>

                    <form novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />

                        <fieldset class="b-fieldset">
                            <legend class="b-label">{{ tx.yourStay }}</legend>
                            <div class="b-form b-form--2">
                                <Field id="room_id" :label="tx.roomOrSuite" :error="err('room_id')" span v-slot="f">
                                    <select id="room_id" v-model="form.room_id" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                        <option value="" disabled>{{ tx.selectRoom }}</option>
                                        <option v-for="room in rooms" :key="room.id" :value="room.id">{{ room.name }} — {{ s.from }} €{{ formatPrice(effectivePrice(room)) }}/{{ s.night }}</option>
                                    </select>
                                </Field>
                                <Field id="check_in" :label="s.checkIn" :error="err('check_in')" v-slot="f">
                                    <input id="check_in" v-model="form.check_in" type="date" class="b-input" :min="today" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="check_out" :label="s.checkOut" :error="err('check_out')" v-slot="f">
                                    <input id="check_out" v-model="form.check_out" type="date" class="b-input" :min="form.check_in || today" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="rooms_count" :label="tx.roomsCount" :error="err('rooms_count')" span v-slot="f">
                                    <input id="rooms_count" v-model.number="form.rooms_count" type="number" min="1" max="100" inputmode="numeric" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <div v-if="roomNotAvailable" class="b-note b-note--error b-span-2" role="alert">{{ tx.notAvailable }}</div>
                                <div v-else-if="availability.checking" class="b-note b-span-2" role="status">{{ tx.checkingAvailability }}</div>
                                <div v-else-if="availability.checked && availability.available" class="b-note b-note--success b-span-2" role="status">{{ tx.available }}</div>
                                <Field id="adults" :label="s.adults" :error="err('adults')" v-slot="f">
                                    <input id="adults" v-model.number="form.adults" type="number" min="1" :max="maxGuests" inputmode="numeric" class="b-input" required :aria-invalid="guestsExceedMax || f.invalid ? 'true' : undefined" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="children" :label="s.children" :error="err('children')" v-slot="f">
                                    <input id="children" v-model.number="form.children" type="number" min="0" :max="maxGuests - 1" inputmode="numeric" class="b-input" required :aria-invalid="guestsExceedMax || f.invalid ? 'true' : undefined" :aria-describedby="f.errorId">
                                </Field>
                                <div v-if="guestsExceedMax" class="b-note b-note--error b-span-2" role="alert">{{ tx.tooMany(maxGuests, totalGuests) }}</div>
                            </div>
                        </fieldset>

                        <fieldset class="b-fieldset">
                            <legend class="b-label">{{ tx.yourDetails }}</legend>
                            <div class="b-form b-form--2">
                                <Field id="name" :label="tx.firstName" :error="err('name')" v-slot="f">
                                    <input id="name" v-model="form.name" type="text" autocomplete="given-name" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="last_name" :label="tx.lastName" :error="err('last_name')" v-slot="f">
                                    <input id="last_name" v-model="form.last_name" type="text" autocomplete="family-name" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="email" :label="tx.email" :error="err('email')" v-slot="f">
                                    <input id="email" v-model="form.email" type="email" autocomplete="email" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="phone" :label="tx.phone" :error="err('phone')" v-slot="f">
                                    <input id="phone" v-model="form.phone" type="tel" autocomplete="tel" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="passport_id" :label="tx.passportId" :error="err('passport_id')" span v-slot="f">
                                    <input id="passport_id" v-model="form.passport_id" type="text" autocomplete="off" class="b-input" required :aria-invalid="f.invalid" :aria-describedby="f.errorId">
                                </Field>
                                <Field id="special_requests" :label="tx.specialRequests" :optional="tx.optional" :error="err('special_requests')" span v-slot="f">
                                    <textarea id="special_requests" v-model="form.special_requests" class="b-input" rows="4" :placeholder="tx.specialRequestsPlaceholder" :aria-invalid="f.invalid" :aria-describedby="f.errorId"></textarea>
                                </Field>
                            </div>
                        </fieldset>

                        <div class="b-actions" style="margin-top: 48px">
                            <Button type="submit" variant="sand" :disabled="form.processing || guestsExceedMax || roomNotAvailable || availability.checking">
                                {{ form.processing ? tx.sendingRequest : tx.sendRequest }}
                            </Button>
                            <Button href="/rooms" variant="link">{{ tx.backToRooms }}</Button>
                        </div>
                    </form>
                </div>

                <aside class="b-booking__summary" :aria-label="tx.yourStay">
                    <div class="b-summary">
                        <p class="b-label">{{ tx.yourStay }}</p>
                        <template v-if="selectedRoom">
                            <Frame :key="selectedRoom.id" :src="selectedRoom.featured_image" :alt="selectedRoom.name" sizes="(min-width: 1024px) 30vw, 100vw" ratio="16 / 10" eager />
                            <h3 class="b-summary__name">{{ selectedRoom.name }}</h3>
                            <p class="b-meta">{{ s.from }} €{{ formatPrice(effectivePrice(selectedRoom)) }} / {{ s.night }}</p>
                        </template>
                        <dl v-if="selectedRoom && nights > 0" class="b-specs" style="margin-top: 24px">
                            <div><dt>{{ tx.totalRooms }}</dt><dd>{{ form.rooms_count }}</dd></div>
                            <div><dt>{{ tx.nights }}</dt><dd>{{ nights }}</dd></div>
                            <div><dt>{{ tx.ratePerNight }}</dt><dd>€{{ money(effectivePrice(selectedRoom)) }}</dd></div>
                            <div class="b-summary__total"><dt>{{ tx.estimatedTotal }}</dt><dd>€{{ money(totalPrice) }}</dd></div>
                        </dl>
                        <p class="b-summary__note">{{ tx.reservationNote }}</p>
                        <p v-if="site.contact?.phone" class="b-summary__note">{{ comingSoon.phoneLabel }}: <a :href="site.contact.phone_href" class="b-underline">{{ site.contact.phone }}</a></p>
                    </div>
                </aside>
            </div>
        </section>
    </Layout>
</template>
