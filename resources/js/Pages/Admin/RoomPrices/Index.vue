<script setup>
// Room prices by date. Click a date (on a computer: then a later date for a period), type the
// price per night and save. Dates without their own price use the room's standard price.
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import Layout from '../Layout.vue';
import PriceCalendars from '@/Components/Admin/PriceCalendars.vue';

const props = defineProps({
    rooms: Array,
    selectedRoomId: Number,
    calendar: Array,
    periods: Array,
    range: Object,
    today: String,
});

const roomName = (room) => (typeof room?.name === 'object' ? (room.name.en || Object.values(room.name)[0]) : room?.name);

const selectedRoom = computed(() => props.rooms.find((room) => room.id === props.selectedRoomId));
const selectedRoomName = computed(() => roomName(selectedRoom.value));

const money = (value) => `€${Number(value).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 })}`;

const formatDate = (value) => new Date(`${value}T00:00:00`).toLocaleDateString('en-GB', {
    weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
});

// --- calendar range ---
const reload = (params) => {
    router.get('/admin/room-prices', {
        room_id: props.selectedRoomId,
        start: props.range.start,
        months: props.range.months,
        ...params,
    }, { preserveScroll: true, preserveState: true });
};

const selectRoom = (event) => reload({ room_id: Number(event.target.value) });

const shiftMonths = (direction) => {
    const [year, month] = props.range.start.split('-').map(Number);
    const next = new Date(year, month - 1 + direction, 1);
    reload({ start: `${next.getFullYear()}-${String(next.getMonth() + 1).padStart(2, '0')}-01` });
};

const setMonths = (event) => reload({ months: Number(event.target.value) });

// --- price form: a side panel on computers, a pop-up on phones and tablets ---
const form = useForm({
    date_from: '',
    date_to: '',
    price: '',
    weekdays: [],
});

const weekdayOptions = [
    { value: 1, label: 'Mon' },
    { value: 2, label: 'Tue' },
    { value: 3, label: 'Wed' },
    { value: 4, label: 'Thu' },
    { value: 5, label: 'Fri' },
    { value: 6, label: 'Sat' },
    { value: 7, label: 'Sun' },
];

const toggleWeekday = (value) => {
    form.weekdays = form.weekdays.includes(value)
        ? form.weekdays.filter((day) => day !== value)
        : [...form.weekdays, value].sort();
};

const sheetOpen = ref(false);
const isDesktop = ref(true);
// True after the first click on a date: the next click on a later date ends the period.
const pickingEnd = ref(false);

let desktopQuery;
const syncViewport = () => {
    isDesktop.value = desktopQuery.matches;
    if (isDesktop.value) sheetOpen.value = false;
};
const onKeydown = (event) => { if (event.key === 'Escape') sheetOpen.value = false; };
onMounted(() => {
    desktopQuery = window.matchMedia('(min-width: 1024px)');
    syncViewport();
    desktopQuery.addEventListener('change', syncViewport);
    window.addEventListener('keydown', onKeydown);
});
onBeforeUnmount(() => {
    desktopQuery?.removeEventListener('change', syncViewport);
    window.removeEventListener('keydown', onKeydown);
});

const dayInfo = computed(() => {
    const map = {};
    props.calendar.forEach((day) => { map[day.date] = day; });
    return map;
});

const pickDate = (cell) => {
    form.clearErrors();

    if (isDesktop.value && pickingEnd.value && form.date_from && cell.key > form.date_from) {
        form.date_to = cell.key;
        pickingEnd.value = false;
        return;
    }

    form.date_from = cell.key;
    form.date_to = cell.key;
    form.price = cell.info?.special ? cell.info.price : '';
    pickingEnd.value = isDesktop.value;
    sheetOpen.value = true;
};

const openEmpty = () => {
    form.clearErrors();
    sheetOpen.value = true;
};

const clearForm = () => {
    form.reset();
    form.clearErrors();
    pickingEnd.value = false;
    sheetOpen.value = false;
};

const editPeriod = (period) => {
    form.clearErrors();
    form.date_from = period.date_from;
    form.date_to = period.date_to;
    form.price = period.price;
    form.weekdays = [];
    pickingEnd.value = false;
    sheetOpen.value = true;
    if (isDesktop.value) document.getElementById('price-form')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
};

const nightsInForm = computed(() => {
    if (!form.date_from || !form.date_to || form.date_to < form.date_from) return 0;

    const end = new Date(`${form.date_to}T00:00:00`);
    let count = 0;

    for (let day = new Date(`${form.date_from}T00:00:00`); day <= end; day.setDate(day.getDate() + 1)) {
        const iso = ((day.getDay() + 6) % 7) + 1;
        if (!form.weekdays.length || form.weekdays.includes(iso)) count += 1;
        if (count > 1000) break;
    }

    return count;
});

// What the first selected date costs now (shown above the form)
const currentInfo = computed(() => (form.date_from ? dayInfo.value[form.date_from] : null));

const pricesUrl = computed(() => `/admin/rooms/${props.selectedRoomId}/prices`);

const save = () => {
    form.post(pricesUrl.value, { preserveScroll: true, onSuccess: clearForm });
};

const useStandard = () => {
    if (!form.date_from || !form.date_to) return;
    form.delete(pricesUrl.value, { preserveScroll: true, onSuccess: clearForm });
};

const resetPeriod = (period) => {
    if (!confirm(`Use the standard price again from ${formatDate(period.date_from)} to ${formatDate(period.date_to)}?`)) return;
    router.delete(pricesUrl.value, {
        data: { date_from: period.date_from, date_to: period.date_to },
        preserveScroll: true,
    });
};

// --- list of upcoming prices ---
const showAllPeriods = ref(false);
const visiblePeriods = computed(() => (showAllPeriods.value ? props.periods : props.periods.slice(0, 30)));

const difference = (period) => {
    const standard = Number(selectedRoom.value?.standard_rate) || 0;
    if (!standard) return '';
    const percent = Math.round(((period.price - standard) / standard) * 100);
    if (percent === 0) return 'same as standard';
    return `${percent > 0 ? '+' : ''}${percent}%`;
};
</script>

<template>
    <Layout title="Room Prices">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-slate-800">Room Prices</h1>
                <p class="text-slate-600 mt-1">
                    Set a different price per night for any date or period: holidays, weekends, high and low season.
                    Dates without their own price use the room's standard price.
                </p>
            </div>
            <div class="flex flex-wrap items-end gap-3">
                <div class="min-w-0">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Room type</label>
                    <select :value="selectedRoomId" class="max-w-full border border-slate-300 rounded-lg px-3 py-2" @change="selectRoom">
                        <option v-for="room in rooms" :key="room.id" :value="room.id">{{ roomName(room) }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Months</label>
                    <select :value="range.months" class="border border-slate-300 rounded-lg px-3 py-2" @change="setMonths">
                        <option :value="3">3</option>
                        <option :value="6">6</option>
                        <option :value="12">12</option>
                    </select>
                </div>
            </div>
        </div>

        <div v-if="rooms.length" class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="room in rooms"
                :key="room.id"
                type="button"
                class="rounded-full border px-4 py-2 text-sm text-left"
                :class="room.id === selectedRoomId
                    ? 'border-amber-600 bg-amber-600 text-white'
                    : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                @click="reload({ room_id: room.id })"
            >
                {{ roomName(room) }}
                <span class="ml-1 opacity-70">({{ money(room.standard_rate) }}{{ room.upcoming_prices_count ? ' · ' + room.upcoming_prices_count + ' dates priced' : '' }})</span>
            </button>
        </div>

        <div v-if="!selectedRoom" class="rounded-lg bg-white border border-slate-200 p-6 text-slate-600">
            No rooms found. Create a room first.
        </div>

        <template v-else>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 min-w-0 rounded-lg bg-white border border-slate-200 p-4 sm:p-5">
                    <h2 class="text-lg font-semibold text-slate-800 mb-1">
                        Price calendar — <span class="text-amber-700">{{ selectedRoomName }}</span>
                    </h2>
                    <p class="text-sm text-slate-500 mb-4">
                        Every date shows its price per night in €. Click a date to change it<span class="hidden lg:inline">, then click a later date to select a whole period</span>.
                        The standard price is <strong>{{ money(selectedRoom.standard_rate) }}</strong>
                        (<Link href="/admin/rooms" class="text-amber-700 underline">change it on the room</Link>).
                    </p>
                    <button type="button" class="lg:hidden mb-4 w-full px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700" @click="openEmpty">
                        Set a price for a period
                    </button>
                    <PriceCalendars
                        :days="calendar"
                        :start-month="range.start"
                        :months="range.months"
                        :selected-from="form.date_from"
                        :selected-to="form.date_to"
                        @select-date="pickDate"
                        @shift-months="shiftMonths"
                    />
                </div>

                <div class="price-panel" :class="{ 'is-open': sheetOpen }" @click.self="sheetOpen = false">
                    <div id="price-form" class="price-panel-card rounded-lg bg-white border border-slate-200 p-4 sm:p-5">
                        <h2 class="text-lg font-semibold text-slate-800 mb-1">Set a price</h2>
                        <p class="text-sm text-slate-500 mb-4">
                            Room type: <strong>{{ selectedRoomName }}</strong> (standard {{ money(selectedRoom.standard_rate) }}).
                            <template v-if="currentInfo">
                                {{ formatDate(form.date_from) }} is now <strong>{{ money(currentInfo.price) }}</strong>{{ currentInfo.special ? '' : ' (standard)' }}.
                            </template>
                        </p>
                        <form class="space-y-3" @submit.prevent="save">
                            <div class="price-dates">
                                <div class="min-w-0">
                                    <label class="block text-sm font-medium text-slate-600 mb-1" for="price-from">From</label>
                                    <input id="price-from" v-model="form.date_from" type="date" class="w-full min-w-0 border border-slate-300 rounded-lg px-3 py-2" required>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-sm font-medium text-slate-600 mb-1" for="price-to">To (last night)</label>
                                    <input id="price-to" v-model="form.date_to" type="date" :min="form.date_from" class="w-full min-w-0 border border-slate-300 rounded-lg px-3 py-2" required>
                                </div>
                            </div>
                            <p v-if="form.errors.date_from" class="text-sm text-red-600">{{ form.errors.date_from }}</p>
                            <p v-if="form.errors.date_to" class="text-sm text-red-600">{{ form.errors.date_to }}</p>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1" for="price-amount">Price per night (€)</label>
                                <input id="price-amount" v-model="form.price" type="number" step="0.01" min="0.01" max="100000" inputmode="decimal" class="w-full border border-slate-300 rounded-lg px-3 py-2" :placeholder="`Standard: ${selectedRoom.standard_rate}`">
                                <p v-if="form.errors.price" class="text-sm text-red-600 mt-1">{{ form.errors.price }}</p>
                            </div>

                            <div>
                                <span class="block text-sm font-medium text-slate-600 mb-1">Only on these days <span class="font-normal text-slate-400">(optional)</span></span>
                                <div class="flex flex-wrap gap-1.5">
                                    <button
                                        v-for="day in weekdayOptions"
                                        :key="day.value"
                                        type="button"
                                        class="rounded-md border px-2.5 py-1.5 text-xs font-medium"
                                        :class="form.weekdays.includes(day.value)
                                            ? 'border-amber-600 bg-amber-600 text-white'
                                            : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-50'"
                                        :aria-pressed="form.weekdays.includes(day.value)"
                                        @click="toggleWeekday(day.value)"
                                    >
                                        {{ day.label }}
                                    </button>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    Leave all off to price every date in the period. Example: pick Fri and Sat for weekend prices.
                                </p>
                                <p v-if="form.errors.weekdays" class="text-sm text-red-600 mt-1">{{ form.errors.weekdays }}</p>
                            </div>

                            <p v-if="nightsInForm" class="text-sm text-slate-600">
                                Applies to <strong>{{ nightsInForm }}</strong> {{ nightsInForm === 1 ? 'night' : 'nights' }}. A guest pays this price for each of these nights.
                            </p>

                            <div class="flex flex-wrap gap-2 pt-1">
                                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 disabled:opacity-50" :disabled="form.processing || !nightsInForm || !form.price">
                                    {{ form.processing ? 'Saving...' : 'Save price' }}
                                </button>
                                <button type="button" class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 disabled:opacity-50" :disabled="form.processing || !nightsInForm" @click="useStandard">
                                    Use standard price
                                </button>
                                <button type="button" class="px-4 py-2 text-slate-500 hover:text-slate-700" @click="clearForm">
                                    {{ isDesktop ? 'Clear' : 'Cancel' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-white border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-800">Upcoming prices — {{ selectedRoomName }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="text-left px-5 py-2">From</th>
                                <th class="text-left px-5 py-2">To</th>
                                <th class="text-left px-5 py-2">Nights</th>
                                <th class="text-left px-5 py-2">Price per night</th>
                                <th class="text-left px-5 py-2">Against standard</th>
                                <th class="px-5 py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="period in visiblePeriods" :key="period.date_from" class="border-t border-slate-100">
                                <td class="px-5 py-2 whitespace-nowrap">{{ formatDate(period.date_from) }}</td>
                                <td class="px-5 py-2 whitespace-nowrap">{{ formatDate(period.date_to) }}</td>
                                <td class="px-5 py-2">{{ period.nights }}</td>
                                <td class="px-5 py-2 font-semibold">{{ money(period.price) }}</td>
                                <td class="px-5 py-2 text-slate-500">{{ difference(period) }}</td>
                                <td class="px-5 py-2 text-right whitespace-nowrap">
                                    <button type="button" class="text-amber-600 hover:text-amber-800 mr-3" title="Change price" @click="editPeriod(period)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="text-red-600 hover:text-red-800" title="Use standard price" @click="resetPeriod(period)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!periods.length">
                                <td colspan="6" class="px-5 py-4 text-slate-500">
                                    No special prices yet — every night costs the standard {{ money(selectedRoom.standard_rate) }}.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="periods.length > 30" class="px-5 py-3 border-t border-slate-100">
                    <button type="button" class="text-sm text-amber-700 underline" @click="showAllPeriods = !showAllPeriods">
                        {{ showAllPeriods ? 'Show fewer' : `Show all ${periods.length} periods` }}
                    </button>
                </div>
            </div>
        </template>
    </Layout>
</template>

<style scoped>
/* Computers: the form sits beside the calendar. Smaller screens: it opens as a pop-up. */
.price-panel { min-width: 0; }

/* From / To side by side while a date fits in each field, stacked in a narrow panel */
.price-dates { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(min(150px, 100%), 1fr)); }

@media (max-width: 1023.98px) {
    .price-panel { display: none; }
    .price-panel.is-open {
        align-items: center;
        background: rgba(0, 0, 0, .5);
        display: flex;
        inset: 0;
        justify-content: center;
        overflow-y: auto;
        padding: 16px;
        position: fixed;
        z-index: 50;
    }
    .price-panel-card { margin: auto; max-width: 28rem; width: 100%; }
}

@media (min-width: 1024px) {
    .price-panel-card { position: sticky; top: 16px; }
}
</style>
