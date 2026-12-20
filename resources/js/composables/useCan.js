import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Admin permission helper (permission keys come from config/permissions.php and are shared
 * as `auth.user.permissions` by HandleInertiaRequests).
 *
 *   const { can } = useCan();
 *   can('bookings.manage')                       // one permission
 *   can(['inquiries.view', 'bookings.view'])     // any of them
 *
 * Only hides UI: the server checks every route with `can:` middleware.
 */
export function useCan() {
    const page = usePage();
    const permissions = computed(() => page.props.auth?.user?.permissions || []);

    const can = (permission) => {
        if (!permission) return true;
        const list = permissions.value;
        return Array.isArray(permission) ? permission.some((p) => list.includes(p)) : list.includes(permission);
    };

    return { can, permissions };
}
