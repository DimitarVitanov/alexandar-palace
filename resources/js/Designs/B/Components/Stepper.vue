<script setup>
// − value + counter for guests (v-model). Accessible as a labelled group.
const props = defineProps({
    modelValue: { type: Number, default: 0 },
    min: { type: Number, default: 0 },
    max: { type: Number, default: 10 },
    label: { type: String, required: true },
    id: { type: String, required: true },
});
const emit = defineEmits(['update:modelValue']);
const set = (v) => emit('update:modelValue', Math.min(props.max, Math.max(props.min, v)));
</script>

<template>
    <div class="b-field" role="group" :aria-labelledby="`${id}-label`">
        <span :id="`${id}-label`" class="b-field__label">{{ label }}</span>
        <div class="b-stepper">
            <button type="button" :aria-label="`− ${label}`" :disabled="modelValue <= min" @click="set(modelValue - 1)">−</button>
            <output aria-live="polite">{{ modelValue }}</output>
            <button type="button" :aria-label="`+ ${label}`" :disabled="modelValue >= max" @click="set(modelValue + 1)">+</button>
        </div>
    </div>
</template>
