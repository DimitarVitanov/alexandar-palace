<script setup>
// Spam trap for public forms: hidden from visitors, but bots tend to fill it in.
// Submissions with a value are rejected by App\Http\Middleware\RejectHoneypot.
defineProps({ modelValue: { type: String, default: '' } });
defineEmits(['update:modelValue']);
</script>

<template>
    <div aria-hidden="true" style="position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden;">
        <label>Website
            <input type="text" name="website" tabindex="-1" autocomplete="off" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)">
        </label>
    </div>
</template>
