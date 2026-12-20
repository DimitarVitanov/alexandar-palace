<script setup>
// All five languages as real links to /locale/{code} (same mechanism as classic Header.vue:
// the server stores the choice and redirects back).
//   <LangSwitch />            pills with code + name
//   <LangSwitch codes />      compact codes only (header)
import { LOCALES, useB } from '../composables/useB';

defineProps({ codes: { type: Boolean, default: false } });
const { locale, L } = useB();
</script>

<template>
    <nav :class="codes ? 'b-header__langs' : 'b-langs'" :aria-label="L.language">
        <a
            v-for="lang in LOCALES"
            :key="lang.code"
            :href="`/locale/${lang.code}`"
            :hreflang="lang.code"
            :lang="lang.code"
            :title="lang.name"
            :aria-current="lang.code === locale ? 'true' : undefined"
        >
            <template v-if="codes">{{ lang.code.toUpperCase() }}</template>
            <template v-else><abbr>{{ lang.code.toUpperCase() }}</abbr>{{ lang.name }}</template>
        </a>
    </nav>
</template>
