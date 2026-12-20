<script setup>
// Navy footer: newsletter (POST /newsletter/subscribe, honeypot like classic), logo,
// contact / explore / follow columns, languages and copyright, separated by gold hairlines.
import { ref, computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import { useSite } from '@/composables/useSite';
import { useLocale } from '@/composables/useLocale';
import { useCopy } from '../lib/copy';
import { useNav } from '../lib/nav';
import Icon from './Icon.vue';
import LanguageSwitcher from './LanguageSwitcher.vue';

const { t } = useI18n();
const { ml } = useLocale();
const site = useSite();
const copy = useCopy();
const page = usePage();
const { primary, secondary } = useNav();

const preview = computed(() => Boolean(page.props.design?.preview));
const logo = computed(() => site.value.logo || '/assets/paradise/img/logo.png');
const year = new Date().getFullYear();

const form = useForm({ website: '', email: '' });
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

const explore = computed(() => [...primary.value.slice(0, 6), ...secondary.value.filter((l) => ['/gallery', '/contacts'].includes(l.href))]);
</script>

<template>
    <footer class="a-footer" :class="{ 'has-switcher': preview }">
        <div class="a-container">
            <section class="a-footer__newsletter" aria-labelledby="a-newsletter-title">
                <div>
                    <p class="a-label a-label--light">{{ t('footer.newsletter') }}</p>
                    <h2 id="a-newsletter-title" class="a-footer__title">{{ ml({ en: 'Stay in touch', mk: 'Останете во контакт', sr: 'Ostanite u kontaktu', tr: 'İletişimde kalın', sq: 'Qëndroni në kontakt' }) }}</h2>
                    <p class="a-footer__note">{{ t('footer.newsletter_text') }}</p>
                </div>
                <div>
                    <p v-if="subscribed" class="a-footer__success" role="status">
                        <Icon name="check" :size="18" :stroke="1.6" />
                        {{ ml({ en: 'Thank you, you are subscribed.', mk: 'Ви благодариме, успешно се претплативте.', sr: 'Hvala, uspešno ste se pretplatili.', tr: 'Teşekkürler, abone oldunuz.', sq: 'Faleminderit, u abonuat me sukses.' }) }}
                    </p>
                    <form v-else class="a-newsletter" novalidate @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <label for="a-newsletter-email" class="a-sr-only">{{ t('footer.newsletter_placeholder') }}</label>
                        <input id="a-newsletter-email" v-model="form.email" type="email" class="a-newsletter__input" :placeholder="t('footer.newsletter_placeholder')" autocomplete="email" required :aria-invalid="form.errors.email ? 'true' : undefined" :aria-describedby="form.errors.email ? 'a-newsletter-error' : undefined">
                        <button type="submit" class="a-btn a-btn--gold a-btn--md" :disabled="form.processing">
                            <span class="a-btn__label">{{ ml({ en: 'Subscribe', mk: 'Претплати се', sr: 'Prijavite se', tr: 'Abone ol', sq: 'Abonohu' }) }}</span>
                        </button>
                    </form>
                    <p v-if="form.errors.email" id="a-newsletter-error" class="a-footer__error" role="alert">{{ form.errors.email }}</p>
                </div>
            </section>

            <div class="a-footer__grid">
                <div class="a-footer__brand">
                    <Link href="/" class="a-footer__logo"><img :src="logo" width="200" height="75" :alt="site.site_name || 'Alexandar Palace'" loading="lazy" decoding="async"></Link>
                    <p>{{ ml({ en: 'Hotel, spa and congress center beside the city park in Skopje.', mk: 'Хотел, спа и конгресен центар до градскиот парк во Скопје.', sr: 'Hotel, spa i kongresni centar pored gradskog parka u Skoplju.', tr: 'Üsküp’te şehir parkının yanında otel, spa ve kongre merkezi.', sq: 'Hotel, spa dhe qendër kongresesh pranë parkut të qytetit në Shkup.' }) }}</p>
                </div>

                <div>
                    <h2 class="a-footer__heading">{{ t('footer.contacts') }}</h2>
                    <ul class="a-footer__list">
                        <li><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></li>
                        <li v-if="site.contact?.phone"><a :href="site.contact.phone_href">{{ site.contact.phone }}</a></li>
                        <li v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></li>
                        <li v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="a-footer__heading">{{ t('footer.explore') }}</h2>
                    <ul class="a-footer__list a-footer__list--links">
                        <li v-for="item in explore" :key="item.href"><Link :href="item.href">{{ item.label }}</Link></li>
                    </ul>
                </div>

                <div>
                    <h2 class="a-footer__heading">{{ copy.followUs }}</h2>
                    <ul class="a-footer__list a-footer__list--links">
                        <li v-if="site.social?.instagram"><a :href="site.social.instagram" target="_blank" rel="noopener"><Icon name="instagram" :size="16" :stroke="1.3" /> Instagram</a></li>
                        <li v-if="site.social?.facebook"><a :href="site.social.facebook" target="_blank" rel="noopener"><Icon name="facebook" :size="16" :stroke="1.3" /> Facebook</a></li>
                    </ul>
                    <h2 class="a-footer__heading a-footer__heading--spaced">{{ copy.language }}</h2>
                    <LanguageSwitcher variant="inline" />
                </div>
            </div>

            <div class="a-footer__bottom">
                <p>© {{ year }} {{ site.site_name || 'Alexandar Palace' }}. {{ t('footer.copyright').replace(/^©\s*[^.]*\.\s*/, '') }}</p>
                <p>{{ copy.reception247 }}</p>
            </div>
        </div>
    </footer>
</template>
