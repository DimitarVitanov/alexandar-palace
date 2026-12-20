<script setup>
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';

const props = defineProps({
    court: { type: Object, default: null },
    courtTypes: { type: Array, default: () => ['tennis', 'basketball', 'football'] },
    hasBookings: { type: Boolean, default: false },
});

const isEdit = !!props.court;
const typeLabels = { tennis: 'Tennis court', basketball: 'Basketball court', football: 'Football pitch' };

const clone = (value) => JSON.parse(JSON.stringify(value));

const defaultOption = () => ({
    key: 'standard',
    label: { en: 'Standard', mk: 'Стандардно' },
    units: 1,
    bands: [{ until: null, price: 0 }],
});

const form = useForm({
    court_type: props.court?.court_type || 'tennis',
    court_number: props.court?.court_number || 1,
    name: props.court?.name || '',
    name_translations: {
        en: props.court?.name_translations?.en || '',
        mk: props.court?.name_translations?.mk || '',
    },
    description: props.court?.description || '',
    image: props.court?.image || '',
    slot_duration: props.court?.slot_duration || 60,
    available_slots: clone(props.court?.available_slots || ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00']),
    capacity: props.court?.capacity || 1,
    max_players: props.court?.max_players || 4,
    price_options: clone(props.court?.price_options?.length ? props.court.price_options : [defaultOption()]),
    blocked_dates: clone(props.court?.blocked_dates || []),
    is_active: props.court?.is_active ?? true,
    sort_order: props.court?.sort_order || 0,
});

const errorFor = (key) => form.errors[key];
const errorsUnder = (prefix) => Object.entries(form.errors)
    .filter(([key]) => key === prefix || key.startsWith(`${prefix}.`))
    .map(([, message]) => message);

// --- time slots ---
const newSlot = ref('');
const generator = ref({ from: '08:00', to: '21:00' });

const toMinutes = (time) => {
    const [hours, minutes] = time.split(':').map(Number);
    return hours * 60 + minutes;
};
const toTime = (minutes) => `${String(Math.floor(minutes / 60)).padStart(2, '0')}:${String(minutes % 60).padStart(2, '0')}`;

const sortSlots = () => {
    form.available_slots = [...new Set(form.available_slots)].sort();
};

const addSlot = () => {
    if (!newSlot.value) return;
    form.available_slots.push(newSlot.value);
    sortSlots();
    newSlot.value = '';
};

const removeSlot = (slot) => {
    form.available_slots = form.available_slots.filter((item) => item !== slot);
};

const generateSlots = () => {
    const step = Number(form.slot_duration) || 60;
    const slots = [];
    for (let minutes = toMinutes(generator.value.from); minutes <= toMinutes(generator.value.to); minutes += step) {
        slots.push(toTime(minutes));
    }
    form.available_slots = slots;
};

// --- pricing ---
const addOption = () => {
    form.price_options.push({ ...defaultOption(), key: `option-${form.price_options.length + 1}`, label: { en: '', mk: '' } });
};

const removeOption = (index) => {
    form.price_options.splice(index, 1);
};

const addBand = (option) => {
    // Insert before the open-ended last band
    const last = option.bands[option.bands.length - 1];
    option.bands.splice(option.bands.length - 1, 0, { until: '15:00', price: last?.price ?? 0 });
};

const removeBand = (option, index) => {
    option.bands.splice(index, 1);
    if (option.bands.length) option.bands[option.bands.length - 1].until = null;
};

const bandLabel = (option, index) => {
    const band = option.bands[index];
    if (index === option.bands.length - 1) {
        return index === 0 ? 'All day' : `After ${option.bands[index - 1].until || '…'}`;
    }
    return `Until ${band.until || '…'}`;
};

// --- blocked dates ---
const newBlockedDate = ref('');
const addBlockedDate = () => {
    if (!newBlockedDate.value) return;
    form.blocked_dates = [...new Set([...form.blocked_dates, newBlockedDate.value])].sort();
    newBlockedDate.value = '';
};
const removeBlockedDate = (date) => {
    form.blocked_dates = form.blocked_dates.filter((item) => item !== date);
};
const today = new Date().toISOString().split('T')[0];
const upcomingBlocked = computed(() => form.blocked_dates.filter((date) => date >= today));
const pastBlocked = computed(() => form.blocked_dates.filter((date) => date < today));

const submit = () => {
    form.transform((data) => ({
        ...data,
        price_options: data.price_options.map((option) => ({
            ...option,
            bands: option.bands.map((band, index) => ({
                until: index === option.bands.length - 1 ? null : band.until,
                price: band.price,
            })),
        })),
    }));

    if (isEdit) {
        form.put(`/admin/court-settings/${props.court.id}`);
    } else {
        form.post('/admin/court-settings');
    }
};

const inputClass = 'w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500';
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit Court' : 'Add Court' }}</template>
        <template #actions>
            <Link href="/admin/court-settings" class="btn-secondary">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
        </template>

        <form class="max-w-5xl space-y-6" @submit.prevent="submit">
            <!-- Court -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Court</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Type *</label>
                        <select v-model="form.court_type" :class="inputClass" :disabled="hasBookings">
                            <option v-for="type in courtTypes" :key="type" :value="type">{{ typeLabels[type] || type }}</option>
                        </select>
                        <p v-if="errorFor('court_type')" class="text-red-500 text-sm mt-1">{{ errorFor('court_type') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Court number *</label>
                        <input v-model.number="form.court_number" type="number" min="1" :class="inputClass" :disabled="hasBookings" required>
                        <p v-if="errorFor('court_number')" class="text-red-500 text-sm mt-1">{{ errorFor('court_number') }}</p>
                        <p v-else-if="hasBookings" class="text-xs text-slate-500 mt-1">Type and number are locked because bookings reference this court.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sort order</label>
                        <input v-model.number="form.sort_order" type="number" min="0" :class="inputClass">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Internal name *</label>
                        <input v-model="form.name" type="text" :class="inputClass" placeholder="Tennis Court A" required>
                        <p v-if="errorFor('name')" class="text-red-500 text-sm mt-1">{{ errorFor('name') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Name on the website (English)</label>
                        <input v-model="form.name_translations.en" type="text" :class="inputClass" :placeholder="form.name">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Name on the website (Macedonian)</label>
                        <input v-model="form.name_translations.mk" type="text" :class="inputClass">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                        <input v-model="form.description" type="text" :class="inputClass" placeholder="Hard surface tennis court">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Image path</label>
                        <input v-model="form.image" type="text" :class="inputClass" placeholder="img/courts/tennis-court.svg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Capacity (units) *</label>
                        <input v-model.number="form.capacity" type="number" min="1" max="50" :class="inputClass" required>
                        <p class="text-xs text-slate-500 mt-1">How many bookings can share a slot (e.g. 2 hoops on the basketball court).</p>
                        <p v-if="errorFor('capacity')" class="text-red-500 text-sm mt-1">{{ errorFor('capacity') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Max players *</label>
                        <input v-model.number="form.max_players" type="number" min="1" max="100" :class="inputClass" required>
                        <p v-if="errorFor('max_players')" class="text-red-500 text-sm mt-1">{{ errorFor('max_players') }}</p>
                    </div>
                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="w-4 h-4 text-green-600 border-slate-300 rounded focus:ring-green-500">
                            <span class="text-sm text-slate-700">Active (bookable on the website)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Time slots -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Time slots</h3>
                <p class="text-sm text-slate-500 mb-4">Start times guests can choose. A booking can span several consecutive slots.</p>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Slot length (minutes) *</label>
                        <input v-model.number="form.slot_duration" type="number" min="15" max="480" step="15" :class="inputClass" required>
                        <p v-if="errorFor('slot_duration')" class="text-red-500 text-sm mt-1">{{ errorFor('slot_duration') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Generate from</label>
                        <input v-model="generator.from" type="time" :class="inputClass">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Last slot starts at</label>
                        <input v-model="generator.to" type="time" :class="inputClass">
                    </div>
                    <div class="flex items-end">
                        <button type="button" class="w-full px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800" @click="generateSlots">
                            <i class="bi bi-magic mr-1"></i> Generate
                        </button>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 mb-3">
                    <span v-for="slot in form.available_slots" :key="slot" class="inline-flex items-center gap-1 px-3 py-1 bg-green-50 border border-green-200 text-green-800 rounded-full text-sm">
                        {{ slot }}
                        <button type="button" class="text-green-600 hover:text-red-600" title="Remove" @click="removeSlot(slot)"><i class="bi bi-x"></i></button>
                    </span>
                    <span v-if="!form.available_slots.length" class="text-sm text-slate-500">No slots - the court cannot be booked.</span>
                </div>
                <div class="flex gap-2 max-w-xs">
                    <input v-model="newSlot" type="time" :class="inputClass">
                    <button type="button" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50" @click="addSlot">Add</button>
                </div>
                <p v-for="message in errorsUnder('available_slots')" :key="message" class="text-red-500 text-sm mt-1">{{ message }}</p>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-lg font-semibold text-slate-800">Prices (MKD per hour)</h3>
                    <button type="button" class="px-3 py-1.5 text-sm border border-slate-300 rounded-lg hover:bg-slate-50" @click="addOption">
                        <i class="bi bi-plus-lg mr-1"></i> Add option
                    </button>
                </div>
                <p class="text-sm text-slate-500 mb-4">
                    Each option is a choice the guest makes (e.g. one hoop or the full court). Rates change at each band's time, so 14:00–16:00 with "until 15:00 = 400" and "after 15:00 = 500" costs 400 + 500.
                </p>
                <p v-if="errorFor('price_options')" class="text-red-500 text-sm mb-2">{{ errorFor('price_options') }}</p>

                <div class="space-y-4">
                    <div v-for="(option, optionIndex) in form.price_options" :key="optionIndex" class="border border-slate-200 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Key *</label>
                                <input v-model="option.key" type="text" :class="inputClass" placeholder="standard">
                                <p v-if="errorFor(`price_options.${optionIndex}.key`)" class="text-red-500 text-xs mt-1">{{ errorFor(`price_options.${optionIndex}.key`) }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Label (English)</label>
                                <input v-model="option.label.en" type="text" :class="inputClass" placeholder="Standard">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Label (Macedonian)</label>
                                <input v-model="option.label.mk" type="text" :class="inputClass">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Units used *</label>
                                <input v-model.number="option.units" type="number" min="1" :max="form.capacity" :class="inputClass">
                                <p v-if="errorFor(`price_options.${optionIndex}.units`)" class="text-red-500 text-xs mt-1">{{ errorFor(`price_options.${optionIndex}.units`) }}</p>
                            </div>
                            <div class="flex items-end justify-end">
                                <button v-if="form.price_options.length > 1" type="button" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg text-sm" @click="removeOption(optionIndex)">
                                    <i class="bi bi-trash mr-1"></i> Remove option
                                </button>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div v-for="(band, bandIndex) in option.bands" :key="bandIndex" class="flex flex-wrap items-center gap-3">
                                <span class="w-28 text-sm text-slate-600">{{ bandLabel(option, bandIndex) }}</span>
                                <input
                                    v-if="bandIndex < option.bands.length - 1"
                                    v-model="band.until"
                                    type="time"
                                    class="w-32 px-3 py-2 border border-slate-300 rounded-lg"
                                    title="Rate applies until this time"
                                >
                                <span v-else class="w-32 text-sm text-slate-400 px-3">open-ended</span>
                                <div class="relative">
                                    <input v-model.number="band.price" type="number" min="0" step="10" class="w-36 pl-3 pr-14 py-2 border border-slate-300 rounded-lg">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">MKD/h</span>
                                </div>
                                <button v-if="option.bands.length > 1" type="button" class="p-2 text-slate-400 hover:text-red-600" title="Remove band" @click="removeBand(option, bandIndex)">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                <span v-if="errorFor(`price_options.${optionIndex}.bands.${bandIndex}.until`) || errorFor(`price_options.${optionIndex}.bands.${bandIndex}.price`)" class="text-red-500 text-xs">
                                    {{ errorFor(`price_options.${optionIndex}.bands.${bandIndex}.until`) || errorFor(`price_options.${optionIndex}.bands.${bandIndex}.price`) }}
                                </span>
                            </div>
                            <button type="button" class="text-sm text-green-700 hover:underline" @click="addBand(option)">
                                <i class="bi bi-plus mr-1"></i> Add time band
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blocked dates -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Blocked dates</h3>
                <p class="text-sm text-slate-500 mb-4">No bookings are possible on these dates (maintenance, tournaments, ...).</p>
                <div class="flex gap-2 max-w-sm mb-3">
                    <input v-model="newBlockedDate" type="date" :min="today" :class="inputClass">
                    <button type="button" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50" @click="addBlockedDate">Block</button>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span v-for="date in upcomingBlocked" :key="date" class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 border border-red-200 text-red-700 rounded-full text-sm">
                        {{ date }}
                        <button type="button" class="hover:text-red-900" title="Unblock" @click="removeBlockedDate(date)"><i class="bi bi-x"></i></button>
                    </span>
                    <span v-if="!upcomingBlocked.length" class="text-sm text-slate-500">No upcoming blocked dates.</span>
                </div>
                <div v-if="pastBlocked.length" class="mt-3 text-xs text-slate-400">
                    {{ pastBlocked.length }} past blocked date(s) kept for reference.
                    <button type="button" class="underline" @click="form.blocked_dates = upcomingBlocked">Remove them</button>
                </div>
                <p v-for="message in errorsUnder('blocked_dates')" :key="message" class="text-red-500 text-sm mt-1">{{ message }}</p>
            </div>

            <div class="flex justify-end gap-3">
                <Link href="/admin/court-settings" class="px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Cancel</Link>
                <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50">
                    <i class="bi bi-check-lg mr-2"></i> {{ isEdit ? 'Save court' : 'Create court' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
