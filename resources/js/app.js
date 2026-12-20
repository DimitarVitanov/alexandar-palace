import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/index.esm.js';
import { createI18n } from 'vue-i18n';

import defaultMessages from '@/i18n/messages';
import { vDefer } from './theme/defer';
import DesignSwitcher from './Components/DesignSwitcher.vue';

// Site name for <title>: Admin → Settings (site_name), shared by the server
let siteName = import.meta.env.VITE_APP_NAME || 'Alexandar Palace';
const pageComponents = import.meta.glob('./Pages/**/*.vue');

// Public design (config/designs.php), set on <html data-design> by app.blade.php. Redesigns live
// in ./Designs/<Dir>/Pages; pages a design doesn't have (and all admin pages) use ./Pages.
const designDirs = { a: 'A', b: 'B' };
const designDir = designDirs[document.documentElement.dataset.design];
const designPages = import.meta.glob('./Designs/*/Pages/**/*.vue');

const resolvePage = (name) => {
    const designed = designDir && designPages[`./Designs/${designDir}/Pages/${name}.vue`];
    if (designed) {
        return designed();
    }

    if (name === 'Booking') {
        return import('./Pages/Booking.vue');
    }

    return resolvePageComponent(`./Pages/${name}.vue`, pageComponents);
};

// Deep merge function to combine default and database translations
const deepMerge = (target, source) => {
    const result = { ...target };
    for (const key in source) {
        if (source[key] && typeof source[key] === 'object' && !Array.isArray(source[key])) {
            result[key] = deepMerge(result[key] || {}, source[key]);
        } else if (source[key] !== undefined && source[key] !== '') {
            result[key] = source[key];
        }
    }
    return result;
};

createInertiaApp({
    // Page titles never include the site name; it is appended once here
    title: (title) => (!title ? siteName : title.includes(siteName) ? title : `${title} - ${siteName}`),
    resolve: resolvePage,
    setup({ el, App, props, plugin }) {
        const initial = props.initialPage.props;
        siteName = initial.seo?.site_name || initial.site?.site_name || siteName;

        // Built-in texts (messages.js, all languages) with the admin-edited
        // translations for the current language merged on top
        const messages = { ...defaultMessages };
        for (const [loc, edited] of Object.entries(initial.dbTranslations || {})) {
            messages[loc] = deepMerge(defaultMessages[loc] || {}, edited);
        }

        const i18n = createI18n({
            legacy: false,
            locale: initial.locale || 'en',
            fallbackLocale: 'en',
            messages,
        });

        // Design preview (staging/local): a floating switcher next to the page
        const preview = initial.design?.preview && !props.initialPage.component.startsWith('Admin/');
        const app = createApp({ render: () => (preview ? [h(App, props), h(DesignSwitcher)] : h(App, props)) })
            .use(plugin)
            .use(ZiggyVue)
            .use(i18n)
            .directive('defer', vDefer);

        // Keep texts in sync after client-side navigation
        router.on('navigate', (event) => {
            const next = event.detail.page.props;
            for (const [loc, edited] of Object.entries(next.dbTranslations || {})) {
                i18n.global.setLocaleMessage(loc, deepMerge(defaultMessages[loc] || {}, edited));
            }
            if (next.locale) i18n.global.locale.value = next.locale;
        });

        app.mount(el);
        document.getElementById('crawler-content')?.remove(); // server-rendered text copy for crawlers (partials/crawler-content)
    },
    progress: {
        color: '#4B5563',
    },
});

