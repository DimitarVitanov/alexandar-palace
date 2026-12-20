<script setup>
import { useForm, Link, router } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import { groupLabel } from '@/Components/Admin/translationGroups.js';

const props = defineProps({
    translation: Object,
    defaults: { type: Object, default: () => ({}) },
    locales: { type: Array, default: () => [] },
    returnTo: { type: String, default: '/admin/translations' },
});

const form = useForm({
    values: Object.fromEntries(props.locales.map((locale) => [locale.code, props.translation.values?.[locale.code] ?? ''])),
    return_to: props.returnTo,
});

const submit = () => {
    form.put(`/admin/translations/${props.translation.id}`);
};

const useDefault = (code) => {
    form.values[code] = props.defaults?.[code] ?? '';
};

const isLong = (text) => (text || '').length > 80;

const destroy = () => {
    if (confirm(`Delete "${props.translation.group}.${props.translation.key}" in all languages?`)) {
        router.delete(`/admin/translations/${props.translation.id}`);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>Edit translation</template>
        <template #actions>
            <Link :href="returnTo" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i> Save all languages
            </button>
        </template>

        <div class="max-w-4xl">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-slate-100 text-slate-700">{{ groupLabel(translation.group) }}</span>
                    <span class="font-mono text-slate-600">{{ translation.group }}.{{ translation.key }}</span>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div v-for="locale in locales" :key="locale.code">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <span class="px-2 py-0.5 text-xs font-bold uppercase rounded bg-slate-800 text-white">{{ locale.code }}</span>
                                {{ locale.label }}
                                <span v-if="locale.code === 'en'" class="text-red-500">*</span>
                                <span v-if="!form.values[locale.code]" class="text-xs font-normal text-amber-600">
                                    missing — {{ defaults?.[locale.code] ? 'the default text is shown' : 'English is shown' }}
                                </span>
                            </label>
                            <button
                                v-if="defaults?.[locale.code] && defaults[locale.code] !== form.values[locale.code]"
                                type="button"
                                @click="useDefault(locale.code)"
                                class="text-xs text-amber-600 hover:underline"
                            >
                                Use default
                            </button>
                        </div>
                        <textarea
                            v-model="form.values[locale.code]"
                            :rows="isLong(form.values[locale.code] || defaults?.[locale.code]) ? 4 : 2"
                            :lang="locale.code"
                            :placeholder="defaults?.[locale.code] || ''"
                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            :class="form.errors[`values.${locale.code}`] ? 'border-red-500' : 'border-slate-300'"
                        ></textarea>
                        <p v-if="defaults?.[locale.code] && defaults[locale.code] !== form.values[locale.code]" class="text-xs text-slate-400 mt-1">
                            Default: {{ defaults[locale.code] }}
                        </p>
                        <p v-if="form.errors[`values.${locale.code}`]" class="mt-1 text-sm text-red-500">{{ form.errors[`values.${locale.code}`] }}</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-4 border-t border-slate-200">
                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            <i class="bi bi-check-lg"></i>
                            Save all languages
                        </button>
                        <button type="button" @click="destroy" class="text-sm text-red-600 hover:underline">
                            <i class="bi bi-trash"></i> Delete key
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
