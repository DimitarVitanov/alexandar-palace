<script setup>
// Enquiry block for the venue pages: label, heading and intro with the direct contacts
// (phone, sales email) on the left, the form panel (default slot) on the right.
// The section id is the anchor for "Send an enquiry" buttons (scroll-margin clears the header).
//   <EnquirySection id="a-congress-enquiry" :label="…" :title="…" :text="…">
//       <h3 class="a-h3">…</h3> <form @submit.prevent="submit">…</form>
//   </EnquirySection>
import { computed } from 'vue';
import IconFeature from './IconFeature.vue';
import { useSite } from '@/composables/useSite';
import { useCopy } from '../lib/copy';
import { vReveal } from '../lib/reveal';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, default: '' },
    title: { type: String, required: true },
    text: { type: String, default: '' },
    background: { type: String, default: 'ivory' }, // ivory | white
});

const site = useSite();
const copy = useCopy();
const salesEmail = computed(() => site.value.contact?.email_sales || site.value.contact?.email || '');
</script>

<template>
    <section :id="id" class="a-section a-enquiry" :class="`a-bg-${background}`" :aria-labelledby="`${id}-title`">
        <div class="a-container">
            <div class="a-split a-enquiry__grid">
                <div class="a-enquiry__intro" v-reveal>
                    <p v-if="label" class="a-label">{{ label }}</p>
                    <h2 :id="`${id}-title`" class="a-h2">{{ title }}</h2>
                    <p v-if="text" class="a-lead a-enquiry__text">{{ text }}</p>
                    <ul class="a-contact-list a-enquiry__contacts">
                        <li v-if="site.contact?.phone">
                            <IconFeature layout="inline" icon="phone" :title="copy.phone">
                                <a :href="site.contact.phone_href">{{ site.contact.phone }}</a><br>{{ copy.reception247 }}
                            </IconFeature>
                        </li>
                        <li v-if="salesEmail">
                            <IconFeature layout="inline" icon="mail" :title="copy.email">
                                <a :href="`mailto:${salesEmail}`">{{ salesEmail }}</a>
                            </IconFeature>
                        </li>
                    </ul>
                    <slot name="aside" />
                </div>
                <div class="a-panel a-enquiry__panel" v-reveal="1">
                    <slot />
                </div>
            </div>
        </div>
    </section>
</template>
