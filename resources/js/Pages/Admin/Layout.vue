<script setup>
import '../../../css/admin.css';
import { ref, computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { useCan } from '@/composables/useCan';

// Page heading: pages either pass `title="..."` or fill the #title slot
const props = defineProps({
    title: { type: String, default: '' },
});

const page = usePage();
const currentPath = computed(() => page.url);

const logoutForm = useForm({});
const logout = () => logoutForm.post('/logout');

const sidebarCollapsed = ref(false);
const toggleSidebar = () => sidebarCollapsed.value = !sidebarCollapsed.value;

// Admin menu. `route` is the Laravel route name: items whose route does not exist
// (e.g. a module that is not deployed yet) are hidden instead of rendering a dead link.
// `can` is the permission (config/permissions.php) the route requires: items the user's
// role does not include are hidden, and so are sections left empty.
const menuSections = [
    {
        title: null,
        items: [
            { label: 'Dashboard', href: '/admin', route: 'admin.dashboard', can: 'dashboard.view', icon: 'bi-speedometer2', exact: true },
        ],
    },
    {
        title: 'Website content',
        items: [
            { label: 'Homepage', href: '/admin/homepage', route: 'admin.homepage.index', can: 'homepage.manage', icon: 'bi-house' },
            { label: 'Pages', href: '/admin/pages', route: 'admin.pages.index', can: 'pages.manage', icon: 'bi-file-text' },
            { label: 'Rooms', href: '/admin/rooms', route: 'admin.rooms.index', can: 'rooms.manage', icon: 'bi-door-open' },
            { label: 'Room units', href: '/admin/room-units', route: 'admin.room-units.index', can: 'room_availability.manage', icon: 'bi-grid-3x3', indent: true },
            { label: 'Room availability', href: '/admin/room-availability', route: 'admin.room-availability.index', can: 'room_availability.manage', icon: 'bi-calendar3-range', indent: true },
            { label: 'Restaurant menu', href: '/admin/menu', route: 'admin.menu.index', can: 'menu.manage', icon: 'bi-cup-hot' },
            { label: 'News & events', href: '/admin/news', route: 'admin.news.index', can: 'news.manage', icon: 'bi-newspaper' },
            { label: 'Gallery', href: '/admin/gallery', route: 'admin.gallery.index', can: 'gallery.manage', icon: 'bi-images' },
            { label: 'Testimonials', href: '/admin/testimonials', route: 'admin.testimonials.index', can: 'testimonials.manage', icon: 'bi-chat-quote' },
        ],
    },
    {
        title: 'SEO',
        items: [
            { label: 'SEO (all pages)', href: '/admin/seo', route: 'admin.seo.index', can: 'seo.manage', icon: 'bi-search' },
        ],
    },
    {
        title: 'Reservations',
        items: [
            { label: 'Room bookings', href: '/admin/bookings', route: 'admin.bookings.index', can: 'bookings.view', icon: 'bi-calendar-check' },
            { label: 'Booking calendar', href: '/admin/bookings/calendar', route: 'admin.bookings.calendar', can: 'bookings.view', icon: 'bi-calendar3', indent: true },
            { label: 'Court bookings', href: '/admin/tennis-court-bookings', route: 'admin.tennis-court-bookings.index', can: 'court_bookings.view', icon: 'bi-dribbble' },
            { label: 'Spa bookings', href: '/admin/spa/bookings', route: 'admin.spa.bookings.index', can: 'spa_bookings.view', icon: 'bi-flower1' },
        ],
    },
    {
        title: 'Inquiries',
        items: [
            { label: 'Contact messages', href: '/admin/contacts', route: 'admin.contacts.index', can: 'inquiries.view', icon: 'bi-envelope' },
            { label: 'Congress inquiries', href: '/admin/congress-contacts', route: 'admin.congress-contacts.index', can: 'inquiries.view', icon: 'bi-building' },
            { label: 'Celebration inquiries', href: '/admin/celebration-contacts', route: 'admin.celebration-contacts.index', can: 'inquiries.view', icon: 'bi-balloon-heart' },
            { label: 'Newsletter', href: '/admin/newsletter', route: 'admin.newsletter.index', can: 'newsletter.manage', icon: 'bi-send' },
        ],
    },
    {
        title: 'Facilities',
        items: [
            { label: 'Courts & pricing', href: '/admin/court-settings', route: 'admin.court-settings.index', can: 'courts.manage', icon: 'bi-trophy' },
            { label: 'Spa services', href: '/admin/spa/services', route: 'admin.spa.services.index', can: 'spa_services.manage', icon: 'bi-flower2' },
        ],
    },
    {
        title: 'Settings',
        items: [
            { label: 'Site settings & contacts', href: '/admin/settings', route: 'admin.settings.index', can: 'settings.manage', icon: 'bi-gear' },
            { label: 'Translations', href: '/admin/translations', route: 'admin.translations.index', can: 'translations.manage', icon: 'bi-translate' },
            { label: 'Email templates', href: '/admin/email-templates', route: 'admin.email-templates.index', can: 'email_templates.manage', icon: 'bi-envelope-paper' },
            { label: 'Users', href: '/admin/users', route: 'admin.users.index', can: 'users.manage', icon: 'bi-people' },
        ],
    },
];

const knownRoutes = computed(() => page.props.ziggy?.routes || null);
const routeExists = (name) => {
    if (!name) return true;
    // Without Ziggy data we cannot check; show the item.
    if (!knownRoutes.value) return true;
    return Object.prototype.hasOwnProperty.call(knownRoutes.value, name);
};

const { can } = useCan();

const visibleSections = computed(() =>
    menuSections
        .map((section) => ({ ...section, items: section.items.filter((item) => routeExists(item.route) && can(item.can)) }))
        .filter((section) => section.items.length > 0),
);

const currentPathname = computed(() => (currentPath.value || '').split('?')[0].split('#')[0]);

const matches = (item) => {
    const path = currentPathname.value;
    if (item.exact) return path === item.href;
    return path === item.href || path.startsWith(`${item.href}/`);
};

// The most specific (longest) matching link wins, so "/admin/bookings/calendar" does not
// also highlight "/admin/bookings", and "/admin/newsletter" does not highlight "/admin/news".
const activeHref = computed(() => {
    let best = null;
    for (const section of visibleSections.value) {
        for (const item of section.items) {
            if (matches(item) && (!best || item.href.length > best.length)) best = item.href;
        }
    }
    return best;
});

const isActive = (item) => item.href === activeHref.value;
</script>

<template>
    <div
        class="admin-panel min-h-screen"
        :style="{
            background: '#f1f5f9',
            fontFamily: 'Inter, Segoe UI, system-ui, -apple-system, sans-serif',
            paddingLeft: sidebarCollapsed ? '70px' : '260px'
        }"
    >

        <!-- Sidebar -->
        <aside
            :class="[
                'flex flex-col transition-all duration-300 fixed top-0 left-0 h-full z-40'
            ]"
            :style="{ background: '#0f172a', width: sidebarCollapsed ? '70px' : '260px' }"
        >
            <!-- Logo -->
            <div class="flex items-center justify-between px-4 flex-shrink-0" style="height: 64px; border-bottom: 1px solid rgba(255,255,255,0.07);">
                <Link href="/admin" class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="bi bi-building text-white text-sm"></i>
                    </div>
                    <div v-if="!sidebarCollapsed" class="min-w-0">
                        <div class="text-white font-bold text-sm leading-tight truncate">Alexandar Palace</div>
                        <div class="text-xs truncate" style="color: #f59e0b;">Admin Portal</div>
                    </div>
                </Link>
                <button @click="toggleSidebar" class="flex-shrink-0 w-7 h-7 rounded-lg flex items-center justify-center transition-colors" style="color: #64748b;" onmouseover="this.style.background='rgba(255,255,255,0.07)';this.style.color='#fff'" onmouseout="this.style.background='transparent';this.style.color='#64748b'">
                    <i :class="sidebarCollapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left'" class="text-xs"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-3" style="scrollbar-width: thin; scrollbar-color: #1e293b transparent;">
                <div v-for="(section, sectionIndex) in visibleSections" :key="section.title || `section-${sectionIndex}`" class="mb-1">
                    <div v-if="!sidebarCollapsed && section.title" class="px-4 pt-3 pb-1 text-xs font-semibold uppercase tracking-widest" style="color: #64748b; letter-spacing: 0.1em;">
                        {{ section.title }}
                    </div>
                    <div v-else-if="sidebarCollapsed && sectionIndex > 0" class="px-2 pt-3 pb-1">
                        <div class="h-px" style="background: rgba(255,255,255,0.06);"></div>
                    </div>
                    <ul class="space-y-0.5 px-2">
                        <li v-for="item in section.items" :key="item.href">
                            <Link
                                :href="item.href"
                                :title="sidebarCollapsed ? item.label : ''"
                                :data-active="isActive(item) ? '1' : null"
                                :class="['flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-150 group relative', sidebarCollapsed ? 'justify-center' : '', item.indent && !sidebarCollapsed ? 'pl-7' : '']"
                                :style="isActive(item)
                                    ? 'background: rgba(245,158,11,0.15); color: #fbbf24;'
                                    : 'color: #94a3b8;'"
                                onmouseover="if(!this.dataset.active) { this.style.background='rgba(255,255,255,0.05)'; this.style.color='#e2e8f0'; }"
                                onmouseout="if(!this.dataset.active) { this.style.background=''; this.style.color='#94a3b8'; }"
                            >
                                <!-- Active indicator bar -->
                                <div v-if="isActive(item)" class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 rounded-r" style="background: #f59e0b;"></div>
                                <i :class="['bi', item.icon, item.indent && !sidebarCollapsed ? 'text-sm' : 'text-base', 'flex-shrink-0']"></i>
                                <span v-if="!sidebarCollapsed" class="text-sm font-medium">{{ item.label }}</span>
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- User / Footer -->
            <div class="flex-shrink-0 p-3" style="border-top: 1px solid rgba(255,255,255,0.07);">
                <div v-if="!sidebarCollapsed" class="flex items-center gap-3 px-2 py-2 mb-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-white text-sm font-bold" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        {{ ($page.props.auth?.user?.name || 'A')[0].toUpperCase() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-white truncate">{{ $page.props.auth?.user?.name || 'Admin' }}</div>
                        <div class="text-xs truncate" style="color: #475569;">{{ $page.props.auth?.user?.email }}</div>
                    </div>
                </div>
                <div :class="['flex gap-1', sidebarCollapsed ? 'flex-col items-center' : '']">
                    <Link href="/" target="_blank" class="flex items-center justify-center gap-2 px-2 py-2 rounded-lg text-xs transition-colors" :class="sidebarCollapsed ? 'w-10 h-10' : 'flex-1'" style="color: #64748b;" onmouseover="this.style.background='rgba(255,255,255,0.07)';this.style.color='#e2e8f0'" onmouseout="this.style.background='';this.style.color='#64748b'" :title="sidebarCollapsed ? 'View Site' : ''">
                        <i class="bi bi-box-arrow-up-right text-sm"></i>
                        <span v-if="!sidebarCollapsed">View Site</span>
                    </Link>
                    <button @click="logout" class="flex items-center justify-center gap-2 px-2 py-2 rounded-lg text-xs transition-colors" :class="sidebarCollapsed ? 'w-10 h-10' : 'flex-1'" style="color: #64748b;" onmouseover="this.style.background='rgba(239,68,68,0.1)';this.style.color='#f87171'" onmouseout="this.style.background='';this.style.color='#64748b'" :title="sidebarCollapsed ? 'Sign Out' : ''">
                        <i class="bi bi-box-arrow-right text-sm"></i>
                        <span v-if="!sidebarCollapsed">Sign Out</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="min-h-screen flex flex-col">
            <!-- Top Bar — fixed at top -->
            <header class="flex items-center justify-between px-6 bg-white z-30" style="height: 64px; border-bottom: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 text-sm" style="color: #cbd5e1;">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>/</span>
                    </div>
                    <h1 class="text-lg font-semibold text-slate-800">
                        <slot name="title">{{ props.title || 'Dashboard' }}</slot>
                    </h1>
                </div>
                <div class="flex items-center gap-3">
                    <slot name="actions"></slot>
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs border" style="color: #94a3b8; border-color: #e2e8f0; background: #f8fafc;">
                        <i class="bi bi-clock-history"></i>
                        <span>{{ new Date().toLocaleDateString('en-GB', { weekday: 'short', day: '2-digit', month: 'short' }) }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Content - scrollable area -->
            <main class="flex-1 overflow-auto" style="padding: 24px;">
                <div v-if="$page.props.flash?.success" class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0" style="background: #dcfce7;">
                        <i class="bi bi-check text-xs"></i>
                    </div>
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0" style="background: #fee2e2;">
                        <i class="bi bi-exclamation text-xs"></i>
                    </div>
                    {{ $page.props.flash.error }}
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>

<style>
/* Reset Paradise template styles for admin panel */
.admin-panel,
.admin-panel *,
.admin-panel *::before,
.admin-panel *::after {
    box-sizing: border-box;
}
.admin-panel {
    position: relative !important;
    margin: 0 !important;
    padding-top: 0 !important;
    line-height: 1.5;
}
.admin-panel * {
    font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
}
.admin-panel main {
    margin-top: 0 !important;
}
.admin-panel header {
    position: relative !important;
    margin-top: 0 !important;
    flex-shrink: 0 !important;
}
/*
 * The public theme CSS (Bootstrap) is loaded here too and gives headings and
 * paragraphs default margins. Reset those, but never on elements that use
 * Tailwind spacing (mt-*, mb-*, my-*, m-*, or children of space-y-*): unlayered
 * rules beat Tailwind utilities, so a blanket reset would cancel them.
 */
.admin-panel h1, .admin-panel h2, .admin-panel h3, .admin-panel h4, .admin-panel h5, .admin-panel h6 {
    font-weight: 600;
}
.admin-panel :is(h1, h2, h3, h4, h5, h6, p):not([class*="mt-"], [class*="my-"], [class^="m-"], [class*=" m-"], [class*="space-y-"] > *) {
    margin-top: 0;
}
.admin-panel :is(h1, h2, h3, h4, h5, h6, p):not([class*="mb-"], [class*="my-"], [class^="m-"], [class*=" m-"], [class*="space-y-"] > *) {
    margin-bottom: 0;
}
.admin-panel nav::-webkit-scrollbar {
    width: 4px;
}
.admin-panel nav::-webkit-scrollbar-track {
    background: transparent;
}
.admin-panel nav::-webkit-scrollbar-thumb {
    background: #1e293b;
    border-radius: 4px;
}
</style>
