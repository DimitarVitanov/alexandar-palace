<script setup>
// Form field shell: label, the control (slot), validation error.
// Give the control id=`id`, class="b-input" and :aria-invalid / :aria-describedby="errorId" (exposed in the slot).
defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
    optional: { type: String, default: '' }, // e.g. "optional" (shown after the label)
    span: { type: Boolean, default: false }, // full row in a 2-column .b-form--2
});
</script>

<template>
    <div class="b-field" :class="{ 'b-span-2': span }">
        <label :for="id" class="b-field__label">{{ label }}<small v-if="optional"> ({{ optional }})</small></label>
        <slot :invalid="error ? 'true' : undefined" :error-id="error ? `${id}-error` : undefined" />
        <p v-if="error" :id="`${id}-error`" class="b-field__error">{{ error }}</p>
    </div>
</template>
