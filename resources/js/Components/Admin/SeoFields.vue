<script setup>
import { computed } from 'vue';
import LocaleInput from './LocaleInput.vue';
import ImagePicker from './ImagePicker.vue';
import { activeLocale } from './localeState.js';
import { FALLBACK_LOCALE } from './locales.js';

/**
 * Reusable SEO block. Bind the parent useForm() object:
 *   <SeoFields :form="form" />                          // rooms / news (title, description, keywords)
 *   <SeoFields :form="form" with-image with-robots />   // pages (adds OG image, noindex, canonical)
 * Expects form.meta_title / meta_description / meta_keywords as locale maps.
 */
const props = defineProps({
    form: { type: Object, required: true },
    withImage: { type: Boolean, default: false },
    withRobots: { type: Boolean, default: false },
    defaults: { type: Object, default: () => ({}) }, // { meta_title: {en..}, meta_description: {...}, image: url }
    publicUrl: { type: String, default: '' },
    siteName: { type: String, default: 'Alexandar Palace' },
});

const pick = (field) => {
    const own = props.form[field]?.[activeLocale.value];
    if (own && own.trim()) return own;
    const def = props.defaults?.[field]?.[activeLocale.value];
    if (def && def.trim()) return def;
    return props.form[field]?.[FALLBACK_LOCALE] || props.defaults?.[field]?.[FALLBACK_LOCALE] || '';
};

const defaultText = (field) => {
    const value = props.defaults?.[field];
    if (!value) return '';
    return typeof value === 'string' ? value : value[FALLBACK_LOCALE] || '';
};

const previewTitle = computed(() => {
    const title = pick('meta_title') || 'Page title';
    return title.includes(props.siteName) ? title : `${title} - ${props.siteName}`;
});
const previewDescription = computed(() => pick('meta_description') || 'Meta description…');
const previewUrl = computed(() => props.publicUrl || '/');
</script>

<template>
    <div class="space-y-2">
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 mb-4">
            <div class="text-[11px] uppercase tracking-wider text-slate-400 mb-1">
                Google preview · {{ activeLocale.toUpperCase() }}
            </div>
            <div class="text-xs text-emerald-700 truncate">{{ previewUrl }}</div>
            <div class="text-[#1a0dab] text-lg leading-snug truncate">{{ previewTitle }}</div>
            <div class="text-sm text-slate-600 line-clamp-2">{{ previewDescription }}</div>
        </div>

        <LocaleInput
            v-model="form.meta_title"
            name="meta_title"
            :placeholder="defaultText('meta_title')"
            :errors="form.errors"
            label="Meta title"
            :recommended="60"
            help="Shown as the browser tab / Google title. The site name is added automatically."
        />
        <LocaleInput
            v-model="form.meta_description"
            name="meta_description"
            :placeholder="defaultText('meta_description')"
            :errors="form.errors"
            label="Meta description"
            type="textarea"
            :rows="3"
            :recommended="160"
            help="1–2 sentences shown under the title in Google."
        />
        <LocaleInput
            v-model="form.meta_keywords"
            name="meta_keywords"
            :placeholder="defaultText('meta_keywords')"
            :errors="form.errors"
            label="Keywords"
            help="Comma separated (optional)."
        />

        <div v-if="withImage" class="pt-2">
            <ImagePicker
                v-model="form.meta_image"
                label="Social share image (Open Graph)"
                aspect="wide"
                :fallback-url="defaults?.image || ''"
                :error="form.errors?.meta_image"
                help="Recommended 1200×630 px. Empty = the page image or the site default is used."
            />
        </div>

        <div v-if="withRobots" class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Canonical URL (optional)</label>
                <input
                    type="text"
                    v-model="form.canonical_url"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                    :placeholder="publicUrl || 'https://…'"
                />
                <p class="text-xs text-slate-500 mt-1">Only set this to point search engines to a different URL.</p>
                <p v-if="form.errors?.canonical_url" class="text-xs text-red-600 mt-1">{{ form.errors.canonical_url }}</p>
            </div>
            <div class="flex items-start pt-6">
                <label class="flex items-start gap-2 cursor-pointer">
                    <input type="checkbox" v-model="form.noindex" class="mt-0.5 w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500" />
                    <span class="text-sm text-slate-700">
                        Hide from search engines (noindex)
                        <span class="block text-xs text-slate-500">Also removes the page from sitemap.xml.</span>
                    </span>
                </label>
            </div>
        </div>
    </div>
</template>
