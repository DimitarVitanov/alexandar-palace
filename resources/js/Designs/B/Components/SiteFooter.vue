<script setup>
// Black footer: large wordmark, address / contact / explore / newsletter columns, languages.
// Newsletter posts to /newsletter/subscribe exactly like classic (honeypot included).
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import Honeypot from '@/Components/Frontend/Honeypot.vue';
import Wordmark from './Wordmark.vue';
import Arrow from './Arrow.vue';
import { useB, LOCALES } from '../lib';

const { t, s, site, nav, locale } = useB();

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

const year = new Date().getFullYear();
</script>

<template>
    <footer class="b-footer">
        <div class="b-container">
            <div class="b-footer__brand">
                <Link href="/" :aria-label="s.home"><Wordmark size="lg" /></Link>
                <span class="b-rule" aria-hidden="true"></span>
            </div>

            <div class="b-footer__grid">
                <div>
                    <h2 class="b-label">{{ s.address }}</h2>
                    <p><template v-for="(line, i) in site.contact?.address_lines" :key="i">{{ line }}<br></template></p>
                    <p v-if="site.contact?.map_url" class="b-footer__small">
                        <a :href="site.contact.map_url" target="_blank" rel="noopener" class="b-underline">{{ s.directions }}</a>
                    </p>
                </div>
                <div>
                    <h2 class="b-label">{{ t('footer.contacts') }}</h2>
                    <p>
                        <a v-if="site.contact?.phone" :href="site.contact.phone_href">{{ site.contact.phone }}</a><br>
                        <a v-if="site.contact?.email" :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a><br>
                        <a v-if="site.contact?.email_sales" :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a>
                    </p>
                    <p class="b-footer__small">{{ s.reception247 }}</p>
                </div>
                <nav :aria-label="t('footer.explore')">
                    <h2 class="b-label">{{ t('footer.explore') }}</h2>
                    <ul class="b-footer__links">
                        <li v-for="item in nav" :key="item.href"><Link :href="item.href">{{ item.label }}</Link></li>
                        <li><Link href="/news">{{ t('nav.news') }}</Link></li>
                    </ul>
                </nav>
                <div>
                    <h2 id="b-newsletter-title" class="b-label">{{ t('footer.newsletter') }}</h2>
                    <p v-if="subscribed" class="b-note b-note--success" role="status">{{ s.newsletterThanks }}</p>
                    <form v-else class="b-newsletter" aria-labelledby="b-newsletter-title" @submit.prevent="submit">
                        <Honeypot v-model="form.website" />
                        <input v-model="form.email" type="email" class="b-input" :placeholder="t('footer.newsletter_placeholder')"
                               :aria-label="t('footer.newsletter_placeholder')" autocomplete="email" required
                               :aria-invalid="form.errors.email ? 'true' : undefined" :aria-describedby="form.errors.email ? 'b-newsletter-error' : undefined">
                        <button type="submit" :disabled="form.processing" :aria-label="t('footer.newsletter')"><Arrow /></button>
                    </form>
                    <p v-if="form.errors.email" id="b-newsletter-error" class="b-field__error" style="margin-top: 8px">{{ form.errors.email }}</p>
                    <p class="b-footer__small">{{ t('footer.newsletter_text') }}</p>
                </div>
            </div>

            <div class="b-footer__bottom">
                <span>{{ t('footer.copyright').replace('©', `© ${year}`) }}</span>
                <div class="b-langs" :aria-label="s.languages" role="group">
                    <a v-for="lang in LOCALES" :key="lang.code" :href="`/locale/${lang.code}`" :lang="lang.code" :title="lang.name"
                       :aria-label="lang.name" :aria-current="lang.code === locale ? 'true' : undefined">{{ lang.short }}</a>
                </div>
                <div class="b-social">
                    <a v-if="site.social?.instagram" :href="site.social.instagram" target="_blank" rel="noopener">Instagram</a>
                    <a v-if="site.social?.facebook" :href="site.social.facebook" target="_blank" rel="noopener">Facebook</a>
                </div>
            </div>
        </div>
    </footer>
</template>
