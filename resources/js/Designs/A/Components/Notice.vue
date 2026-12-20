<script setup>
// Inline message. tone: 'info' | 'success' | 'warn' | 'error'. Errors use role="alert".
// <Notice tone="error">{{ … }}</Notice>
defineProps({ tone: { type: String, default: 'info' } });
</script>

<template>
    <div class="a-notice" :class="tone !== 'info' ? `a-notice--${tone}` : null" :role="tone === 'error' || tone === 'warn' ? 'alert' : 'status'">
        <div><slot /></div>
    </div>
</template>
