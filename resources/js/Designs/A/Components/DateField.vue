<script setup>
// A date shown the editorial way ("Fri 26 Dec") with the native date picker laid over it:
// mouse/touch open the browser's own calendar, keyboard users get the native field visible.
// No date library. v-model is a YYYY-MM-DD string.
//
// <DateField id="check_in" v-model="checkIn" :label="ml(S.arrival)" :min="todayISO()" />
import { computed, ref } from 'vue';
import { useLocale } from '@/composables/useLocale';
import { formatDay } from '../lib/format';
import { S } from '../lib/strings';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    modelValue: { type: String, default: '' },
    min: { type: String, default: '' },
    max: { type: String, default: '' },
    required: { type: Boolean, default: false },
    invalid: { type: Boolean, default: false },
    describedby: { type: String, default: null },
});
const emit = defineEmits(['update:modelValue']);

const { locale, ml } = useLocale();
const display = computed(() => (props.modelValue ? formatDay(props.modelValue, locale.value) : ml(S.addDate)));

// Keyboard focus shows the native field (its segments can't be typed into blind)
const keyboard = ref(false);
let pointer = false;
const onPointer = () => {
    pointer = true;
};
const onFocus = () => {
    keyboard.value = !pointer;
    pointer = false;
};
const onBlur = () => {
    keyboard.value = false;
};
const openPicker = (event) => {
    try {
        event.target.showPicker?.();
    } catch {
        /* not allowed (e.g. cross-origin frames): the native field still works */
    }
};
const onKey = (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openPicker(event);
    }
};
</script>

<template>
    <div class="a-date" :class="{ 'is-kbd': keyboard }">
        <label :for="id" class="a-field__label">{{ label }}</label>
        <span class="a-date__value" :class="{ 'is-empty': !modelValue }" aria-hidden="true">{{ display }}</span>
        <input
            :id="id"
            type="date"
            :value="modelValue"
            :min="min || null"
            :max="max || null"
            :required="required"
            :aria-invalid="invalid ? 'true' : null"
            :aria-describedby="describedby"
            @pointerdown="onPointer"
            @focus="onFocus"
            @blur="onBlur"
            @click="openPicker"
            @keydown="onKey"
            @input="emit('update:modelValue', $event.target.value)"
            @change="emit('update:modelValue', $event.target.value)"
        >
    </div>
</template>
