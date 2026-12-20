import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Public site settings managed in Admin → Settings (contact details, social
 * links, opening hours, logos). Shared by HandleInertiaRequests as `site`;
 * see App\Services\SiteSettings::publicPayload() for the full shape.
 */
export function useSite() {
    const page = usePage();
    return computed(() => page.props.site || { contact: {}, social: {}, hours: {}, hotel: {} });
}
