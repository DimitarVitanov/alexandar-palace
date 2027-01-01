<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import { useCan } from '@/composables/useCan';
import { useStayQuote } from '@/composables/useStayQuote';

// View-only staff (bookings.view without bookings.manage) see the booking read-only
const { can } = useCan();
const canManage = can('bookings.manage');

const props = defineProps({
    booking: Object,
    rooms: { type: Array, default: () => [] },
    allowedTransitions: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
    paymentStatuses: { type: Array, default: () => ['unpaid', 'partial', 'paid', 'refunded'] },
    paymentMethods: { type: Array, default: () => ['cash', 'card', 'bank_transfer', 'online'] },
});

const page = usePage();
const errors = computed(() => page.props.errors || {});

const toDateInput = (value) => (value ? String(value).substring(0, 10) : '');

const form = useForm({
    room_id: props.booking.room_id,
    rooms_count: props.booking.rooms_count || 1,
    name: props.booking.name || '',
    last_name: props.booking.last_name || '',
    email: props.booking.email || '',
    phone: props.booking.phone || '',
    passport_id: props.booking.passport_id || '',
    check_in: toDateInput(props.booking.check_in),
    check_out: toDateInput(props.booking.check_out),
    adults: props.booking.adults || 1,
    children: props.booking.children || 0,
    total_price: props.booking.total_price,
    deposit_amount: props.booking.deposit_amount,
    payment_status: props.booking.payment_status || 'unpaid',
    payment_method: props.booking.payment_method || '',
    notes: props.booking.notes || '',
    special_requests: props.booking.special_requests || '',
});

const save = () => {
    form.transform((data) => ({ ...data, payment_method: data.payment_method || null }))
        .put(`/admin/bookings/${props.booking.id}`, { preserveScroll: true });
};

const statusLabels = {
    pending: 'Pending',
    confirmed: 'Confirmed',
    cancelled: 'Cancelled',
    checked_in: 'Checked in',
    checked_out: 'Checked out',
    no_show: 'No show',
};

const statusColors = {
    pending: 'bg-amber-100 text-amber-700',
    confirmed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
    checked_in: 'bg-blue-100 text-blue-700',
    checked_out: 'bg-slate-100 text-slate-700',
    no_show: 'bg-gray-200 text-gray-700',
};

// Each status change goes through the dedicated endpoint (or update for no-show / re-activation)
const actions = {
    confirmed: { label: props.booking.status === 'cancelled' ? 'Re-activate as confirmed' : 'Confirm', icon: 'bi-check-circle', classes: 'bg-green-600 hover:bg-green-700 text-white', url: 'confirm' },
    checked_in: { label: 'Check in', icon: 'bi-box-arrow-in-right', classes: 'bg-blue-600 hover:bg-blue-700 text-white', url: 'check-in' },
    checked_out: { label: 'Check out', icon: 'bi-box-arrow-right', classes: 'bg-purple-600 hover:bg-purple-700 text-white', url: 'check-out' },
    pending: { label: 'Re-activate as pending', icon: 'bi-arrow-counterclockwise', classes: 'bg-amber-500 hover:bg-amber-600 text-white' },
    no_show: { label: 'Mark no-show', icon: 'bi-person-x', classes: 'bg-slate-600 hover:bg-slate-700 text-white' },
    cancelled: { label: 'Cancel booking', icon: 'bi-x-circle', classes: 'bg-white border border-red-300 text-red-600 hover:bg-red-50', url: 'cancel' },
};

const processing = ref(false);

const runTransition = (status) => {
    const action = actions[status];
    const options = { preserveScroll: true, onFinish: () => (processing.value = false) };

    if (status === 'cancelled') {
        const reason = prompt('Cancellation reason (optional, included in the email to the guest):');
        if (reason === null) return;
        processing.value = true;
        router.post(`/admin/bookings/${props.booking.id}/cancel`, { cancellation_reason: reason }, options);
        return;
    }

    if (status === 'confirmed' && !confirm('Confirm this booking? The guest will receive a confirmation email.')) return;

    processing.value = true;

    if (action.url) {
        router.post(`/admin/bookings/${props.booking.id}/${action.url}`, {}, options);
    } else {
        router.put(`/admin/bookings/${props.booking.id}`, { status }, options);
    }
};

const roomName = (room) => {
    if (!room) return 'N/A';
    return typeof room.name === 'object' ? (room.name.en || room.name.mk) : room.name;
};

const selectedRoom = computed(() => props.rooms.find((room) => room.id === Number(form.room_id)) || props.booking.room);

const nights = computed(() => {
    if (!form.check_in || !form.check_out) return 0;
    return Math.max(0, Math.round((new Date(form.check_out) - new Date(form.check_in)) / 86400000));
});

// The server's figure includes the prices set for specific dates (Room prices)
const quote = useStayQuote(() => ({ roomId: form.room_id, checkIn: form.check_in, checkOut: form.check_out, roomsCount: form.rooms_count }));

const estimatedTotal = computed(() => {
    const room = selectedRoom.value;
    if (!room || nights.value < 1) return null;
    if (quote.value) return Number(quote.value.total_price).toFixed(2);
    const price = Number(room.discounted_price) > 0 && Number(room.discounted_price) < Number(room.price_per_night)
        ? Number(room.discounted_price)
        : Number(room.price_per_night);
    return (price * nights.value * Math.max(1, Number(form.rooms_count) || 1)).toFixed(2);
});

const formatDateTime = (value) => {
    if (!value) return '-';
    return new Date(value).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const inputClass = 'w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500';
</script>

<template>
    <AdminLayout>
        <template #title>Booking {{ booking.booking_reference }}</template>
        <template #actions>
            <Link href="/admin/bookings" class="btn-secondary">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
        </template>

        <div v-if="errors.status" class="mb-5 px-4 py-3 rounded-xl text-sm bg-red-50 border border-red-200 text-red-700">
            {{ errors.status }}
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Edit form -->
            <form class="xl:col-span-2" @submit.prevent="save">
              <fieldset :disabled="!canManage" class="space-y-6 min-w-0">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">Stay</h3>
                    <p class="text-sm text-slate-500 mb-4">Changing the room, dates or number of rooms re-checks availability and recalculates the total.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Room type</label>
                            <select v-model="form.room_id" :class="inputClass">
                                <option v-for="room in rooms" :key="room.id" :value="room.id">
                                    {{ roomName(room) }} — €{{ room.discounted_price || room.price_per_night }}/night ({{ room.quantity }} rooms){{ room.is_active ? '' : ' — inactive' }}
                                </option>
                            </select>
                            <p v-if="form.errors.room_id" class="text-red-500 text-sm mt-1">{{ form.errors.room_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Check-in</label>
                            <input v-model="form.check_in" type="date" :class="inputClass">
                            <p v-if="form.errors.check_in" class="text-red-500 text-sm mt-1">{{ form.errors.check_in }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Check-out</label>
                            <input v-model="form.check_out" type="date" :min="form.check_in" :class="inputClass">
                            <p v-if="form.errors.check_out" class="text-red-500 text-sm mt-1">{{ form.errors.check_out }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Number of rooms</label>
                            <input v-model.number="form.rooms_count" type="number" min="1" max="100" :class="inputClass">
                            <p v-if="form.errors.rooms_count" class="text-red-500 text-sm mt-1">{{ form.errors.rooms_count }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Adults</label>
                                <input v-model.number="form.adults" type="number" min="1" :class="inputClass">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Children</label>
                                <input v-model.number="form.children" type="number" min="0" :class="inputClass">
                            </div>
                            <p v-if="form.errors.adults" class="col-span-2 text-red-500 text-sm">{{ form.errors.adults }}</p>
                        </div>
                    </div>
                    <div v-if="nights > 0" class="mt-4 p-3 bg-amber-50 rounded-lg text-sm text-amber-800">
                        {{ nights }} night(s)<span v-if="estimatedTotal"> · current rate total €{{ estimatedTotal }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Guest</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">First name</label>
                            <input v-model="form.name" type="text" :class="inputClass">
                            <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Last name</label>
                            <input v-model="form.last_name" type="text" :class="inputClass">
                            <p v-if="form.errors.last_name" class="text-red-500 text-sm mt-1">{{ form.errors.last_name }}</p>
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
                            <label class="block text-sm font-medium text-slate-700 mb-1">Passport / ID</label>
                            <input v-model="form.passport_id" type="text" :class="inputClass">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Payment & notes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Total price (€)</label>
                            <input v-model="form.total_price" type="number" step="0.01" min="0" :class="inputClass">
                            <p class="text-xs text-slate-500 mt-1">Enter a different amount to override the calculated price.</p>
                            <p v-if="form.errors.total_price" class="text-red-500 text-sm mt-1">{{ form.errors.total_price }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Deposit (€)</label>
                            <input v-model="form.deposit_amount" type="number" step="0.01" min="0" :class="inputClass">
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
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Internal notes</label>
                            <textarea v-model="form.notes" rows="2" :class="inputClass"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Special requests</label>
                            <textarea v-model="form.special_requests" rows="2" :class="inputClass"></textarea>
                        </div>
                    </div>
                </div>

                <div v-if="canManage" class="flex justify-end">
                    <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors disabled:opacity-50">
                        <i class="bi bi-check-lg mr-2"></i> Save changes
                    </button>
                </div>
              </fieldset>
            </form>

            <!-- Status & actions -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-800">Status</h3>
                        <span :class="['px-2.5 py-1 text-xs font-medium rounded-full', statusColors[booking.status] || 'bg-slate-100 text-slate-700']">
                            {{ statusLabels[booking.status] || booking.status }}
                        </span>
                    </div>

                    <p v-if="!canManage" class="text-sm text-slate-500">
                        <i class="bi bi-eye mr-1"></i> View only: your role cannot change bookings.
                    </p>
                    <div v-else-if="allowedTransitions.length" class="space-y-2">
                        <button
                            v-for="status in allowedTransitions"
                            :key="status"
                            type="button"
                            :disabled="processing"
                            :class="['w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50', actions[status]?.classes]"
                            @click="runTransition(status)"
                        >
                            <i :class="['bi', actions[status]?.icon]"></i>
                            {{ actions[status]?.label || statusLabels[status] }}
                        </button>
                    </div>
                    <p v-else class="text-sm text-slate-500">No further status changes are possible.</p>

                    <p v-if="booking.status === 'cancelled'" class="text-xs text-slate-500 mt-3">
                        Re-activating checks that the rooms are still available.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-sm space-y-2">
                    <div class="flex justify-between"><span class="text-slate-500">Reference</span><span class="font-mono text-amber-600">{{ booking.booking_reference }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Room</span><span>{{ roomName(booking.room) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Guest language</span><span>{{ (booking.locale || 'en').toUpperCase() }}</span></div>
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
