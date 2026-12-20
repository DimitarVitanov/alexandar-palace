<script setup>
import { computed, ref, watch } from 'vue';
import { LOCALES, FALLBACK_LOCALE, localeMap } from './locales.js';
import { activeLocale } from './localeState.js';

/**
 * Multi-locale text field (en, mk, sr, tr, sq) with language tabs.
 *
 * v-model is a map: { en: '', mk: '', sr: '', tr: '', sq: '' }.
 * Empty languages fall back to English on the public site.
 * Pass `name` + `errors` (form.errors) to show validation messages like "title.en".
 */
const props = defineProps({
    modelValue: { type: [Object, String, null], default: () => ({}) },
    label: { type: String, default: '' },
    name: { type: String, default: '' },
    type: { type: String, default: 'text' }, // text | textarea
    rows: { type: Number, default: 4 },
    required: { type: Boolean, default: false },
    placeholder: { type: String, default: '' },
    help: { type: String, default: '' },
    recommended: { type: Number, default: 0 }, // e.g. 60 for meta titles -> shows a counter
    errors: { type: Object, default: () => ({}) },
    syncTabs: { type: Boolean, default: true },
});

const emit = defineEmits(['update:modelValue']);

const localTab = ref(FALLBACK_LOCALE);
const current = computed({
    get: () => (props.syncTabs ? activeLocale.value : localTab.value),
    set: (code) => {
        if (props.syncTabs) activeLocale.value = code;
        else localTab.value = code;
    },
});

const values = computed(() => localeMap(props.modelValue));
const value = computed(() => values.value[current.value] ?? '');
const fallbackText = computed(() => values.value[FALLBACK_LOCALE] ?? '');

const isFilled = (code) => typeof values.value[code] === 'string' && values.value[code].trim() !== '';
const errorFor = (code) => props.errors?.[`${props.name}.${code}`] || null;
const fieldError = computed(() => props.errors?.[props.name] || errorFor(current.value));
const filledCount = computed(() => LOCALES.filter((l) => isFilled(l.code)).length);

const update = (text) => {
    emit('update:modelValue', { ...values.value, [current.value]: text });
};

const copyFromEnglish = () => update(fallbackText.value);

// If the model arrives as a plain string (legacy), normalise it once.
watch(
    () => props.modelValue,
    (val) => {
        if (typeof val === 'string' || val === null || val === undefined) {
            emit('update:modelValue', localeMap(val ?? ''));
        }
    },
    { immediate: true },
);

const inputClass =
    'w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors';
</script>

<template>
    <div class="mb-4 locale-input">
        <div class="flex flex-wrap items-end justify-between gap-2 mb-1.5">
            <label v-if="label" class="block text-sm font-medium text-slate-700">
                {{ label }}<span v-if="required" class="text-red-500"> *</span>
                <span class="ml-1 text-xs font-normal text-slate-400">{{ filledCount }}/{{ LOCALES.length }}</span>
            </label>
            <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5" role="tablist">
                <button
                    v-for="locale in LOCALES"
                    :key="locale.code"
                    type="button"
                    role="tab"
                    :aria-selected="current === locale.code"
                    :title="`${locale.label}${isFilled(locale.code) ? '' : ' — empty, English is shown'}`"
                    @click="current = locale.code"
                    :class="[
                        'relative px-2 py-1 text-[11px] font-semibold uppercase rounded-md transition-colors flex items-center gap-1',
                        current === locale.code ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800',
                        errorFor(locale.code) ? 'text-red-600' : '',
                    ]"
                >
                    {{ locale.code }}
                    <span
                        :class="[
                            'inline-block w-1.5 h-1.5 rounded-full',
                            errorFor(locale.code) ? 'bg-red-500' : isFilled(locale.code) ? 'bg-emerald-500' : 'bg-slate-300',
                        ]"
                    ></span>
                </button>
            </div>
        </div>

        <input
            v-if="type !== 'textarea'"
            type="text"
            :value="value"
            @input="update($event.target.value)"
            :class="[inputClass, fieldError ? 'border-red-400' : 'border-slate-300']"
            :required="required && current === FALLBACK_LOCALE"
            :placeholder="current !== FALLBACK_LOCALE && fallbackText ? fallbackText : placeholder"
            :lang="current"
        />
        <textarea
            v-else
            :value="value"
            @input="update($event.target.value)"
            :class="[inputClass, fieldError ? 'border-red-400' : 'border-slate-300']"
            :rows="rows"
            :required="required && current === FALLBACK_LOCALE"
            :placeholder="current !== FALLBACK_LOCALE && fallbackText ? fallbackText : placeholder"
            :lang="current"
        ></textarea>

        <div class="flex flex-wrap items-center justify-between gap-2 mt-1">
            <p class="text-xs text-slate-500">
                <template v-if="current !== FALLBACK_LOCALE && !isFilled(current)">
                    <i class="bi bi-info-circle"></i> Empty — the English text is shown for this language.
                    <button v-if="fallbackText" type="button" class="text-amber-600 hover:underline ml-1" @click="copyFromEnglish">
                        Copy English
                    </button>
                </template>
                <template v-else-if="help">{{ help }}</template>
            </p>
            <span
                v-if="recommended"
                :class="['text-xs tabular-nums', value.length > recommended ? 'text-amber-600' : 'text-slate-400']"
            >
                {{ value.length }} / {{ recommended }}
            </span>
        </div>
        <p v-if="fieldError" class="text-xs text-red-600 mt-1">{{ fieldError }}</p>
    </div>
</template>
