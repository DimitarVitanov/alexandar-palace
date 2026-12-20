<script setup>
// Cypress footer: the address set large, newsletter (POST /newsletter/subscribe, same fields as
// classic), contacts, links, social, languages and the legal line.
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useLocale } from '@/composables/useLocale';
import { useSite } from '@/composables/useSite';
import ALink from './ALink.vue';
import Icon from './Icon.vue';
import LanguageLinks from './LanguageLinks.vue';
import { S } from '../lib/strings';

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();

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
            setTimeout(() => {
                subscribed.value = false;
            }, 6000);
        },
    });
};

const explore = computed(() => [
    { label: t('nav.home'), href: '/' },
    { label: t('nav.about'), href: '/about' },
    { label: t('nav.rooms'), href: '/rooms' },
    { label: t('restaurant.title'), href: '/restaurant' },
    { label: t('nav.gallery'), href: '/gallery' },
    { label: t('nav.news'), href: '/news' },
    { label: t('nav.contact'), href: '/contacts' },
]);

const name = computed(() => site.value.site_name || 'Alexandar Palace');

const invite = {
    en: 'Occasional news and offers from the hotel, straight to your inbox.',
    mk: 'Повремени новости и понуди од хотелот, директно во вашето сандаче.',
    sr: 'Povremene vesti i ponude hotela, direktno u vaše sanduče.',
    tr: 'Otelden ara sıra haberler ve teklifler, doğrudan e-posta kutunuza.',
    sq: 'Lajme dhe oferta të herëpashershme nga hoteli, drejt e në kutinë tuaj.',
};
const unsubscribe = { en: 'No spam. Unsubscribe at any time.', mk: 'Без спам. Одјава во секое време.', sr: 'Bez spama. Odjava u bilo kom trenutku.', tr: 'Spam yok. İstediğiniz zaman abonelikten çıkın.', sq: 'Pa spam. Çregjistrohuni në çdo kohë.' };

const toTop = () => window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
</script>

<template>
    <footer class="a-footer a-tone-cypress">
        <div class="a-wrap">
            <div class="a-grid a-footer__top">
                <div class="a-col" style="--W: 6">
                    <h2 class="a-label">{{ t('footer.newsletter') }}</h2>
                    <p class="a-footer__invite">{{ ml(invite) }}</p>
                </div>
                <div class="a-col a-footer__news-col" style="--S: 8; --W: 5">
                    <p v-if="subscribed" class="a-notice a-footer__news-done" role="status">
                        {{ ml({ en: 'Successfully subscribed!', mk: 'Успешно се претплативте!', sr: 'Uspešno ste se pretplatili!', tr: 'Başarıyla abone oldunuz!', sq: 'U regjistruat me sukses!' }) }}
                    </p>
                    <form v-else class="a-footer__news" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <div class="a-field a-footer__news-field">
                            <label for="a-newsletter" class="a-sr">{{ t('footer.newsletter_placeholder') }}</label>
                            <input
                                id="a-newsletter"
                                v-model="form.email"
                                class="a-input"
                                type="email"
                                autocomplete="email"
                                required
                                :placeholder="t('footer.newsletter_placeholder')"
                                :aria-invalid="form.errors.email ? 'true' : null"
                                :aria-describedby="form.errors.email ? 'a-newsletter-error' : null"
                            >
                        </div>
                        <button type="submit" :disabled="form.processing" :aria-label="t('footer.newsletter')"><Icon name="arrow" /></button>
                    </form>
                    <p v-if="form.errors.email" id="a-newsletter-error" class="a-field__error a-footer__news-error" role="alert">{{ form.errors.email }}</p>
                    <p class="a-muted a-small a-footer__news-text">{{ ml(unsubscribe) }}</p>
                </div>
            </div>

            <div class="a-grid a-footer__cols">
                <div class="a-col" style="--w: 6; --W: 3">
                    <h2 class="a-label">{{ t('footer.contacts') }}</h2>
                    <address v-if="site.contact?.address_lines?.length" class="a-footer__address">
                        <template v-for="(line, i) in site.contact.address_lines" :key="i"><br v-if="i">{{ line }}</template>
                    </address>
                    <ul class="a-footer__list">
                        <li v-if="site.contact?.phone"><a :href="site.contact.phone_href">{{ site.contact.phone }}</a></li>
                        <li v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></li>
                        <li v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></li>
                        <li v-if="site.contact?.map_url"><a :href="site.contact.map_url" target="_blank" rel="noopener">{{ ml(S.openMap) }}</a></li>
                    </ul>
                </div>
                <nav class="a-col" style="--w: 3; --S: 5; --W: 3" :aria-label="t('footer.explore')">
                    <h2 class="a-label">{{ t('footer.explore') }}</h2>
                    <ul class="a-footer__list">
                        <li v-for="item in explore" :key="item.href"><ALink :href="item.href">{{ item.label }}</ALink></li>
                    </ul>
                </nav>
                <div class="a-col" style="--w: 3; --S: 8; --W: 2">
                    <h2 class="a-label">{{ ml(S.follow) }}</h2>
                    <ul class="a-footer__list">
                        <li v-if="site.social?.instagram"><a :href="site.social.instagram" target="_blank" rel="noopener">Instagram</a></li>
                        <li v-if="site.social?.facebook"><a :href="site.social.facebook" target="_blank" rel="noopener">Facebook</a></li>
                        <li v-if="site.social?.tripadvisor"><a :href="site.social.tripadvisor" target="_blank" rel="noopener">Tripadvisor</a></li>
                    </ul>
                </div>
                <div class="a-col" style="--w: 6; --S: 11; --W: 2">
                    <h2 class="a-label">{{ ml(S.language) }}</h2>
                    <LanguageLinks class="a-footer__langs" />
                </div>
            </div>

            <p class="a-footer__mark" aria-hidden="true">{{ name }}</p>

            <div class="a-footer__legal">
                <span>{{ t('footer.copyright') }}</span>
                <button type="button" class="a-link a-link--plain" @click="toTop">{{ ml(S.backToTop) }}</button>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.a-footer__invite { margin-top: 20px; max-width: 16em; font-family: var(--a-serif); font-stretch: var(--a-wdth); font-weight: 300; font-size: var(--a-fs-h3); line-height: 1.18; text-wrap: balance; }
.a-footer__news-col { align-self: end; }
.a-footer__news { margin-top: 0; }
.a-footer__news-text { margin-top: 14px; }
.a-footer__address { font-style: normal; margin-bottom: 10px; opacity: .92; }
.a-footer__news-done { margin-top: 18px; }
.a-footer__news-field { flex: 1; }
.a-footer__news-error { margin-top: 8px; }
.a-footer__langs { display: grid; gap: 2px; }
.a-footer__langs :deep(a) { opacity: .92; font-size: var(--a-fs-body); }
.a-footer__langs :deep(a[aria-current='true']) { opacity: 1; }
</style>
