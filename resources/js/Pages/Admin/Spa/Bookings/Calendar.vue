<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../Layout.vue';
import { useCan } from '@/composables/useCan';

const { can } = useCan();

const props = defineProps({
    bookings: { type: Array, default: () => [] },
    services: { type: Array, default: () => [] },
    month: String, // "YYYY-MM"
});

const selectedService = ref('');

const year = computed(() => Number(props.month.split('-')[0]));
const monthIndex = computed(() => Number(props.month.split('-')[1]) - 1);

const monthName = computed(() => new Date(year.value, monthIndex.value, 1).toLocaleDateString('en-US', { month: 'long', year: 'numeric' }));

const pad = (value) => String(value).padStart(2, '0');
const toKey = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
const todayKey = toKey(new Date());

const calendarDays = computed(() => {
    const first = new Date(year.value, monthIndex.value, 1);
    const leading = (first.getDay() + 6) % 7; // Monday first
    const daysInMonth = new Date(year.value, monthIndex.value + 1, 0).getDate();
    const cells = [];

    for (let i = 0; i < leading; i += 1) cells.push(null);
    for (let day = 1; day <= daysInMonth; day += 1) {
        const date = new Date(year.value, monthIndex.value, day);
        cells.push({ day, key: toKey(date) });
    }
    while (cells.length % 7 !== 0) cells.push(null);

    return cells;
});

const filteredBookings = computed(() => (selectedService.value
    ? props.bookings.filter((booking) => booking.spa_service_id === Number(selectedService.value))
    : props.bookings));

const bookingsByDay = computed(() => {
    const map = {};
    filteredBookings.value.forEach((booking) => {
        (map[booking.date] ||= []).push(booking);
    });
    return map;
});

const goToMonth = (offset) => {
    const date = new Date(year.value, monthIndex.value + offset, 1);
    router.get('/admin/spa/bookings/calendar', { month: `${date.getFullYear()}-${pad(date.getMonth() + 1)}` }, { preserveState: true, preserveScroll: true });
};

const goToToday = () => router.get('/admin/spa/bookings/calendar', {}, { preserveState: true });

const statusColors = {
    pending: 'bg-amber-500',
    confirmed: 'bg-green-500',
    completed: 'bg-blue-500',
};

const serviceName = (service) => (typeof service.name === 'object' ? (service.name.en || Object.values(service.name)[0]) : service.name);
</script>

<template>
    <AdminLayout>
        <template #title>Spa Calendar</template>
        <template #actions>
            <Link href="/admin/spa/bookings" class="btn-secondary mr-2">
                <i class="bi bi-list-ul mr-2"></i> List View
            </Link>
            <Link v-if="can('spa_bookings.manage')" href="/admin/spa/bookings/create" class="btn-primary">
                <i class="bi bi-plus-lg mr-2"></i> New Booking
            </Link>
        </template>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button class="p-2 hover:bg-slate-100 rounded-lg transition-colors" @click="goToMonth(-1)">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <h2 class="text-lg sm:text-xl font-semibold text-slate-800 flex-1 sm:flex-none sm:min-w-[200px] text-center">{{ monthName }}</h2>
                    <button class="p-2 hover:bg-slate-100 rounded-lg transition-colors" @click="goToMonth(1)">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                    <button class="ml-2 px-3 py-1.5 text-sm bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition-colors" @click="goToToday">
                        Today
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-3">
                    <select v-model="selectedService" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="">All services</option>
                        <option v-for="service in services" :key="service.id" :value="service.id">{{ serviceName(service) }}</option>
                    </select>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Pending</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500"></span> Confirmed</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Completed</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200">
                <div v-for="day in ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']" :key="day" class="px-2 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    {{ day }}
                </div>
            </div>
            <div class="grid grid-cols-7">
                <div
                    v-for="(cell, index) in calendarDays"
                    :key="index"
                    :class="['min-h-[110px] border-b border-r border-slate-100 p-1', cell ? 'bg-white' : 'bg-slate-50', cell?.key === todayKey ? 'bg-purple-50' : '']"
                >
                    <template v-if="cell">
                        <div class="mb-1">
                            <span :class="['text-sm font-medium px-1.5 py-0.5 rounded', cell.key === todayKey ? 'bg-purple-600 text-white' : 'text-slate-600']">{{ cell.day }}</span>
                        </div>
                        <div class="space-y-1">
                            <Link
                                v-for="booking in (bookingsByDay[cell.key] || []).slice(0, 4)"
                                :key="booking.id"
                                :href="`/admin/spa/bookings/${booking.id}`"
                                :class="['block px-1.5 py-0.5 text-xs text-white rounded truncate hover:opacity-80', statusColors[booking.status] || 'bg-slate-500']"
                                :title="`${booking.start_time}–${booking.end_time} ${booking.name} · ${booking.service}`"
                            >
                                {{ booking.start_time }} {{ booking.name?.split(' ')[0] }}
                            </Link>
                            <div v-if="(bookingsByDay[cell.key] || []).length > 4" class="text-xs text-slate-500 px-1">
                                +{{ bookingsByDay[cell.key].length - 4 }} more
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Appointments in {{ monthName }}</h3>
            <div v-if="!filteredBookings.length" class="text-slate-500 text-center py-4">No appointments this month.</div>
            <div class="space-y-2">
                <Link
                    v-for="booking in filteredBookings"
                    :key="booking.id"
                    :href="`/admin/spa/bookings/${booking.id}`"
                    class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition-colors border border-slate-100"
                >
                    <div class="flex items-center gap-3">
                        <span :class="['w-2 h-8 rounded-full', statusColors[booking.status] || 'bg-slate-300']"></span>
                        <div>
                            <div class="font-medium text-slate-800">{{ booking.name }} <span class="text-xs text-slate-500">· {{ booking.guests }} guest(s)</span></div>
                            <div class="text-sm text-slate-500">{{ booking.service }}</div>
                        </div>
                    </div>
                    <div class="text-right text-sm">
                        <div class="text-slate-800">{{ booking.date }}</div>
                        <div class="text-slate-500">{{ booking.start_time }}–{{ booking.end_time }}</div>
                    </div>
                </Link>
            </div>
        </div>
    </AdminLayout>
</template>
