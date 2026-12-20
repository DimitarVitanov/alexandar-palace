<script setup>
// Congress room set-ups as a blueprint viewer: a tab list of layouts and a big floor plan
// whose seats pop in one by one. Cycles on its own while visible until the visitor takes
// over (hover pauses, any click/key/focus stops it); reduced motion → no cycling.
//   <SetupPlans :names="[t('congress.cinema'), …]" />   (5 names: cinema, banquet, classroom, U, reception)
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { pad } from '../composables/useB';

const props = defineProps({
    names: { type: Array, required: true },
    label: { type: String, default: '' },
});

// ---- Floor plans on a 240×240 grid
const seat = (x, y, r = 4.3) => ({ t: 'seat', x, y, r });
const plans = (() => {
    const screen = { t: 'screen', x: 52, y: 20, w: 136, h: 5 };
    // Cinema: 7 rows, two blocks with a centre aisle
    const cinema = [screen];
    for (let r = 0; r < 7; r++) for (let c = 0; c < 10; c++) cinema.push(seat(38 + c * 16 + (c > 4 ? 16 : 0), 58 + r * 24));
    // Banquet: four round tables with eight chairs each
    const banquet = [];
    for (const [cx, cy] of [[72, 72], [168, 72], [72, 168], [168, 168]]) {
        banquet.push({ t: 'round', x: cx, y: cy, r: 21 });
        for (let i = 0; i < 8; i++) {
            const a = (i * Math.PI) / 4;
            banquet.push(seat(cx + Math.cos(a) * 31, cy + Math.sin(a) * 31));
        }
    }
    // Classroom: rows of tables facing the screen, chairs behind each
    const classroom = [screen];
    for (let r = 0; r < 5; r++) {
        for (const x of [34, 134]) {
            classroom.push({ t: 'table', x, y: 50 + r * 38, w: 72, h: 9 });
            for (let c = 0; c < 4; c++) classroom.push(seat(x + 9 + c * 18, 50 + r * 38 + 20));
        }
    }
    // U shape: open towards the screen
    const ustyle = [screen, { t: 'table', x: 58, y: 58, w: 12, h: 136 }, { t: 'table', x: 170, y: 58, w: 12, h: 136 }, { t: 'table', x: 58, y: 182, w: 124, h: 12 }];
    for (let i = 0; i < 8; i++) { ustyle.push(seat(46, 66 + i * 16)); ustyle.push(seat(194, 66 + i * 16)); }
    for (let i = 0; i < 7; i++) ustyle.push(seat(72 + i * 16, 207));
    // Reception: standing tables with guests and a bar
    const reception = [{ t: 'table', x: 36, y: 210, w: 168, h: 10 }];
    const spots = [[60, 52], [120, 40], [180, 52], [88, 104], [152, 104], [56, 156], [120, 152], [184, 156]];
    for (const [cx, cy] of spots) {
        reception.push({ t: 'round', x: cx, y: cy, r: 8 });
        for (let i = 0; i < 3; i++) {
            const a = (i * 2 * Math.PI) / 3 - Math.PI / 2 + (cx % 3);
            reception.push(seat(cx + Math.cos(a) * 16, cy + Math.sin(a) * 16, 3.6));
        }
    }
    return [cinema, banquet, classroom, ustyle, reception];
})();

const items = computed(() => props.names.slice(0, plans.length).map((name, i) => ({ name, shapes: plans[i], seats: plans[i].filter((s) => s.t === 'seat').length })));

// ---- Tabs
const active = ref(0);
const uid = `b-plans-${Math.random().toString(36).slice(2, 7)}`;
const tabs = ref([]);
const select = (i, focus = false) => {
    active.value = (i + items.value.length) % items.value.length;
    if (focus) tabs.value[active.value]?.focus();
};
const onKey = (e) => {
    const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
    if (step) { e.preventDefault(); select(active.value + step, true); }
    if (e.key === 'Home') { e.preventDefault(); select(0, true); }
    if (e.key === 'End') { e.preventDefault(); select(items.value.length - 1, true); }
};

// ---- Auto-advance while visible, until the visitor interacts
const root = ref(null);
let timer = null;
let io = null;
let stopped = false;
let paused = false;
const stop = () => { stopped = true; clearInterval(timer); timer = null; };
const run = () => {
    if (stopped || timer) return;
    timer = setInterval(() => { if (!paused) select(active.value + 1); }, 3400);
};
onMounted(() => {
    if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    io = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) run();
        else { clearInterval(timer); timer = null; }
    }, { threshold: 0.4 });
    io.observe(root.value);
});
onUnmounted(() => { clearInterval(timer); io?.disconnect(); });
</script>

<template>
    <div ref="root" class="b-plans" @pointerdown="stop" @keydown="stop" @focusin="stop" @mouseenter="paused = true" @mouseleave="paused = false">
        <div :id="`${uid}-panel`" class="b-plans__stage" role="tabpanel" :aria-labelledby="`${uid}-tab-${active}`">
            <svg
                v-for="(item, p) in items"
                :key="p"
                class="b-plans__svg"
                :class="{ 'is-active': p === active }"
                viewBox="0 0 240 240"
                role="img"
                :aria-hidden="p === active ? undefined : 'true'"
                :aria-label="item.name"
            >
                <template v-for="(s, k) in item.shapes" :key="k">
                    <circle v-if="s.t === 'seat'" class="b-plans__seat" :cx="s.x" :cy="s.y" :r="s.r" :style="{ '--k': k }" />
                    <circle v-else-if="s.t === 'round'" class="b-plans__table" :cx="s.x" :cy="s.y" :r="s.r" :style="{ '--k': k }" />
                    <rect v-else-if="s.t === 'table'" class="b-plans__table" :x="s.x" :y="s.y" :width="s.w" :height="s.h" rx="2" :style="{ '--k': k }" />
                    <rect v-else class="b-plans__screen" :x="s.x" :y="s.y" :width="s.w" :height="s.h" rx="1" :style="{ '--k': k }" />
                </template>
            </svg>
            <span class="b-plans__corner b-plans__corner--tl b-label" aria-hidden="true">A</span>
            <span class="b-plans__corner b-plans__corner--tr b-label" aria-hidden="true">B</span>
            <span class="b-plans__corner b-plans__corner--bl b-label" aria-hidden="true">C</span>
            <span class="b-plans__corner b-plans__corner--br b-label" aria-hidden="true">D</span>
            <p class="b-plans__cap b-label"><span class="b-index">{{ pad(active + 1) }} / {{ pad(items.length) }}</span><span>{{ items[active]?.name }}</span></p>
        </div>

        <div class="b-plans__tabs" role="tablist" :aria-label="label || undefined" aria-orientation="vertical" @keydown="onKey">
            <button
                v-for="(item, i) in items"
                :id="`${uid}-tab-${i}`"
                :key="i"
                ref="tabs"
                type="button"
                role="tab"
                class="b-plans__tab"
                :aria-selected="i === active ? 'true' : 'false'"
                :aria-controls="`${uid}-panel`"
                :tabindex="i === active ? 0 : -1"
                @click="select(i)"
            >
                <span class="b-index">{{ pad(i + 1) }}</span>
                <span class="b-plans__name">{{ item.name }}</span>
                <svg class="b-plans__mini" viewBox="0 0 240 240" aria-hidden="true">
                    <template v-for="(s, k) in item.shapes" :key="k">
                        <circle v-if="s.t === 'seat' || s.t === 'round'" :cx="s.x" :cy="s.y" :r="s.t === 'seat' ? s.r * 1.5 : s.r" />
                        <rect v-else :x="s.x" :y="s.y" :width="s.w" :height="Math.max(s.h, 8)" />
                    </template>
                </svg>
            </button>
        </div>
    </div>
</template>

<style>
.b-plans { display: grid; gap: clamp(20px, 3vw, 48px); }
@media (min-width: 1024px) { .b-plans { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); align-items: stretch; } }
.b-plans__stage {
    position: relative;
    aspect-ratio: 1;
    overflow: hidden;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r);
    background-color: var(--b-night);
    background-image:
        linear-gradient(rgba(238, 233, 223, 0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(238, 233, 223, 0.07) 1px, transparent 1px),
        linear-gradient(rgba(238, 233, 223, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(238, 233, 223, 0.035) 1px, transparent 1px);
    background-size: 10% 10%, 10% 10%, 2.5% 2.5%, 2.5% 2.5%;
    background-position: -1px -1px;
}
@media (min-width: 1024px) { .b-plans__stage { aspect-ratio: auto; min-height: 560px; } }
.b-plans__svg { position: absolute; inset: 8% 8% 12%; width: 84%; height: 80%; margin: auto; overflow: visible; }
.b-plans__seat { fill: var(--b-sun); }
.b-plans__table { fill: none; stroke: var(--b-bone); stroke-width: 1.4; }
.b-plans__screen { fill: var(--b-bone); }
.b-plans__seat,
.b-plans__table,
.b-plans__screen {
    transform-box: fill-box;
    transform-origin: center;
    transform: scale(0);
    opacity: 0;
    transition: transform 260ms var(--b-ease), opacity 200ms var(--b-ease);
}
.b-plans__svg.is-active :is(.b-plans__seat, .b-plans__table, .b-plans__screen) {
    transform: none;
    opacity: 1;
    transition: transform 520ms var(--b-ease-out), opacity 300ms var(--b-ease-out);
    transition-delay: calc(120ms + var(--k, 0) * 9ms);
}
.b-plans__corner { position: absolute; color: var(--b-muted); font-size: 0.625rem; }
.b-plans__corner--tl { top: 12px; left: 14px; }
.b-plans__corner--tr { top: 12px; right: 14px; }
.b-plans__corner--bl { bottom: 12px; left: 14px; }
.b-plans__corner--br { bottom: 12px; right: 14px; }
.b-plans__cap {
    position: absolute;
    left: 50%;
    bottom: 14px;
    display: flex;
    gap: 10px;
    translate: -50% 0;
    padding: 7px 14px;
    border: 1px solid var(--b-line);
    border-radius: var(--b-r-pill);
    background: rgba(15, 15, 14, 0.8);
    color: var(--b-bone);
    white-space: nowrap;
}

.b-plans__tabs { display: flex; gap: 6px; overflow-x: auto; scrollbar-width: none; margin-inline: calc(-1 * var(--b-gutter)); padding-inline: var(--b-gutter); scroll-padding-inline: var(--b-gutter); }
.b-plans__tabs::-webkit-scrollbar { display: none; }
.b-plans__tab {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex: none;
    min-height: 48px;
    padding: 0 16px;
    border: 1px solid var(--b-line-strong);
    border-radius: var(--b-r-pill);
    text-align: left;
    transition: background-color var(--b-dur) var(--b-ease), color var(--b-dur) var(--b-ease), border-color var(--b-dur) var(--b-ease);
}
.b-plans__name { font-family: var(--b-font-display); font-size: 0.95rem; font-weight: 500; letter-spacing: -0.02em; white-space: nowrap; }
.b-plans__mini { display: none; }
.b-plans__tab[aria-selected='true'] { background: var(--b-sun); border-color: var(--b-sun); color: var(--b-night); }
.b-plans__tab[aria-selected='true'] .b-index { color: var(--b-night); }
.b-plans__tab[aria-selected='true']:focus-visible { outline-color: var(--b-night); outline-offset: -6px; }
@media (hover: hover) { .b-plans__tab:not([aria-selected='true']):hover { border-color: var(--b-fg); } }
@media (min-width: 1024px) {
    .b-plans__tabs { flex-direction: column; gap: 0; margin: 0; padding: 0; overflow: visible; border-top: 1px solid var(--b-line); }
    .b-plans__tab {
        display: grid;
        grid-template-columns: 3rem minmax(0, 1fr) 64px;
        flex: 1;
        min-height: 0;
        padding: clamp(14px, 1.6vw, 22px) 18px clamp(14px, 1.6vw, 22px) 0;
        border: 0;
        border-bottom: 1px solid var(--b-line);
        border-radius: 0;
    }
    .b-plans__tab::before { content: ''; position: absolute; inset: 0 -1px; z-index: -1; background: var(--b-sun); clip-path: inset(0 100% 0 0); transition: clip-path var(--b-dur-slow) var(--b-ease); }
    .b-plans__tab { isolation: isolate; transition: color var(--b-dur) var(--b-ease); }
    .b-plans__tab > * { transition: transform var(--b-dur) var(--b-ease), opacity var(--b-dur) var(--b-ease); }
    .b-plans__tab[aria-selected='true'] { background: transparent; }
    .b-plans__tab[aria-selected='true'] > :not(.b-plans__mini) { transform: translateX(16px); }
    .b-plans__tab[aria-selected='true']::before { clip-path: inset(0); }
    .b-plans__name { font-size: clamp(1.3rem, 2.1vw, 2.1rem); letter-spacing: -0.035em; }
    .b-plans__mini { display: block; width: 52px; height: 52px; justify-self: end; fill: currentColor; opacity: 0.55; }
    .b-plans__tab[aria-selected='true'] .b-plans__mini { opacity: 1; }
}
</style>
