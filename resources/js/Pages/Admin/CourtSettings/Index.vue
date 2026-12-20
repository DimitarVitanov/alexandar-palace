<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';

defineProps({
    courts: { type: Array, default: () => [] },
    courtTypes: { type: Array, default: () => [] },
});

const typeLabels = { tennis: 'Tennis', basketball: 'Basketball', football: 'Football' };
const typeIcons = { tennis: 'bi-circle', basketball: 'bi-dribbble', football: 'bi-hexagon' };
const typeColors = {
    tennis: 'from-green-400 to-emerald-500',
    basketball: 'from-orange-400 to-amber-500',
    football: 'from-lime-500 to-green-600',
};

const destroy = (court) => {
    if (confirm(`Delete "${court.display_name}"? Courts with upcoming bookings cannot be deleted - deactivate them instead.`)) {
        router.delete(`/admin/court-settings/${court.id}`, { preserveScroll: true });
    }
};

const toggleActive = (court) => {
    router.put(`/admin/court-settings/${court.id}`, { ...court, is_active: !court.is_active }, { preserveScroll: true });
};

const formatPrice = (value) => `${Number(value).toLocaleString('de-DE')} MKD`;

const priceSummary = (court) => (court.price_options || []).map((option) => {
    const prices = option.bands.map((band) => Number(band.price));
    const min = Math.min(...prices);
    const max = Math.max(...prices);
    const label = option.label?.en || option.key;
    return `${label}: ${min === max ? formatPrice(min) : `${formatPrice(min)}–${formatPrice(max)}`}/h`;
});

const slotSummary = (court) => {
    const slots = court.available_slots || [];
    if (!slots.length) return 'No slots';
    return `${slots[0]}–${slots[slots.length - 1]} · ${slots.length} × ${court.slot_duration} min`;
};
</script>

<template>
    <AdminLayout>
        <template #title>Courts & Pricing</template>
        <template #actions>
            <Link href="/admin/tennis-court-bookings/calendar" class="btn-secondary mr-2">
                <i class="bi bi-calendar3 mr-2"></i> Court Calendar
            </Link>
            <Link href="/admin/court-settings/create" class="btn-primary">
                <i class="bi bi-plus-lg mr-2"></i> Add Court
            </Link>
        </template>

        <p class="text-sm text-slate-500 mb-4">
            These courts, time slots and prices are what guests can book on the public Activities page.
        </p>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Court</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Time slots</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Prices</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Capacity</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Blocked</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Upcoming</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-if="!courts.length">
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                <i class="bi bi-trophy text-4xl mb-2 block text-slate-300"></i>
                                No courts yet. Add one to start taking bookings.
                            </td>
                        </tr>
                        <tr v-for="court in courts" :key="court.id" class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div :class="['w-12 h-12 bg-gradient-to-br rounded-lg flex items-center justify-center text-white', typeColors[court.court_type] || 'from-slate-400 to-slate-500']">
                                        <i :class="['bi text-xl', typeIcons[court.court_type] || 'bi-trophy']"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-slate-800">{{ court.display_name }}</div>
                                        <div class="text-sm text-slate-500">{{ typeLabels[court.court_type] || court.court_type }} #{{ court.court_number }} · max {{ court.max_players }} players</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">{{ slotSummary(court) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <div v-for="line in priceSummary(court)" :key="line">{{ line }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-sm font-medium rounded-full">{{ court.capacity }}</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-slate-600">{{ (court.blocked_dates || []).length }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-sm font-medium rounded-full">{{ court.upcoming_bookings_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    type="button"
                                    :class="['px-2.5 py-1 text-xs font-medium rounded-full', court.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700']"
                                    :title="court.is_active ? 'Click to hide from the website' : 'Click to show on the website'"
                                    @click="toggleActive(court)"
                                >
                                    {{ court.is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/admin/court-settings/${court.id}/edit`" class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </Link>
                                    <button class="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete" @click="destroy(court)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
