<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useSite } from '@/composables/useSite';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t, locale } = useI18n();
// Contact details, social links and logos from Admin → Settings
const site = useSite();
const page = usePage();
const menuOpen = ref(false);
const activeItem = ref(null);
const isNavigating = ref(false);
// The menu's photos are only rendered once the menu is about to open
const menuImagesLoaded = ref(false);

// Header reveal (was Headroom.js): transparent at the top, white after 50px,
// hides while scrolling down and comes back when scrolling up.
const atTop = ref(true);
const pinState = ref(null);
let lastScrollY = 0;
const onScroll = () => {
    const y = window.scrollY;
    atTop.value = y <= 50;
    if (Math.abs(y - lastScrollY) < 5) return;
    pinState.value = y > lastScrollY && y > 50 ? 'slideUp' : 'slideDown';
    lastScrollY = y;
};
onMounted(() => {
    lastScrollY = window.scrollY;
    atTop.value = lastScrollY <= 50;
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => window.removeEventListener('scroll', onScroll));

const headerClasses = computed(() => [
    'reveal_header',
    'headroom',
    'animated',
    atTop.value ? 'headroom--top' : 'headroom--not-top',
    pinState.value,
    { header_color: menuOpen.value },
]);

const toggleMenu = () => {
    menuImagesLoaded.value = true;
    menuOpen.value = !menuOpen.value;
    document.body.classList.toggle('no_scroll', menuOpen.value);
};

const closeMenu = () => {
    menuOpen.value = false;
    document.body.classList.remove('no_scroll');
};

const navigateTo = (href) => {
    if (isNavigating.value) return;
    isNavigating.value = true;
    
    // Close menu with animation
    closeMenu();
    
    // Wait for menu close animation (600ms from CSS), then navigate
    setTimeout(() => {
        window.location.href = href;
    }, 600);
};

const setLocale = (lang) => {
    locale.value = lang;
    window.location.href = `/locale/${lang}`;
};

const asset = (path) => `/assets/paradise/${path}`;

const navItems = computed(() => [
    { label: t('nav.home'), href: '/', image: 'img/490891522_9769845339721129_8431070351770986907_n.jpg' },
    { label: t('nav.about'), href: '/about', image: 'img/490891522_9769845339721129_8431070351770986907_n.jpg' },
    { label: t('nav.rooms'), href: '/rooms', image: 'img/490891522_9769845339721129_8431070351770986907_n.jpg' },
    { label: t('nav.restaurant'), href: '/restaurant', image: 'img/restaurant/slides/slide_1.jpg' },
    { label: t('nav.tennis_restaurant'), href: '/tennis-restaurant', image: 'img/tennis-restaurant/tennis-court-banner.webp' },
    { label: t('nav.congress'), href: '/congress-center', image: 'img/congress/Kongresnasala1-400x300.jpg' },
    { label: t('nav.celebrations'), href: '/celebrations', image: 'img/celebrations/svadba-1-400x340.jpg' },
    { label: t('nav.activities'), href: '/activities', image: 'img/activities/teniszaweb.webp' },
    // { label: t('nav.news'), href: '/news', image: 'img/490891522_9769845339721129_8431070351770986907_n.jpg' },
    { label: t('nav.contact'), href: '/contacts', image: 'img/490891522_9769845339721129_8431070351770986907_n.jpg' },
]);
</script>

<template>
    <header :class="headerClasses">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-6">
                    <Link href="/" class="logo_normal">
                        <img :src="site.logo || asset('img/logo.png')" width="120" height="45" :alt="site.site_name || 'Alexandar Palace'">
                    </Link>
                    <Link href="/" class="logo_sticky">
                        <img :src="site.logo_sticky || asset('img/logo_sticky.png')" width="120" height="45" :alt="site.site_name || 'Alexandar Palace'">
                    </Link>
                </div>
                <div class="col-6">
                    <nav>
                        <ul>
                            <li><Link href="/booking" class="btn_1">{{ t('nav.book_now') }}</Link></li>
                            <li>
                                <a href="#0" class="menu_open" role="button" :aria-expanded="menuOpen ? 'true' : 'false'" aria-controls="site-menu" aria-label="Menu" @click.prevent="toggleMenu" @pointerenter="menuImagesLoaded = true" @focus="menuImagesLoaded = true">
                                    <div class="hamburger hamburger--spin" :class="{ 'is-active': menuOpen }">
                                        <div class="hamburger-box">
                                            <div class="hamburger-inner"></div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <div id="site-menu" class="panel_menu" :class="{ active: menuOpen }">
        <div class="panel__content">
            <div class="panel__content_wrapper">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-lg-5">
                            <nav class="wrapper_menu" :class="{ hover: activeItem !== null }">
                                <ul>
                                    <li v-for="item in navItems" :key="item.href">
                                        <div class="container-item" :class="{ active: activeItem === item.href }" @mouseenter="activeItem = item.href" @mouseleave="activeItem = null">
                                            <a href="#" class="link" @click.prevent="navigateTo(item.href)">{{ item.label }}</a>
                                            <div class="image">
                                                <img v-if="menuImagesLoaded" :src="asset(item.image)" alt="" width="400" height="300" decoding="async">
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-lg-6 d-flex align-items-end">
                            <div class="menu_panel_details">
                                <div class="row justify-content-between">
                                    <div class="col-lg-6 mb-lg-0 mb-4">
                                        <h5 aria-level="2">{{ t('contact.address') }}</h5>
                                        <p><template v-for="(line, i) in site.contact?.address_lines" :key="i"><br v-if="i">{{ line }}</template></p>
                                        <div class="styled-select lang-selector">
                                            <select :value="locale" aria-label="Language" @change="setLocale($event.target.value)">
                                                <option value="en">English</option>
                                                <option value="mk">Македонски</option>
                                                <option value="sr">Srpski</option>
                                                <option value="tr">Türkçe</option>
                                                <option value="sq">Shqip</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 mb-lg-0 mb-4">
                                        <h5 aria-level="2">{{ t('footer.contacts') }}</h5>
                                        <div class="contacts">
                                            <ul>
                                                <li v-if="site.contact?.phone"><a :href="site.contact.phone_href">{{ site.contact.phone }}</a></li>
                                                <li v-if="site.contact?.email"><a :href="`mailto:${site.contact.email}`">{{ site.contact.email }}</a></li>
                                                <li v-if="site.contact?.email_sales"><a :href="`mailto:${site.contact.email_sales}`">{{ site.contact.email_sales }}</a></li>
                                                <li v-if="site.contact?.email_spa"><a :href="`mailto:${site.contact.email_spa}`">{{ site.contact.email_spa }}</a></li>
                                            </ul>
                                        </div>
                                        <div class="social">
                                            <ul>
                                                <li v-if="site.social?.instagram"><a :href="site.social.instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
                                                
                                                <li v-if="site.social?.facebook"><a :href="site.social.facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

