<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import { groupLabel } from '@/Components/Admin/translationGroups.js';

const props = defineProps({
    groups: { type: Array, default: () => [] },
    locales: { type: Array, default: () => [] },
});

const form = useForm({
    group: '',
    key: '',
    values: Object.fromEntries(props.locales.map((locale) => [locale.code, ''])),
});

const submit = () => {
    form.post('/admin/translations');
};

const inputClass = 'w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500';
</script>

<template>
    <AdminLayout>
        <template #title>Add translation key</template>
        <template #actions>
            <Link href="/admin/translations" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
        </template>

        <div class="max-w-4xl">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <p class="text-sm text-slate-500 mb-6">
                    New keys are only shown on the website once a developer uses them in the code
                    (<code class="text-xs">t('group.key')</code>). To change existing texts, edit the key instead.
                </p>
                <form @submit.prevent="submit" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Section (group) *</label>
                            <input
                                v-model="form.group"
                                type="text"
                                list="translation-groups"
                                placeholder="e.g. nav, footer, home"
                                :class="[inputClass, form.errors.group ? 'border-red-500' : 'border-slate-300']"
                            >
                            <datalist id="translation-groups">
                                <option v-for="g in groups" :key="g" :value="g">{{ groupLabel(g) }}</option>
                            </datalist>
                            <p v-if="form.errors.group" class="mt-1 text-sm text-red-500">{{ form.errors.group }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Key *</label>
                            <input
                                v-model="form.key"
                                type="text"
                                placeholder="e.g. hero_title"
                                :class="[inputClass, form.errors.key ? 'border-red-500' : 'border-slate-300']"
                            >
                            <p v-if="form.errors.key" class="mt-1 text-sm text-red-500">{{ form.errors.key }}</p>
                        </div>
                    </div>

                    <div v-for="locale in locales" :key="locale.code">
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-1.5">
                            <span class="px-2 py-0.5 text-xs font-bold uppercase rounded bg-slate-800 text-white">{{ locale.code }}</span>
                            {{ locale.label }}
                            <span v-if="locale.code === 'en'" class="text-red-500">*</span>
                        </label>
                        <textarea
                            v-model="form.values[locale.code]"
                            rows="2"
                            :lang="locale.code"
                            :class="[inputClass, form.errors[`values.${locale.code}`] ? 'border-red-500' : 'border-slate-300']"
                        ></textarea>
                        <p v-if="form.errors[`values.${locale.code}`]" class="mt-1 text-sm text-red-500">{{ form.errors[`values.${locale.code}`] }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-200">
                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            <i class="bi bi-plus-lg"></i> Create
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
