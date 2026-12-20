<script setup>
// A heading/paragraph whose words rise out of a mask when it scrolls into view.
// Accepts CMS strings with <br> (other tags are stripped).
//   <RevealText tag="h2" class="b-h2" :text="about.title" />
import { computed } from 'vue';
import { plain } from '../composables/useB';
import { vReveal } from '../directives';

const props = defineProps({
    text: { type: String, default: '' },
    tag: { type: String, default: 'h2' },
});

// [[word, word], [word]] — one array per forced line
const lines = computed(() => {
    let i = 0;
    return plain(props.text).split('\n').map((line) => line.trim().split(/\s+/).filter(Boolean).map((w) => ({ w, i: i++ })));
});
</script>

<template>
    <component :is="tag" v-reveal="'words'">
        <template v-for="(line, li) in lines" :key="li">
            <br v-if="li > 0">
            <template v-for="(word, wi) in line" :key="wi"><span class="b-w"><span class="b-w__i" :style="{ '--i': word.i }">{{ word.w }}</span></span>{{ wi < line.length - 1 ? ' ' : '' }}</template>
        </template>
    </component>
</template>
