<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import { groupLabel } from '@/Components/Admin/translationGroups.js';

const props = defineProps({
    translations: Object,
    groups: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
    locales: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const search = ref(props.filters?.search || '');
const group = ref(props.filters?.group || '');
const missing = ref(props.filters?.missing || '');

const applyFilters = () => {
    router.get(
        '/admin/translations',
        {
            search: search.value || undefined,
            group: group.value || undefined,
            missing: missing.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const resetFilters = () => {
    search.value = '';
    group.value = '';
    missing.value = '';
    applyFilters();
};

const syncTranslations = (overwrite = false) => {
    const message = overwrite
        ? 'Overwrite ALL translations with the defaults from the code? Your edits will be lost.'
        : 'Import missing default texts for all languages? Existing translations are not changed.';
    if (confirm(message)) {
        router.post('/admin/translations/sync', { overwrite });
    }
};

const deleteTranslation = (row) => {
    if (confirm(`Delete "${row.group}.${row.key}" in all languages? The default text from the code will be used.`)) {
        router.delete(`/admin/translations/${row.id}`, { preserveScroll: true });
    }
};

const percent = (code) => {
    const stat = props.stats?.[code];
    if (!stat?.total) return 0;
    return Math.round((stat.filled / stat.total) * 100);
};
</script>

<template>
    <AdminLayout>
        <template #title>Translations</template>
        <template #actions>
            <button
                @click="syncTranslations(false)"
                class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-2 mr-2"
                title="Import default texts from the website code for every language"
            >
                <i class="bi bi-arrow-repeat"></i>
                Sync defaults
            </button>
            <Link
                href="/admin/translations/create"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2"
            >
                <i class="bi bi-plus-lg"></i>
                Add key
            </Link>
        </template>

        <!-- Completeness per language -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
            <button
                v-for="locale in locales"
                :key="locale.code"
                type="button"
                @click="missing = missing === locale.code ? '' : locale.code; applyFilters()"
                :class="[
                    'bg-white rounded-xl border p-4 text-left transition-colors',
                    missing === locale.code ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200 hover:border-slate-300',
                ]"
                :title="`Show keys missing in ${locale.label}`"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase text-slate-500">{{ locale.code }}</span>
                    <span class="text-xs text-slate-400">{{ stats[locale.code]?.filled ?? 0 }}/{{ stats[locale.code]?.total ?? 0 }}</span>
                </div>
                <div class="font-medium text-slate-800 mt-1">{{ locale.label }}</div>
                <div class="h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                    <div
                        class="h-full rounded-full"
                        :class="percent(locale.code) === 100 ? 'bg-emerald-500' : 'bg-amber-400'"
                        :style="{ width: `${percent(locale.code)}%` }"
                    ></div>
                </div>
            </button>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
            <div class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Search</label>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Key or text in any language…"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        @keyup.enter="applyFilters"
                    >
                </div>
                <div class="w-56">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Section</label>
                    <select
                        v-model="group"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        @change="applyFilters"
                    >
                        <option value="">All sections</option>
                        <option v-for="g in groups" :key="g" :value="g">{{ groupLabel(g) }}</option>
                    </select>
                </div>
                <div class="w-52">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Missing translation</label>
                    <select
                        v-model="missing"
                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        @change="applyFilters"
                    >
                        <option value="">Show all</option>
                        <option value="any">Missing in any language</option>
                        <option v-for="locale in locales" :key="locale.code" :value="locale.code">Missing in {{ locale.label }}</option>
                    </select>
                </div>
                <button
                    @click="applyFilters"
                    class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors"
                >
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <button
                    v-if="search || group || missing"
                    @click="resetFilters"
                    class="px-3 py-2 text-sm text-slate-500 hover:text-slate-800"
                >
                    Reset
                </button>
            </div>
        </div>

        <!-- Table: one row per key, all languages -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider w-56">Key</th>
                            <th
                                v-for="locale in locales"
                                :key="locale.code"
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
                            >
                                {{ locale.code }}
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider w-24"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-if="!translations.data?.length">
                            <td :colspan="locales.length + 2" class="px-6 py-12 text-center text-slate-500">
                                <i class="bi bi-translate text-4xl mb-2 block text-slate-300"></i>
                                No translations found.
                                <span v-if="!search && !group && !missing">Click "Sync defaults" to import the website texts.</span>
                            </td>
                        </tr>
                        <tr v-for="row in translations.data" :key="`${row.group}.${row.key}`" class="hover:bg-slate-50 transition-colors align-top">
                            <td class="px-4 py-3">
                                <div class="text-[11px] text-slate-400">{{ groupLabel(row.group) }}</div>
                                <Link :href="`/admin/translations/${row.id}/edit`" class="font-mono text-sm text-slate-700 hover:text-amber-600 break-all">
                                    {{ row.key }}
                                </Link>
                            </td>
                            <td v-for="locale in locales" :key="locale.code" class="px-4 py-3 text-sm max-w-[14rem]">
                                <span v-if="row.values[locale.code]" class="text-slate-700 line-clamp-2" :title="row.values[locale.code]">
                                    {{ row.values[locale.code] }}
                                </span>
                                <span v-else class="inline-flex items-center gap-1 text-xs text-amber-600">
                                    <i class="bi bi-exclamation-circle"></i> missing
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <Link
                                    :href="`/admin/translations/${row.id}/edit`"
                                    class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors inline-block"
                                    title="Edit all languages"
                                >
                                    <i class="bi bi-pencil"></i>
                                </Link>
                                <button
                                    @click="deleteTranslation(row)"
                                    class="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Delete (all languages)"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="translations.last_page > 1" class="px-6 py-4 border-t border-slate-200 flex flex-wrap gap-3 items-center justify-between">
                <p class="text-sm text-slate-500">
                    Showing {{ translations.from }}–{{ translations.to }} of {{ translations.total }} keys
                </p>
                <div class="flex flex-wrap gap-1">
                    <Link
                        v-for="(link, index) in translations.links"
                        :key="index"
                        :href="link.url || '#'"
                        preserve-scroll
                        :class="[
                            'px-3 py-1 text-sm rounded',
                            link.active ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200',
                            !link.url ? 'opacity-50 pointer-events-none' : '',
                        ]"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>

        <p class="text-xs text-slate-400 mt-4">
            Empty languages use the default text from the website code (English if that language has none).
            <button type="button" class="underline hover:text-slate-600" @click="syncTranslations(true)">Reset everything to defaults…</button>
        </p>
    </AdminLayout>
</template>
