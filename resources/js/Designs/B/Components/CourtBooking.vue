<script setup>
// Tennis / sport court booking (Activities). Same requests, fields, validation and success
// state as classic Pages/Activities.vue: slots from GET /activities/available-slots, time-band
// pricing from @/utils/courtPricing, POST /activities/book with the honeypot.
//   <CourtBooking :courts="courts" />
import { computed, nextTick, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { calculatePrice, getPriceOption, toMinutes, toTime } from '@/utils/courtPricing';
import { useB, pad } from '../composables/useB';
import { formatDay } from '../composables/dates';
import Field from './Field.vue';
import Btn from './Btn.vue';
import Icon from './Icon.vue';

const props = defineProps({
    courts: { type: Object, default: () => ({}) },
});

const { t, ml, locale, L } = useB();
const page = usePage();

// ---- Classic logic (unchanged) -----------------------------------------------------------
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
    if (courts.length > 0) {
        form.court_number = courts[0].court_number;
    }
});
watch(selectedCourt, () => {
    form.price_option = priceOptions.value[0]?.key ?? null;
});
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

// Success: classic shows the flash message above the form and scrolls it into view
const successAlert = ref(null);
const booked = ref(false);
const submitBooking = () => {
    form.post('/activities/book', {
        preserveScroll: false,
        onSuccess: () => {
            form.reset();
            booked.value = true;
            nextTick(() => {
                successAlert.value?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        },
    });
};
const successMessage = computed(() => (booked.value ? page.props.flash?.success : null));

// ---- Presentation helpers ------------------------------------------------------------------
const TYPES = computed(() => [
    { value: 'tennis', label: t('activities.tennis_court'), icon: 'tennis' },
    { value: 'basketball', label: t('activities.basketball_court'), icon: 'basketball' },
    { value: 'football', label: t('activities.football_field'), icon: 'football' },
]);
// Lowest hourly rate of a court type ("From 400 MKD / hour")
const fromPrice = (type) => {
    const prices = (props.courts?.[type] || [])
        .flatMap((court) => (getPriceOption(court)?.bands || []).map((band) => Number(band.price)))
        .filter((p) => p > 0);
    return prices.length ? Math.min(...prices) : null;
};
const courtName = (court) => (court ? ml(court.name_translations) || court.name || ml({ en: `Court #${court.court_number}`, mk: `Терен бр. ${court.court_number}`, sr: `Teren br. ${court.court_number}`, tr: `Kort #${court.court_number}`, sq: `Fusha nr. ${court.court_number}` }) : '');
const maxPlayers = computed(() => selectedCourt.value?.max_players || 22);
const changePlayers = (delta) => {
    form.players = Math.min(maxPlayers.value, Math.max(1, (Number(form.players) || 0) + delta));
};
const hours = (to) => {
    const h = (toMinutes(to) - toMinutes(form.start_time)) / 60;
    return `${Number.isInteger(h) ? h : h.toFixed(1)} ${T.value.hourShort}`;
};
// Today in the visitor's calendar (the server checks after_or_equal:today)
const today = (() => {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
})();
const dayLabel = computed(() => formatDay(form.booking_date, locale.value));

const T = computed(() => ({
    court: ml({ en: 'Court', mk: 'Терен', sr: 'Teren', tr: 'Kort', sq: 'Fusha' }),
    selectCourt: ml({ en: 'Select Court', mk: 'Изберете Терен', sr: 'Izaberite Teren', tr: 'Kort Seçin', sq: 'Zgjidhni Fushën' }),
    option: ml({ en: 'Option', mk: 'Опција', sr: 'Opcija', tr: 'Seçenek', sq: 'Opsioni' }),
    pricePerHour: ml({ en: 'Price per hour', mk: 'Цена за 1 час', sr: 'Cena za 1 sat', tr: 'Saatlik ücret', sq: 'Çmimi për 1 orë' }),
    perHour: ml({ en: '/ hour', mk: '/ час', sr: '/ sat', tr: '/ saat', sq: '/ orë' }),
    hourShort: ml({ en: 'h', mk: 'ч', sr: 'h', tr: 'sa', sq: 'orë' }),
    dateTime: ml({ en: 'Date & time', mk: 'Датум и време', sr: 'Datum i vreme', tr: 'Tarih ve saat', sq: 'Data dhe ora' }),
    details: ml({ en: 'Your details', mk: 'Ваши податоци', sr: 'Vaši podaci', tr: 'Bilgileriniz', sq: 'Të dhënat tuaja' }),
    from: ml({ en: 'From', mk: 'Од', sr: 'Od', tr: 'Başlangıç', sq: 'Nga' }),
    until: ml({ en: 'Until', mk: 'До', sr: 'Do', tr: 'Bitiş', sq: 'Deri' }),
    loading: ml({ en: 'Loading available slots...', mk: 'Се вчитуваат достапни термини...', sr: 'Učitavanje dostupnih termina...', tr: 'Uygun saatler yükleniyor...', sq: 'Duke ngarkuar orarët e disponueshëm...' }),
    none: ml({ en: 'No available slots for this date. Please select another date.', mk: 'Нема достапни термини за овој датум. Ве молиме изберете друг датум.', sr: 'Nema dostupnih termina za ovaj datum. Molimo izaberite drugi datum.', tr: 'Bu tarih için uygun saat bulunmamaktadır. Lütfen başka bir tarih seçin.', sq: 'Nuk ka orare të disponueshme për këtë datë. Ju lutemi zgjidhni një datë tjetër.' }),
    pickDate: ml({ en: 'Choose a date to see the free hours.', mk: 'Изберете датум за да ги видите слободните термини.', sr: 'Izaberite datum da biste videli slobodne termine.', tr: 'Boş saatleri görmek için bir tarih seçin.', sq: 'Zgjidhni një datë për të parë orët e lira.' }),
    selected: ml({ en: 'Selected', mk: 'Избрано', sr: 'Izabrano', tr: 'Seçilen', sq: 'Zgjedhur' }),
    total: ml({ en: 'Total price', mk: 'Вкупна цена', sr: 'Ukupna cena', tr: 'Toplam fiyat', sq: 'Çmimi total' }),
    players: ml({ en: 'players', mk: 'играчи', sr: 'igrača', tr: 'oyuncu', sq: 'lojtarë' }),
}));
</script>

<template>
    <div class="b-court">
        <p v-if="successMessage" ref="successAlert" class="b-alert b-alert--ok b-court__ok" role="status"><Icon name="check" />{{ successMessage }}</p>

        <form class="b-form b-court__form" @submit.prevent="submitBooking">
            <Honeypot v-model="form.website" />

            <!-- 01 Court -->
            <fieldset class="b-fieldset">
                <legend class="b-fieldset__legend"><span class="b-index">01</span>{{ t('activities.court_type') }}</legend>
                <div class="b-court__types">
                    <label v-for="type in TYPES" :key="type.value" class="b-choice b-choice--card">
                        <input v-model="form.court_type" type="radio" name="court_type" :value="type.value" class="b-sr" required>
                        <svg class="b-choice__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <template v-if="type.icon === 'tennis'"><circle cx="12" cy="12" r="9" /><path d="M5.2 6.2c2.6 3 2.6 8.6 0 11.6M18.8 6.2c-2.6 3-2.6 8.6 0 11.6" /></template>
                            <template v-else-if="type.icon === 'basketball'"><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3v18M6 5.2c2.4 2.4 2.4 11.2 0 13.6M18 5.2c-2.4 2.4-2.4 11.2 0 13.6" /></template>
                            <template v-else><circle cx="12" cy="12" r="9" /><path d="M12 8.2l3.3 2.4-1.3 3.9h-4l-1.3-3.9z" /><path d="M12 3v5.2M15.3 10.6l5-1.7M14 14.5l3 3.9M10 14.5l-3 3.9M8.7 10.6l-5-1.7" /></template>
                        </svg>
                        <span class="b-choice__title">{{ type.label }}</span>
                        <span v-if="fromPrice(type.value)" class="b-choice__meta b-label">{{ L.from }} {{ formatPrice(fromPrice(type.value)) }} {{ T.perHour }}</span>
                    </label>
                </div>
                <p v-if="form.errors.court_type" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.court_type }}</p>

                <div v-if="courtsForType.length > 1" class="b-court__group" role="radiogroup" aria-labelledby="court-number-label">
                    <p id="court-number-label" class="b-field__label">{{ T.selectCourt }} *</p>
                    <div class="b-court__pills">
                        <label v-for="court in courtsForType" :key="court.id" class="b-choice b-choice--pill">
                            <input v-model="form.court_number" type="radio" name="court_number" :value="court.court_number" class="b-sr" required>
                            <span>{{ courtName(court) }}</span>
                        </label>
                    </div>
                    <p v-if="form.errors.court_number" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.court_number }}</p>
                </div>
                <p v-else-if="form.errors.court_number" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.court_number }}</p>

                <div v-if="priceOptions.length > 1" class="b-court__group" role="radiogroup" aria-labelledby="court-option-label">
                    <p id="court-option-label" class="b-field__label">{{ T.option }} *</p>
                    <div class="b-court__pills">
                        <label v-for="option in priceOptions" :key="option.key" class="b-choice b-choice--pill">
                            <input v-model="form.price_option" type="radio" name="price_option" :value="option.key" class="b-sr" required>
                            <span>{{ ml(option.label) }}</span>
                        </label>
                    </div>
                    <p v-if="form.errors.price_option" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.price_option }}</p>
                </div>

                <div v-if="rateList.length" class="b-court__rates">
                    <p class="b-label"><Icon name="clock" /> {{ T.pricePerHour }}</p>
                    <ul>
                        <li v-for="(rate, index) in rateList" :key="index">
                            <span v-if="rate.label" class="b-label b-muted">{{ rate.label }}</span>
                            <span class="b-num">{{ rate.price }}</span>
                        </li>
                    </ul>
                </div>
            </fieldset>

            <!-- 02 Date & time -->
            <fieldset class="b-fieldset">
                <legend class="b-fieldset__legend"><span class="b-index">02</span>{{ T.dateTime }}</legend>
                <div class="b-form__row b-form__row--2">
                    <Field id="court_date" :label="`${t('activities.date')} *`" :error="form.errors.booking_date" v-slot="f">
                        <input id="court_date" v-model="form.booking_date" type="date" class="b-input" :min="today" required v-bind="f.attrs">
                    </Field>
                    <Field id="court_players" :label="`${t('activities.number_of_players')} *`" :error="form.errors.players" v-slot="f">
                        <div class="b-stepper">
                            <button type="button" class="b-stepper__btn" :aria-label="L.decrease" :disabled="Number(form.players) <= 1" @click="changePlayers(-1)"><Icon name="minus" /></button>
                            <input id="court_players" v-model="form.players" type="number" class="b-stepper__input" min="1" :max="maxPlayers" required v-bind="f.attrs">
                            <button type="button" class="b-stepper__btn" :aria-label="L.increase" :disabled="Number(form.players) >= maxPlayers" @click="changePlayers(1)"><Icon name="plus" /></button>
                        </div>
                    </Field>
                </div>

                <div class="b-court__group" role="group" aria-labelledby="court-from-label">
                    <p id="court-from-label" class="b-field__label">{{ T.from }} *</p>
                    <p v-if="!form.booking_date" class="b-court__hint"><Icon name="calendar" />{{ T.pickDate }}</p>
                    <p v-else-if="loadingSlots" class="b-court__hint" role="status"><Icon name="loader" class="b-court__spin" />{{ T.loading }}</p>
                    <p v-else-if="availableSlots.length === 0" class="b-alert b-alert--warn" role="status"><Icon name="alert" />{{ T.none }}</p>
                    <div v-else class="b-court__slots">
                        <button v-for="slot in availableSlots" :key="slot" type="button" class="b-slot" :aria-pressed="form.start_time === slot ? 'true' : 'false'" @click="selectTimeSlot(slot)">{{ slot }}</button>
                    </div>
                    <p v-if="form.errors.start_time" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.start_time }}</p>
                </div>

                <div v-if="form.start_time && endTimeOptions.length" class="b-court__group" role="group" aria-labelledby="court-until-label">
                    <p id="court-until-label" class="b-field__label">{{ T.until }} *</p>
                    <div class="b-court__slots">
                        <button v-for="slot in endTimeOptions" :key="slot" type="button" class="b-slot" :aria-pressed="form.end_time === slot ? 'true' : 'false'" @click="form.end_time = slot">
                            {{ slot }}<small>{{ hours(slot) }}</small>
                        </button>
                    </div>
                    <p v-if="form.errors.end_time" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.end_time }}</p>
                </div>

                <!-- Selected time & price -->
                <div v-if="form.start_time && form.end_time" class="b-ticket b-tone-night" aria-live="polite">
                    <div class="b-ticket__top">
                        <p class="b-label b-muted">{{ T.selected }}</p>
                        <p class="b-ticket__time b-num">{{ form.start_time }}<Icon name="arrow-right" />{{ form.end_time }}</p>
                        <p class="b-label b-ticket__meta">
                            <span>{{ dayLabel }}</span>
                            <span v-if="selectedCourt">{{ courtName(selectedCourt) }}</span>
                            <span>{{ form.players }} {{ T.players }}</span>
                        </p>
                    </div>
                    <div v-if="price" class="b-ticket__bottom">
                        <ul v-if="price.lines.length > 1" class="b-ticket__lines">
                            <li v-for="line in price.lines" :key="line.from">
                                <span>{{ line.from }} – {{ line.to }} × {{ formatPrice(line.rate) }}</span>
                                <span>{{ formatPrice(line.amount) }}</span>
                            </li>
                        </ul>
                        <p class="b-ticket__total"><span class="b-label">{{ T.total }}</span><span class="b-ticket__sum b-num">{{ formatPrice(price.total) }}</span></p>
                    </div>
                </div>
            </fieldset>

            <!-- 03 Your details -->
            <fieldset class="b-fieldset">
                <legend class="b-fieldset__legend"><span class="b-index">03</span>{{ T.details }}</legend>
                <div class="b-form__row b-form__row--2">
                    <Field id="court_name" :label="`${t('activities.your_name')} *`" :error="form.errors.name" v-slot="f">
                        <input id="court_name" v-model="form.name" type="text" class="b-input" autocomplete="name" required v-bind="f.attrs">
                    </Field>
                    <Field id="court_email" :label="`${t('activities.your_email')} *`" :error="form.errors.email" v-slot="f">
                        <input id="court_email" v-model="form.email" type="email" class="b-input" autocomplete="email" required v-bind="f.attrs">
                    </Field>
                    <Field id="court_phone" :label="t('activities.phone')" :error="form.errors.phone" span v-slot="f">
                        <input id="court_phone" v-model="form.phone" type="tel" class="b-input" autocomplete="tel" v-bind="f.attrs">
                    </Field>
                </div>
                <Field id="court_message" :label="t('activities.message')" :error="form.errors.message" v-slot="f">
                    <textarea id="court_message" v-model="form.message" class="b-input" rows="3" v-bind="f.attrs"></textarea>
                </Field>
            </fieldset>

            <p v-if="form.errors.website" class="b-field__error" role="alert"><Icon name="alert" />{{ form.errors.website }}</p>
            <div class="b-court__submit">
                <Btn type="submit" size="lg" :disabled="form.processing" :label="form.processing ? t('activities.sending') : t('activities.submit_booking')" />
            </div>
        </form>
    </div>
</template>

<style>
.b-court { display: grid; gap: clamp(20px, 2.4vw, 32px); }
.b-court__form { gap: clamp(36px, 4.5vw, 56px); min-width: 0; }
.b-court .b-field { align-content: start; }
.b-court .b-fieldset__legend .b-index { font-size: 0.75rem; }
.b-court__ok { font-size: 1rem; }

/* Radio choices (court type cards, court / option pills) */
.b-choice { position: relative; cursor: pointer; -webkit-tap-highlight-color: transparent; }
.b-choice:has(:focus-visible) { outline: 2px solid var(--b-night); outline-offset: 3px; }
.b-court__types { display: grid; gap: 8px; }
@media (min-width: 640px) { .b-court__types { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.b-choice--card {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    grid-template-areas: 'icon title' 'icon meta';
    align-items: center;
    column-gap: 14px;
    row-gap: 2px;
    min-height: 72px;
    padding: 14px 16px;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r);
    transition: background-color var(--b-dur-fast) var(--b-ease), border-color var(--b-dur-fast) var(--b-ease), color var(--b-dur-fast) var(--b-ease);
}
@media (min-width: 640px) {
    .b-choice--card { grid-template-columns: minmax(0, 1fr); grid-template-areas: 'icon' 'title' 'meta'; align-content: space-between; justify-items: start; row-gap: 6px; min-height: 150px; padding: 16px 16px 18px; }
    .b-choice--card .b-choice__icon { margin-bottom: auto; }
}
.b-choice__icon { grid-area: icon; width: 34px; height: 34px; transition: transform 700ms var(--b-ease); }
.b-choice__title { grid-area: title; font-family: var(--b-font-display); font-size: 1rem; font-weight: 500; letter-spacing: -0.02em; line-height: 1.15; }
.b-choice__meta { grid-area: meta; color: var(--b-fg-muted); }
@media (hover: hover) {
    .b-choice--card:hover { border-color: var(--b-fg); }
    .b-choice--card:hover .b-choice__icon { transform: rotate(-35deg); }
}
.b-choice--card:has(:checked) { background: var(--b-night); border-color: var(--b-night); color: var(--b-bone); }
.b-choice--card:has(:checked) .b-choice__icon { color: var(--b-sun); }
.b-choice--card:has(:checked) .b-choice__meta { color: rgba(238, 233, 223, 0.7); }

.b-court__group { display: grid; gap: 12px; }
.b-court__pills { display: flex; flex-wrap: wrap; gap: 8px; }
.b-choice--pill > span {
    display: inline-flex;
    align-items: center;
    min-height: 46px;
    padding: 0 18px;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r-pill);
    font-size: 0.9375rem;
    font-weight: 500;
    transition: background-color var(--b-dur-fast) var(--b-ease), border-color var(--b-dur-fast) var(--b-ease), color var(--b-dur-fast) var(--b-ease);
}
.b-choice--pill:has(:focus-visible) { outline-offset: 2px; border-radius: var(--b-r-pill); }
@media (hover: hover) { .b-choice--pill:hover > span { border-color: var(--b-fg); } }
.b-choice--pill:has(:checked) > span { background: var(--b-night); border-color: var(--b-night); color: var(--b-bone); }

/* Hourly rates */
.b-court__rates { display: grid; gap: 10px; padding: 14px 16px; border: 1px dashed var(--b-line-strong); border-radius: var(--b-r); }
.b-court__rates > p { display: inline-flex; align-items: center; gap: 8px; }
.b-court__rates ul { display: flex; flex-wrap: wrap; gap: 8px 22px; }
.b-court__rates li { display: inline-flex; align-items: baseline; gap: 10px; }
.b-court__rates .b-num { font-size: 1.05rem; font-weight: 500; }

/* Time slots */
.b-court__hint { display: flex; align-items: center; gap: 10px; color: var(--b-fg-muted); font-size: var(--b-fs-small); }
.b-court__hint svg { width: 18px; height: 18px; flex: none; }
.b-court__spin { animation: b-spin 1s linear infinite; }
.b-court__slots { display: grid; grid-template-columns: repeat(auto-fill, minmax(76px, 1fr)); gap: 8px; }
.b-slot {
    display: grid;
    place-content: center;
    justify-items: center;
    gap: 2px;
    min-height: 50px;
    padding: 6px 4px;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r-sm);
    font-family: var(--b-font-mono);
    font-size: 0.9375rem;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
    transition: background-color var(--b-dur-fast) var(--b-ease), border-color var(--b-dur-fast) var(--b-ease), color var(--b-dur-fast) var(--b-ease), transform var(--b-dur-fast) var(--b-ease);
}
.b-slot small { font-size: 0.6875rem; letter-spacing: 0.04em; color: var(--b-fg-muted); }
@media (hover: hover) { .b-slot:hover { border-color: var(--b-fg); } }
.b-slot:active { transform: scale(0.96); }
.b-slot[aria-pressed='true'] { background: var(--b-sun); border-color: var(--b-night); color: var(--b-night); }
.b-slot[aria-pressed='true'] small { color: var(--b-night); }

/* Selected time ticket */
.b-ticket {
    position: relative;
    display: grid;
    border-radius: var(--b-r);
    background: var(--b-bg);
    color: var(--b-fg);
    animation: b-rise-soft 520ms var(--b-ease-out) both;
}
.b-ticket__top,
.b-ticket__bottom { display: grid; gap: 10px; padding: 20px 22px; }
.b-ticket__bottom { position: relative; border-top: 1px dashed rgba(238, 233, 223, 0.3); }
.b-ticket__bottom::before,
.b-ticket__bottom::after {
    content: '';
    position: absolute;
    top: -11px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--b-bone);
}
.b-ticket__bottom::before { left: -11px; }
.b-ticket__bottom::after { right: -11px; }
.b-ticket__time { display: flex; align-items: center; gap: 0.35em; font-size: clamp(1.9rem, 5vw, 2.8rem); font-weight: 500; letter-spacing: -0.04em; line-height: 1; }
.b-ticket__time svg { width: 0.7em; height: 0.7em; color: var(--b-sun); }
.b-ticket__meta { display: flex; flex-wrap: wrap; gap: 4px 16px; color: var(--b-fg-soft); }
.b-ticket__meta > span + span::before { content: '·'; margin-right: 16px; color: var(--b-fg-muted); }
.b-ticket__lines { display: grid; gap: 6px; font-family: var(--b-font-mono); font-size: 0.8125rem; color: var(--b-fg-soft); }
.b-ticket__lines li { display: flex; justify-content: space-between; gap: 16px; }
.b-ticket__total { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.b-ticket__sum { padding: 8px 14px; border-radius: var(--b-r-pill); background: var(--b-sun); color: var(--b-night); font-size: 1.125rem; font-weight: 600; white-space: nowrap; }

.b-court__submit { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
.b-court__submit .b-btn { max-width: 100%; white-space: normal; text-align: left; line-height: 1.2; }
@media (max-width: 639px) { .b-court__submit .b-btn { width: 100%; justify-content: space-between; padding-block: 10px; } }
</style>
