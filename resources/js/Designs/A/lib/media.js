// Image attributes for CMS / theme paths.
// Stored paths are relative to /assets/paradise ("img/rooms/single/1.webp"); older rows may hold
// "/assets/paradise/..." or a full URL (see App\Support\PublicAsset). Images listed in
// public/assets/paradise/responsive/manifest.json get a WebP srcset; others load the original.
import { responsiveImage, responsiveUrl } from '@/composables/useResponsiveImage';

const isExternal = (path) => /^(https?:)?\/\//i.test(path) || (path.startsWith('/') && !path.startsWith('/assets/paradise/'));

// { src, srcset?, sizes? } for an <img>
export function media(path, sizes = '100vw') {
    if (!path) return { src: '' };
    if (isExternal(path)) return { src: path };
    return responsiveImage(path, sizes);
}

// One URL (the smallest variant at least `minWidth` wide), e.g. for preloading or small previews
export function mediaUrl(path, minWidth = 1200) {
    if (!path) return '';
    if (isExternal(path)) return path;
    return responsiveUrl(path, minWidth);
}

// Warm the browser cache for an image (used before a view-transition into a room hero)
const warmed = new Set();
export function warmImage(path, sizes = '100vw') {
    if (!path || warmed.has(path) || typeof Image === 'undefined') return;
    warmed.add(path);
    const { src, srcset } = media(path, sizes);
    const img = new Image();
    if (srcset) {
        img.sizes = sizes;
        img.srcset = srcset;
    }
    img.src = src;
}
