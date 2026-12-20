<script setup>
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layout.vue';

const props = defineProps({
    services: { type: Array, default: () => [] },
    paymentStatuses: { type: Array, default: () => ['unpaid', 'partial', 'paid', 'refunded'] },
    paymentMethods: { type: Array, default: () => ['cash', 'card', 'bank_transfer', 'room_charge'] },
});

const today = new Date().toISOString().split('T')[0];

const form = useForm({
    spa_service_id: '',
    name: '',
    email: '',
    phone: '',
    booking_date: today,
    start_time: '',
    guests: 1,
    status: 'pending',
    payment_status: 'unpaid',
    payment_method: '',
    notes: '',
    special_requests: '',
});

const service = computed(() => props.services.find((item) => item.id === Number(form.spa_service_id)) || null);

const dayHours = computed(() => {
    if (!service.value || !form.booking_date) return null;
    const day = new Date(`${form.booking_date}T00:00:00`).getDay();
    return service.value.availability.find((item) => item.day_of_week === day) || null;
});

const endTime = computed(() => {
    if (!service.value || !form.start_time) return '';
    const [hours, minutes] = form.start_time.split(':').map(Number);
    const total = hours * 60 + minutes + service.value.duration_minutes;
    return `${String(Math.floor(total / 60) % 24).padStart(2, '0')}:${String(total % 60).padStart(2, '0')}`;
});

const estimatedPrice = computed(() => (service.value ? (service.value.effective_price * Math.max(1, Number(form.guests) || 1)).toFixed(2) : null));

const submit = () => {
    form.transform((data) => ({ ...data, payment_method: data.payment_method || null })).post('/admin/spa/bookings');
};

const formatCurrency = (amount) => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'EUR' }).format(amount || 0);

const inputClass = 'w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500';
</script>

<template>
    <AdminLayout>
        <template #title>New Spa Booking</template>
        <template #actions>
            <Link href="/admin/spa/bookings" class="btn-secondary">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
        </template>

        <form class="max-w-4xl space-y-6" @submit.prevent="submit">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Treatment</h3>
                <div v-if="!services.length" class="p-3 rounded-lg bg-amber-50 text-amber-800 text-sm">
                    There are no active spa services. <Link href="/admin/spa/services/create" class="underline">Create a service</Link> first.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Service *</label>
                        <select v-model="form.spa_service_id" :class="inputClass" required>
                            <option value="">Select a service</option>
                            <option v-for="item in services" :key="item.id" :value="item.id">
                                {{ item.name }} — {{ item.duration_minutes }} min — {{ formatCurrency(item.effective_price) }} per guest
                            </option>
                        </select>
                        <p v-if="form.errors.spa_service_id" class="text-red-500 text-sm mt-1">{{ form.errors.spa_service_id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
                        <input v-model="form.booking_date" type="date" :min="today" :class="inputClass" required>
                        <p v-if="form.errors.booking_date" class="text-red-500 text-sm mt-1">{{ form.errors.booking_date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Start time *</label>
                        <input v-model="form.start_time" type="time" step="900" :class="inputClass" required>
                        <p v-if="form.errors.start_time" class="text-red-500 text-sm mt-1">{{ form.errors.start_time }}</p>
                        <p v-else-if="dayHours" class="text-xs text-slate-500 mt-1">
                            <template v-if="dayHours.is_available">Open {{ dayHours.open_time }}–{{ dayHours.close_time }} on this day.</template>
                            <template v-else>This service is closed on this day.</template>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Guests *</label>
                        <input v-model.number="form.guests" type="number" min="1" :max="service?.max_guests || 50" :class="inputClass" required>
                        <p v-if="form.errors.guests" class="text-red-500 text-sm mt-1">{{ form.errors.guests }}</p>
                        <p v-else-if="service" class="text-xs text-slate-500 mt-1">Up to {{ service.max_guests }} guest(s).</p>
                    </div>
                    <div class="flex items-end">
                        <div v-if="service" class="w-full p-3 bg-purple-50 rounded-lg text-sm text-purple-800">
                            <div v-if="endTime">Ends at <strong>{{ endTime }}</strong></div>
                            <div>Price: <strong>{{ formatCurrency(estimatedPrice) }}</strong> (calculated from the service)</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Guest</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
                        <input v-model="form.name" type="text" :class="inputClass" required>
                        <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                        <input v-model="form.email" type="email" :class="inputClass" required>
                        <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                        <input v-model="form.phone" type="tel" :class="inputClass">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Status & payment</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                        <select v-model="form.status" :class="inputClass">
                            <option value="pending">Pending (guest gets "request received")</option>
                            <option value="confirmed">Confirmed (guest gets the confirmation)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Payment status</label>
                        <select v-model="form.payment_status" :class="inputClass">
                            <option v-for="status in paymentStatuses" :key="status" :value="status">{{ status }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Payment method</label>
                        <select v-model="form.payment_method" :class="inputClass">
                            <option value="">Not specified</option>
                            <option v-for="method in paymentMethods" :key="method" :value="method">{{ method.replace('_', ' ') }}</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Internal notes</label>
                        <textarea v-model="form.notes" rows="2" :class="inputClass"></textarea>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Special requests</label>
                        <textarea v-model="form.special_requests" rows="2" :class="inputClass"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <Link href="/admin/spa/bookings" class="px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Cancel</Link>
                <button type="submit" :disabled="form.processing || !services.length" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors disabled:opacity-50">
                    <i class="bi bi-check-lg mr-2"></i> Create Booking
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
