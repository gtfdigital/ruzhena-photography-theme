# Homepage Sections

This document covers the full front-page implementation of the `ruzhena-photography` WordPress theme. The navigation and parallax hero section were already in place; this feature adds the seven content sections below the hero, all stylesheet rules that drive them, and the consolidated JavaScript file that manages page-wide interactivity.

---

## Section Inventory

| Section | Anchor | Palette class | Key component |
|---|---|---|---|
| Recent Work | `#work` | `section--ink` | 6-image CSS Grid gallery with hover reveal captions |
| About | `#about` | `section--cream` | Two-column layout: portrait frame + bio text, circular badge |
| Pricing | `#pricing` | `section--ink` | 4 pricing cards + extras table + KiTa kindergarten price sheet |
| Process | `#process` | `section--cream` | 6-step numbered list, desktop hover effects, mobile accordion |
| FAQ | `#faq` | `section--ink` | Two-column sticky-head layout using native `<details>`/`<summary>` |
| Reviews | `#reviews` | `section--cream` | 2x2 grid of testimonial cards |
| Footer | `#booking` | `.footer` (ink-900) | CTA block + 4-column info grid + copyright bar |

Sections alternate between the dark ink palette (`section--ink`, background `--ink-800`) and the warm cream palette (`section--cream`, background `--cream-200`). The footer uses `--ink-900`, which is one step darker than `--ink-800`.

---

## Asset Overview

### New files

| File | Description |
|---|---|
| `assets/css/sections.css` | All styles for the seven sections (1135 lines). Includes the shared section shell (`.section`, `.section-head`, `.reveal`), shared utilities (`.eyebrow`, `.display`, `.btn-gold`, `.btn-ghost`), per-section component rules, and the two responsive breakpoints. |
| `assets/js/homepage.js` | Full-page JavaScript (161 lines). A superset of the previous `hero.js`; includes all parallax logic plus page-wide cursor, scroll reveals, and steps accordion. |

### Modified files

| File | Change |
|---|---|
| `assets/css/foundations.css` | Added dark palette tokens (`--ink-900` through `--ink-text`), cream palette tokens (`--cream-100` through `--cream-mute`), `--brand-gold-deep`, updated `--brand-gold-hover` and `--brand-gold-soft`, updated `--font-sans` to Jost. |
| `assets/css/hero.css` | Changed hero `position` from `fixed` to `relative` and removed `overflow: hidden` from `body` so the page scrolls; added `.dot.on-light` cursor variant for cream sections. |
| `front-page.php` | Added all seven sections in template order. Moved the cursor `<div id="dot">` outside the hero to the bottom of `<body>`. Changed the nav CTA from a button to an anchor pointing to `#booking`. |
| `functions.php` | On the front page, enqueues `sections.css` (after `hero.css`) and `homepage.js` (replaces `hero.js` in the load order). |

`hero.js` remains in the repository but is no longer enqueued on the front page.

---

## Design Token Additions

All tokens are defined in the `:root` block of `assets/css/foundations.css`.

### Dark (ink) palette

| Token | Value | Usage |
|---|---|---|
| `--ink-900` | `#060606` | Footer background |
| `--ink-800` | `#0a0a0a` | Dark section backgrounds |
| `--ink-700` | `#141414` | Pricing card and addon card backgrounds |
| `--ink-600` | `#1c1c1c` | Available for future dark surfaces |
| `--ink-line` | `rgba(255,255,255,0.10)` | Borders and dividers on dark backgrounds |
| `--ink-text` | `rgba(255,255,255,0.78)` | Body text on dark backgrounds |

`--ink-mute` is **context-overridden** inside `.section--ink` and `.footer` to `rgba(255,255,255,0.52)`. Its root value (`#8A8580`) is the light-context value and remains unchanged in `foundations.css`.

### Cream palette

| Token | Value | Usage |
|---|---|---|
| `--cream-100` | `#faf5ec` | Lightest cream surface (About badge, review cards) |
| `--cream-200` | `#f4ede3` | Cream section background |
| `--cream-300` | `#ebe2d3` | Mid-tone cream surface |
| `--cream-400` | `#ddd1bc` | Darker cream accent |
| `--cream-line` | `rgba(28,22,14,0.12)` | Borders and dividers on cream backgrounds |
| `--cream-text` | `#2a241c` | Primary text on cream |
| `--cream-body` | `#5a4f3f` | Body copy on cream |
| `--cream-mute` | `#8a7d68` | Muted labels and metadata on cream |

### Brand gold additions

| Token | Value | Notes |
|---|---|---|
| `--brand-gold-deep` | `#8a6a36` | Darker gold used for eyebrow labels on cream sections and the signature element |
| `--brand-gold-hover` | `#c9a05a` | Updated from previous value |
| `--brand-gold-soft` | `#d9b87a` | Updated from previous value; used for italic emphasis in dark section titles |

### Typography

`--font-sans` was updated from its previous value to `"Jost", "Inter", system-ui, sans-serif`, matching `--font-display`. The Jost import was already present in the Google Fonts `@import` declaration.

---

## JavaScript Behaviors

All behaviors live in `assets/js/homepage.js`, wrapped in an IIFE.

### Custom cursor

The `<div id="dot">` element is positioned in `hero.css` as a fixed, pointer-events-none gold dot that follows the mouse via `requestAnimationFrame`. On each animation frame the script calls `document.elementFromPoint` to determine which element is under the cursor. If that element has a `.section--cream` ancestor the `on-light` class is toggled onto `#dot`, switching the cursor to a dark-on-light variant.

The `.is-hover` class is added when the cursor enters any element matching `a, button, summary, .price, .g, .review, .step`, and removed on mouse leave. On mobile (viewport <= 720 px) the cursor element is hidden via CSS and the native cursor is restored (`body { cursor: auto }`).

### Parallax hero

Mouse movement over `#hero` drives a smooth interpolated pan of all `.layer` elements. Each layer carries a `data-depth` attribute; larger values produce greater movement (foreground layers travel further than background layers). The interpolation loop (`tick`) runs at 60 fps via `requestAnimationFrame` and stops automatically when the cursor-to-target delta drops below 0.001 to avoid idle rendering. Gyroscope input (`deviceorientation`) maps `gamma` (left/right tilt) and `beta` (forward/back tilt) to the same target coordinates, enabling parallax on touch devices.

Scroll-fade: a `scroll` listener (passive) reads `window.scrollY` relative to the hero's height. As the hero scrolls out of view, `.title-wrap` fades out and translates upward, completing the fade at 120% scroll progress.

### Scroll reveals

An `IntersectionObserver` watches every element with the `.reveal` class. When an element crosses the threshold (12% visible, with an 8% bottom root margin), the `in` class is added after an optional `data-delay` millisecond delay. The observer then unobserves the element so the animation fires only once. The CSS transition on `.reveal` is `opacity` and `translateY(28px)` over 900 ms.

### Steps mobile accordion

On page load the first `.step` element receives `is-open`. A click listener is attached to every `.step`; each click toggles `is-open` on that step. The visual expand/collapse (max-height animation on `.step__body p`, plus a +/x icon via `::after`) is handled entirely in CSS. The JS binding is unconditional; CSS controls whether the accordion behaviour is visible by only applying the collapsed styles at the 720 px breakpoint and below.

---

## Responsive Behavior

### 1100 px breakpoint (`max-width: 1100px`)

| Element | Change |
|---|---|
| `.section`, `.footer` | Horizontal padding reduced from 64 px to 40 px |
| Gallery `.g--tall`, `.g--wide`, `.g--sq` | Collapse from 6-column grid to 2-column; tall items keep `grid-row: span 2` |
| About `.about` | Switches from 2-column grid to single column |
| Pricing `.pricing` | 4 columns collapse to 2 columns |
| Pricing `.addons` | 2-column grid collapses to single column |
| Steps `.steps` | 3-column grid collapses to single column |
| FAQ `.faq` | 2-column grid collapses to single column; `.faq__head` loses `position: sticky` |
| Reviews `.reviews` | 2-column grid collapses to single column |
| Footer `.footer__cols` | 4-column grid collapses to 2 columns |

### 720 px breakpoint (`max-width: 720px`)

| Element | Change |
|---|---|
| Custom cursor | `#dot` hidden; `body` cursor restored to `auto` |
| Section padding | Reduced to `80px 24px` |
| `.section-title` | Font size clamped to `clamp(40px, 10vw, 64px)` |
| Pricing `.pricing` | Converts to a horizontal swipe carousel (`overflow-x: auto`, `scroll-snap-type: x mandatory`); cards are 84% viewport width each |
| KiTa grid | 2-column rate sheet collapses to single column |
| Steps | Grid replaced with a stacked accordion list (`display: block`); `.step__body p` animates via `max-height` transition; a CSS `::after` pseudo-element renders the +/x toggle icon |
| Footer `.footer__cols` | 2-column grid collapses to single column |

---

## Making Content Dynamic

All section copy and imagery in `front-page.php` is currently hardcoded with Unsplash placeholder images. The hero already demonstrates the pattern for connecting template content to WordPress admin: the `hero_image` and `hero_text` Custom Post Types in `functions.php` expose image slots and text fields through meta boxes, and the template reads them via `ruzhena_get_hero_cards()` and `ruzhena_get_hero_text()` with graceful Unsplash fallbacks.

The same pattern can be extended to each section:

1. Register a CPT (or reuse the Advanced Custom Fields plugin with flexible content) for the target section — for example a `work_gallery` CPT with a slot field for the six gallery positions.
2. Add a query helper function to `functions.php` following the `ruzhena_get_hero_cards()` model.
3. Replace the hardcoded `<figure>` blocks in `front-page.php` with a PHP loop over the query results, keeping the existing Unsplash URLs as fallbacks.

The Pricing section is well-suited for a `pricing_package` CPT (fields: name, subtitle, price, features list). The FAQ section maps naturally to a `faq_item` CPT ordered by menu order.

---

## Testing

Tests are in `tests/homepage.test.js` (14 tests) and run with Jest in a jsdom environment.

**Requirements:** Node.js and the project dev dependencies must be installed.

```bash
# From the theme root
npm install          # first time only
npm test             # runs all tests
```

The test file extracts three logical units from `homepage.js` into standalone helper functions and tests them directly, without loading the full script:

| Suite | Tests | What is verified |
|---|---|---|
| Steps accordion (5 tests) | `initStepsAccordion()` | First step opens on init; subsequent steps are closed; click toggles `is-open`; repeated clicks toggle correctly |
| Cursor on-light detection (4 tests) | `detectOnLight()` | Returns `false` for elements inside `.section--ink`; returns `true` for elements inside `.section--cream`; handles `null` input |
| Scroll reveal callback (5 tests) | `buildRevealObserverCallback()` | Adds `in` class when intersecting; respects `data-delay`; does not add `in` when not intersecting; calls `unobserve` only on intersection |
