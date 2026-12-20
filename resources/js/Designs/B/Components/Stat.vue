<script setup>
// Big number + mono label, counting up when visible (numbers only; strings like "24/7" stay).
// Use inside <div class="b-stats" style="--cols: 4">.
//   <Stat :value="1500" :label="t('congress.persons_conferences')" />
//   <Stat value="24/7" :label="L.reception" />
import { computed } from 'vue';
import { vCount } from '../directives';

const props = defineProps({
    value: { type: [Number, String], required: true },
    suffix: { type: String, default: '' },
    label: { type: String, default: '' },
});
const numeric = computed(() => (typeof props.value === 'number' || /^\d+$/.test(String(props.value)) ? Number(props.value) : null));
</script>

<template>
    <div class="b-stat">
        <p class="b-stat__value"><span v-if="numeric !== null" v-count="numeric">{{ value }}</span><span v-else>{{ value }}</span><sup v-if="suffix">{{ suffix }}</sup></p>
        <p class="b-stat__label b-label">{{ label }}</p>
    </div>
</template>
