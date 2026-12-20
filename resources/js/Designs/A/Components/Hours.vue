<script setup>
// Opening hours as a hairline ledger: days on the left, the time in serif numerals on the right.
// Rows without a time are skipped (an hour left empty in Admin → Settings hides the row).
//
// <Hours :items="[{ days: t('activities.monday_friday'), time: site.hours.spa_weekdays }]" />
import { computed } from 'vue';

const props = defineProps({
    items: { type: Array, default: () => [] },
});

const rows = computed(() => props.items.filter((item) => item?.time));
</script>

<template>
    <dl v-if="rows.length" class="a-hours">
        <div v-for="row in rows" :key="`${row.days}-${row.time}`" class="a-hours__row">
            <dt class="a-label">{{ row.days }}</dt>
            <dd class="a-num">{{ row.time }}</dd>
        </div>
    </dl>
</template>

<style scoped>
.a-hours { border-top: 1px solid var(--a-rule-strong); }
.a-hours__row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--a-rule); }
.a-hours__row dd { font-size: clamp(1.375rem, 1.2rem + .6vw, 1.75rem); line-height: 1.1; white-space: nowrap; }
</style>
