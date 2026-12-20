<script setup>
// Footer: newsletter (POST /newsletter/subscribe, honeypot, like classic), contacts, links,
// socials, languages, copyright and a giant cropped wordmark that drifts with the scroll.
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useB } from '../composables/useB';
import SunMark from './SunMark.vue';
import Icon from './Icon.vue';
import Btn from './Btn.vue';
import LangSwitch from './LangSwitch.vue';

const { t, site, L } = useB();

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    email: '',
});
const subscribed = ref(false);
const submit = () => {
    form.post('/newsletter/subscribe', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            subscribed.value = true;
            setTimeout(() => { subscribed.value = false; }, 6000);
        },
    });
};

const links = computed(() => [
    { label: t('nav.home'), href: '/' },
    { label: t('nav.about'), href: '/about' },
    { label: t('nav.rooms'), href: '/rooms' },
    { label: t('nav.restaurant'), href: '/restaurant' },
    { label: t('nav.congress'), href: '/congress-center' },
    { label: t('nav.celebrations'), href: '/celebrations' },
    { label: t('nav.news'), href: '/news' },
    { label: t('nav.contact'), href: '/contacts' },
]);
const words = computed(() => String(site.value.site_name || 'Alexandar Palace').split(/\s+/));
const coords = computed(() => {
    const lat = Number(site.value.contact?.latitude);
    const lng = Number(site.value.contact?.longitude);
    return lat && lng ? `${lat.toFixed(4)}° N · ${lng.toFixed(4)}° E` : '';
});
const toTop = () => window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
</script>

<template>
    <footer class="b-footer b-tone-night">
        <div class="b-wrap">
            <div class="b-footer__grid">
                <div class="b-footer__news">
                    <p class="b-label b-muted" style="margin-bottom: 1.2rem"><span class="b-index">(✺)</span> {{ site.site_name }}</p>
                    <h2>{{ t('footer.newsletter') }}</h2>
                    <p>{{ t('footer.newsletter_text') }}</p>
                    <p v-if="subscribed" class="b-alert b-alert--ok" role="status" style="margin-top: 1.75rem; max-width: 520px"><Icon name="check" />{{ L.subscribed }}</p>
                    <form v-else class="b-inline-form" @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <label for="b-newsletter" class="b-sr">{{ t('footer.newsletter_placeholder') }}</label>
                        <input id="b-newsletter" v-model="form.email" type="email" :placeholder="t('footer.newsletter_placeholder')" autocomplete="email" required>
                        <Btn type="submit" round :label="t('footer.newsletter')" icon="arrow-right" :disabled="form.processing" />
                    </form>
                    <p v-if="form.errors.email" class="b-field__error" style="margin-top: 0.6rem" role="alert"><Icon name="alert" />{{ form.errors.email }}</p>
                </div>

                <div class="b-footer__cols">
                    <div>
                        <h2>{{ t('footer.contacts') }}</h2>
                        <ul>
                            <li><p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p></li>
                            <li v-if="site.contact?.phone"><a :href="site.contact.phone_href">{{ site.contact.phone }}</a></li>
                            <li v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></li>
                            <li v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2>{{ t('footer.explore') }}</h2>
                        <ul>
                            <li v-for="link in links" :key="link.href"><Link :href="link.href">{{ link.label }}</Link></li>
                        </ul>
                    </div>
                    <div>
                        <h2>{{ L.follow }}</h2>
                        <ul>
                            <li v-if="site.social?.instagram"><a :href="site.social.instagram" target="_blank" rel="noopener">Instagram ↗</a></li>
                            <li v-if="site.social?.facebook"><a :href="site.social.facebook" target="_blank" rel="noopener">Facebook ↗</a></li>
                        </ul>
                        <h2 style="margin-top: 1.8rem">{{ L.reception }}</h2>
                        <p>{{ site.contact?.reception_hours }}</p>
                    </div>
                    <div>
                        <h2>{{ L.language }}</h2>
                        <LangSwitch />
                    </div>
                </div>
            </div>

            <div class="b-footer__bottom b-label">
                <span>{{ t('footer.copyright') }}</span>
                <span v-if="coords" class="b-num">{{ L.city }} · {{ coords }}</span>
                <button type="button" class="b-more" @click="toTop">{{ L.backToTop }} <Icon name="arrow-up" class="b-more__icon" /></button>
            </div>
        </div>

        <div class="b-footer__wm" aria-hidden="true">
            <div class="b-footer__wm-track">
                <template v-for="(word, i) in words" :key="i"><span>{{ word }}</span><SunMark /></template>
            </div>
        </div>
    </footer>
</template>
