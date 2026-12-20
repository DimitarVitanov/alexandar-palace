<script setup>
// White booking card that overlaps the bottom edge of a hero.
// Online booking on:  Check-in · Check-out · Guests · [Check availability] → /rooms?check_in=…
//                     (same query as the classic hero search; dates use the native picker)
// Online booking off: the "coming soon" title + Call / Email / Send an enquiry.
//
//   <BookingBar :defaults="{ check_in, check_out, adults, children }" />
import { ref, computed, onMounted, onUnmounted, useId } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSite } from '@/composables/useSite';
import { useLocale } from '@/composables/useLocale';
import { useOnlineBooking } from '@/composables/useOnlineBooking';
import { useCopy, formatDate } from '../lib/copy';
import Button from './Button.vue';
import Icon from './Icon.vue';

const props = defineProps({
    defaults: { type: Object, default: () => ({}) },
    overlap: { type: Boolean, default: true },
});

const site = useSite();
const copy = useCopy();
const { ml, locale } = useLocale();
const { onlineBooking, comingSoon } = useOnlineBooking();
const uid = useId();

const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
const today = iso(new Date());
const addDays = (value, days) => {
    const d = new Date(`${value}T00:00:00`);
    d.setDate(d.getDate() + days);
    return iso(d);
};

const checkIn = ref(props.defaults.check_in || '');
const checkOut = ref(props.defaults.check_out || '');
const adults = ref(Math.max(1, Number(props.defaults.adults) || 2));
const children = ref(Math.max(0, Number(props.defaults.children) || 0));
const error = ref('');

const text = computed(() => ({
    selectDate: ml({ en: 'Select date', mk: 'Изберете датум', sr: 'Izaberite datum', tr: 'Tarih seçin', sq: 'Zgjidhni datën' }),
    guests: ml({ en: 'Guests', mk: 'Гости', sr: 'Gosti', tr: 'Misafirler', sq: 'Mysafirë' }),
    adults: ml({ en: 'Adults', mk: 'Возрасни', sr: 'Odrasli', tr: 'Yetişkinler', sq: 'Të rritur' }),
    children: ml({ en: 'Children', mk: 'Деца', sr: 'Deca', tr: 'Çocuklar', sq: 'Fëmijë' }),
    done: ml({ en: 'Done', mk: 'Готово', sr: 'Gotovo', tr: 'Tamam', sq: 'Gati' }),
    submit: ml({ en: 'Check availability', mk: 'Проверете достапност', sr: 'Proverite dostupnost', tr: 'Müsaitliği kontrol et', sq: 'Kontrolloni disponueshmërinë' }),
    order: ml({ en: 'Check-out must be after check-in.', mk: 'Одјавувањето мора да биде по пријавувањето.', sr: 'Odjava mora biti posle prijave.', tr: 'Çıkış tarihi giriş tarihinden sonra olmalıdır.', sq: 'Check-out duhet të jetë pas check-in.' }),
}));

const fmt = (value) => formatDate(value, locale.value, 'short');

const plural = (n, kind) => {
    const l = locale.value;
    if (l === 'en') return kind === 'a' ? `${n} ${n === 1 ? 'adult' : 'adults'}` : `${n} ${n === 1 ? 'child' : 'children'}`;
    if (l === 'mk') return kind === 'a' ? `${n} ${n === 1 ? 'возрасен' : 'возрасни'}` : `${n} ${n === 1 ? 'дете' : 'деца'}`;
    if (l === 'tr') return kind === 'a' ? `${n} yetişkin` : `${n} çocuk`;
    if (l === 'sq') return kind === 'a' ? `${n} të rritur` : `${n} ${n === 1 ? 'fëmijë' : 'fëmijë'}`;
    return kind === 'a' ? `${text.value.adults}: ${n}` : `${text.value.children}: ${n}`;
};
const guestSummary = computed(() => [plural(adults.value, 'a'), children.value ? plural(children.value, 'c') : ''].filter(Boolean).join(' · '));

const onCheckIn = () => {
    error.value = '';
    if (checkIn.value && (!checkOut.value || checkOut.value <= checkIn.value)) checkOut.value = addDays(checkIn.value, 1);
};
const openPicker = (e) => {
    try {
        e.target.showPicker?.();
    } catch {
        /* not allowed in this browser: the native control still works */
    }
};

// Guests popover
const guestsOpen = ref(false);
const guestsEl = ref(null);
const onDocClick = (e) => {
    if (guestsOpen.value && guestsEl.value && !guestsEl.value.contains(e.target)) guestsOpen.value = false;
};
const onKey = (e) => {
    if (e.key === 'Escape' && guestsOpen.value) {
        guestsOpen.value = false;
        guestsEl.value?.querySelector('.a-bb__field-btn')?.focus();
    }
};
onMounted(() => {
    document.addEventListener('click', onDocClick);
    document.addEventListener('keydown', onKey);
});
onUnmounted(() => {
    document.removeEventListener('click', onDocClick);
    document.removeEventListener('keydown', onKey);
});

const submit = () => {
    if (checkIn.value && checkOut.value && checkOut.value <= checkIn.value) {
        error.value = text.value.order;
        return;
    }
    error.value = '';
    const params = {};
    if (checkIn.value && checkOut.value) {
        params.check_in = checkIn.value;
        params.check_out = checkOut.value;
    }
    params.adults = adults.value;
    params.children = children.value;
    router.get('/rooms', params);
};
</script>

<template>
    <div class="a-bb-wrap" :class="{ 'a-overlap': overlap }">
        <div class="a-container">
            <form v-if="onlineBooking" class="a-bb" novalidate @submit.prevent="submit">
                <div class="a-bb__field a-bb__field--date">
                    <label :for="`${uid}-in`" class="a-bb__label">{{ copy.checkIn }}</label>
                    <span class="a-bb__value" :class="{ 'is-empty': !checkIn }">{{ checkIn ? fmt(checkIn) : text.selectDate }}</span>
                    <Icon name="calendar" :size="18" :stroke="1.25" class="a-bb__icon" />
                    <input :id="`${uid}-in`" v-model="checkIn" type="date" class="a-bb__native" :min="today" @change="onCheckIn" @click="openPicker">
                </div>
                <div class="a-bb__field a-bb__field--date">
                    <label :for="`${uid}-out`" class="a-bb__label">{{ copy.checkOut }}</label>
                    <span class="a-bb__value" :class="{ 'is-empty': !checkOut }">{{ checkOut ? fmt(checkOut) : text.selectDate }}</span>
                    <Icon name="calendar" :size="18" :stroke="1.25" class="a-bb__icon" />
                    <input :id="`${uid}-out`" v-model="checkOut" type="date" class="a-bb__native" :min="checkIn ? addDays(checkIn, 1) : today" @change="error = ''" @click="openPicker">
                </div>
                <div ref="guestsEl" class="a-bb__field a-bb__field--guests" :class="{ 'is-open': guestsOpen }">
                    <button type="button" class="a-bb__field-btn" :aria-expanded="guestsOpen ? 'true' : 'false'" :aria-controls="`${uid}-guests`" @click="guestsOpen = !guestsOpen">
                        <span class="a-bb__label">{{ text.guests }}</span>
                        <span class="a-bb__value">{{ guestSummary }}</span>
                        <Icon name="chevron-down" :size="18" :stroke="1.25" class="a-bb__icon" />
                    </button>
                    <div v-show="guestsOpen" :id="`${uid}-guests`" class="a-bb__pop">
                        <div class="a-stepper">
                            <span class="a-stepper__label">{{ text.adults }}</span>
                            <button type="button" class="a-stepper__btn" :aria-label="`− ${text.adults}`" :disabled="adults <= 1" @click="adults--"><Icon name="minus" :size="16" :stroke="1.4" /></button>
                            <output class="a-stepper__value" aria-live="polite">{{ adults }}</output>
                            <button type="button" class="a-stepper__btn" :aria-label="`+ ${text.adults}`" :disabled="adults >= 10" @click="adults++"><Icon name="plus" :size="16" :stroke="1.4" /></button>
                        </div>
                        <div class="a-stepper">
                            <span class="a-stepper__label">{{ text.children }}</span>
                            <button type="button" class="a-stepper__btn" :aria-label="`− ${text.children}`" :disabled="children <= 0" @click="children--"><Icon name="minus" :size="16" :stroke="1.4" /></button>
                            <output class="a-stepper__value" aria-live="polite">{{ children }}</output>
                            <button type="button" class="a-stepper__btn" :aria-label="`+ ${text.children}`" :disabled="children >= 10" @click="children++"><Icon name="plus" :size="16" :stroke="1.4" /></button>
                        </div>
                        <button type="button" class="a-bb__done" @click="guestsOpen = false">{{ text.done }}</button>
                    </div>
                </div>
                <div class="a-bb__submit">
                    <button type="submit" class="a-btn a-btn--gold a-btn--lg a-btn--block"><span class="a-btn__label">{{ text.submit }}</span></button>
                </div>
                <p v-if="error" class="a-bb__error" role="alert">{{ error }}</p>
            </form>

            <div v-else class="a-bb a-bb--offline">
                <div class="a-bb__intro">
                    <p class="a-label">{{ copy.reservations }}</p>
                    <h2 class="a-bb__title">{{ comingSoon.title }}</h2>
                    <p class="a-bb__text">{{ comingSoon.text }}</p>
                </div>
                <a v-if="site.contact?.phone" class="a-bb__action" :href="site.contact.phone_href">
                    <Icon name="phone" :size="22" :stroke="1.2" class="a-bb__action-icon" />
                    <span><small>{{ copy.callUs }}</small><strong>{{ site.contact.phone }}</strong></span>
                </a>
                <a v-if="site.contact?.email" class="a-bb__action" :href="`mailto:${site.contact.email}`">
                    <Icon name="mail" :size="22" :stroke="1.2" class="a-bb__action-icon" />
                    <span><small>{{ copy.emailUs }}</small><strong>{{ site.contact.email }}</strong></span>
                </a>
                <div class="a-bb__submit">
                    <Button href="/contacts" variant="gold" size="lg" block arrow>{{ copy.sendEnquiry }}</Button>
                </div>
            </div>
        </div>
    </div>
</template>
