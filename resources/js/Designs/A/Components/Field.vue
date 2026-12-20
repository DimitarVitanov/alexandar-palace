<script setup>
// Form field wrapper: label, the control (slot), hint and validation error.
//   <Field id="email" :label="t.email" :error="form.errors.email">
//       <input id="email" v-model="form.email" type="email" class="a-input" autocomplete="email" required>
//   </Field>
// Controls use the classes a-input, a-select (wrap a <select> in <div class="a-select">) and a-textarea.
defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    optional: { type: String, default: '' }, // e.g. "optional", shown after the label
    full: { type: Boolean, default: false }, // span both columns in an a-form-grid
});
</script>

<template>
    <div class="a-field" :class="{ 'has-error': error, 'a-field--full': full }">
        <label :for="id" class="a-field__label">{{ label }}<span v-if="optional" class="a-field__optional"> ({{ optional }})</span></label>
        <slot />
        <p v-if="hint && !error" class="a-field__hint">{{ hint }}</p>
        <p v-if="error" :id="`${id}-error`" class="a-field__error" role="alert">{{ error }}</p>
    </div>
</template>
