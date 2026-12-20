<script setup>
// Deprecated: kept as a thin wrapper so older forms keep working.
// It now edits every configured locale (en, mk, sr, tr, sq) via LocaleInput.
import LocaleInput from './LocaleInput.vue';

defineProps({
    modelValue: { type: [Object, String, null], default: () => ({}) },
    label: String,
    name: String,
    type: { type: String, default: 'text' },
    required: { type: Boolean, default: false },
    placeholder: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <LocaleInput
        :model-value="modelValue"
        @update:model-value="emit('update:modelValue', $event)"
        :label="label"
        :name="name"
        :type="type"
        :required="required"
        :placeholder="placeholder"
    />
</template>
