<script setup>
// Question/answer list (FAQ): one answer open at a time, like classic. Real buttons with
// aria-expanded/aria-controls inside headings; the answer opens with a grid-rows transition and
// is `inert` while closed (not focusable, hidden from screen readers).
//
// <Accordion :items="[{ question: '…', answer: '…' }]" />     props: items, as (heading tag, 'h3')
import { ref, useId } from 'vue';
import { indexLabel } from '../lib/format';

defineProps({
    items: { type: Array, default: () => [] },
    as: { type: String, default: 'h3' },
});

const uid = useId();
const open = ref(null);
const toggle = (i) => {
    open.value = open.value === i ? null : i;
};
</script>

<template>
    <ul class="a-acc">
        <li v-for="(item, i) in items" :key="i" class="a-acc__item" :class="{ 'is-open': open === i }">
            <component :is="as" class="a-acc__head">
                <button
                    :id="`${uid}-q${i}`"
                    type="button"
                    class="a-acc__btn"
                    :aria-expanded="open === i ? 'true' : 'false'"
                    :aria-controls="`${uid}-a${i}`"
                    @click="toggle(i)"
                >
                    <span class="a-index a-acc__num" aria-hidden="true">{{ indexLabel(i + 1) }}</span>
                    <span class="a-acc__q">{{ item.question }}</span>
                    <span class="a-acc__icon" aria-hidden="true"><i></i><i></i></span>
                </button>
            </component>
            <div :id="`${uid}-a${i}`" class="a-acc__panel" role="region" :aria-labelledby="`${uid}-q${i}`" :inert="open !== i">
                <div class="a-acc__clip">
                    <p class="a-acc__a">{{ item.answer }}</p>
                </div>
            </div>
        </li>
    </ul>
</template>

<style scoped>
.a-acc { border-top: 1px solid var(--a-rule-strong); }
.a-acc__item { border-bottom: 1px solid var(--a-rule); }
.a-acc__head { margin: 0; font: inherit; }
.a-acc__btn {
    display: grid;
    grid-template-columns: 2.6em minmax(0, 1fr) 28px;
    align-items: baseline;
    gap: 12px;
    width: 100%;
    padding: 24px 0;
    color: var(--a-fg);
    text-align: left;
    cursor: pointer;
}
.a-acc__num { transform: translateY(-.2em); }
.a-acc__q {
    font-family: var(--a-serif);
    font-stretch: var(--a-wdth);
    font-weight: 340;
    font-size: var(--a-fs-h4);
    line-height: 1.25;
    text-wrap: balance;
    transition: transform .6s var(--a-ease);
}
.a-acc__btn:hover .a-acc__q { transform: translateX(6px); }
.a-acc__icon { position: relative; align-self: center; width: 28px; height: 28px; border: 1px solid var(--a-rule-strong); border-radius: 50%; transition: background-color .4s, border-color .4s; }
.a-acc__icon i { position: absolute; left: 50%; top: 50%; width: 10px; height: 1px; margin: -.5px 0 0 -5px; background: currentColor; transition: transform .5s var(--a-ease); }
.a-acc__icon i + i { transform: rotate(90deg); }
.is-open .a-acc__icon { background: var(--a-fg); border-color: var(--a-fg); color: var(--a-bg); }
.is-open .a-acc__icon i + i { transform: rotate(0deg); }
.a-acc__panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .6s var(--a-ease); }
.is-open .a-acc__panel { grid-template-rows: 1fr; }
.a-acc__clip { min-height: 0; overflow: hidden; }
.a-acc__a {
    max-width: 38em;
    padding: 0 0 28px calc(2.6em + 12px);
    color: var(--a-fg-muted);
    opacity: 0;
    transform: translateY(-6px);
    transition: opacity .5s var(--a-ease), transform .6s var(--a-ease);
}
.is-open .a-acc__a { opacity: 1; transform: none; transition-delay: .12s; }
@media (max-width: 599px) {
    .a-acc__btn { grid-template-columns: 2.2em minmax(0, 1fr) 28px; padding: 20px 0; }
    .a-acc__a { padding-left: calc(2.2em + 12px); }
}
</style>
