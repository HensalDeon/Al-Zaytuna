# AlZaytuna Complex — Website

Static marketing site built with **semantic HTML5, Bootstrap 5.3 (CDN) and vanilla JavaScript**.
There is no build step and no npm dependency; every page opens directly in a browser.

Design source: Figma → *Al Zaytuna – Website – UX/UI Design*, canvas “Design continuation” (`1561:36`).

---

## Run locally

Any static server works. From the project root:

```bash
python3 -m http.server 8080
# → http://localhost:8080
```

Opening `index.html` straight from disk also works (no ES modules, no fetch).

---

## Project structure

```
.
├── index.html               Home
├── about.html               About us
├── mosque.html              The Mosque
├── madrassah.html           The Madrassah
├── souq.html                The Souq
├── library.html             Digital Library
├── news-events.html         News & Events listing
├── news-details.html        News article
├── visitor-gateway.html     Visitor Gateway (plan your visit)
├── contact.html             Contact
│
└── assets/
    ├── css/
    │   ├── core.css         Design tokens, base, typography, layout, utilities
    │   ├── components.css   Shared UI (buttons, header, hero, split, sliders, cards, forms, footer…)
    │   ├── animations.css   Scroll-reveal, parallax and keyframes
    │   └── pages/           One stylesheet per page (home.css, about.css, …)
    ├── js/
    │   ├── components/      <site-header> and <site-footer> custom elements
    │   ├── pages/           Page-only behaviour (mosque.js, news-events.js)
    │   └── main.js          All shared behaviour (nav, reveal, parallax, sliders, forms)
    └── images/
        ├── common/          Logos, emblem, pattern, footer imagery
        ├── icons/           UI icons (SVG)
        ├── shared/          Photography used by more than one page
        └── <page>/          Photography used by a single page (home/, about/, mosque/, …)
```

Page stylesheets shared by a pair of pages: `campus.css` (Madrassah + Souq) and
`visit-contact.css` (Visitor Gateway + Contact).

---

## Conventions

### HTML
- One `<h1>` per page (inside the hero). Sections use `aria-labelledby` pointing at their heading.
- Every page’s `<body>` carries `data-page="<id>"`; the header uses it to set `aria-current`.
  Ids: `home, about, mosque, madrassah, souq, library, news, visitor-gateway, contact`.
- Header and footer are **not** duplicated per page — drop in `<site-header></site-header>` and
  `<site-footer></site-footer>`. Edit them once in `assets/js/components/`.
- Decorative images get `alt=""`; content images get a real description. Always set `width`/`height`.
  Below-the-fold images use `loading="lazy" decoding="async"`; the hero image uses `fetchpriority="high"`.

### CSS
- **BEM-style naming.** Shared blocks are prefixed `az-` (`az-hero`, `az-split`) or named by role
  (`site-header`, `news-card`). Page blocks are prefixed with the page (`home-vision`, `mosque-history`).
- **Tokens first.** Use the custom properties in `core.css` (`--az-green`, `--az-fs-display`,
  `--az-gutter`, `--az-section-y`…) instead of raw values.
- **Mobile first.** Base rules target the 393px design; `@media (min-width: 992px)` adds the desktop layout.
- Bootstrap utilities (`d-lg-none`, `row`, `col-lg-*`, `g-*`, `visually-hidden`) are welcome; use
  `.az-container` (max 1920px, 20→100px fluid gutter) instead of Bootstrap’s `.container`.
- Page stylesheets must not restyle shared components globally — scope overrides under the page block.

### Shared components (see `components.css`)

| Component | Class / markup | Notes |
|---|---|---|
| Button | `.btn-az` + `--light` `--white` `--navy` `--outline` `--lg` `--block` | Sliding fill on hover; wrap arrow in `.btn-az__arrow` |
| Round button | `.az-round-btn` (+ `--glass` frosted) | Slider arrows; `data-direction="prev"` flips the icon |
| Text link | `.az-link` | Underline draws in |
| Card CTA | `.az-cta` | Full-width button on mobile, text link ≥992px |
| Hero | `.az-hero` › `.az-hero__media` + `.az-hero__content` (`__eyebrow`, `__title`) + optional `.az-hero__scroll` | Full viewport, blurred text backdrop |
| Intro block | `.az-intro` › `.az-intro__inner` › title, `<hr class="az-divider">`, text | “Our History” pattern |
| Split section | `.az-split.az-split--media-start|end` › `.az-split__media` + `.az-split__content` | Image pinned to side/bottom |
| Carousel | Bootstrap `.carousel` + `data-az-carousel`, `.az-diamond-btn`, `.az-progress[data-az-progress="<id>"]` | |
| Slider | `.az-slider[data-az-slider]` › `.az-slider__track[data-az-slider-track]`, `.az-slider-nav` (`__track`, `__thumb[data-az-slider-thumb]`, `.az-round-btn[data-az-slider-prev|next]`) | Set `--az-slides` / `--az-slider-gap` per breakpoint |
| Feature card | `.az-feature-card` (`__icon`, `__title`, `__text`) | White card with icon |
| News card | `.news-card.news-card--featured|compact` (`__media`, `__body`, `__meta`, `__title`) | |
| Field | `.az-field` › `.az-field__input`; form `data-az-form` + `[data-form-status]` | Underlined inputs, client validation |
| Media | `.az-media` (+ `--overlay`, `style="--az-ratio: 16/9"`) | Cover-fit image box |

### Smooth scrolling (Lenis)
- [Lenis](https://lenis.dev) 1.3.26 is loaded from jsDelivr on every page (SRI-pinned): `lenis.css`
  before the site's stylesheets, `lenis.min.js` deferred before `main.js`.
- `initSmoothScroll()` in `main.js` starts it with `{ autoRaf: true }` and exposes `window.lenis`.
  It is skipped entirely under `prefers-reduced-motion: reduce` or if the CDN fails, so the site
  falls back to native scrolling.
- `anchors` stays off: skip links and `#` links jump straight to their target, offset by
  `scroll-padding-top` (`--az-header-h`) for the fixed header.
- Nested scrollers: the mobile menu panel carries `data-lenis-prevent`; every
  `[data-az-slider-track]` gets `data-lenis-prevent-horizontal` at init, so a sideways swipe
  scrolls the carousel while a vertical one scrolls the page.
- Lenis is stopped while the mobile menu locks the page, and while a Bootstrap modal or offcanvas
  is open (Bootstrap's own scroll lock does not stop it).
- Script-driven page scrolls go through `window.lenis.scrollTo(el)` with `scrollIntoView` as the
  fallback. Scroll listeners need no changes — Lenis keeps `window.scrollY` up to date.

### Motion (see `animations.css`)
- `data-reveal="up|down|left|right|fade|zoom|mask|mask-left"` — animate in when scrolled into view.
- `data-reveal-delay="150"` — per-element delay (ms). `data-reveal-stagger="120"` on a parent staggers its
  `[data-reveal]` children.
- `data-parallax="0.12"` — on an absolutely positioned media layer inside an `overflow:hidden` box.
- All motion is disabled for `prefers-reduced-motion: reduce`, and content stays visible without JS.

---

## Adding a page

1. Copy the `<head>` from `index.html`; update `<title>`, description and the page stylesheet link.
2. Set `<body data-page="…">`, keep the skip link, `<site-header>`, `<main id="main">`, `<site-footer>`.
3. Start `<main>` with an `.az-hero`, then compose sections from shared components.
4. Put page-only rules in `assets/css/pages/<page>.css` and images in `assets/images/<page>/`.
5. Export photography as JPG (quality ~78, longest edge ≤ 2400px); keep icons and patterns as SVG.

---

## Integration points
- **Forms** — `initForms()` in `main.js` validates and shows a status message; post `FormData` to the real
  endpoint where marked.
- **Arabic version** — the `العربية` button in the header links to `#` until an RTL build exists.
- **Social / privacy links** — placeholders (`#`) in `site-footer.js`.

## Browser support
Evergreen browsers (Chrome, Edge, Firefox, Safari 16+). Uses CSS `clamp()`, `aspect-ratio`,
`:has`-free selectors, `inert`, custom elements and IntersectionObserver. Smooth scrolling comes
from Lenis and degrades to native scrolling.
