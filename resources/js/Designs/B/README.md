# Design B — "Concrete & Sun"

Skopje's brutalist modernism (raw concrete, hard grids, oversized type) with one warm accent:
the sun. Night/concrete sections alternate with bone sections; sun yellow is reserved for
CTAs, price chips, indexes and highlights. Preview: `/?design=b&locale=en` (always check `locale=mk`).

All pages are built. **Art-direction pass (Dec 2026)** — calm, photo-first, "expensive not loud":

* No numbering ("(01)"), coordinates, clocks, marquees, ring badges or chips on photos. `SectionHead`
  and `EnquiryBand` ignore `index`; `Frame` hides numeric captions; `PageHero` ignores `index`, `max`,
  `minChars*` and the `top`/`meta` slots.
* `PageHero` = full-bleed photo, kicker (`eyebrow`), an uppercase Unbounded `<h1>` capped by its longest
  word (`--word`, `--b-k`; wider factor for Cyrillic), one `lead`, actions in the default slot
  (`.b-hero__actions`: one sun `Btn` + one `.b-textlink`).
* Display copy is written per page in `ml({ en, mk, sr, tr, sq })` (no CMS slogans in big type). Long
  words: use `longestWord()` from `useB` as `--word` on display headings (`.b-cta__title`, `.b-thero__title`).
* Type-led hero: `.b-thero` (Restaurant, Menu of the day). Closing band: `CtaBand` (one line + call /
  enquire). Labels use the body font (`.b-label`, `.b-kicker`); mono is kept for buttons and numbers.
* Hero photos per page: `config/designs.php` → `designs.b.heroes` (library photos).

## Files

| Path | What |
|---|---|
| `resources/css/designs/b.css` | The whole design system (tokens, base, components, motion). Imported by `Layout.vue`. |
| `Designs/B/Layout.vue` | SeoHead + Header + menu dialog + phone pill bar + closing CTA band + Footer. |
| `Designs/B/composables/useB.js` | `useB()` (labels in 5 locales, nav, booking CTA, room helpers) + `asset`, `pad`, `plain`, `formatPrice`, `AMENITIES`, `LOCALES`. |
| `Designs/B/directives.js` | `vReveal`, `vCount`. |
| `Designs/B/Components/*` | Reusable components (below). |
| `resources/views/partials/design-head-b.blade.php` | Preloads the Unbounded display font (Latin, Cyrillic for `mk`). |

Everything is scoped under `.b-app` (the Layout root), so B's CSS never leaks into classic pages.
Page-only layout CSS goes in an unscoped `<style>` block of the page with `b-<page>__…` class names
(see `Home.vue`, `Contact.vue`); anything reusable goes into `b.css`.

> Dev-server gotcha: Vite here does not notice **new directories** or new page files. After creating a
> folder (e.g. `Pages/News`), rename it away and back (`mv News News_ && mv News_ News`), and to make
> `app.js`'s page glob pick up new pages, change app.js's content and change it back (append and remove a newline).
> `touch` is not enough.

## Page skeleton

```vue
<script setup>
import Layout from '../Layout.vue';                   // '../../Layout.vue' from a sub-folder
import { useB } from '../composables/useB';
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
const props = defineProps({ /* exactly the classic page's props */ seo: { type: Object, default: () => ({}) } });
const { t, ml, site, L, onlineBooking } = useB();
</script>

<template>
    <Layout :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
            :canonical="seo.canonical" :schema="seo.schema" :alternateUrls="seo.alternateUrls">
        <PageHero image="img/restaurant/restaurant_hero.webp" :title="t('restaurant.title')" :eyebrow="…" index="01" />
        <section class="b-section b-section--after-hero b-tone-night"> … </section>
        <section class="b-section b-tone-bone"> <div class="b-wrap"> <SectionHead index="02" … /> … </div> </section>
    </Layout>
</template>
```

* **One `<h1>`**: PageHero renders it (FitText). Section titles are `h2` (SectionHead), cards `h3`.
* **Hero image** = the server's preloaded LCP: `PageHero image="…"` uses `useHero()` with that path as
  fallback; keep the path in sync with `App\Support\HeroImage` (100vw). Never lazy, never opacity 0.
* The first section after a hero gets `b-section--after-hero` (room for the title hanging over the edge).
* `Layout` renders the sun **CTA band** (book / enquire + call + check-in/out) before the footer. Pass
  `:hideBookingSection="true"` when the page ends with its own booking block, or `:cta="{ title, eyebrow, text }"`
  to use CMS texts (Home passes the `booking` section).
* Online booking off (`onlineBooking` false) → never show booking forms; use `L.enquire` → `/contacts`
  and `L.call` → `site.contact.phone_href` (BookingCapsule, CtaBand and `bookCta` already do this).

## Tokens (CSS custom properties on `.b-app`)

* Palette: `--b-night #0f0f0e`, `--b-concrete #1c1c1a`, `--b-concrete-2`, `--b-bone #eee9df`, `--b-bone-2`,
  `--b-muted #8e8a82` (AA on night), `--b-ink-muted` (AA on bone), `--b-sun #f2b71b`.
* **Tone classes** set the background and remap the semantic variables — use them on sections/cards:
  `b-tone-night` · `b-tone-concrete` · `b-tone-bone` · `b-tone-sun`. Inside, use `--b-bg`, `--b-fg`,
  `--b-fg-muted`, `--b-fg-soft` (body copy), `--b-line`, `--b-line-strong`, `--b-surface`, `--b-accent`
  (fills), `--b-accent-ink` (accent text: sun on dark, night on bone/sun), `--b-on-accent`, `--b-danger`, `--b-ok`.
  Rhythm: night → sun marquee → bone → night → bone → sun CTA → night footer. Never sun text on bone.
* Type: `--b-font-display` (Unbounded, wide; uppercase for big words, sentence case for h2/h3),
  `--b-font-body` (Onest), `--b-font-mono` (Geist Mono: labels, numbers, buttons).
  Scale: `--b-fs-display|h1|h2|h3|h4|lead|body|small|label`.
* Space/shape: `--b-gutter`, `--b-gap`, `--b-section`, `--b-max` (1680), `--b-header-h`,
  `--b-r-xs|sm|r|lg|pill`. Motion: `--b-ease` = cubic-bezier(.7,0,.2,1), `--b-ease-out`, `--b-dur-fast|dur|dur-slow`.

## CSS classes

* Layout: `b-wrap` (max width + gutters), `b-section` (+ `--tight`, `--after-hero`, `--flush-top`),
  `b-grid` (4/8/12 columns; children default to full width — place them with page CSS or Tailwind
  `lg:col-span-*`), `b-cq` (container for cqi sizing), `b-stack-y` (`--gap`).
* Type: `b-display`, `b-h1` (uppercase), `b-h2`, `b-h3`, `b-h4`, `b-lead`, `b-label` (mono caps),
  `b-index` (mono accent number), `b-num` (tabular mono), `b-muted`, `b-soft`, `b-accent`, `b-prose`
  (for CMS HTML), `b-dot` (+ `--pulse`), `b-sr` (visually hidden).
* Actions: `b-btn` via `<Btn>`; `b-link` (wiping underline), `b-more` + `b-more__icon` ("Read more →"
  with a circle arrow), `b-icon-btn` (round icon button), `b-chip` (+ `--sun`, `--glass` over photos,
  `--solid`, `--lg`), `b-chips` (wrap row).
* Forms: `b-form`, `b-form__row b-form__row--2|--3`, `b-fieldset` + `b-fieldset__legend`, `b-input` (input,
  select, textarea, date), `b-stepper`, `b-alert` (+ `--ok|--error|--warn|--info`), `b-inline-form`
  (pill input + round submit, see Footer newsletter).
* Patterns: `b-bento` + BentoTile, `b-ilist` (IndexList), `b-rail` (Rail), `b-feature(s)` (big photo row with a
  giant sun number hanging off the photo, `--flip` to mirror — Rooms/Index), `b-specs` (mono dl table,
  `--cols`, `b-specs--3`), `b-stats` + Stat (`--cols`, `--stat-size`), `b-stack` (StackCards), `b-frame`
  (Frame), `b-map` (grayscale Google map that colours on hover), `b-cta` (sun band), `b-badge-sun`.
* Scroll-driven (progressive, inside `@supports (animation-timeline: view())` + no-preference):
  `b-parallax` (on a frame: the img drifts), `b-sd-grow` (big type scales up while entering),
  `b-sd-track` (tracking tightens — use once per page, it animates letter-spacing),
  `b-sd-exit` (lifts/fades while leaving, Home wordmark). Footer wordmark drift and stack-card
  shrink are built in.

## Components (`Designs/B/Components`)

| Component | Props (main) | Notes |
|---|---|---|
| `Btn` | `href`, `label`, `variant` sun\|bone\|night\|ghost, `size` sm\|md\|lg, `icon` (Icon name or `false`), `type`, `block`, `round`, `disabled`, `external` | Link for internal hrefs, `<a>` for http/tel/mailto/#, `<button>` without href. Rolling label hover. Use `label` (not the slot) to get the roll effect. |
| `Icon` | `name`, `size`, `label` | Inline stroke icons: arrows, phone, mail, pin, calendar, guests, bed, area, view, door, bath, plus/minus, close, menu, search, check, alert, clock, globe, expand, loader, instagram, facebook, wifi. |
| `SunMark` | — | 8-ray sun motif (currentColor). `class="b-sun-spin"` rotates slowly. |
| `FitText` | `text` (\<br\> = break), `lines`, `tag`, `minChars` (phones, 8), `minCharsWide` (≥1024px, 11), `max`, `min`, `cq`, `anim` | Oversized uppercase words packed into lines, sized from the longest line, so line count/height never depend on font loading (no CLS). Headings get an aria-label. `cq` sizes to the nearest `.b-cq` instead of the viewport. |
| `RevealText` | `text`, `tag` | Words rise out of a mask when visible (CMS `<br>` kept). |
| `SectionHead` | `eyebrow`, `title`, `lead`, `tag`, `titleClass`, `split`, `center`; slots default, `aside` | Optional kicker + big title (no numbering). |
| `PageHero` | `image` (LCP path), `img` (attrs override), `alt`, `pos`, `posMobile`, `title`, `eyebrow`, `lead`, `size` default\|tall\|short; default slot (actions) | Full-bleed inner-page hero, h1 sized by its longest word. |
| `BookingCapsule` | `defaults` {check_in, check_out, adults, children} | Dates · guests · search → `/rooms?…` (classic's query). easepick themed for B. Booking off → coming-soon capsule with Call + Enquire. |
| `Marquee` | `items`, `tone`, `tilt` (true\|'r'), `reverse`, `small`, `speed` | Decorative band; reduced motion stops it. Wrap in a split-colour container when tilted between two tones (see `.b-split-band` in Home). |
| `BentoTile` | `title`, `text`, `meta`, `index`, `href`, `image`, `pos`, `size` xl\|lg\|tall\|wide\|sm\|xs, `tone` image\|sun\|bone\|line, `icon` | Use inside `<div class="b-bento">` (12 cols desktop / 2 phone, dense flow). Row sums: xl 7×2 + lg 5 + lg 5; tall 5×2 + wide 7; sm 4 + xs 3. |
| `IndexList` | `items` [{title, text, meta, href, image}], `start`, `cols` 1\|2, `titleTag` | 01/02… rows; with `image` the photo clip-reveals beside the row on hover (desktop). |
| `Rail` | `label`, `itemWidth`, `listClass`, `nav` | Native scroll-snap rail (full-bleed: place it outside `.b-wrap`), progress bar on a scroll timeline, prev/next on desktop. Children are `<li>`s. |
| `RoomCard` | `room`, `index`, `href`, `sizes`, `tag` | Dark card: "01" + sun price chip (only if the room has a price) + mono specs. |
| `StackCards` | `items` [{eyebrow, title, text, href, cta, image, pos, tone}] | Sticky stacking cards; covered cards shrink/dim (scroll-driven). |
| `Stat` | `value` (number counts up; strings like "24/7" stay), `suffix`, `label` | Inside `<div class="b-stats" style="--cols: 4">`. |
| `Frame` | `src`, `alt`, `ratio`, `sizes`, `pos`, `reveal`, `parallax`, `round`, `caption`, `delay` | Below-the-fold image in an aspect-ratio box: lazy + `v-defer` + responsive WebP variants. |
| `Field` | `id`, `label`, `error`, `hint`, `optional`, `span`; scoped slot `{ attrs }` | `<Field id="email" :label="…" :error="form.errors.email" v-slot="f"><input id="email" class="b-input" v-bind="f.attrs"></Field>` — wires aria-invalid/describedby. |
| `Lightbox` | `images` [{src, alt}], `v-model` (index or null) | Modal `<dialog>`, arrows/Esc/swipe. Reuse for Gallery. |
| `LangSwitch` | `codes` | All 5 locales as `/locale/{code}` links. |
| `Header`, `MenuOverlay`, `MobileBar`, `Footer`, `CtaBand` | — | Used by Layout only. |

## Motion & reveals

* `import { vReveal, vCount } from '../directives'` then `v-reveal` (rise), `v-reveal="'clip'"` (wipe up — for
  frames/media; it clips the children), `'clip-x'`, `'fade'`, `'scale'`. Stagger siblings with `style="--d: 1"`
  (90ms steps). `v-count="1500"` counts up. Both are no-ops with reduced motion. **Never** on hero/above-the-fold
  content (heroes use CSS entrance animations that only use transform).
* Durations 240–820ms, `--b-ease`; animate only transform / opacity / clip-path (the one exception is
  `b-sd-track`). Reduced motion: everything is shortened to 1ms, marquee stops, reveals show immediately.
* Hover only inside `@media (hover: hover)`. Focus: 2px sun outline (night on bone/sun) — keep it.

## Images, text, data

* Theme images: `asset('img/…')` or `responsiveImage(path, sizes)` (WebP variants when listed in
  `public/assets/paradise/responsive/manifest.json`). Below the fold: `loading="lazy" decoding="async" v-defer`
  + width/height or an aspect-ratio box. Use `Frame` when in doubt.
* New UI text: add it to `L` in `useB.js` (all five locales, correct Macedonian Cyrillic) or inline
  `ml({ en, mk, sr, tr, sq })`. Prefer existing `t()` keys and CMS fields. Don't invent facts — numbers
  shown on Home (1500 / 750 / 4 courts / 24/7) come from classic page texts and Settings.
* Long Macedonian words: big type uses FitText (never overflows); for normal headings keep
  `text-wrap: balance` and test 390px with `locale=mk`.
* Forms post exactly like classic (same route, field names, `Honeypot`, `preserveScroll`), show
  `form.errors.*` through `Field`, and flash success with `b-alert b-alert--ok`.

## Wave 2 – leisure pages (Activities, Amenities, Gallery, News/Index, News/Show, Page)

| Component / file | Props (main) | Notes |
|---|---|---|
| `CourtBooking` | `courts` | The court booking form of Activities: classic logic verbatim (GET `/activities/available-slots`, `courtPricing.js` time bands, POST `/activities/book` + Honeypot). Radio cards/pills for type/court/option, slot buttons (`aria-pressed`), live price "ticket". |
| `Timetable` | `rows` [{label, value, days}], `size` md\|lg | Mono opening-hours table from `site.hours`; the row open now (Skopje time, `composables/hours.js`) gets a pulsing marker. |
| `GalleryLightbox` | `images` [{full: {src, srcset, sizes}, alt, caption, meta}], `v-model` | Gallery viewer on a native `<dialog>`: ←/→/Home/End, Esc, swipe (down closes), counter + progress, caption, neighbours preloaded. |
| `NewsCard` | `post`, `index`, `feature`, `titleTag`, `delay` | One-link news card; `feature` = lead story. `.b-news-grid` (in the component) lays cards out 1/2/3 columns. |
| `composables/dates.js` | `formatDate`, `formatDay`, `isoDate` | Locale dates in Skopje time; Macedonian/Albanian month names built in (Chrome has no Intl data for `mk`/`sq`). |

* Activities: split hero (tennis = preloaded LCP at 50vw, spa pane `fetchpriority="low"`), ARIA tabs Sport | SPA
  (←/→/Home/End, `#spa` opens the spa tab, View Transition when supported).
* Gallery: categories from the CMS (classic labels), filter chips (View Transition), a 4-column mosaic whose
  last row is always complete (`spansFor()`), missing files fall back to a sun placeholder; when the CMS gallery is
  empty the hotel's own site photography is shown.
* `Page` (generic CMS page) has no public route at the moment (`PageController@show` isn't registered).

## Wave 2 – venues (About, Restaurant, MenuOfTheDay, TennisRestaurant, Congress, Celebrations)

| Piece | What |
|---|---|
| `Components/OpenNow.vue` | `hours` ("07:00 – 23:00" from Settings), `glass` — live "Open now / Closed now" pill (Skopje time, after mount). |
| `Components/EnquiryBand.vue` | Closing sun band with a night form card (`id`, `index`, `eyebrow`, `title`, `text`; slots default = form, `aside` = `.b-enq__lines` contact rows). Use with `hideBookingSection`. |
| `Components/VenueGallery.vue` | Small-photo gallery + Lightbox: `layout` grid\|rail, `cols`, `ratio`, `stagger`, `sizes`. |
| `Components/RingBadge.vue` | Round badge with a turning ring of mono text (`text`, `tone` sun\|night\|bone, slot = centre mark). |
| `Components/SetupPlans.vue` | Congress floor-plan viewer (tabs + animated seat plans, auto-cycles until the visitor interacts). |
| `composables/hours.js` | `parseRange`, `parseTime`, `isOpen`, `fmtMinutes`, `useSkopjeClock()`. |
| `data/*.js` | Classic fallback texts per locale (About sections, menu-of-the-day samples, congress equipment). |
