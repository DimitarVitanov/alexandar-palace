<script setup>
// Label + control + error. The control goes in the slot (so v-model stays on the real element):
//
// <Field id="email" :label="t('contact.email')" :error="form.errors.email">
//     <input id="email" v-model="form.email" class="a-input" type="email" autocomplete="email"
//            required :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'email-error' : null">
// </Field>
//
// Props: id (of the control), label, error, hint, optional (adds "(optional)").
import { useLocale } from '@/composables/useLocale';

defineProps({
    id: { type: String, required: true },
    label: { type: String, default: '' },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    optional: { type: Boolean, default: false },
});

const { ml } = useLocale();
const optionalText = () => ml({ en: 'optional', mk: 'опционално', sr: 'opciono', tr: 'isteğe bağlı', sq: 'opsionale' });
</script>

<template>
    <div class="a-field">
        <label :for="id" class="a-field__label">{{ label }}<em v-if="optional"> ({{ optionalText() }})</em></label>
        <slot />
        <p v-if="hint && !error" :id="`${id}-hint`" class="a-field__hint">{{ hint }}</p>
        <p v-if="error" :id="`${id}-error`" class="a-field__error" role="alert">{{ error }}</p>
    </div>
</template>
