<script setup>
// "Scroll" with a running thin line, bottom centre of a full-screen hero. Scrolls one screen down.
import { useB } from '../lib';

const { s } = useB();
const next = (e) => {
    const section = e.currentTarget.closest('section');
    const top = section ? section.getBoundingClientRect().bottom + window.scrollY : window.innerHeight;
    const smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top, behavior: smooth ? 'smooth' : 'auto' });
};
</script>

<template>
    <button type="button" class="b-scrollhint" :aria-label="s.scrollLabel" @click="next">
        <span aria-hidden="true">{{ s.scroll }}</span>
        <span class="b-scrollhint__line" aria-hidden="true"></span>
    </button>
</template>
