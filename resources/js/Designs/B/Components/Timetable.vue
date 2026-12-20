<script setup>
// Opening hours as a mono timetable: label · "06:30 – 22:00". Rows may list the weekdays they
// apply to (`days`, 0 = Sunday … 6 = Saturday); the row that is open right now (Skopje time)
// gets a pulsing "Open now" marker. Hours come from Admin → Settings (site.hours).
//   <Timetable :rows="[{ label: t('activities.monday_friday'), value: site.hours.fitness_weekdays, days: [1, 2, 3, 4, 5] }]" />
import { computed } from 'vue';
import { useB } from '../composables/useB';
import { isOpen as inRange, parseRange, useSkopjeClock } from '../composables/hours';

const props = defineProps({
    rows: { type: Array, default: () => [] },   // [{ label, value, days }]
    size: { type: String, default: 'md' },      // md | lg
});

const { ml } = useB();
// Skopje time (minutes) + weekday, set after mount (see composables/hours.js)
const minutes = useSkopjeClock();
const WEEK = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const day = computed(() => {
    if (minutes.value === null) return null;
    try {
        return WEEK.indexOf(new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Skopje', weekday: 'short' }).format(new Date()));
    } catch {
        return null;
    }
});
const isOpen = (row) => !!row.days?.includes(day.value) && inRange(parseRange(row.value), minutes.value) === true;
const list = computed(() => props.rows.filter((row) => row.value));
const openLabel = computed(() => ml({ en: 'Open now', mk: 'Отворено', sr: 'Otvoreno', tr: 'Şu an açık', sq: 'Hapur tani' }));
</script>

<template>
    <dl v-if="list.length" class="b-tt" :class="`b-tt--${size}`">
        <div v-for="(row, i) in list" :key="i" class="b-tt__row" :class="{ 'is-open': isOpen(row) }">
            <dt class="b-label">{{ row.label }}</dt>
            <dd>
                <span class="b-tt__time b-num">{{ row.value }}</span>
                <span v-if="isOpen(row)" class="b-tt__now b-label"><span class="b-dot b-dot--pulse"></span>{{ openLabel }}</span>
            </dd>
        </div>
    </dl>
</template>

<style>
.b-tt { display: grid; border-top: 1px solid var(--b-line); }
.b-tt__row {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    justify-content: space-between;
    gap: 6px 18px;
    padding: 14px 0;
    border-bottom: 1px solid var(--b-line);
}
.b-tt__row dt { color: var(--b-fg-muted); }
.b-tt__row dd { display: inline-flex; flex-wrap: wrap; align-items: baseline; gap: 6px 14px; }
.b-tt__time { font-size: clamp(1.15rem, 1.6vw, 1.5rem); font-weight: 500; letter-spacing: -0.02em; white-space: nowrap; }
.b-tt--lg .b-tt__time { font-size: clamp(1.45rem, 2.4vw, 2.2rem); }
.b-tt__now { display: inline-flex; align-items: center; gap: 0.5em; color: var(--b-accent-ink); }
.b-tt__row.is-open .b-tt__time { color: var(--b-fg); }
</style>
