<script setup>
// Month grids with the nightly price on every date (Admin -> Room prices).
// days: [{ date: 'Y-m-d', price, standard, special }]
import { computed } from 'vue';

const props = defineProps({
    days: { type: Array, default: () => [] },
    startMonth: { type: String, required: true },
    months: { type: Number, default: 3 },
    selectedFrom: { type: String, default: '' },
    selectedTo: { type: String, default: '' },
});

const emit = defineEmits(['select-date', 'shift-months']);

const dayIndex = computed(() => {
    const map = {};
    props.days.forEach((day) => { map[day.date] = day; });
    return map;
});

const weekdayLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

const toKey = (date) => {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
};

const monthGrids = computed(() => {
    const [year, month] = props.startMonth.split('-').map(Number);
    const grids = [];

    for (let offset = 0; offset < props.months; offset += 1) {
        const first = new Date(year, month - 1 + offset, 1);
        const label = first.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });

        // Monday based leading blanks
        const leading = (first.getDay() + 6) % 7;
        const daysInMonth = new Date(first.getFullYear(), first.getMonth() + 1, 0).getDate();
        const cells = [];

        for (let i = 0; i < leading; i += 1) {
            cells.push(null);
        }

        for (let d = 1; d <= daysInMonth; d += 1) {
            const key = toKey(new Date(first.getFullYear(), first.getMonth(), d));
            cells.push({ key, day: d, info: dayIndex.value[key] || null });
        }

        grids.push({ label, cells, key: `${first.getFullYear()}-${first.getMonth() + 1}` });
    }

    return grids;
});

const todayKey = toKey(new Date());

// 120 -> "120", 99.5 -> "99.5"
const shortPrice = (price) => String(Math.round(Number(price) * 100) / 100);

const priceClass = (cell) => {
    const info = cell?.info;
    if (!info) return 'is-unknown';
    if (!info.special) return 'is-standard';
    if (info.price > info.standard) return 'is-higher';
    if (info.price < info.standard) return 'is-lower';
    return 'is-same';
};

const isSelected = (key) => key === props.selectedFrom || key === props.selectedTo;

const inRange = (key) => props.selectedFrom && props.selectedTo
    && key > props.selectedFrom && key < props.selectedTo;

const titleFor = (cell) => {
    const info = cell?.info;
    if (!info) return '';
    return info.special
        ? `€${shortPrice(info.price)} per night (standard €${shortPrice(info.standard)})`
        : `€${shortPrice(info.price)} per night (standard price)`;
};
</script>

<template>
    <div class="price-calendars">
        <div class="price-header">
            <button type="button" class="price-nav" aria-label="Previous month" @click="emit('shift-months', -1)">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="price-legend">
                <span><i class="swatch is-standard"></i>Standard price</span>
                <span><i class="swatch is-higher"></i>Higher</span>
                <span><i class="swatch is-lower"></i>Lower</span>
            </div>
            <button type="button" class="price-nav" aria-label="Next month" @click="emit('shift-months', 1)">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        <div class="price-grid">
            <div v-for="grid in monthGrids" :key="grid.key" class="price-month">
                <h5>{{ grid.label }}</h5>
                <div class="price-weekdays">
                    <span v-for="label in weekdayLabels" :key="label">{{ label }}</span>
                </div>
                <div class="price-days">
                    <template v-for="(cell, index) in grid.cells">
                        <span v-if="!cell" :key="`blank-${index}`" class="price-day is-blank"></span>
                        <button
                            v-else
                            :key="cell.key"
                            type="button"
                            class="price-day"
                            :class="[priceClass(cell), {
                                'is-today': cell.key === todayKey,
                                'is-selected': isSelected(cell.key),
                                'in-range': inRange(cell.key),
                                'is-past': cell.key < todayKey,
                            }]"
                            :title="titleFor(cell)"
                            @click="emit('select-date', cell)"
                        >
                            <span class="price-day-number">{{ cell.day }}</span>
                            <span v-if="cell.info" class="price-day-amount">{{ shortPrice(cell.info.price) }}</span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.price-calendars { width: 100%; }
.price-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; margin-bottom: 14px; }
.price-nav { background: #fff; border: 1px solid #ddd; border-radius: 50%; flex: none; height: 34px; width: 34px; }
.price-nav:hover { background: #f5f2ec; }
.price-legend { display: flex; flex-wrap: wrap; font-size: .75rem; gap: 6px 14px; justify-content: center; }
.price-legend span { align-items: center; display: inline-flex; gap: 6px; }
.swatch { border: 1px solid #d8dde5; border-radius: 4px; display: inline-block; height: 12px; width: 12px; }
.swatch.is-standard { background: #fff; }
.swatch.is-higher { background: #fde8c4; border-color: #e9a23b; }
.swatch.is-lower { background: #d3f1de; border-color: #3aa76d; }
.price-grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fit, minmax(min(250px, 100%), 1fr)); }
.price-month { background: #fff; border: 1px solid #ece7de; min-width: 0; padding: 12px; }
.price-month h5 { font-size: .95rem; margin-bottom: 10px; text-align: center; }
.price-weekdays { color: #999; display: grid; font-size: .65rem; grid-template-columns: repeat(7, minmax(0, 1fr)); margin-bottom: 4px; text-align: center; }
.price-days { display: grid; gap: 4px; grid-template-columns: repeat(7, minmax(0, 1fr)); }
@media (max-width: 400px) { .price-days { gap: 2px; } .price-month { padding: 10px 6px; } }
.price-day { align-items: center; background: #fff; border: 1px solid #e6e9ee; border-radius: 6px; color: #475569; display: flex; flex-direction: column; gap: 3px; justify-content: center; line-height: 1; min-height: 42px; min-width: 0; overflow: hidden; padding: 4px 0; width: 100%; }
.price-day.is-blank { background: transparent; border: none; }
.price-day-number { font-size: .62rem; opacity: .7; }
.price-day-amount { font-size: .72rem; font-variant-numeric: tabular-nums; font-weight: 600; letter-spacing: -.02em; }
.price-day.is-standard .price-day-amount { color: #94a3b8; font-weight: 500; }
.price-day.is-higher { background: #fde8c4; border-color: #e9a23b; color: #7a4a00; }
.price-day.is-lower { background: #d3f1de; border-color: #3aa76d; color: #14532d; }
.price-day.is-same { background: #eef2f7; border-color: #94a3b8; }
.price-day.is-today { box-shadow: inset 0 -3px 0 #8f7952; }
.price-day.is-past { opacity: .4; }
.price-day.in-range { background: rgba(143, 121, 82, .2); border-color: #8f7952; }
.price-day.is-selected { background: #8f7952; border-color: #8f7952; color: #fff; }
.price-day.is-selected .price-day-amount { color: #fff; }
.price-day:hover:not(.is-selected) { border-color: #8f7952; }
</style>
