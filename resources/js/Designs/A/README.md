# Design A — "Stone & Light"

Quiet editorial luxury. Warm paper, limestone and one deep tone (cypress) per screen.
Photography leads and type frames it. Motion is slow and there is only one effect per screen.

- Stylesheet: `resources/css/designs/a.css`. It holds every token and shared class and is imported once by `Layout.vue`.
- Components: `Components/`. Helpers: `lib/`. Pages: `Pages/` (file names mirror classic `resources/js/Pages`).
- Every public page has its Design A version (AmenitiesQR stays classic).

### Art direction (Dec 2026 pass)
- **Display copy is Design A's own**, in all five locales: hero headlines, section titles and big statements never render weak CMS titles. CMS/i18n texts stay as body copy where they read well. No clichés, no unverifiable claims (awards, "best", star ratings, "city centre").
- **No template tics**: no "01 / 02" numbering, scroll cues, coordinates, counters ("06 rooms"), star rows or label-over-every-heading. A section gets a small label only when it adds information.
- **Photography**: prefer `img/library/*` (2400px). Never show a photo larger than its own width (400px thumbnails only in ≤400px frames; the Gallery grid and News/Show guard against it at runtime). No stock food or drone footage at large sizes.
- **Home** (its own structure): hero (presidential living room, one headline, one link) → statement + 4 facts → rooms spread (tall photo + list of room types; hover swaps the photo) → full-bleed spa pause → three chapters (spa, sport, dining) → meetings & celebrations (1,500 / 750) → arrival (address, check-in/out, phone, map, booking or enquiry).
- **Venue pages** (Restaurant, Tennis Restaurant, Congress, Celebrations) open with a title page on paper (`PageHero layout="stacked"` or a type-led hero) rather than the full-bleed overlay.

Preview: `http://127.0.0.1:8000/<path>?design=a&locale=en`. Always check `locale=mk` (Cyrillic) too.
If the dev server doesn't pick up a **new** page file (the `import.meta.glob` in app.js is stale), run `touch resources/js/app.js`. That only changes the mtime; the contents stay the same.

---

## 1. Tokens (`:root` in a.css)

| Token | Value | Use |
|---|---|---|
| `--a-paper` | #F5F1EA | default background |
| `--a-stone` | #E7DFD2 | limestone sections |
| `--a-ink` | #1E1C19 | text, solid buttons |
| `--a-muted` | #6B6358 | secondary text on paper (AA) |
| `--a-cypress` | #2F3A2F | dark sections, footer, menu |
| `--a-bronze` | #8A5A2E | sparingly: links, small accents |
| `--a-serif` | Noto Serif Display (wdth 87, weight 300–400) | headings, leads, numbers |
| `--a-sans` | Ysabeau Office | body, labels, UI |
| `--a-fs-display` / `-h1` / `-h2` / `-h3` / `-h4` / `-lead` | fluid clamp() sizes | see the type classes below |
| `--a-gutter` | 20px @390 → 96px @1440 | page side margin |
| `--a-gap` | 16 → 32px | grid column gap |
| `--a-section` | 88 → 160px | vertical section padding |
| `--a-ease` | cubic-bezier(.2,.7,.1,1) | every transition |
| `--a-dur` | 800ms | reveals (600–900ms range) |

Fonts are self-hosted from `@fontsource-variable/noto-serif-display/wdth.css` and `@fontsource-variable/ysabeau-office/wght.css`. They are split into unicode-range subsets, so Cyrillic files only download on Macedonian pages. There are no italic files. Don't use `font-style: italic` on serif text, because the browser would synthesize it.

### Tones: one class per section
`a-tone-paper` · `a-tone-stone` · `a-tone-cypress`. Each tone sets `--a-bg`, `--a-fg`, `--a-fg-muted`, `--a-rule`, `--a-rule-strong`, `--a-accent` and `--a-placeholder`. Components only read those variables, so buttons, fields, links and rules adapt to every tone on their own. **Never hard-code colours in a page.** Use `var(--a-fg)` and the other tone variables.

Rhythm: alternate tones down the page, e.g. hero (photo) → paper → stone → photo band → paper → cypress → stone → footer (cypress). Avoid two dark sections in a row.

## 2. Layout

```html
<section class="a-section a-tone-paper">          <!-- a-section--tight / --flush-top / --flush-bottom -->
  <div class="a-wrap a-grid">                     <!-- max 1680px, gutters; 6 cols on phones, 12 from 900px -->
    <div class="a-col" style="--W: 7">…</div>      <!-- desktop: span 7 -->
    <div class="a-col" style="--S: 9; --W: 4">…</div> <!-- desktop: start col 9, span 4 -->
  </div>
</section>
```
`.a-col` placement is set with custom properties: `--s`/`--w` on phones (default: full width) and `--S`/`--W` from 900px (default: 12). For complex compositions (overlaps, flipped rows), use `grid-column` in the page's `<style scoped>` instead. Home and Rooms/Index have examples. Breakpoints: 640 (2-col forms), **900 (layout switch)**, 1024 (menu preview), 1100 (one-row search bar), 1200.

The typical editorial composition puts the image on 7 columns and the text on 4 columns, offset to start at column 9. Alternate sides on every row, and let a paper text card overlap the image by one column (see `.home-exp__*` in Home.vue).

## 3. Type classes

`a-display` (hero H1) · `a-h1` · `a-h2` · `a-h3` · `a-h4` (serif, light, balanced) · `a-lead` (serif standfirst) · `a-label` (12px caps, 0.14em tracking, muted) · `a-label--fg` · `a-muted` · `a-small` · `a-num` (serif tabular numerals) · `a-prose` (CMS HTML: spacing, `.lead`, lists, links) · `a-measure` (max 34em) · `a-sr` (visually hidden).

One H1 per page: it comes from `PageHero`. Section titles are H2 (through `Heading`/`SectionHead`) and items inside sections are H3.

## 4. Buttons & links

- `a-btn` is an outline button with a fill that wipes up on hover. Modifiers: `a-btn--solid`, `a-btn--light` (on photos), `a-btn--block`. Use it on `<button>`, `<a>` or `<ALink>`. It can take `<Icon name="arrow" />` inside.
- `a-link` is an uppercase text link with a hairline underline and an arrow. `TextLink.vue` wraps it (`<TextLink href="/rooms">…</TextLink>`, props `back`, `arrow`, `tone="accent"`). Modifier: `a-link--plain` (no underline).
- `a-round-btn` is a 52px circular icon button (rail and lightbox arrows).
- `a-inline-link` is an underlined link inside running text.

## 5. Components (`Components/`)

| Component | Props | Notes |
|---|---|---|
| `PageHero` | `src` (fallback path), `alt`, `label`, `title` (may contain `<br>`), `lead`, `size` `full`\|`tall`\|`medium`, `position`, `video`, `vt`, `layout` (`overlay` \| `stacked`: title page on paper, photo full width beneath — use with `solid-header`), `media-max` (stacked: frame a small photo at its own width) · slots `aside`, `actions` | The page H1 and the LCP image (see §7) |
| `Heading` | `as` (h2), `text`, `size` (`display`/`h1`/`h2`/`h3`/`h4`), `reveal` (`true` on scroll · `'load'` · `false`), `delay` | Line-by-line reveal. Pass `id` and `class` through |
| `SectionHead` | `label`, `title`, `lead`, `as`, `size`, `align` (`start`/`center`), `headingId`, `reveal` · slots `default`, `aside` | Label + heading. The aside sits right from 900px |
| `ImageFrame` | `src`, `alt`, `ratio` ("4/5", "3/2" …), `sizes`, `position`, `reveal` (`'clip'`/`'fade'`/false), `parallax`, `vt`, `eager` · slot `caption` | Below-the-fold photo: lazy + `v-defer`, fixed ratio (no CLS) |
| `RoomCard` | `room`, `href`, `headingLevel`, `sizes`, `index`, `reveal` | 4:5 photo, name, specs, "From €X / night" (only with a price), one stretched link, morphs into the room hero |
| `Rail` | `label` · default slot = `<li>` items | Scroll-snap carousel, edge-bleed, arrows + progress. Place **outside** `.a-wrap` |
| `StaySearch` | `layout` (`row`/`stack`), `idPrefix`, `initial` | Dates + guests → `/rooms?check_in&check_out&adults&children` |
| `BookingPanel` | `section` (CMS booking section), `tone`, `id` | Availability section. Shows "coming soon / call us" when online booking is off |
| `DateField` | `id`, `label`, `v-model` (YYYY-MM-DD), `min`, `max`, `required`, `invalid`, `describedby` | Formatted date over the native picker (no library) |
| `Stepper` | `id`, `label`, `v-model` (Number), `min`, `max`, `invalid` | − n + counter |
| `Field` | `id`, `label`, `error`, `hint`, `optional` · slot = the control | Put `class="a-input"` on the `<input>`, `<select>` or `<textarea>` |
| `Notice` | `tone` (`info`/`success`/`warn`/`error`) | Inline status/alert |
| `Lightbox` | `images` [{src, alt}], `label` · `ref.open(i)` | Modal `<dialog>`, swipe, arrows, Esc |
| `ALink` | `href`, `prefetch`, `viewTransition`, `preserveScroll` | Inertia `<Link>` when Design A has the target page, plain `<a>` otherwise. **Use it for every internal link** |
| `TextLink`, `Icon` (`arrow`, `arrow-left`, `plus`, `minus`, `close`, `phone`, `mail`, `calendar`, `pin`, `play`, `pause`, `instagram`, `facebook`) | | |
| `SiteHeader`, `MenuOverlay`, `SiteFooter`, `MobileBookingBar`, `LanguageLinks` | | Used by `Layout.vue` only |

### Layout.vue
It takes the same SEO props as the classic Layout (`title`, `description`, `keywords`, `image`, `canonical`, `alternateUrls`, `noIndex`, `ogType`, `schema`, `breadcrumbs`, `author`, `publishedTime`, `modifiedTime`, `section`, `tags`) and passes them to `SeoHead`. It adds:
- `hideBookingSection`: same meaning as in classic. By default `BookingPanel` renders before the footer.
- `solidHeader`: for a page without a dark full-bleed hero.
- `mobileBar` (default true): the phone booking bar. Booking.vue turns it off.

## 6. Writing a page

```vue
<script setup>
import { useI18n } from 'vue-i18n';
import { useLocale } from '@/composables/useLocale';
import Layout from '../Layout.vue';                     // '../../Layout.vue' in sub-folders
import PageHero from '../Components/PageHero.vue';
import SectionHead from '../Components/SectionHead.vue';
import ImageFrame from '../Components/ImageFrame.vue';
import { vReveal } from '../lib/motion';
import { S } from '../lib/strings';

const props = defineProps({ sections: Object, seo: { type: Object, default: () => ({}) } }); // same props as classic
const { t } = useI18n();
const { ml } = useLocale();
</script>

<template>
  <Layout :title="seo.title" :description="seo.description" :keywords="seo.keywords" :image="seo.image"
          :canonical="seo.canonical" :schema="seo.schema" :alternate-urls="seo.alternateUrls">
    <PageHero src="img/restaurant/restaurant_hero.webp" :alt="…" :label="…" :title="sections?.hero?.title || t('…')" size="tall" />
    <section class="a-section a-tone-paper" aria-labelledby="x-title">
      <div class="a-wrap a-grid">
        <div class="a-col" style="--W: 5"><SectionHead :label="…" :title="…" heading-id="x-title" /></div>
        <div class="a-col" style="--S: 7; --W: 6"><div v-reveal class="a-prose" v-html="sections?.intro?.content"></div></div>
      </div>
    </section>
  </Layout>
</template>
```
Start from the classic page. Keep its props, CMS sections, settings, `t()` keys and `ml()` texts, its forms (same route and fields, `Honeypot`, errors, flash) and its features. Then compose it with the patterns above. Guard every optional prop (`sections?.x`, `v-if="list.length"`). Pages must render with an empty DB.

New UI text goes in `lib/strings.js` (all five locales: en, mk, sr, tr, sq; correct Macedonian Cyrillic) or inline as `ml({ … })`. Never invent facts (distances, awards, star ratings, "city centre").

## 7. Hero & images (performance)

- **Hero**: `PageHero` binds the preloaded `lcp` image (`useHero()`), with `fetchpriority="high"`, no lazy and no opacity animation. Give it the same fallback path as `app/Support/HeroImage.php` (see the `match` there). The preload uses `sizes="100vw"`, so the hero must stay full width. **Activities** is the exception: the server preloads `teniszaweb.webp` with `(max-width: 768px) 100vw, 50vw`, so its hero must be a split layout where that image is half width on desktop. Build it from `a-hero` classes in the page (`useHero()` and `<img v-bind>` work the same).
- The hero H1 uses `reveal="load"`, a CSS rise that never starts at opacity 0. On full-height heroes, Chrome often picks the H1 as the LCP element.
- The optional `video` (Home only) fades in over the poster after load. It plays on desktop only, never with reduced motion or Save-Data, and has a pause button.
- **Other images**: use `ImageFrame`. Pass a realistic `sizes`, e.g. `(min-width: 900px) 50vw, 100vw`. Images listed in `public/assets/paradise/responsive/manifest.json` get a WebP srcset through `media()` (`lib/media.js`), and the rest load the original, so prefer manifest images for big frames. For a custom `<img>`: `v-defer loading="lazy" decoding="async"` + width/height or an aspect-ratio box.
- No libraries. Motion is CSS plus `lib/motion.js`. For dates use `DateField` (native picker). Easepick is not used.

## 8. Motion

- `v-reveal` fades up. `v-reveal="120"` adds a 120ms delay. `v-reveal:clip` gives an image an inset(6%) → inset(0) clip with a settling scale (`ImageFrame` does this by default). `v-reveal:stagger` reveals children one after another. `v-reveal:fade` is opacity only.
- `Heading` reveals line by line (words get the index of their visual line).
- Parallax: `ImageFrame parallax`, or `.a-parallax > .a-frame__layer` on a full-bleed band. It is CSS `animation-timeline: view()` inside `@supports`, and static elsewhere.
- **One effect per screen.** On a screen with a parallax image, the text only fades. Card grids use the clip reveal on images, and nothing on the text except `v-reveal`.
- Room card → room hero morph: `ImageFrame :vt="`room-${slug}`"` + `PageHero :vt` + `ALink view-transition` (Inertia v3 `viewTransition`). Names must be unique on a page.
- `prefers-reduced-motion` turns every reveal, parallax, transition and view transition off in a.css. Keep new animations inside the same guards.
- Animate only `transform`, `opacity` and `clip-path`.

## 9. Accessibility checklist

Use real links for navigation (`ALink`) and buttons for actions. Give every section `aria-labelledby` its heading. Mark icons `aria-hidden` and give icon-only buttons an `aria-label`. Form controls need `aria-invalid` and `aria-describedby="<id>-error"` (the `Field` pattern). Dialogs use `<dialog>.showModal()` (Esc and focus trap are native) plus the `a-modal` class, which locks page scroll. Focus rings come from `:focus-visible` (bronze, paper on dark). Contrast: muted text on stone must use the tone's `--a-fg-muted`, not `--a-muted`.

## 10. Notes for the remaining pages

- **About / Restaurant / TennisRestaurant / Congress / Celebrations / Amenities**: use a `tall` hero, an intro (label + H2 + prose split 5/6), editorial image rows (7/4 alternating, as on Home's "Experiences"), and a cypress band for hours or key facts (`site.hours.*`). Congress and Celebrations keep their enquiry forms. Use the `Field` pattern with `a-form a-form--2`, the classic routes, `Honeypot`, and a success `Notice`.
- **MenuOfTheDay**: classic loads `day_menu.css` only for classic. Restyle with tones and `a-prose`. Don't import that stylesheet.
- **Activities**: split hero (see §7). Court slot booking must keep the classic flow (`/activities/available-slots`, `POST /activities/book`, `utils/courtPricing.js`).
- **Gallery**: a masonry-like grid of `ImageFrame`s + `Lightbox`.
- **News/Index & Show, Page**: Show uses `ogType="article"` + the article SEO props (`publishedTime`, `section`, `tags`), as in classic. Use `solidHeader` if a post has no image.

## 11. Backend notes (not changed)
- `App\Support\HeroImage::bookingImage()` compares the `room` query (a slug) with room **ids**, so `/booking?room=<slug>` always preloads `about-us-modified.webp`. Design A's Booking hero therefore uses that image (it is what's preloaded) and shows the selected room in the summary card.

## 12. Wave 2 – leisure pages (Activities, Amenities, Gallery, News, Page)
- `Hours` — `items` [{ days, time }]: opening hours as a hairline ledger (rows without a time are skipped). Feed it `site.hours.*` with the classic values as fallbacks.
- `NewsCard` — `post`, `feature` (lead story: 7/4 photo + text from 900px), `heading` ('h3'), `sizes`. Without a photo it shows a limestone plate with the date. One stretched "Read more" link.
- **Activities**: split diptych hero (stacked on phones, title on the seam), Sport | Spa tabs (WAI-ARIA tabs, arrow keys). `/activities#spa` opens the spa chapter (the tab bar has `id="spa"`); `#book-court` is the court booking section. Court booking is the classic logic line for line.
- **Amenities**: the guest directory (QR page) with the classic chapters; contacts read Admin → Settings first, then the page's `contact` prop.
- **Gallery**: category filter + art-directed grid ([7|5] then [4|4|4] from 900px) + `Lightbox`. Broken files fall back to the placeholder tone.
- No a.css or strings.js additions: page texts use inline `ml()`.
