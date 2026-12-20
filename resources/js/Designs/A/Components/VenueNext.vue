<script setup>
// "Also at the hotel": a large link to the next venue at the end of a venue page (Restaurant →
// Tennis Restaurant → Congress → Celebrations → Restaurant). The whole block is one link: a
// hairline row with the label, the venue name set large and a photograph.
//
// <VenueNext href="/congress-center" :title="t('nav.congress')" image="img/congress/…" :text="…" />
// Props: href, title, image, text, label (default "Also at the hotel"), position, tone.
import { useId } from 'vue';
import { useLocale } from '@/composables/useLocale';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import ImageFrame from './ImageFrame.vue';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';
import { V } from '../lib/venues';

defineProps({
    href: { type: String, required: true },
    title: { type: String, required: true },
    image: { type: String, default: '' },
    text: { type: String, default: '' },
    label: { type: String, default: '' },
    position: { type: String, default: '' },
    tone: { type: String, default: 'paper' },
});

const { ml } = useLocale();
const uid = useId();
</script>

<template>
    <section class="a-section a-next" :class="`a-tone-${tone}`" :aria-labelledby="`${uid}-t`">
        <div class="a-wrap">
            <ALink :href="href" class="a-next__link" :aria-label="title">
                <div class="a-next__bar">
                    <span class="a-label">{{ label || ml(V.alsoAtHotel) }}</span>
                    <span class="a-link a-link--plain a-next__cta">{{ ml(S.discover) }} <Icon name="arrow" /></span>
                </div>
                <div class="a-next__grid">
                    <div class="a-next__text">
                        <h2 :id="`${uid}-t`" v-reveal class="a-h1 a-next__title">{{ title }}</h2>
                        <p v-if="text" v-reveal="120" class="a-muted a-next__lead">{{ text }}</p>
                    </div>
                    <ImageFrame v-if="image" class="a-next__media" :src="image" alt="" ratio="3/2" :position="position" sizes="(min-width: 900px) 46vw, 100vw" />
                </div>
            </ALink>
        </div>
    </section>
</template>

<style scoped>
.a-next__link { display: block; color: var(--a-fg); }
.a-next__bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding-top: 18px; border-top: 1px solid var(--a-rule-strong); }
.a-next__cta .a-arrow { transition: transform .5s var(--a-ease); }
.a-next__link:hover .a-next__cta .a-arrow { transform: translateX(6px); }
.a-next__grid { display: grid; gap: 28px; margin-top: clamp(28px, 4vw, 64px); }
.a-next__text { display: grid; gap: 18px; align-content: end; order: 2; }
.a-next__title { display: block; }
.a-next__title { background: linear-gradient(currentColor, currentColor) 0 100% / 0 1px no-repeat; transition: background-size .9s var(--a-ease); padding-bottom: .06em; justify-self: start; }
.a-next__link:hover .a-next__title { background-size: 100% 1px; }
.a-next__lead { display: block; max-width: 30em; }
.a-next__media :deep(.a-frame__layer) { transition: transform 1.6s var(--a-ease); }
.a-next__link:hover .a-next__media :deep(.a-frame__layer) { transform: scale(1.04); }
@media (min-width: 900px) {
    .a-next__grid { grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: var(--a-gap); align-items: end; }
    .a-next__text { order: 0; grid-column: 1 / span 6; padding-bottom: 6px; }
    .a-next__media { grid-column: 7 / span 6; }
}
</style>
