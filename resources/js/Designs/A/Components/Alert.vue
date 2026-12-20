<script setup>
// Inline notice: success (sent), error (validation), info (checking…), warning.
//   <Alert tone="success" :title="…">{{ $page.props.flash.success }}</Alert>
import Icon from './Icon.vue';

const props = defineProps({
    tone: { type: String, default: 'info' }, // success | error | info | warning
    title: { type: String, default: '' },
});
const icons = { success: 'check', error: 'close', info: 'clock', warning: 'calendar' };
</script>

<template>
    <div class="a-alert" :class="`a-alert--${tone}`" :role="tone === 'error' ? 'alert' : 'status'">
        <Icon :name="icons[tone] || 'check'" :size="20" :stroke="1.5" class="a-alert__icon" />
        <div>
            <p v-if="title" class="a-alert__title">{{ title }}</p>
            <div class="a-alert__body"><slot /></div>
        </div>
    </div>
</template>
