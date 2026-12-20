// Resized WebP variants created by `php artisan images:responsive`
// (see app/Support/ResponsiveImages.php). Paths are relative to /assets/paradise.
// Images without variants fall back to the original file.
import { usePage } from '@inertiajs/vue3';
import manifest from '../../../public/assets/paradise/responsive/manifest.json';

const url = (path) => `/assets/paradise/${path}`;
const clean = (path) => (path || '').replace(/^\/?assets\/paradise\//, '').replace(/^\//, '');
const variant = (path, width) => `responsive/${path.replace(/\.[a-z0-9]+$/i, '')}-${width}w.webp`;

// { src, srcset, sizes } for an <img>
export function responsiveImage(path, sizes = '100vw') {
    const p = clean(path);
    const entry = manifest[p];
    if (!entry) return { src: p ? url(p) : '' };
    const fallback = entry.widths.find((w) => w >= 1200) ?? entry.widths.at(-1);
    return {
        src: url(variant(p, fallback)),
        srcset: entry.widths.map((w) => `${url(variant(p, w))} ${w}w`).join(', '),
        sizes,
    };
}

// Single URL of the smallest variant at least `minWidth` wide (for CSS backgrounds)
export function responsiveUrl(path, minWidth = 1200) {
    const p = clean(path);
    const entry = manifest[p];
    if (!entry) return p ? url(p) : '';
    return url(variant(p, entry.widths.find((w) => w >= minWidth) ?? entry.widths.at(-1)));
}

// Attributes for a page's hero <img>. The server picks and preloads the hero
// (App\Support\HeroImage → `lcp` prop); using the same src/srcset here means the
// preloaded file is the one that gets displayed. Falls back to `fallbackSrc`.
export function useHero() {
    const page = usePage();
    return (fallbackSrc) => {
        const lcp = page.props.lcp;
        if (!lcp) return { src: fallbackSrc, fetchpriority: 'high' };
        return { src: lcp.src, srcset: lcp.srcset || undefined, sizes: lcp.sizes || undefined, fetchpriority: 'high' };
    };
}
