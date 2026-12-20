// CMS images that must never be shown: grey placeholder files left over from the theme demo
// (local/seeded gallery and news rows point to them) and photos the owner rejected.
//
//   import { isUsablePhoto, cmsPhoto } from '@/Designs/A/lib/placeholders';
//   const path = cmsPhoto(news.featured_image, 'presidentialStudy');   // record photo or a library photo
//
// Paths are relative to /assets/paradise (a leading /assets/paradise/ is ignored).
import { PHOTOS } from './photos';

const BLOCKED = [
    /(^|\/)img\/restaurant\/slides\//, // grey demo slides
    /banner_bg/, // grey demo banners
    /(^|\/)img\/blog-\d+\.(jpe?g|png|webp)$/, // demo news images
    /(^|\/)img\/local_amenities_\d+\.(jpe?g|png|webp)$/,
    /(^|\/)img\/rooms\/(\d+|\d+_b|opt_\d+)\.(jpe?g|png)$/, // demo room/gallery images
    /(^|\/)img\/hero_home_\d+\.(jpe?g|png)$/,
    /(^|\/)img\/hero-video-poster\.webp$/, // the drone shot (rejected)
    /\.svg$/, // icons / illustrations, not photos
];

const clean = (path) => (typeof path === 'string' ? path.trim().replace(/^\/?assets\/paradise\//, '').replace(/^\//, '') : '');

// true when the path is a real photo that may be shown
export function isUsablePhoto(path) {
    const p = clean(path);
    if (!p) return false;
    return !BLOCKED.some((re) => re.test(p));
}

// The record's own photo when usable, else the library photo `fallbackKey` (a PHOTOS key)
export function cmsPhoto(path, fallbackKey) {
    return isUsablePhoto(path) ? clean(path) : PHOTOS[fallbackKey]?.path || '';
}
