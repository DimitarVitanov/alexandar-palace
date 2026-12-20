<script setup>
// Compact booking capsule: dates · guests · search → /rooms?check_in&check_out&adults&children
// (same query as classic's hero form). While online booking is off it becomes a
// "coming soon" capsule with Call + Enquire. The date range picker is classic's easepick,
// loaded after the page has loaded (or on first tap) and themed for design B.
import { computed, onMounted, onUnmounted, ref, useId } from 'vue';
import { router } from '@inertiajs/vue3';
import { afterLoad, loadEasepick, labelEasepick } from '@/theme/loader';
import { useB } from '../composables/useB';
import Btn from './Btn.vue';
import Icon from './Icon.vue';

const props = defineProps({
    defaults: { type: Object, default: () => ({}) },   // { check_in, check_out, adults, children }
});

const { t, ml, locale, site, onlineBooking, comingSoon, L } = useB();
const uid = useId();
const inputId = `b-dates-${uid}`;
const popId = `b-guests-${uid}`;

const checkIn = ref(props.defaults.check_in || '');
const checkOut = ref(props.defaults.check_out || '');
const adults = ref(Number(props.defaults.adults) || 1);
const children = ref(Number(props.defaults.children) || 0);
const guestsOpen = ref(false);
const root = ref(null);
const toggle = ref(null);

// "Adults · Children" over "2 · 1" (no plural forms needed)
const guestsKey = computed(() => `${t('home.adults')} · ${t('home.children')}`);
const guestsText = computed(() => `${adults.value} · ${children.value}`);

const submit = () => {
    const query = { adults: adults.value, children: children.value };
    if (checkIn.value && checkOut.value) Object.assign(query, { check_in: checkIn.value, check_out: checkOut.value });
    router.get('/rooms', query);
};

// Guests popover
const closeGuests = (focus = false) => {
    guestsOpen.value = false;
    if (focus) toggle.value?.focus();
};
const onDocDown = (e) => { if (guestsOpen.value && !root.value?.contains(e.target)) closeGuests(); };
const onKey = (e) => { if (e.key === 'Escape' && guestsOpen.value) closeGuests(true); };

// Date range picker (easepick), themed through an extra stylesheet in its shadow root
const PICKER_CSS = `
.container{font-family:'Onest Variable',system-ui,sans-serif;border-radius:20px;border:1px solid rgba(238,233,223,.14);box-shadow:0 30px 80px rgba(0,0,0,.55);color:#eee9df}
.container>main{background:#1c1c1a;padding:4px}
.container>header,.container>footer{background:#262623}
.calendar>.header .month-name{font-family:'Unbounded Variable',sans-serif;font-weight:500;font-size:13px;letter-spacing:.02em;text-transform:uppercase;color:#eee9df}
.calendar>.header .month-name>span{font-weight:300;color:#8e8a82}
.calendar>.header button{color:#eee9df;border-radius:999px}
.calendar>.header button:hover{background:#f2b71b;color:#0f0f0e}
.calendar>.header button svg{fill:currentColor}
.calendar>.daynames-row>.dayname{font-family:'Geist Mono Variable',monospace;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#8e8a82}
.calendar>.days-grid>.day{font-family:'Geist Mono Variable',monospace;font-size:13px;border-radius:999px;color:#eee9df}
.calendar>.days-grid>.day:hover{border-color:#f2b71b;color:#f2b71b}
.calendar>.days-grid>.day.today{color:#f2b71b;font-weight:600}
.container.range-plugin .calendar>.days-grid>.day.in-range{background:rgba(242,183,27,.16);border-radius:0}
.container.range-plugin .calendar>.days-grid>.day.start,.container.range-plugin .calendar>.days-grid>.day.end{background:#f2b71b;color:#0f0f0e;font-weight:600;border-radius:999px}
.container.range-plugin .calendar>.days-grid>.day.start:after,.container.range-plugin .calendar>.days-grid>.day.end:after{display:none}
.container.lock-plugin .calendar>.days-grid>.day.locked{color:#4a4843}
.range-plugin-tooltip{background:#f2b71b;color:#0f0f0e;font-family:'Geist Mono Variable',monospace;font-size:11px;border-radius:999px;padding:4px 10px}
.range-plugin-tooltip:before,.range-plugin-tooltip:after{display:none}
@media (max-width:991px){.container:not(.inline).show{border-radius:22px 22px 0 0;padding-bottom:env(safe-area-inset-bottom)}}
`;
const LANGS = { en: 'en-GB', mk: 'mk-MK', sr: 'sr-Latn-RS', tr: 'tr-TR', sq: 'sq-AL' };

let picker = null;
let pickerPromise = null;
const initPicker = () => {
    if (!onlineBooking.value) return Promise.resolve(null);
    pickerPromise ||= loadEasepick().then((easepick) => {
        const element = document.getElementById(inputId);
        if (!element) return null;
        picker = new easepick.create({
            element,
            css: ['/assets/paradise/css/daterangepicker_v2.css', `data:text/css;charset=utf-8,${encodeURIComponent(PICKER_CSS)}`],
            lang: LANGS[locale.value] || 'en-GB',
            format: 'DD MMM',
            calendars: window.innerWidth < 992 ? 1 : 2,
            grid: window.innerWidth < 992 ? 1 : 2,
            zIndex: 80,
            plugins: ['RangePlugin', 'LockPlugin'],
            RangePlugin: {
                delimiter: ' → ',
                startDate: checkIn.value ? new Date(`${checkIn.value}T00:00:00`) : undefined,
                endDate: checkOut.value ? new Date(`${checkOut.value}T00:00:00`) : undefined,
                tooltipNumber: (num) => num - 1,
                locale: {
                    one: L.value.night,
                    other: ml({ en: 'nights', mk: 'ноќи', sr: 'noći', tr: 'gece', sq: 'netë' }),
                },
            },
            LockPlugin: { minDate: new Date(), minDays: 2 },
            setup(p) {
                labelEasepick(p);
                p.on('select', (e) => {
                    if (e.detail.start) checkIn.value = e.detail.start.format('YYYY-MM-DD');
                    if (e.detail.end) checkOut.value = e.detail.end.format('YYYY-MM-DD');
                });
                p.on('show', () => document.documentElement.classList.add('b-picker-open'));
                p.on('hide', () => document.documentElement.classList.remove('b-picker-open'));
            },
        });
        return picker;
    }).catch(() => null);
    return pickerPromise;
};
const openPicker = async () => (await initPicker())?.show();

onMounted(() => {
    document.addEventListener('pointerdown', onDocDown);
    document.addEventListener('keydown', onKey);
    afterLoad().then(initPicker);
});
onUnmounted(() => {
    document.removeEventListener('pointerdown', onDocDown);
    document.removeEventListener('keydown', onKey);
    document.documentElement.classList.remove('b-picker-open');
    picker?.destroy?.();
});
</script>

<template>
    <form v-if="onlineBooking" ref="root" class="b-capsule" role="search" :aria-label="t('home.booking_title')" @submit.prevent="submit">
        <label class="b-capsule__seg b-capsule__seg--dates" :for="inputId">
            <span class="b-capsule__k">{{ L.dates }}</span>
            <input :id="inputId" class="b-capsule__input" type="text" readonly :placeholder="t('home.check_in_out')" autocomplete="off" @click="openPicker" @focus="openPicker">
        </label>
        <button ref="toggle" type="button" class="b-capsule__seg b-capsule__seg--guests" :aria-expanded="guestsOpen ? 'true' : 'false'" :aria-controls="popId" @click="guestsOpen = !guestsOpen">
            <span class="b-capsule__k">{{ guestsKey }}</span>
            <span class="b-capsule__v b-num">{{ guestsText }}</span>
        </button>
        <div :id="popId" class="b-capsule__pop" :hidden="!guestsOpen" role="group" :aria-label="L.guests">
            <div class="b-capsule__pop-row">
                <span class="b-label">{{ t('home.adults') }}</span>
                <div class="b-stepper">
                    <button type="button" class="b-stepper__btn" :disabled="adults <= 1" :aria-label="`${L.decrease}: ${t('home.adults')}`" @click="adults = Math.max(1, adults - 1)"><Icon name="minus" /></button>
                    <output class="b-stepper__input" aria-live="polite">{{ adults }}</output>
                    <button type="button" class="b-stepper__btn" :disabled="adults >= 10" :aria-label="`${L.increase}: ${t('home.adults')}`" @click="adults = Math.min(10, adults + 1)"><Icon name="plus" /></button>
                </div>
            </div>
            <div class="b-capsule__pop-row">
                <span class="b-label">{{ t('home.children') }}</span>
                <div class="b-stepper">
                    <button type="button" class="b-stepper__btn" :disabled="children <= 0" :aria-label="`${L.decrease}: ${t('home.children')}`" @click="children = Math.max(0, children - 1)"><Icon name="minus" /></button>
                    <output class="b-stepper__input" aria-live="polite">{{ children }}</output>
                    <button type="button" class="b-stepper__btn" :disabled="children >= 10" :aria-label="`${L.increase}: ${t('home.children')}`" @click="children = Math.min(10, children + 1)"><Icon name="plus" /></button>
                </div>
            </div>
            <Btn variant="night" size="sm" :label="L.done" icon="check" block @click="closeGuests(true)" />
        </div>
        <Btn class="b-capsule__go" type="submit" :label="t('home.search')" icon="arrow-right" />
    </form>

    <div v-else class="b-capsule b-capsule--off">
        <p class="b-capsule__note">
            <span class="b-dot b-dot--pulse"></span>
            <span class="b-label">{{ comingSoon.title }}</span>
        </p>
        <Btn v-if="site.contact?.phone_href" :href="site.contact.phone_href" variant="ghost" icon="phone" :label="L.call" :aria-label="`${L.call} ${site.contact.phone}`" />
        <Btn href="/contacts" :label="L.enquire" icon="arrow-right" />
    </div>
</template>
