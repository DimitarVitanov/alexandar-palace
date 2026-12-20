<script setup>
import { ref } from 'vue';
import Honeypot from './Honeypot.vue';
import { useSite } from '@/composables/useSite';
import { Link, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';

const { t } = useI18n();
// Contact details, social links and logos from Admin → Settings
const site = useSite();
const { ml } = useLocale();

const form = useForm({
    website: '', // honeypot (see Honeypot.vue)
    email: '',
});

const subscribed = ref(false);

const submitNewsletter = () => {
    form.post('/newsletter/subscribe', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            subscribed.value = true;
            setTimeout(() => { subscribed.value = false; }, 5000);
        },
    });
};
</script>

<template>
    <footer class="revealed">
        <div class="footer_bg">
            <div class="gradient_over"></div>
            <div class="background-image" data-background="url(/assets/paradise/img/footer.webp)"></div>
        </div>
        <div class="container">
            <div class="row move_content">
                <div class="col-lg-4 col-md-12">
                    <h5 aria-level="2">{{ t('footer.contacts') }}</h5>
                    <ul>
                        <li><template v-for="(line, i) in site.contact?.address_lines" :key="i">{{ line }}<br></template><br></li>
                        <li v-if="site.contact?.email"><strong><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></strong></li>
                        <li v-if="site.contact?.email_sales"><strong><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></strong></li>
                        <li v-if="site.contact?.phone"><strong><a :href="site.contact.phone_href">{{ site.contact.phone }}</a></strong></li>
                    </ul>
                    <div class="social">
                        <ul>
                            <li v-if="site.social?.facebook"><a :href="site.social.facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
                            <li v-if="site.social?.instagram"><a :href="site.social.instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 ms-lg-auto">
                    <h5 aria-level="2">{{ t('footer.explore') }}</h5>
                    <div class="footer_links">
                        <ul>
                            <li><Link href="/">{{ t('nav.home') }}</Link></li>
                            <li><Link href="/about">{{ t('nav.about') }}</Link></li>
                            <li><Link href="/rooms">{{ t('nav.rooms') }}</Link></li>
                            <li><Link href="/restaurant">{{ t('nav.restaurant') }}</Link></li>
                            <li><Link href="/news">{{ t('nav.news') }}</Link></li>
                            <li><Link href="/contacts">{{ t('nav.contact') }}</Link></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div id="newsletter">
                        <h5 aria-level="2">{{ t('footer.newsletter') }}</h5>
                        <div v-if="subscribed" class="alert" style="background: rgba(40,167,69,0.2); border: 1px solid rgba(40,167,69,0.5); color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                            <i class="bi bi-check-circle me-2"></i>{{ ml({ en: 'Successfully subscribed!', mk: 'Успешно се претплативте!', sr: 'Uspešno ste se pretplatili!', tr: 'Başarıyla abone oldunuz!', sq: 'U regjistruat me sukses!' }) }}
                        </div>
                        <form v-else @submit.prevent="submitNewsletter">
                        <Honeypot v-model="form.website" />
                            <div class="form-group">
                                <input type="email" v-model="form.email" class="form-control newsletter-input" :placeholder="t('footer.newsletter_placeholder')" :aria-label="t('footer.newsletter_placeholder')" autocomplete="email" required>
                                <button type="submit" :disabled="form.processing" :aria-label="t('footer.newsletter')"><i class="bi bi-send" aria-hidden="true"></i></button>
                            </div>
                        </form>
                        <p>{{ t('footer.newsletter_text') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="copy">
            <div class="container">
                {{ t('footer.copyright') }}
            </div>
        </div>
    </footer>
</template>
