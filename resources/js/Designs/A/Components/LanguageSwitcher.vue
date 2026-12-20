<script setup>
// Language choice (same mechanism as classic: GET /locale/{code} stores it and returns to the page).
//   variant="dropdown" → "EN ⌄" button with a small list (header)
//   variant="inline"   → EN · МК · SR · TR · SQ row of links (menu overlay, footer)
import { ref, onMounted, onUnmounted } from 'vue';
import { useLocale } from '@/composables/useLocale';
import { LOCALES, useCopy } from '../lib/copy';
import Icon from './Icon.vue';

defineProps({
    variant: { type: String, default: 'dropdown' },
});

const { locale } = useLocale();
const copy = useCopy();
const open = ref(false);
const root = ref(null);
const current = () => LOCALES.find((l) => l.code === locale.value) || LOCALES[0];

const onDocClick = (e) => {
    if (open.value && root.value && !root.value.contains(e.target)) open.value = false;
};
const onKey = (e) => {
    if (e.key === 'Escape' && open.value) {
        open.value = false;
        root.value?.querySelector('button')?.focus();
    }
};
onMounted(() => {
    document.addEventListener('click', onDocClick);
    document.addEventListener('keydown', onKey);
});
onUnmounted(() => {
    document.removeEventListener('click', onDocClick);
    document.removeEventListener('keydown', onKey);
});
</script>

<template>
    <div v-if="variant === 'dropdown'" ref="root" class="a-lang" :class="{ 'is-open': open }">
        <button type="button" class="a-lang__toggle" :aria-expanded="open ? 'true' : 'false'" aria-haspopup="true" :aria-label="`${copy.language}: ${current().label}`" @click="open = !open">
            <Icon name="globe" :size="16" :stroke="1.3" />
            <span>{{ current().short }}</span>
            <Icon name="chevron-down" :size="14" :stroke="1.4" class="a-lang__chev" />
        </button>
        <ul class="a-lang__list">
            <li v-for="l in LOCALES" :key="l.code">
                <a :href="`/locale/${l.code}`" :lang="l.code" :hreflang="l.code" :aria-current="l.code === locale ? 'true' : undefined" :class="{ 'is-current': l.code === locale }">
                    <span class="a-lang__code">{{ l.short }}</span>{{ l.label }}
                </a>
            </li>
        </ul>
    </div>
    <nav v-else class="a-lang-inline" :aria-label="copy.language">
        <a v-for="l in LOCALES" :key="l.code" :href="`/locale/${l.code}`" :lang="l.code" :hreflang="l.code" :title="l.label" :aria-current="l.code === locale ? 'true' : undefined" :class="{ 'is-current': l.code === locale }">{{ l.short }}</a>
    </nav>
</template>
