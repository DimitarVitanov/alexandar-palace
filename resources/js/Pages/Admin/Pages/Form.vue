<script setup>
import { ref, watch } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import LocaleInput from '@/Components/Admin/LocaleInput.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import SeoFields from '@/Components/Admin/SeoFields.vue';
import { localeMap } from '@/Components/Admin/locales.js';

const props = defineProps({
    page: { type: Object, default: null },
});

const isEdit = !!props.page;
const activeTab = ref('content');

const tabs = [
    { key: 'content', label: 'Content', icon: 'bi-file-text' },
    { key: 'seo', label: 'SEO', icon: 'bi-search' },
];

const form = useForm({
    slug: props.page?.slug || '',
    title: localeMap(props.page?.title),
    content: localeMap(props.page?.content),
    meta_title: localeMap(props.page?.meta_title),
    meta_description: localeMap(props.page?.meta_description),
    meta_keywords: localeMap(props.page?.meta_keywords),
    meta_image: props.page?.meta_image || '',
    canonical_url: props.page?.canonical_url || '',
    noindex: props.page?.noindex ?? false,
    featured_image: props.page?.featured_image || '',
    is_active: props.page?.is_active ?? true,
});

const slugify = (text) =>
    (text || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)/g, '');

watch(
    () => form.title.en,
    (title) => {
        if (!isEdit) form.slug = slugify(title);
    },
);

const submit = () => {
    const options = {
        preserveScroll: true,
        onError: (errors) => {
            activeTab.value = Object.keys(errors).some((key) => key.startsWith('meta_') || key === 'canonical_url') ? 'seo' : 'content';
        },
    };
    if (isEdit) {
        form.put(`/admin/pages/${props.page.slug}`, options);
    } else {
        form.post('/admin/pages', options);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit Page' : 'Create Page' }}</template>
        <template #actions>
            <a v-if="page?.public_url" :href="page.public_url" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-2 text-sm text-slate-600 hover:text-amber-600 mr-1">
                <i class="bi bi-box-arrow-up-right mr-1"></i> View
            </a>
            <Link href="/admin/pages" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i>
                {{ isEdit ? 'Update Page' : 'Create Page' }}
            </button>
        </template>

        <div class="flex flex-col lg:flex-row gap-6">
            <div class="lg:w-56 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden lg:sticky lg:top-6">
                    <nav class="admin-tabs p-2">
                        <button
                            v-for="tab in tabs"
                            :key="tab.key"
                            type="button"
                            @click="activeTab = tab.key"
                            :class="[
                                'w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-colors',
                                activeTab === tab.key ? 'bg-amber-50 text-amber-700' : 'text-slate-600 hover:bg-slate-50',
                            ]"
                        >
                            <i :class="['bi', tab.icon]"></i>
                            <span class="font-medium">{{ tab.label }}</span>
                        </button>
                    </nav>
                </div>
                <p v-if="page?.is_system" class="text-xs text-slate-500 mt-3 px-1">
                    <i class="bi bi-lock"></i> This page is a fixed website route. Its URL cannot change and it cannot be deleted.
                </p>
            </div>

            <form @submit.prevent="submit" class="flex-1 max-w-3xl space-y-6">
                <div v-show="activeTab === 'content'" class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Page Information</h3>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">URL Slug *</label>
                            <input
                                type="text"
                                v-model="form.slug"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 disabled:bg-slate-50"
                                required
                                :disabled="isEdit"
                                placeholder="page-url"
                            >
                            <p class="text-xs text-slate-500 mt-1">URL: /{{ form.slug || 'slug' }}</p>
                            <p v-if="form.errors.slug" class="text-xs text-red-600 mt-1">{{ form.errors.slug }}</p>
                        </div>

                        <LocaleInput v-model="form.title" name="title" :errors="form.errors" label="Page Title" required />
                        <LocaleInput v-model="form.content" name="content" :errors="form.errors" label="Page Content" type="textarea" :rows="8" />
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Settings</h3>

                        <ImagePicker
                            v-model="form.featured_image"
                            label="Featured / hero image"
                            placeholder="img/pages/about.jpg"
                            :error="form.errors.featured_image"
                        />

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                v-model="form.is_active"
                                class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500"
                            >
                            <span class="text-sm text-slate-700">Page is active (visible on website)</span>
                        </label>
                    </div>
                </div>

                <div v-show="activeTab === 'seo'" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">SEO</h3>
                    <p class="text-sm text-slate-500 mb-4">
                        Search engine & social sharing settings for this page. Also editable in the
                        <Link href="/admin/seo" class="text-amber-600 hover:underline">SEO</Link> section.
                    </p>
                    <SeoFields :form="form" with-image with-robots :public-url="page?.public_url || `/${form.slug}`" />
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
