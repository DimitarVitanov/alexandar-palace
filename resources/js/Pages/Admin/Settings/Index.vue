<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';
import LocaleInput from '@/Components/Admin/LocaleInput.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';

const props = defineProps({
    groups: { type: Array, default: () => [] },
    locales: { type: Array, default: () => [] },
});


const form = useForm({
    settings: Object.fromEntries(
        props.groups.flatMap((group) => group.settings).map((setting) => [setting.key, setting.value]),
    ),
});

const initialGroup = (() => {
    const requested = new URLSearchParams(window.location.search).get('group');
    if (requested && props.groups.some((g) => g.key === requested)) return requested;
    return props.groups[0]?.key || 'general';
})();
const activeGroup = ref(initialGroup);
const active = computed(() => props.groups.find((group) => group.key === activeGroup.value));

const isTranslatable = (type) => ['translatable', 'translatable_textarea', 'bilingual'].includes(type);
const inputType = (type) => ({ email: 'email', url: 'url', tel: 'tel', number: 'number', time: 'time' })[type] || 'text';
const errorFor = (key) => form.errors[`settings.${key}`];
const groupHasErrors = (group) =>
    group.settings.some((setting) => Object.keys(form.errors).some((err) => err === `settings.${setting.key}` || err.startsWith(`settings.${setting.key}.`)));

const submit = () => {
    form.put('/admin/settings', {
        preserveScroll: true,
        onError: () => {
            const firstBad = props.groups.find((group) => groupHasErrors(group));
            if (firstBad) activeGroup.value = firstBad.key;
        },
    });
};

const fieldClass = 'w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500';
</script>

<template>
    <AdminLayout>
        <template #title>Site settings & contacts</template>
        <template #actions>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
            >
                <i class="bi bi-check-lg"></i>
                {{ form.processing ? 'Saving…' : 'Save settings' }}
            </button>
        </template>

        <div class="flex flex-col lg:flex-row gap-6">
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden lg:sticky lg:top-6">
                    <nav class="admin-tabs p-2">
                        <button
                            v-for="group in groups"
                            :key="group.key"
                            type="button"
                            @click="activeGroup = group.key"
                            :class="[
                                'w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-left transition-colors',
                                activeGroup === group.key ? 'bg-amber-50 text-amber-700' : 'text-slate-600 hover:bg-slate-50',
                            ]"
                        >
                            <i :class="['bi', group.icon]"></i>
                            <span class="font-medium">{{ group.label }}</span>
                            <i v-if="groupHasErrors(group)" class="bi bi-exclamation-circle-fill text-red-500 ml-auto"></i>
                            <span v-else class="ml-auto text-xs bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded">{{ group.settings.length }}</span>
                        </button>
                    </nav>
                </div>
            </div>

            <div class="flex-1 min-w-0">
                <form v-if="active" @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <i :class="['bi', active.icon, 'text-amber-500']"></i>
                            {{ active.label }}
                        </h2>
                        <p v-if="active.description" class="text-sm text-slate-500 mt-1">{{ active.description }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                        <div
                            v-for="setting in active.settings"
                            :key="setting.key"
                            :class="[
                                isTranslatable(setting.type) || ['textarea', 'image', 'url'].includes(setting.type) ? 'md:col-span-2' : '',
                            ]"
                        >
                            <LocaleInput
                                v-if="isTranslatable(setting.type)"
                                v-model="form.settings[setting.key]"
                                :name="`settings.${setting.key}`"
                                :errors="form.errors"
                                :label="setting.label"
                                :type="setting.type === 'translatable_textarea' ? 'textarea' : 'text'"
                                :rows="3"
                                :help="setting.description || ''"
                            />

                            <ImagePicker
                                v-else-if="setting.type === 'image'"
                                v-model="form.settings[setting.key]"
                                :label="setting.label"
                                :help="setting.description || ''"
                                :error="errorFor(setting.key)"
                                :aspect="setting.key === 'og_image' ? 'wide' : 'video'"
                            />

                            <div v-else-if="setting.type === 'boolean'" class="mb-4 pt-2">
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        v-model="form.settings[setting.key]"
                                        class="mt-0.5 w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500"
                                    />
                                    <span>
                                        <span class="text-sm font-medium text-slate-700">{{ setting.label }}</span>
                                        <span v-if="setting.description" class="block text-xs text-slate-500">{{ setting.description }}</span>
                                    </span>
                                </label>
                            </div>

                            <div v-else class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-1">{{ setting.label }}</label>
                                <select
                                    v-if="setting.type === 'select'"
                                    v-model="form.settings[setting.key]"
                                    :class="fieldClass"
                                >
                                    <option v-for="(optionLabel, optionValue) in setting.options || {}" :key="optionValue" :value="optionValue">
                                        {{ optionLabel }}
                                    </option>
                                </select>
                                <textarea
                                    v-else-if="setting.type === 'textarea'"
                                    v-model="form.settings[setting.key]"
                                    :class="fieldClass"
                                    rows="3"
                                ></textarea>
                                <input
                                    v-else
                                    :type="inputType(setting.type)"
                                    v-model="form.settings[setting.key]"
                                    :class="fieldClass"
                                />
                                <p v-if="setting.description" class="text-xs text-slate-500 mt-1">{{ setting.description }}</p>
                                <a
                                    v-if="setting.type === 'url' && form.settings[setting.key]"
                                    :href="form.settings[setting.key]"
                                    target="_blank"
                                    rel="noopener"
                                    class="text-xs text-amber-600 hover:underline mt-1 inline-block"
                                >Open link <i class="bi bi-box-arrow-up-right"></i></a>
                                <p v-if="errorFor(setting.key)" class="text-xs text-red-600 mt-1">{{ errorFor(setting.key) }}</p>
                            </div>
                        </div>
                    </div>

                    <div v-if="active.key === 'contact' && form.settings.map_embed_url" class="mt-4">
                        <p class="text-sm font-medium text-slate-700 mb-2">Map preview</p>
                        <iframe
                            :src="form.settings.map_embed_url"
                            class="w-full h-64 rounded-lg border border-slate-200"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2 disabled:opacity-60"
                        >
                            <i class="bi bi-check-lg"></i> Save settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
