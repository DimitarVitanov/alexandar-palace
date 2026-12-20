<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '../../Layout.vue';
import { useCan } from '@/composables/useCan';

// View-only staff (spa_bookings.view without spa_bookings.manage) see the booking read-only
const { can } = useCan();
const canManage = can('spa_bookings.manage');

const props = defineProps({
    booking: Object,
    services: { type: Array, default: () => [] },
    allowedTransitions: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
    paymentStatuses: { type: Array, default: () => ['unpaid', 'partial', 'paid', 'refunded'] },
    paymentMethods: { type: Array, default: () => ['cash', 'card', 'bank_transfer', 'room_charge'] },
});

const page = usePage();
const errors = computed(() => page.props.errors || {});

const form = useForm({
    spa_service_id: props.booking.spa_service_id,
    name: props.booking.name || '',
    email: props.booking.email || '',
    phone: props.booking.phone || '',
    booking_date: props.booking.booking_date ? String(props.booking.booking_date).substring(0, 10) : '',
    start_time: props.booking.start_time ? String(props.booking.start_time).substring(0, 5) : '',
    guests: props.booking.guests || 1,
    payment_status: props.booking.payment_status || 'unpaid',
    payment_method: props.booking.payment_method || '',
    notes: props.booking.notes || '',
    special_requests: props.booking.special_requests || '',
});

const save = () => {
    form.transform((data) => ({ ...data, payment_method: data.payment_method || null }))
        .put(`/admin/spa/bookings/${props.booking.id}`, { preserveScroll: true });
};

const service = computed(() => props.services.find((item) => item.id === Number(form.spa_service_id)) || null);
const estimatedPrice = computed(() => (service.value ? (service.value.effective_price * Math.max(1, Number(form.guests) || 1)).toFixed(2) : null));

const statusLabels = {
    pending: 'Pending',
    confirmed: 'Confirmed',
    completed: 'Completed',
    cancelled: 'Cancelled',
    no_show: 'No show',
};

const statusColors = {
    pending: 'bg-amber-100 text-amber-700',
    confirmed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
    completed: 'bg-blue-100 text-blue-700',
    no_show: 'bg-gray-100 text-gray-700',
};

const actionStyles = {
    confirmed: { label: props.booking.status === 'cancelled' ? 'Re-activate as confirmed' : 'Confirm', icon: 'bi-check-circle', classes: 'bg-green-600 hover:bg-green-700 text-white' },
    pending: { label: 'Re-activate as pending', icon: 'bi-arrow-counterclockwise', classes: 'bg-amber-500 hover:bg-amber-600 text-white' },
    completed: { label: 'Mark completed', icon: 'bi-check2-all', classes: 'bg-blue-600 hover:bg-blue-700 text-white' },
    no_show: { label: 'Mark no-show', icon: 'bi-person-x', classes: 'bg-slate-600 hover:bg-slate-700 text-white' },
    cancelled: { label: 'Cancel booking', icon: 'bi-x-circle', classes: 'bg-white border border-red-300 text-red-600 hover:bg-red-50' },
};

const processing = ref(false);

const runTransition = (status) => {
    const options = { preserveScroll: true, onFinish: () => (processing.value = false) };

    if (status === 'cancelled') {
        const reason = prompt('Cancellation reason (optional):');
        if (reason === null) return;
        processing.value = true;
        router.post(`/admin/spa/bookings/${props.booking.id}/cancel`, { cancellation_reason: reason }, options);
        return;
    }

    if (status === 'confirmed') {
        if (!confirm('Confirm this appointment? The guest will receive a confirmation email.')) return;
        processing.value = true;
        router.post(`/admin/spa/bookings/${props.booking.id}/confirm`, {}, options);
        return;
    }

    processing.value = true;
    router.put(`/admin/spa/bookings/${props.booking.id}`, { status }, options);
};

const formatCurrency = (amount) => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'EUR' }).format(amount || 0);

const formatDateTime = (value) => {
    if (!value) return '-';
    return new Date(value).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const inputClass = 'w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500';
</script>

<template>
    <AdminLayout>
        <template #title>Spa Booking {{ booking.booking_reference }}</template>
        <template #actions>
            <Link href="/admin/spa/bookings/calendar" class="btn-secondary mr-2">
                <i class="bi bi-calendar3 mr-2"></i> Calendar
            </Link>
            <Link href="/admin/spa/bookings" class="btn-secondary">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
        </template>

        <div v-if="errors.status" class="mb-5 px-4 py-3 rounded-xl text-sm bg-red-50 border border-red-200 text-red-700">
            {{ errors.status }}
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <form class="xl:col-span-2" @submit.prevent="save">
              <fieldset :disabled="!canManage" class="space-y-6 min-w-0">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">Appointment</h3>
                    <p class="text-sm text-slate-500 mb-4">Changing the service, date, time or guests re-checks availability and recalculates the price.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Service</label>
                            <select v-model="form.spa_service_id" :class="inputClass">
                                <option v-for="item in services" :key="item.id" :value="item.id">
                                    {{ item.name }} — {{ item.duration_minutes }} min — {{ formatCurrency(item.effective_price) }} per guest
                                </option>
                            </select>
                            <p v-if="form.errors.spa_service_id" class="text-red-500 text-sm mt-1">{{ form.errors.spa_service_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Date</label>
                            <input v-model="form.booking_date" type="date" :class="inputClass">
                            <p v-if="form.errors.booking_date" class="text-red-500 text-sm mt-1">{{ form.errors.booking_date }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Start time</label>
                            <input v-model="form.start_time" type="time" step="900" :class="inputClass">
                            <p v-if="form.errors.start_time" class="text-red-500 text-sm mt-1">{{ form.errors.start_time }}</p>
                            <p v-else class="text-xs text-slate-500 mt-1">Ends at {{ String(booking.end_time || '').substring(0, 5) }} (recalculated from the service duration).</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Guests</label>
                            <input v-model.number="form.guests" type="number" min="1" :max="service?.max_guests || 50" :class="inputClass">
                            <p v-if="form.errors.guests" class="text-red-500 text-sm mt-1">{{ form.errors.guests }}</p>
                        </div>
                        <div class="flex items-end">
                            <div class="w-full p-3 bg-purple-50 rounded-lg text-sm text-purple-800">
                                Stored price <strong>{{ formatCurrency(booking.total_price) }}</strong>
                                <span v-if="estimatedPrice && Number(estimatedPrice) !== Number(booking.total_price)"> · after saving: {{ formatCurrency(estimatedPrice) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Guest & payment</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                            <input v-model="form.name" type="text" :class="inputClass">
                            <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <input v-model="form.email" type="email" :class="inputClass">
                            <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                            <input v-model="form.phone" type="tel" :class="inputClass">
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

                <div v-if="canManage" class="flex justify-end">
                    <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors disabled:opacity-50">
                        <i class="bi bi-check-lg mr-2"></i> Save changes
                    </button>
                </div>
              </fieldset>
            </form>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-800">Status</h3>
                        <span :class="['px-2.5 py-1 text-xs font-medium rounded-full', statusColors[booking.status] || 'bg-slate-100 text-slate-700']">
                            {{ statusLabels[booking.status] || booking.status }}
                        </span>
                    </div>
                    <p v-if="!canManage" class="text-sm text-slate-500">
                        <i class="bi bi-eye mr-1"></i> View only: your role cannot change spa bookings.
                    </p>
                    <div v-else-if="allowedTransitions.length" class="space-y-2">
                        <button
                            v-for="status in allowedTransitions"
                            :key="status"
                            type="button"
                            :disabled="processing"
                            :class="['w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50', actionStyles[status]?.classes]"
                            @click="runTransition(status)"
                        >
                            <i :class="['bi', actionStyles[status]?.icon]"></i>
                            {{ actionStyles[status]?.label || statusLabels[status] }}
                        </button>
                    </div>
                    <p v-else class="text-sm text-slate-500">No further status changes are possible.</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-sm space-y-2">
                    <div class="flex justify-between"><span class="text-slate-500">Reference</span><span class="font-mono text-purple-600">{{ booking.booking_reference }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Created</span><span>{{ formatDateTime(booking.created_at) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Confirmed</span><span>{{ formatDateTime(booking.confirmed_at) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Cancelled</span><span>{{ formatDateTime(booking.cancelled_at) }}</span></div>
                    <div v-if="booking.cancellation_reason" class="pt-2 border-t border-slate-100">
                        <span class="text-slate-500">Cancellation reason:</span> {{ booking.cancellation_reason }}
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
