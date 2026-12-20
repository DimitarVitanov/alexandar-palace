# Design B · "Cinematic"

Dark, full-bleed photography, very little and very elegant text. Think Bulgari / EDITION / Aman:
every screen is a big photo; type is thin, uppercase and widely tracked; one accent colour (sand)
used only for thin lines, small labels and hovers. Motion is slow (900–1400 ms) and calm.

**Never:** small framed photos floating in empty space, chunky/bold display type, bento grids,
yellow, icons everywhere, numbered labels "(01)", marquees, clumsy CMS sentences set huge.

Files:

| What | Where |
| --- | --- |
| Pages (names mirror classic) | `Pages/Home.vue`, `Pages/Rooms/Index.vue`, `Pages/Rooms/Show.vue`, `Pages/Booking.vue`, `Pages/Contact.vue`, `Pages/About.vue`, `Pages/Restaurant.vue`, `Pages/MenuOfTheDay.vue`, `Pages/TennisRestaurant.vue`, `Pages/Congress.vue`, `Pages/Celebrations.vue`, `Pages/Activities.vue`, `Pages/Amenities.vue`, `Pages/Gallery.vue`, `Pages/News/Index.vue`, `Pages/News/Show.vue`, `Pages/Page.vue` |
| Layout (SEO + header + menu + footer) | `Layout.vue` |
| Components | `Components/*.vue` (below) |
| Shared texts, nav, room helpers | `lib.js` → `useB()` |
| CMS photos (demo-file filter, library fallback), dates | `media.js` |
| Scroll reveal directive | `reveal.js` → `vReveal` |
| Stylesheet (tokens + all component CSS) | `resources/css/designs/b.css` |
| Head tags (dark canvas, font preload) | `resources/views/partials/design-head-b.blade.php` |
| Hero photo per page (preloaded LCP) | `config/designs.php` → `designs.b.heroes` |
| Macedonian glyphs for Jost | `fonts/jost-mk-*.woff2` (see "Fonts") |

---

## Page skeleton

```vue
<script setup>
import { computed } from 'vue';
import Layout from '../Layout.vue';                       // '../../Layout.vue' in a subfolder
import PageHero from '../Components/PageHero.vue';
import SectionTitle from '../Components/SectionTitle.vue';
import Chapter from '../Components/Chapter.vue';
import ClosingCall from '../Components/ClosingCall.vue';
import Button from '../Components/Button.vue';
import { useHero } from '@/composables/useResponsiveImage';
import { vReveal } from '../reveal';
import { useB, asset } from '../lib';

const props = defineProps({ /* exactly the classic page's props */ seo: { type: Object, default: () => ({}) } });
const heroImg = useHero();                                // server-preloaded hero (config/designs.php)
const { t, ml, s, site, siteName, onlineBooking } = useB();
const copy = computed(() => ({
    title: ml({ en: 'The Spa', mk: 'Спа центар', sr: 'Spa centar', tr: 'Spa', sq: 'Spa' }),
}));
</script>

<template>
    <Layout :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
            :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls">
        <PageHero :image="heroImg(asset('img/library/spa-relax.webp'))" alt="…" :label="siteName" :title="copy.title" text="One short line." />

        <section class="b-section" aria-labelledby="spa-intro">
            <div class="b-container">
                <SectionTitle id="spa-intro" label="Wellness" title="Water and warmth" text="Short lead text." />
            </div>
        </section>

        <Chapter image="img/library/spa-pool-lights.webp" alt="…" label="…" title="…" text="…" align="left"
                 :links="[{ href: '/contacts', label: s.sendEnquiry }]" />

        <ClosingCall image="img/library/hotel-twilight.webp" alt="…" :label="siteName" title="Plan your stay">
            <Button :href="onlineBooking ? '/booking' : '/contacts'" variant="sand">{{ onlineBooking ? s.bookStay : s.sendEnquiry }}</Button>
        </ClosingCall>
    </Layout>
</template>
```

Rules for every page:

- **Exactly one `<h1>`**: `PageHero` renders it (Home renders its own in the opening screen). Sections use h2, cards h3.
- **The first screen is always a full-bleed photo** via `PageHero` with `useHero()`. Add the page's photo to
  `config/designs.php` → `b.heroes` (re-read the file before editing; only touch the `b` block). Rooms/Show,
  News/Show and Booking use the record's own photo; Activities keeps its 50vw split hero.
- **Props**: identical to the classic page (read `resources/js/Pages/<Name>.vue` and its controller). Must not
  throw when optional props/CMS sections are missing or empty (`sections` may be `[]`).
- **Forms**: same route + same field names as classic, `Honeypot` included, errors under each field
  (`Field` component), flash success shown. Online booking off → show the `comingSoon` state (from `useB()`).
- **Text**: reuse `t('…')` keys and CMS fields; every new string goes through `ml({ en, mk, sr, tr, sq })`
  with natural Macedonian Cyrillic. Short, factual copy; no "unique experience", "award-winning", star ratings.
- **Photos**: library photos are 2400px (`img/library/*`); 400–500px thumbnails may never be shown larger than
  their size. No drone poster/video, no stock restaurant cheese board.
  `img/celebrations/hero-celebration*.jpg` and `hero-svadba.jpg` look 1920px but are blurry upscales of
  small photos: don't use them (the banquet photo is `img/celebrations/celebrations-banner.webp`).
- **Links**: internal pages via `Button`/Inertia `<Link>`; booking URLs with query strings via `native`.

---

## Tokens (CSS custom properties on `.b-site`)

| Token | Value | Use |
| --- | --- | --- |
| `--b-black` | `#0c0b0a` | page background |
| `--b-coal` / `--b-coal-2` | `#16140f` / `#1f1c17` | alternate sections (`.b-section--coal`), cards |
| `--b-ink` | `#f4efe8` | text, headings |
| `--b-ink-2` / `--b-ink-3` | ink at 76% / 56% | body text / meta (both AA on black) |
| `--b-sand` | `#bfae94` | the only accent: rules, labels, hover, primary button |
| `--b-line` / `--b-line-2` | ink at 14% / 30% | hairlines, borders |
| `--b-error` / `--b-success` | `#eba892` / `#c3cfae` | form messages |
| `--b-font` | Jost (+ "Jost MK") | everything |
| `--b-fs-label` 11px · `--b-fs-small` 13px · `--b-fs-body` 16→17px · `--b-fs-lead` 17–19px | | |
| `--b-fs-h3` 18–22px · `--b-fs-h2` 26–44px · `--b-fs-h1` 30–56px | | |
| `--b-gutter` | `clamp(20px, 5.2vw, 80px)` | side padding |
| `--b-max` / `--b-narrow` | 1320px / 760px | container widths |
| `--b-section` | `clamp(96px, 12vw, 184px)` | vertical section padding |
| `--b-header-h` | 64px / 88px (≥768) | fixed header height |
| `--b-ease` | `cubic-bezier(.19,1,.22,1)` | all motion |
| `--b-t1…t4` | 600 / 900 / 1200 / 1400 ms | durations |
| `--b-switcher-room` | 0 or 64px | auto space above bottom-anchored UI while the design switcher is open |

Everything in b.css is scoped under `.b-site` (the Layout root) so it never leaks into classic pages that
can still be loaded in the same session (and classic's theme.css can't override it). Teleported UI
(e.g. the Lightbox) adds `class="b-site"` on its own root.

## Utility classes

- Type: `.b-label` (11px, .32em tracking, sand; `.b-label--ink` for white), `.b-h1`, `.b-h2`, `.b-h3`,
  `.b-display`, `.b-lead`, `.b-text`, `.b-meta`, `.b-prose` (CMS HTML), `.b-sr` (screen-reader only).
- Rules: `.b-rule` (56px sand line; `--center`, `--long` full-width hairline).
- Layout: `.b-container` (`--narrow`), `.b-section` (`--coal`, `--tight`, `--top-0`), `.b-center`,
  `.b-actions` (`--center`) for button rows, `.b-cards` (3-column card grid).
- Lists: `.b-specs` (label/value rows with hairlines, a `<dl>`), `.b-facts` (+`--4`; big thin values;
  `--num` for big numerals that share a baseline, `<span class="b-unit">km</span>` keeps a unit lowercase),
  `.b-amenities` (two-column list with sand dashes), `.b-trio` (three short columns under a hairline:
  label, `.b-h3`, text), `.b-leader` (a row `name ······ value` with a dotted leader, for hours and menus).
- Panels: `.b-card-frame` (double hairline frame, like a printed menu card), `.b-anchor` (in-page
  anchor target that clears the fixed header, e.g. `#…-form` links from a hero button).
- Forms: `.b-form` (+`--2` two columns, `.b-span-2` full row), `.b-input` (dark, bottom border only;
  inputs, selects, textareas, date inputs), `.b-note` (`--error`, `--success`), `.b-fieldset`.
- Links: `.b-link` (uppercase text + growing line), `.b-underline` (inline link with hover underline).

## Components

| Component | Props | Notes |
| --- | --- | --- |
| `Layout` | same SEO props as classic Layout (`title, description, keywords, image, canonical, alternateUrls, noIndex, ogType, schema, author, publishedTime, modifiedTime, section, tags, hideBookingSection`) + `headerIntro` | Renders SeoHead, header, menu, `<main>`, footer. `headerIntro` (Home only) hides the header wordmark over the opening screen. |
| `PageHero` | `image` (attr object, required), `alt`, `label` (or `#label` slot), `title` (required, the H1), `text`, `size` (`full` \| `tall`), `position`, `mobilePosition`, `caption`, `kenburns` (true), `scrollHint` (true) | Default slot: buttons under the text. Pass `heroImg(asset(path))` so the preloaded LCP image is used. |
| `Chapter` | `image` (path), `alt`, `label`, `title`, `text`, `links` (`[{href,label}]`), `align` (`left` \| `center` \| `right` \| `split`), `position`, `mobilePosition`, `level` (2) | 100svh full-bleed photo screen; photo zooms slowly on scroll. `split` = portrait photo on the right half, text on black (desktop). |
| `ClosingCall` | `image` (path), `alt`, `label`, `title`, `text`, `position`, `contacts` (true: address, phone, check-in/out, reception 24/7), `layout` (`center` \| `frame`) | Default slot = actions; `#planner` slot = full-width `StayPlanner`. `frame`: title at the top, details at the foot (good when the subject is in the middle). |
| `SectionTitle` | `label`, `title`, `text`, `align` (`left` \| `center`), `level` (2), `size` (`h2` \| `h3`), `rule` (true), `id` | Reveals on scroll. Use `id` for `aria-labelledby`. |
| `Button` | `href`, `variant` (`outline` \| `sand` \| `link`), `size` (`md` \| `sm`), `block`, `native`, `type`, `disabled` | `href` → Inertia Link; `native`, `tel:`, `mailto:`, `http` → `<a>`; no href → `<button>`. |
| `Frame` | `src` (path), `alt`, `sizes`, `ratio` (e.g. `"3 / 2"`), `position`, `zoom`, `reveal`, `eager`, `width`, `height` | Image in a fixed box (no CLS), lazy + `v-defer` unless `eager`. `zoom`: scale on scroll; `reveal`: curtain lift. |
| `Rail` | `label` (required) | Horizontal scroll-snap slider: swipe, mouse drag, keyboard, arrows, progress line. Slot: `<li>` items (give them a width). |
| `RoomSlider` | `rooms`, `label`, `title` | Home: full-height slides with m² · guests, name, "From €". |
| `PhotoStrip` | `label` (required), `images` (`[{src, alt}]`), `width`, `height` (the originals' px), `layout` (`rail` \| `wall`), `columns` (4) | For the small 400–500px venue photos: never shown larger than their own size. `rail`: filmstrip in a `Rail`; `wall`: full-bleed even grid (`columns` on desktop, 2 below 1024px), capped at columns × width. |
| `RoomRow` | `room`, `href`, `bookHref`, `flip` | Half-bleed row (photo 64vw to the screen edge). Put directly in a section, not in `.b-container`. |
| `RoomCard` | `room`, `level` (3) | Portrait card (4:5) for short lists. |
| `RoomMeta` | `room` | "28 m² · 2 guests" keeping "m²" lowercase inside uppercase labels (use it instead of `roomMeta()` inside `.b-label`). |
| `StayPlanner` | `checkIn`, `checkOut`, `adults`, `children`, `idPrefix` | Dates + guests → `/rooms?check_in=…` (classic's search). Only show when `onlineBooking`. |
| `Field` | `id`, `label`, `error`, `optional`, `span` | Label + control slot + error. Slot props: `invalid`, `errorId` → bind to the control's `aria-invalid` / `aria-describedby`. |
| `Stepper` | `v-model`, `min`, `max`, `label`, `id` | − value + for guest counts. |
| `Lightbox` | `images` (`[{src, alt}]`), `v-model:index` (null = closed) | Esc / ← → / swipe, focus returns to the opener. |
| `MediaRow` | `src` (path), `alt`, `flip`, `position`, `id` | RoomRow for any subject: half-bleed photo + default slot (label, h2, text, lists, actions). Used by Amenities and Page. |
| `NewsCard` | `post`, `level` (3) | Photo 3:2 (library photo for demo files), date · category, title, excerpt. Grid: `.b-cards.b-newsgrid` (`--2` for two posts). |
| `ScrollHint` | – | "Scroll" + running line; used by heroes. |
| `Wordmark`, `Arrow`, `SiteHeader`, `MenuOverlay`, `SiteFooter` | – | Used by Layout / sliders. |

## `media.js` (CMS photos)

Local and old CMS rows still point to the theme's grey demo files (`img/restaurant/slides/*`, `banner_bg*`,
`img/blog-*.jpg`, `img/rooms/1.jpg`, …). `isPlaceholder(path)` / `realPhoto(path)` filter them, `photoOr(path, id)`
swaps in a library photo, `libraryPhotos(ml)` is the photo library with alt texts in 5 languages (Gallery's
fallback), `formatDate(value, locale)` writes "11 декември 2024" without relying on the browser's locale data,
`localized(value, locale)` reads a plain string or a `{ en, mk, … }` map.

## `useB()` (lib.js)

`{ t, ml, locale, site, siteName, onlineBooking, comingSoon, s, nav, bookHref, bookLabel, isCurrent, guests, price, roomMeta, roomShort }`

- `s`: shared texts in 5 languages (`s.book`, `s.enquire`, `s.bookStay`, `s.sendEnquiry`, `s.discover`,
  `s.viewAll`, `s.from`, `s.night`, `s.checkIn`, `s.checkOut`, `s.reception247`, `s.directions`, `s.adults`,
  `s.children`, `s.call`, `s.close`, …). Add new shared ones there, not in pages.
- `nav`: menu/footer items `{ href, label, image }` (the image is the menu's hover photo).
- `bookHref` / `bookLabel`: `/booking` + "Book", or `/contacts` + "Enquire" while online booking is off.
- Rooms: `price(room)` ("80"), `roomMeta(room)` ("28 m² · 2 guests"), `roomShort(room)`, `guests(n)` (plurals).
- Also exported: `asset(path)` → `/assets/paradise/<path>`, `formatPrice(n)`, `LOCALES`.

## Motion

- `v-reveal` on an element: with `class="b-reveal"` (fade + rise), `class="b-stagger"` (children one after
  another), `class="b-clip"` (curtain lifts off an image). Optional `v-reveal="{ delay: 200 }"`.
- Heroes: Ken Burns (`.b-kenburns`, 34s) and staggered text rise on load. Chapters/Frames with `zoom`: scroll-driven
  scale via `animation-timeline` (named `view-timeline`), with an IntersectionObserver fallback.
- Menu: curtain (clip-path) + staggered links. Page visits after the first fade `<main>` in.
- `prefers-reduced-motion`: all of it is switched off in b.css; `reveal.js` shows content at once.
- Don't put `clip-path`/`opacity: 0` on an element you observe or lazy-load: Chrome then treats it as invisible.
  Animate a pseudo-element or child instead (see `.b-clip`). Don't fade the LCP hero image in.
- Chrome ignores an `<img>` that covers the **entire** viewport as an LCP candidate. `.b-hero__media` therefore
  stops 2px above the bottom (invisible under the dark gradient). Keep that if you build another full-screen hero,
  or the LCP becomes some small text instead of the preloaded photo.

## Fonts

`@fontsource-variable/jost` (latin, latin-ext, cyrillic subsets via unicode-range). Jost's Cyrillic lacks the
Macedonian Ѕ Ј Љ Њ Џ (ѕ ј љ њ џ); `fonts/jost-mk-{300,400,500}.woff2` (~1 KB each, family "Jost MK", first in
`--b-font`) add them, drawn from Jost's own S/J/s/j and composed Л+Ь, Н+Ь, turned П + descender. They only
download when those letters appear. Use weights 300–500 only. The head partial preloads the latin (and, for mk,
the cyrillic) Jost file.

## Checking your page

- `http://127.0.0.1:8000/<path>?design=b&locale=en` and `&locale=mk`, at 390px and 1440px.
- New `.vue` files may need the Vite watcher nudged: `touch` the new files and `resources/js/app.js`
  (keep app.js content unchanged).
- Online booking is off locally; to see the booking forms, replace `"onlineBooking":false` with `true` in the
  HTML (request interception in puppeteer).
