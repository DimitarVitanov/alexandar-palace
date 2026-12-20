<script setup>
// Form field wrapper: mono label, the control (default slot), hint and error.
// Give the control class="b-input", the same :id as `for`, and :aria-invalid / :aria-describedby
// from the slot props so errors are announced.
//   <Field id="email" :label="t('contact.email')" :error="form.errors.email" v-slot="f">
//       <input id="email" v-model="form.email" type="email" class="b-input" v-bind="f.attrs" required>
//   </Field>
import { computed } from 'vue';
import Icon from './Icon.vue';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, default: '' },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    optional: { type: String, default: '' },     // e.g. "(optional)" text
    span: { type: Boolean, default: false },     // span the full row in .b-form__row grids
});

const attrs = computed(() => ({
    'aria-invalid': props.error ? 'true' : undefined,
    'aria-describedby': [props.hint && `${props.id}-hint`, props.error && `${props.id}-error`].filter(Boolean).join(' ') || undefined,
}));
</script>

<template>
    <div class="b-field" :style="span ? { gridColumn: '1 / -1' } : null">
        <label v-if="label" class="b-field__label" :for="id">
            <span>{{ label }}</span>
            <span v-if="optional" class="b-field__opt">{{ optional }}</span>
        </label>
        <slot :attrs="attrs" />
        <p v-if="hint" :id="`${id}-hint`" class="b-field__hint">{{ hint }}</p>
        <p v-if="error" :id="`${id}-error`" class="b-field__error" role="alert"><Icon name="alert" />{{ error }}</p>
    </div>
</template>
