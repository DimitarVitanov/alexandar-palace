<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import SeoFields from '@/Components/Admin/SeoFields.vue';
import { localeMap } from '@/Components/Admin/locales.js';

const props = defineProps({
    page: { type: Object, required: true },
    defaults: { type: Object, default: () => ({}) },
    locales: { type: Array, default: () => [] },
});

const form = useForm({
    meta_title: localeMap(props.page.meta_title),
    meta_description: localeMap(props.page.meta_description),
    meta_keywords: localeMap(props.page.meta_keywords),
    meta_image: props.page.meta_image || '',
    canonical_url: props.page.canonical_url || '',
    noindex: !!props.page.noindex,
});

const submit = () => {
    form.put(`/admin/seo/${props.page.slug}`, { preserveScroll: true });
};
</script>

<template>
    <AdminLayout>
        <template #title>SEO · {{ page.label }}</template>
        <template #actions>
            <a :href="page.public_url" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-2 text-sm text-slate-600 hover:text-amber-600 mr-1">
                <i class="bi bi-box-arrow-up-right mr-1"></i> View page
            </a>
            <Link href="/admin/seo" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> All pages
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i> Save SEO
            </button>
        </template>

        <div class="max-w-3xl">
            <div v-if="!page.exists" class="mb-4 px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-800">
                This page currently uses the built-in default texts (shown as placeholders). Saving creates its SEO record.
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800">{{ page.label }}</h3>
                        <div class="text-xs font-mono text-slate-400">{{ page.public_url }}</div>
                    </div>
                    <Link v-if="page.content_edit_url" :href="page.content_edit_url" class="text-sm text-amber-600 hover:underline">
                        Edit page content <i class="bi bi-arrow-right"></i>
                    </Link>
                </div>

                <SeoFields :form="form" with-image with-robots :defaults="defaults" :public-url="page.public_url" />

                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
                    >
                        <i class="bi bi-check-lg"></i> Save SEO
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
