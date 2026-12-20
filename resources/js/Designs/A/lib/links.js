// Which URLs render a Design A page. Links to those use Inertia (no reload); links to pages
// Design A doesn't have yet fall back to a full page load, so the classic page gets its own
// stylesheet instead of being mixed with this one. Once every page exists in Designs/A/Pages,
// every internal link becomes an Inertia link automatically.
import { router } from '@inertiajs/vue3';

const pages = import.meta.glob('../Pages/**/*.vue');
const has = (name) => Boolean(pages[`../Pages/${name}.vue`]);

const ROUTES = [
    [/^\/$/, 'Home'],
    [/^\/about\/?$/, 'About'],
    [/^\/rooms\/?$/, 'Rooms/Index'],
    [/^\/rooms\/[^/]+\/?$/, 'Rooms/Show'],
    [/^\/restaurant\/?$/, 'Restaurant'],
    [/^\/restaurant-menu\/?$/, 'MenuOfTheDay'],
    [/^\/tennis-restaurant\/?$/, 'TennisRestaurant'],
    [/^\/congress-center\/?$/, 'Congress'],
    [/^\/celebrations\/?$/, 'Celebrations'],
    [/^\/activities\/?$/, 'Activities'],
    [/^\/amenities\/?$/, 'Amenities'],
    [/^\/gallery\/?$/, 'Gallery'],
    [/^\/news\/?$/, 'News/Index'],
    [/^\/news\/[^/]+\/?$/, 'News/Show'],
    [/^\/contacts\/?$/, 'Contact'],
    [/^\/booking\/?$/, 'Booking'],
];

const pathOf = (href) => {
    try {
        return new URL(href, 'http://x').pathname;
    } catch {
        return '';
    }
};

// True when `href` is an internal page that Design A renders
export function isDesignRoute(href) {
    if (!href || /^(https?:|mailto:|tel:|#)/i.test(href)) return false;
    const path = pathOf(href);
    const match = ROUTES.find(([re]) => re.test(path));
    return Boolean(match && has(match[1]));
}

// Navigate from script (form submits): Inertia when possible, otherwise a full load
export function visit(href) {
    if (isDesignRoute(href)) router.visit(href);
    else window.location.href = href;
}
