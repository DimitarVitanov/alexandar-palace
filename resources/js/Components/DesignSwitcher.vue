<script setup>
// Design preview switcher (only rendered when DESIGN_PREVIEW is on, see app.js).
// A full page load, because each design has its own stylesheet.
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const design = computed(() => page.props.design || {});
const open = ref(true);

const hrefFor = (key) => {
    const url = new URL(page.url, window.location.origin);
    url.searchParams.set('design', key);
    return url.pathname + url.search + url.hash;
};
</script>

<template>
    <div class="design-switcher" :class="{ 'is-closed': !open }" role="region" aria-label="Design preview">
        <button type="button" class="design-switcher__toggle" :aria-expanded="open" @click="open = !open">
            {{ open ? '×' : 'Design' }}
        </button>
        <template v-if="open">
            <span class="design-switcher__label">Design</span>
            <a v-for="option in design.options" :key="option.key" :href="hrefFor(option.key)"
               class="design-switcher__option" :class="{ 'is-current': option.key === design.current }"
               :aria-current="option.key === design.current ? 'true' : undefined">{{ option.label }}</a>
        </template>
    </div>
</template>

<style scoped>
.design-switcher {
    position: fixed;
    left: 16px;
    bottom: 16px;
    z-index: 2147483000;
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 6px;
    border-radius: 999px;
    background: rgba(17, 17, 17, 0.88);
    color: #fff;
    font: 500 13px/1 system-ui, -apple-system, 'Segoe UI', sans-serif;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    backdrop-filter: blur(8px);
    max-width: calc(100vw - 32px);
    overflow-x: auto;
}
.design-switcher__label {
    padding: 0 8px 0 6px;
    opacity: 0.6;
}
.design-switcher__option,
.design-switcher__toggle {
    padding: 9px 12px;
    border-radius: 999px;
    color: inherit;
    text-decoration: none;
    white-space: nowrap;
    background: transparent;
    border: 0;
    font: inherit;
    cursor: pointer;
}
.design-switcher__option:hover,
.design-switcher__toggle:hover {
    background: rgba(255, 255, 255, 0.12);
}
.design-switcher__option.is-current {
    background: #fff;
    color: #111;
}
.design-switcher__toggle {
    order: 99;
    min-width: 32px;
}
</style>
