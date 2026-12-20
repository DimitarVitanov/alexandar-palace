<script setup>
// Closing sun band with an enquiry form on a night card (Congress, Celebrations).
// Use it as the page's last section and pass :hideBookingSection="true" to Layout.
//   <EnquiryBand id="enquiry" index="06" :eyebrow="…" :title="…" :text="…">
//       <template #aside>…contact lines…</template>
//       <form class="b-form">…</form>
//   </EnquiryBand>
import SunMark from './SunMark.vue';
import FitText from './FitText.vue';
import { vReveal } from '../directives';

defineProps({
    id: { type: String, default: 'enquiry' },
    index: { type: String, default: '✺' },
    eyebrow: { type: String, default: '' },
    title: { type: String, default: '' },
    text: { type: String, default: '' },
});
</script>

<template>
    <section :id="id" class="b-enq b-section b-tone-sun" :aria-labelledby="`${id}-title`">
        <SunMark class="b-cta__sun" />
        <div class="b-wrap">
            <p class="b-head__top b-label b-enq__top"><span class="b-head__index">({{ index }})</span><span>{{ eyebrow }}</span></p>
            <div class="b-enq__grid">
                <div class="b-enq__intro">
                    <div v-reveal class="b-cq">
                        <FitText :id="`${id}-title`" tag="h2" :text="title" cq :anim="false" max="7.5rem" :min-chars="9" :min-chars-wide="10" />
                    </div>
                    <p v-if="text" class="b-enq__text">{{ text }}</p>
                    <slot name="aside" />
                </div>
                <div v-reveal class="b-enq__card b-tone-night">
                    <slot />
                </div>
            </div>
        </div>
    </section>
</template>

<style>
.b-enq { position: relative; overflow: clip; scroll-margin-top: 24px; }
.b-enq .b-cta__sun { color: rgba(15, 15, 14, 0.07); }
.b-enq__top { margin-bottom: clamp(28px, 4vw, 56px); }
.b-enq__grid { position: relative; display: grid; gap: clamp(36px, 5vw, 72px); }
.b-enq__intro { display: grid; gap: clamp(20px, 2.4vw, 32px); align-content: start; }
.b-enq__text { max-width: 44ch; font-size: var(--b-fs-lead); line-height: 1.5; color: var(--b-fg-soft); }
.b-enq__card {
    display: grid;
    gap: clamp(22px, 2.6vw, 32px);
    padding: clamp(22px, 4vw, 52px);
    border-radius: var(--b-r-lg);
    box-shadow: 0 40px 80px -40px rgba(15, 15, 14, 0.55);
}
@media (min-width: 1024px) {
    .b-enq__grid { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); align-items: start; }
    .b-enq__intro { position: sticky; top: calc(var(--b-header-h) + 32px); }
}
/* contact lines under the intro */
.b-enq__lines { display: grid; border-top: 1px solid var(--b-line); }
.b-enq__lines > a,
.b-enq__lines > p {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid var(--b-line);
    font-family: var(--b-font-display);
    font-size: clamp(1rem, 1.5vw, 1.35rem);
    font-weight: 500;
    letter-spacing: -0.02em;
    overflow-wrap: anywhere;
}
@media (max-width: 639px) { .b-enq__lines > a, .b-enq__lines > p { flex-direction: column; align-items: flex-start; gap: 6px; overflow-wrap: normal; } }
.b-enq__lines .b-label { font-family: var(--b-font-mono); font-weight: 500; letter-spacing: 0.08em; color: var(--b-fg-muted); flex: none; }
.b-enq__lines svg { width: 20px; height: 20px; flex: none; transition: transform var(--b-dur) var(--b-ease); }
@media (hover: hover) { .b-enq__lines > a:hover svg { transform: rotate(-45deg); } }
/* the card is a night island inside the sun band: keep sun buttons and sun focus rings */
.b-tone-sun .b-enq__card .b-btn:not(.b-btn--ghost, .b-btn--bone) { --btn-bg: var(--b-sun); --btn-fg: var(--b-night); --btn-hover-bg: var(--b-bone); --btn-hover-fg: var(--b-night); }
.b-tone-sun .b-enq__card :focus-visible { outline-color: var(--b-sun); }
.b-enq__card .b-field { align-content: start; }   /* an error under one field must not stretch its row neighbour */
.b-enq__card .b-alert--ok { background: rgba(166, 217, 138, 0.08); }
.b-enq__foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px; }
.b-enq__req { color: var(--b-fg-muted); }
</style>
