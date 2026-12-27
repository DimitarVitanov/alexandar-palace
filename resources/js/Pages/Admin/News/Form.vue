<script setup>
import { ref, watch } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import LocaleInput from '@/Components/Admin/LocaleInput.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import SeoFields from '@/Components/Admin/SeoFields.vue';
import { localeMap } from '@/Components/Admin/locales.js';

const props = defineProps({
    news: { type: Object, default: null },
    categories: { type: Array, default: () => ['News', 'Events', 'Promotions', 'Announcements'] },
});

const isEdit = !!props.news;
const activeTab = ref('content');
const tabs = [
    { key: 'content', label: 'Content', icon: 'bi-file-text' },
    { key: 'seo', label: 'SEO', icon: 'bi-search' },
];

const form = useForm({
    slug: props.news?.slug || '',
    title: localeMap(props.news?.title),
    excerpt: localeMap(props.news?.excerpt),
    content: localeMap(props.news?.content),
    meta_title: localeMap(props.news?.meta_title),
    meta_description: localeMap(props.news?.meta_description),
    meta_keywords: localeMap(props.news?.meta_keywords),
    category: props.news?.category || '',
    featured_image: props.news?.featured_image || '',
    published_at: props.news?.published_at || new Date().toISOString().split('T')[0],
    is_active: props.news?.is_active ?? true,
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
            if (Object.keys(errors).some((key) => key.startsWith('meta_'))) activeTab.value = 'seo';
            else activeTab.value = 'content';
        },
    };
    if (isEdit) {
        form.put(`/admin/news/${props.news.id}`, options);
    } else {
        form.post('/admin/news', options);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit Article' : 'Create Article' }}</template>
        <template #actions>
            <a v-if="news?.public_url" :href="news.public_url" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-2 text-sm text-slate-600 hover:text-amber-600 mr-1">
                <i class="bi bi-box-arrow-up-right mr-1"></i> View
            </a>
            <Link href="/admin/news" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i>
                {{ isEdit ? 'Update Article' : 'Publish Article' }}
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
            </div>

            <form @submit.prevent="submit" class="flex-1 min-w-0 max-w-4xl space-y-6">
                <div v-show="activeTab === 'content'" class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Article Content</h3>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">URL Slug *</label>
                            <input
                                type="text"
                                v-model="form.slug"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 disabled:bg-slate-50"
                                required
                                :disabled="isEdit"
                                placeholder="article-title"
                            >
                            <p class="text-xs text-slate-500 mt-1">URL: /news/{{ form.slug || 'slug' }}</p>
                            <p v-if="form.errors.slug" class="text-xs text-red-600 mt-1">{{ form.errors.slug }}</p>
                        </div>

                        <LocaleInput v-model="form.title" name="title" :errors="form.errors" label="Title" required />
                        <LocaleInput v-model="form.excerpt" name="excerpt" :errors="form.errors" label="Excerpt / Summary" type="textarea" :rows="2" />
                        <LocaleInput v-model="form.content" name="content" :errors="form.errors" label="Full Content" type="textarea" :rows="10" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Publishing</h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                                <input
                                    v-model="form.category"
                                    list="news-categories"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="Select or type a category…"
                                >
                                <datalist id="news-categories">
                                    <option v-for="cat in categories" :key="cat" :value="cat" />
                                </datalist>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Publish Date</label>
                                <input
                                    type="date"
                                    v-model="form.published_at"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                >
                                <p class="text-xs text-slate-500 mt-1">Articles with a future date are hidden until that day.</p>
                            </div>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500"
                                >
                                <span class="text-sm text-slate-700">Published (visible on the website)</span>
                            </label>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Featured Image</h3>
                            <ImagePicker
                                v-model="form.featured_image"
                                placeholder="img/news/article.jpg"
                                :error="form.errors.featured_image"
                            />
                        </div>
                    </div>
                </div>

                <div v-show="activeTab === 'seo'" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">SEO</h3>
                    <p class="text-sm text-slate-500 mb-4">Empty fields fall back to the article title and excerpt.</p>
                    <SeoFields
                        :form="form"
                        :public-url="news?.public_url || `/news/${form.slug}`"
                        :defaults="{ meta_title: form.title, meta_description: form.excerpt }"
                    />
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
