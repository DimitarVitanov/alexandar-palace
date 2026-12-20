<script setup>
// − value + counter for guests / rooms.  <Stepper id="adults" v-model="adults" :label="…" :min="1" :max="10" />
import Icon from './Icon.vue';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    modelValue: { type: Number, default: 0 },
    min: { type: Number, default: 0 },
    max: { type: Number, default: 10 },
    invalid: { type: Boolean, default: false },
});
const emit = defineEmits(['update:modelValue']);

const set = (value) => emit('update:modelValue', Math.min(props.max, Math.max(props.min, value)));
</script>

<template>
    <div class="a-stepper" role="group" :aria-labelledby="`${id}-label`">
        <span :id="`${id}-label`" class="a-field__label">{{ label }}</span>
        <div class="a-stepper__ctrl">
            <button type="button" class="a-stepper__btn" :aria-label="`− ${label}`" :aria-controls="id" :disabled="modelValue <= min" @click="set(modelValue - 1)">
                <Icon name="minus" />
            </button>
            <output :id="id" class="a-stepper__value" :class="{ 'a-field__error': invalid }" aria-live="polite">{{ modelValue }}</output>
            <button type="button" class="a-stepper__btn" :aria-label="`+ ${label}`" :aria-controls="id" :disabled="modelValue >= max" @click="set(modelValue + 1)">
                <Icon name="plus" />
            </button>
        </div>
    </div>
</template>
