<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';

const props = defineProps({
    pages: { type: Array, default: () => [] },
    rooms: { type: Array, default: () => [] },
    news: { type: Array, default: () => [] },
    locales: { type: Array, default: () => [] },
    settingsUrl: { type: String, default: '/admin/settings?group=seo' },
    sitemapUrl: { type: String, default: '/sitemap.xml' },
    robotsUrl: { type: String, default: '/robots.txt' },
});

const tab = ref('pages');

const statusClass = {
    complete: 'bg-emerald-500 text-white',
    partial: 'bg-amber-400 text-white',
    missing: 'bg-slate-200 text-slate-500',
};
const statusTitle = {
    complete: 'Title and description set',
    partial: 'Only title or description set',
    missing: 'Not set — falls back to English / defaults',
};

const score = (row) => {
    const values = Object.values(row.locales || {});
    if (!values.length) return 0;
    return Math.round((values.filter((s) => s === 'complete').length / values.length) * 100);
};

const overall = computed(() => {
    const rows = props.pages;
    if (!rows.length) return 0;
    return Math.round(rows.reduce((sum, row) => sum + score(row), 0) / rows.length);
});
</script>

<template>
    <AdminLayout>
        <template #title>SEO</template>
        <template #actions>
            <a :href="sitemapUrl" target="_blank" rel="noopener" class="px-3 py-2 text-sm text-slate-600 hover:text-amber-600">
                <i class="bi bi-diagram-3"></i> sitemap.xml
            </a>
            <a :href="robotsUrl" target="_blank" rel="noopener" class="px-3 py-2 text-sm text-slate-600 hover:text-amber-600">
                <i class="bi bi-robot"></i> robots.txt
            </a>
            <Link :href="settingsUrl" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-2">
                <i class="bi bi-sliders"></i> Defaults & verification
            </Link>
        </template>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="text-sm text-slate-500">Pages fully translated (all languages)</div>
                <div class="text-3xl font-semibold text-slate-800 mt-1">{{ overall }}%</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5 md:col-span-2">
                <div class="text-sm font-medium text-slate-700 mb-2">Legend</div>
                <div class="flex flex-wrap gap-4 text-sm text-slate-600">
                    <span class="flex items-center gap-2"><span class="w-6 h-5 rounded text-[10px] font-bold flex items-center justify-center bg-emerald-500 text-white">EN</span> title + description</span>
                    <span class="flex items-center gap-2"><span class="w-6 h-5 rounded text-[10px] font-bold flex items-center justify-center bg-amber-400 text-white">EN</span> partly filled</span>
                    <span class="flex items-center gap-2"><span class="w-6 h-5 rounded text-[10px] font-bold flex items-center justify-center bg-slate-200 text-slate-500">EN</span> empty (English/default is used)</span>
                </div>
            </div>
        </div>

        <div class="flex gap-1 mb-4 border-b border-slate-200">
            <button
                v-for="t in [{ key: 'pages', label: 'Website pages', count: pages.length }, { key: 'rooms', label: 'Rooms', count: rooms.length }, { key: 'news', label: 'News articles', count: news.length }]"
                :key="t.key"
                type="button"
                @click="tab = t.key"
                :class="[
                    'px-4 py-2 text-sm font-medium border-b-2 -mb-px transition-colors',
                    tab === t.key ? 'border-amber-500 text-amber-700' : 'border-transparent text-slate-500 hover:text-slate-800',
                ]"
            >
                {{ t.label }} <span class="text-xs text-slate-400">({{ t.count }})</span>
            </button>
        </div>

        <div v-show="tab === 'pages'" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Page</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Languages</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Flags</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="row in pages" :key="row.slug" class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <Link :href="row.edit_url" class="font-medium text-slate-800 hover:text-amber-600">{{ row.label }}</Link>
                                <div class="text-xs text-slate-400 font-mono">{{ row.path }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex gap-1">
                                    <span
                                        v-for="locale in locales"
                                        :key="locale.code"
                                        :class="['w-7 h-6 rounded text-[10px] font-bold uppercase flex items-center justify-center', statusClass[row.locales[locale.code]]]"
                                        :title="`${locale.label}: ${statusTitle[row.locales[locale.code]]}`"
                                    >
                                        {{ locale.code }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-xs space-x-1 whitespace-nowrap">
                                <span v-if="row.noindex" class="px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200">noindex</span>
                                <span v-if="row.has_image" class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" title="Custom share image"><i class="bi bi-image"></i></span>
                                <span v-if="row.canonical_override" class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">canonical</span>
                                <span v-if="!row.exists" class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200" title="Using the built-in defaults until you save">defaults</span>
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <a :href="row.public_url" target="_blank" rel="noopener" class="p-2 text-slate-400 hover:text-slate-700" title="Open page"><i class="bi bi-box-arrow-up-right"></i></a>
                                <Link :href="row.edit_url" class="ml-1 px-3 py-1.5 text-sm rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">Edit SEO</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-for="list in [{ key: 'rooms', rows: rooms }, { key: 'news', rows: news }]" :key="list.key" v-show="tab === list.key" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div v-if="!list.rows.length" class="p-10 text-center text-slate-500">Nothing here yet.</div>
            <table v-else class="w-full">
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="row in list.rows" :key="row.id" class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-800">{{ row.label }}</td>
                        <td class="px-5 py-3">
                            <div class="flex gap-1">
                                <span
                                    v-for="locale in locales"
                                    :key="locale.code"
                                    :class="['w-7 h-6 rounded text-[10px] font-bold uppercase flex items-center justify-center', statusClass[row.locales[locale.code]]]"
                                    :title="`${locale.label}: ${statusTitle[row.locales[locale.code]]}`"
                                >
                                    {{ locale.code }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a :href="row.public_url" target="_blank" rel="noopener" class="p-2 text-slate-400 hover:text-slate-700"><i class="bi bi-box-arrow-up-right"></i></a>
                            <Link :href="row.edit_url" class="ml-1 px-3 py-1.5 text-sm rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">Edit (SEO tab)</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
