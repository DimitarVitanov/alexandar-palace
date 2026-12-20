<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';

const props = defineProps({
    testimonial: { type: Object, default: null },
    nextSortOrder: { type: Number, default: 0 },
});

const isEdit = !!props.testimonial;

const form = useForm({
    name: props.testimonial?.name || '',
    location: props.testimonial?.location || '',
    photo: props.testimonial?.photo || '',
    comment: props.testimonial?.comment || '',
    rating: props.testimonial?.rating || 5,
    date: props.testimonial?.date || new Date().toISOString().split('T')[0],
    sort_order: props.testimonial?.sort_order ?? props.nextSortOrder,
    is_active: props.testimonial?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.put(`/admin/testimonials/${props.testimonial.id}`, { preserveScroll: true });
    } else {
        form.post('/admin/testimonials');
    }
};

const inputClass = 'w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500';
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit Testimonial' : 'Add Testimonial' }}</template>
        <template #actions>
            <Link href="/admin/testimonials" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i>
                {{ isEdit ? 'Update' : 'Add Testimonial' }}
            </button>
        </template>

        <div class="max-w-4xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Guest Photo</h3>
                        <ImagePicker
                            v-model="form.photo"
                            aspect="round"
                            placeholder="img/testimonials/guest.jpg"
                            :error="form.errors.photo"
                        />
                    </div>

                    <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Guest Information</h3>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
                                <input type="text" v-model="form.name" :class="inputClass" placeholder="John Smith" required>
                                <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                                <input type="text" v-model="form.location" :class="inputClass" placeholder="London, UK">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Rating</label>
                                <div class="flex items-center gap-1">
                                    <button
                                        v-for="star in 5"
                                        :key="star"
                                        type="button"
                                        @click="form.rating = star"
                                        class="text-2xl transition-colors"
                                        :aria-label="`${star} stars`"
                                    >
                                        <i :class="['bi', star <= form.rating ? 'bi-star-fill text-amber-400' : 'bi-star text-slate-300']"></i>
                                    </button>
                                </div>
                                <p v-if="form.errors.rating" class="text-xs text-red-600 mt-1">{{ form.errors.rating }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Date</label>
                                <input type="date" v-model="form.date" :class="inputClass">
                                <p v-if="form.errors.date" class="text-xs text-red-600 mt-1">{{ form.errors.date }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Sort order</label>
                                <input type="number" min="0" v-model.number="form.sort_order" :class="inputClass">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">Testimonial</h3>
                    <p class="text-xs text-slate-500 mb-4">Shown exactly as written (guest quotes are not translated).</p>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Comment *</label>
                        <textarea
                            v-model="form.comment"
                            :class="inputClass"
                            rows="4"
                            placeholder="What did the guest say about their experience?"
                            required
                        ></textarea>
                        <p v-if="form.errors.comment" class="text-xs text-red-600 mt-1">{{ form.errors.comment }}</p>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            v-model="form.is_active"
                            class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500"
                        >
                        <span class="text-sm text-slate-700">Show on website</span>
                    </label>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
