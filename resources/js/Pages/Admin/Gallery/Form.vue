<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import LocaleInput from '@/Components/Admin/LocaleInput.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import { localeMap } from '@/Components/Admin/locales.js';

const props = defineProps({
    item: { type: Object, default: null },
    categories: { type: Array, default: () => ['Rooms', 'Restaurant', 'Spa', 'Pool', 'Exterior', 'Events'] },
    nextSortOrder: { type: Number, default: 0 },
});

const isEdit = !!props.item;

const form = useForm({
    category: props.item?.category || '',
    image: props.item?.image || '',
    title: localeMap(props.item?.title),
    description: localeMap(props.item?.description),
    sort_order: props.item?.sort_order ?? props.nextSortOrder,
    is_active: props.item?.is_active ?? true,
});

const submit = () => {
    if (isEdit) {
        form.put(`/admin/gallery/${props.item.id}`, { preserveScroll: true });
    } else {
        form.post('/admin/gallery');
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit Gallery Item' : 'Add Gallery Item' }}</template>
        <template #actions>
            <Link href="/admin/gallery" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i>
                {{ isEdit ? 'Update Item' : 'Add Item' }}
            </button>
        </template>

        <div class="max-w-4xl">
            <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Image</h3>
                    <ImagePicker
                        v-model="form.image"
                        required
                        placeholder="img/gallery/photo.jpg"
                        :error="form.errors.image"
                    />
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">Details</h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                        <input
                            v-model="form.category"
                            list="gallery-categories"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            placeholder="Select or type a category…"
                        >
                        <datalist id="gallery-categories">
                            <option v-for="cat in categories" :key="cat" :value="cat" />
                        </datalist>
                    </div>

                    <LocaleInput v-model="form.title" name="title" :errors="form.errors" label="Title (optional)" />
                    <LocaleInput v-model="form.description" name="description" :errors="form.errors" label="Description (optional)" type="textarea" :rows="2" />

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Sort Order</label>
                            <input
                                type="number"
                                min="0"
                                v-model.number="form.sort_order"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            >
                            <p v-if="form.errors.sort_order" class="text-xs text-red-600 mt-1">{{ form.errors.sort_order }}</p>
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500"
                                >
                                <span class="text-sm text-slate-700">Active</span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
