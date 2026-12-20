// Image helpers for Design A. Paths are relative to /assets/paradise (like the rest of the site).
import { usePage } from '@inertiajs/vue3';
import { responsiveImage } from '@/composables/useResponsiveImage';
import manifest from '../../../../../public/assets/paradise/responsive/manifest.json';

const clean = (path) => (path || '').replace(/^\/?assets\/paradise\//, '').replace(/^\//, '');

// Public URL of a theme file ('img/x.webp' → '/assets/paradise/img/x.webp'); absolute URLs pass through
export function asset(path) {
    if (!path) return '';
    if (/^(https?:|data:|blob:)/.test(path) || path.startsWith('//')) return path;
    return `/assets/paradise/${clean(path)}`;
}

// { src, srcset, sizes } for an <img>, using the resized WebP variants when they exist
export function img(path, sizes = '100vw') {
    return responsiveImage(path, sizes);
}

// Width / height of an image from the responsive manifest (null when unknown)
export function dimensions(path) {
    const entry = manifest[clean(path)];
    return entry ? { width: entry.w, height: entry.h } : null;
}

// Width ÷ height (fallback 3:2), e.g. for a gallery strip that keeps each photo's own shape
export function ratio(path, fallback = 1.5) {
    const d = dimensions(path);
    return d ? d.width / d.height : fallback;
}

/**
 * Attributes for a page's hero <img>. On a full page load the server preloads the hero
 * (config/designs.php → App\Support\HeroImage → `lcp` prop) and we must show exactly that
 * file. After a client-side visit there is no `lcp`, so fall back to the same photo's srcset.
 *
 *   const hero = useHeroImage();
 *   <img v-bind="hero('img/library/suite-presidential-living.webp')" alt="…">
 */
export function useHeroImage() {
    const page = usePage();
    return (fallbackPath, sizes = '100vw') => {
        const lcp = page.props.lcp;
        if (lcp?.src) {
            return { src: lcp.src, srcset: lcp.srcset || undefined, sizes: lcp.sizes || undefined, fetchpriority: 'high' };
        }
        return { ...responsiveImage(fallbackPath, sizes), fetchpriority: 'high' };
    };
}
