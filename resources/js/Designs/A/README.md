# Design A · "Grand Luxury"

A bright, polished international five-star look (Four Seasons / Ritz-Carlton / Mandarin Oriental
territory): big edge-to-edge photography, ivory and white sections, deep navy for the scrolled
header, dark sections and footer, champagne gold for hairlines, small labels and the primary button.
Headings in Playfair Display, text and UI in Manrope.

Preview: `http://127.0.0.1:8000/<path>?design=a&locale=en` (always check `locale=mk` too).

Done (wave 1): **Home, Rooms/Index, Rooms/Show, Booking, Contact**.
Wave 2 · venues: **About, Restaurant, MenuOfTheDay (noindex, not linked), TennisRestaurant, Congress, Celebrations** (page-only styles in each page's `<style>`; shared bits at the end of `a.css` under "wave 2 – venues").
Wave 2 · leisure: **Activities, Amenities, Gallery, News/Index, News/Show, Page** (page-specific CSS in each page's `<style>`). Every other page falls back to
classic until its file exists in `Pages/` (same name as in `resources/js/Pages`).

---

## Files

| Path | What |
| --- | --- |
| `resources/css/designs/a.css` | The whole design system: tokens, base, components, page parts. Imported once by `Layout.vue`. |
| `resources/views/partials/design-head-a.blade.php` | theme-color + preload of the Playfair file for the current language. |
| `Layout.vue` | `SeoHead` (same SEO props as classic `Layout.vue`) + `SiteHeader` + `<main>` + `SiteFooter`. |
| `Components/*.vue` | Reusable pieces (below). |
| `lib/media.js` | `asset()`, `img()`, `dimensions()`, `ratio()`, `useHeroImage()`. |
| `lib/photos.js` | `PHOTOS` (the hotel photo library with 5-language alt texts) + `usePhotos()`. |
| `lib/rooms.js` | Room helpers: price, localized facts, bed labels, amenity icons/labels. |
| `lib/copy.js` | `useCopy()` (short shared UI texts in 5 languages), `LOCALES`, `formatNumber()`. |
| `lib/nav.js` | `useNav()` → `primary` (menu overlay, with photo keys) and `secondary` links. |
| `lib/reveal.js` | `vReveal` directive: fade-up on scroll. |
| `lib/placeholders.js` | `isUsablePhoto(path)` (false for grey demo files: img/restaurant/slides/*, banner_bg*, img/blog-N, img/rooms/N.jpg, local_amenities_N, the drone poster, SVGs), `cmsPhoto(path, fallbackKey)`. Use it for every CMS/DB image. |
| `lib/news.js` | `useNews()` → `photo(post)` (record photo or a library fallback), `hasOwnPhoto`, `photoAlt`, `category` (localized), `date`, `isoDate`. |
| `Pages/**` | Page components, names mirror classic exactly. |

Import everything with the `@/Designs/A/...` alias.

---

## Tokens (CSS custom properties on `:root[data-design="a"]`)

**Colour**
- `--a-white #fff`, `--a-ivory #f8f5f0` (alternate section background), `--a-ivory-deep #efe9df` (image placeholders)
- `--a-navy #0f1c2e` (header when scrolled, dark sections, CTA band), `--a-navy-deep #0a1422` (footer), `--a-navy-soft`
- `--a-gold #b39361` (rules, icons, primary button background), `--a-gold-hover`
- `--a-gold-ink #866639` — gold **text** on white/ivory (passes AA). `--a-gold-light #cdb27f` — gold text on navy/photos.
- `--a-text #1f1f1f`, `--a-muted #5e5a55`, `--a-on-dark`, `--a-on-dark-muted`, `--a-line`, `--a-line-strong`, `--a-sand` (hairlines on ivory)
- Never put `--a-gold` text on white (2.9:1). Gold buttons use **navy text**.

**Type** — `--a-serif` (Playfair Display Variable, weight 400), `--a-sans` (Manrope Variable)
- `--a-fs-display` 40→72px (home hero H1), `--a-fs-h1` 38→64 (page hero H1), `--a-fs-h2` 32→52, `--a-fs-h3` 24→32, `--a-fs-h4` 20→24
- `--a-fs-lead` 17→20, `--a-fs-body` 16→17, labels 12px tracked `0.22em` uppercase, buttons 13px tracked `0.16em` uppercase
- Headings are sentence case, serif, regular weight, navy (`.a-site h1…h4` already set font/colour).

**Space / shape / motion**
- `--a-container 1240px` + `--a-gutter` (20→48px), `--a-section` (80→136px vertical padding)
- `--a-radius 2px`, `--a-header-h` (72 / 92px), `--a-overlap` (56 / 72px — how far a card overlaps a hero)
- `--a-ease cubic-bezier(.22,.61,.36,1)`, durations 600–900ms, `--a-shadow-card`, `--a-shadow-soft`

---

## Layout & utility classes

- `.a-container` (`--narrow` 880px) · `.a-section` (`--tight`, `--after-overlap` when the section follows an overlapping card)
- Backgrounds: `.a-bg-white`, `.a-bg-ivory`, `.a-bg-navy` (headings turn white). Alternate white / ivory; use navy sparingly.
- `.a-split` two columns ≥1024px (5fr/6fr; `--even`; `--wide` 7fr/5fr, top-aligned) · `.a-grid-3` (1 → 2 → 3 cols)
- `.a-overlap` pulls a block up over the bottom edge of the hero above it (`BookingBar` does this itself).
- Type helpers: `.a-label` (gold tracked label with a short rule; `--ruled` rule on both sides, `--light` on dark, `--plain` no rule),
  `.a-h1`–`.a-h4`, `.a-lead`, `.a-text`, `.a-prose` (CMS HTML), `.a-rule` (`--gold`), `.a-dot` (gold middle dot)
- `.a-actions` (button row), `.a-panel` (white card with shadow; `--center`), `.a-aside` (navy card; `--sticky`)
- `.a-price` (`<span class="a-price__from">From</span> <strong>€80</strong> <span class="a-price__unit">/ night</span>`)
- `.a-zoom` on an image wrapper → slow zoom on hover of the parent card · `.a-stretched` makes a link cover its card
- `.a-sr-only`, `html.a-no-scroll`

---

## Components (`Components/`)

| Component | Props (main) | Use |
| --- | --- | --- |
| `Button` | `href`, `variant` gold\|navy\|outline\|light\|link\|link-light, `size` sm\|md\|lg, `arrow`, `icon`, `block`, `external`, `type`, `disabled` | Internal `href` → Inertia `Link`; `tel:`/`mailto:`/http → `<a>`; no href → `<button>`. |
| `Icon` | `name`, `size`, `stroke` (px, non-scaling), `title` | Thin line icons: pool, spa, fitness, tennis, restaurant, congress, parking, reception, wifi, dining, cocktail, rings, heart, leaf, capsule, cup, key, ball, football, sunrise, bell, snow, safe, shield, flower, mic, tv, minibar, laundry, bath, steam, massage, vip, car, lan, bed, area, guests, phone, mail, pin, clock, calendar, user, globe, arrow-right/left/up-right, chevron-down/right, close, plus, minus, check, expand, instagram, facebook. |
| `SectionHeading` | `label`, `title` (or `#title` slot), `text`, `align` left\|center\|split, `tone` dark\|light, `as`, `size` lg\|md; slots default, `#actions` | Every section starts with one. `split` = title left, text/actions right. |
| `HeroSlider` | `slides` [{ path, alt, caption, position }], `label`, `title`, `text`, `interval` | Home only. Slide 1 must be the page's preloaded hero photo. |
| `PageHero` | `image` (fallback path = the photo in `config/designs.php` heroes.a, or the record's photo), `alt`, `label`, `title`, `text`, `crumbs` [{label, href?}], `size` tall\|medium, `position`, `overlap`, `preloaded` | Inner page hero (72vh / 58vh), H1, breadcrumb. Set `:overlap="false"` when nothing overlaps it; `:preloaded="false"` when `image` is not the server-preloaded photo (a record whose own photo is a placeholder). |
| `BookingBar` | `defaults` {check_in, check_out, adults, children}, `overlap` | White card over the hero: dates + guests → `/rooms?…` (online booking on) or Call / Email / Enquire (off). |
| `RoomCard` | `room`, `href`, `sizes`, `as` | 4:3 photo, name, m² · guests · bed, From €X / night, View details. |
| `ImageCard` | `image` (img attrs), `label`, `title`, `text`, `href`, `linkLabel`, `ratio` ('3 / 4'), `position` | Tall photo card with overlay (venues, dining, spa treatments…). |
| `IconFeature` | `icon`, `title`, `text` / slot, `layout` stacked\|inline, `tone` | Facilities grid (`<ul class="a-facilities">`), contact lists, amenity lists. |
| `ParallaxBanner` | `image` (img attrs), `label`, `title`, `text`, `align` left\|center, `position`; slot = buttons | Full-width photo band; CSS scroll-driven drift. |
| `Carousel` | `label`, `item` room\|auto; slot `#head`; children need `.a-carousel__item` | Scroll-snap row with round prev/next buttons (desktop). |
| `GalleryStrip` | `photos` (PHOTOS keys or {path, alt, width, height}), `label`, `title`, `text`; `#actions` | Horizontal strip keeping each photo's shape, opens `Lightbox`. |
| `Lightbox` | `images` [{src, srcset, alt}], `v-model` (open index or null) | Esc / ← → / swipe, focus trap, scroll lock. |
| `NewsCard` | `post`, `layout` card\|feature, `as`, `sizes` | News card (3:2 photo, category · date, title, excerpt, Read more). Add `a-news-grid--<count>` next to `a-grid-3` to balance 1, 2 or 4 cards. |
| `CtaBand` | `label`, `title`, `text`; slot = buttons | Navy band with a double gold frame, ends inner pages. |
| `Field` | `id`, `label`, `error`, `hint`, `optional`, `full` | Wrap `<input class="a-input">`, `<div class="a-select"><select>`, `<textarea class="a-textarea">` inside `<div class="a-form-grid">` (`--3` for three columns). |
| `Alert` | `tone` success\|error\|info\|warning, `title` | Flash success, validation summary, availability state. |
| `KeyFacts` | `items` [{icon, label, value}] (four), `label`, `note`; slot = action | White facts card on the hero's bottom edge (venue pages); reuses `.a-facts`. Keep the hero's default overlap and follow it with `a-section--after-overlap`. |
| `VenueGallery` | `photos` [{path, width, height, alt}], `columns` | Grid of the small 400–500px venue photos; tiles never exceed a photo's own width, opens `Lightbox`. |
| `EnquirySection` | `id`, `label`, `title`, `text`, `background`; slot = form panel | Heading + phone / sales email beside the enquiry form (Congress, Celebrations); `id` is the "Send an enquiry" anchor. |
| `SiteHeader`, `MenuOverlay`, `SiteFooter`, `LanguageSwitcher` | — | Used by `Layout.vue`; `LanguageSwitcher variant="dropdown|inline"`. |

---

## Conventions

- **Text**: reuse `t()` keys and CMS fields where classic uses them; every new string is
  `ml({ en, mk, sr, tr, sq })` with natural Macedonian Cyrillic. No clichés, no "award-winning / best /
  city centre / star ratings", no invented numbers. Allowed facts are in the redesign brief
  (Vardar right bank, next to the city park, ~3 km from the center, congress up to 1,500, banquets up to 750,
  24/7 reception, check-in 14:00 / check-out 11:00 from `site.hotel`). English copy uses "center".
- **Photos**: use `usePhotos()` keys (alt texts done) — never the drone poster/video, never the stock
  restaurant photos large. Small 400–500px images only at their own size. Portrait photos are flagged.
- **Images**: hero → `PageHero` / `useHeroImage()` (never lazy). Everything else:
  `<img v-defer v-bind="img(path, sizes)" loading="lazy" decoding="async">` inside an aspect-ratio box.
- **Motion**: `v-reveal` (optionally `v-reveal="2"` for a stagger) on blocks below the fold, never on the hero.
  Hover zoom via `.a-zoom`. Everything respects `prefers-reduced-motion` (slider stops, reveals show at once).
- **Forms**: same routes and field names as the classic page, `Honeypot` where classic has it,
  `Field` + `Alert` for errors, `$page.props.flash.success` for success.
- **Online booking**: `useOnlineBooking()` — when off, never show a booking form; offer Call / Email / Enquire.
- **Headings**: one H1 (the hero), H2 per section (SectionHeading), H3 in cards.
- **Accessibility**: real links (`Link`/`a`), buttons for actions, visible gold focus ring, `aria-labelledby` on sections.
- **CSS**: add new page-part styles to `a.css` under "page parts", prefixed `a-`. No scoped styles needed.
- Leave room for the preview switcher at the bottom-left (the footer already pads for it).

---

## Page skeleton

```vue
<script setup>
import { useI18n } from 'vue-i18n';
import Layout from '@/Designs/A/Layout.vue';
import PageHero from '@/Designs/A/Components/PageHero.vue';
import SectionHeading from '@/Designs/A/Components/SectionHeading.vue';
import ImageCard from '@/Designs/A/Components/ImageCard.vue';
import CtaBand from '@/Designs/A/Components/CtaBand.vue';
import Button from '@/Designs/A/Components/Button.vue';
import { useLocale } from '@/composables/useLocale';
import { usePhotos } from '@/Designs/A/lib/photos';
import { useCopy } from '@/Designs/A/lib/copy';
import { vReveal } from '@/Designs/A/lib/reveal';

const props = defineProps({ sections: Object, seo: { type: Object, default: () => ({}) } }); // = classic page props
const { t } = useI18n();
const { ml } = useLocale();
const photo = usePhotos();
const copy = useCopy();
</script>

<template>
    <Layout :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
            :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls">
        <PageHero image="img/library/spa-pool-lights.webp" :alt="…" :label="…" :title="…" :text="…"
                  :crumbs="[{ label: … }]" :overlap="false" />

        <section class="a-section a-bg-white" aria-labelledby="x-title">
            <div class="a-container">
                <SectionHeading align="split" :label="…" :text="…">
                    <template #title><span id="x-title">…</span></template>
                </SectionHeading>
                <div class="a-grid-3">
                    <div v-for="(card, i) in cards" :key="card.key" v-reveal="i">
                        <ImageCard :image="photo(card.photo, '(min-width: 1024px) 33vw, 90vw')" :title="…" :text="…" :href="…" :link-label="copy.discover" />
                    </div>
                </div>
            </div>
        </section>

        <CtaBand :label="copy.reservations" :title="…" :text="…">
            <Button href="/contacts" variant="gold" arrow>{{ copy.sendEnquiry }}</Button>
        </CtaBand>
    </Layout>
</template>
```

Typical rhythm: hero → (overlapping card) → ivory intro (`a-split` text + photo) → white content →
full-width `ParallaxBanner` → ivory grid → navy `CtaBand` → footer.

## Notes

- Heroes per page: `config/designs.php` → `designs.a.heroes` (the server preloads that photo). Pass the
  same path as `PageHero`'s `image`. Already set: Home twilight, About / Contact exterior by day,
  Rooms/Index presidential living, Amenities spa-pool-lights, Restaurant and MenuOfTheDay terrace-cocktail,
  TennisRestaurant teniszaweb, Congress congress-hall, Celebrations celebrations-banner, Gallery / Page
  presidential salon, News/Index presidential study. Record pages (Rooms/Show, News/Show, Booking) use the
  record's photo — don't add them. Don't add Activities either (its split hero is preloaded at 50vw).
- The dev server (Vite) caches `public/assets/paradise/responsive/manifest.json` and ignores `public/` in its
  watcher, so after new responsive variants are generated it may serve originals until Vite restarts.
  Production builds are unaffected.
- After adding a new page file, `touch resources/js/app.js` so Vite's page glob picks it up.
