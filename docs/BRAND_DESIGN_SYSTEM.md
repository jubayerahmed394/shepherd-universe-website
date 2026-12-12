# Brand Design System

Premium editorial dog-media brand. Calm, confident, photo-led. Not a dropshipping storefront.

> **Current direction (theme 0.6.0): "Premium Editorial Magazine".** This block supersedes every older palette, type and homepage note below, which are kept for history. Full plan and results: `REDESIGN_EDITORIAL_2026.md`.
>
> | Slug (kept) | Hex | Role |
> |---|---|---|
> | `navy` | #171918 | Charcoal: dark bands, primary text |
> | `charcoal` | #2A2C2A | Raised dark surfaces |
> | `cream`, `warm` | #F3EFE6 | Ivory: page and light bands |
> | `white` | #FFFFFF | White bands |
> | `gold` | #B8A47A | Muted gold: accents and category labels **on dark only** (7.3:1 on charcoal) |
> | `gold-ink` | #6B5B33 | Gold-toned text on light (5.8:1 on ivory, 6.6:1 on white) |
> | `slate-dark` | #5A5A55 | Stone: metadata on light (6.0:1 on ivory) |
> | `slate` | #9C9A92 | Metadata on dark (6.3:1 on charcoal) |
> | `hairline` | #DDD6C8 | Rules on light |
>
> Gold on ivory is 2.1:1, so it is **never** used for text on light surfaces. Focus rings: charcoal on light, gold on dark bands.
>
> **Type:** Cormorant Garamond 500/600 (roman and italic) for headlines, deks and pull quotes; DM Sans (variable) for body, navigation and labels. Both are self-hosted under SIL OFL 1.1. Labels, navigation and buttons are sentence-case DM Sans with no added tracking: no all-caps anywhere. Buttons are square (radius 0).
>
> **Not used (pass 2, see `REDESIGN_EDITORIAL_2026.md` §10):** eyebrow labels above headings (the heading names the section itself), one italic accent word in a headline, "→" on links, middle-dot meta strings, 01/02 numbering on lists that are not sequences, a coloured bar down one side of a box, hover zoom or lift on cards, and decorative rules between sections.
>
> **Layout:** alternating light and dark full-width bands, never an all-dark page. Asymmetric splits (7/5, offset columns, lead + stack + numbered list) instead of uniform card grids. Media ratios are fixed: 3:2 editorial, 4:5 portrait, 21:9 film feature, 16:9 film cards.
>
> **Homepage order:** masthead → cover story → the latest → the long read → Shepherd Universe Films → Breed Universe → Living With Dogs → community → newsletter → footer.

> **Current direction (2026-12-11): "Kennel & Hearth".** The palette and type in `US_GSD_WEB_TEMPLATE_BLUEPRINT.md` §3 supersede the navy/gold values below. In the theme, color slugs keep their old names (`navy` = Espresso #1A1409, `charcoal` = Cocoa #412A21, `gold` = Ribbon Gold #F2C14E, `gold-ink` = Terracotta Deep #A8432A, `slate-dark` = Stone #6B5D52), so templates did not need rewriting.
>
> **Phase 3 update (website preview).** Research basis: `COMPETITOR_DESIGN_RESEARCH.md`. Additions below take precedence over older notes in this file.
>
> - **Hero headline:** "Every Dog Has a Story." (chosen over "Welcome to a Universe Built Around Dogs." and "Where Every Dog Belongs."). It is emotional and editorial, and it ties directly to dog profiles and member stories. The other two lines are reused: "Welcome to a universe built around dogs" opens the hero standfirst, and "Where every dog belongs." heads the Community page.
> - **Gold Ink `#856629`:** a new token for gold-toned *text* on light backgrounds (4.74:1 on cream, 5.34:1 on white). Bright gold `#C6A66B` stays for dark surfaces, rules and accents only.
> - **Photography:** CC0 dog photography (see `IMAGE_CREDITS.md`), photo-led layouts with 4:5 portrait cards (breeds, dogs, shop tiles), 3:2 editorial cards, and full-bleed heroes with a navy scrim for legible text.
> - **New components:** cinematic hero with division strip, featured-story split, Universe Feed grid, Films poster cards (planned series, no fake play buttons), Breed Universe carousel (swipe and keyboard reachable), photo tiles (shop categories, services), story cards, dog cards and dog-facts list, course cards, directory finder and listing cards, split heroes for division pages, prototype note, demo/example/sample badges, preview bar, "Why we picked it" panel, size-guide table.
> - **Interaction:** hover zoom on imagery (disabled with reduced motion), dropdown submenus on desktop, drawer below 1100 px.
> - **Differentiation from The Dodo:** calm navy/cream/gold instead of saturated blue; Manrope + Source Serif instead of Lexend; dogs only; no display ads; trust-forward commerce, breed hubs, dog profiles, services.

## 1. Color tokens (`theme.json` palette)

| Token | Hex | Use |
|---|---|---|
| `navy` | #101D2D | Primary dark surfaces, header, headings on light |
| `charcoal` | #202329 | Body text, footer |
| `gold` | #C6A66B | Accents, rules, small highlights, focus ring on dark |
| `cream` | #F5F1E9 | Section backgrounds, cards |
| `white` | #FFFFFF | Base background |
| `slate` | #777D87 | Metadata, captions, **large text only** on white |

### Contrast (WCAG 2.x formula, calculated 2026-12-11)

| Pair | Approx. ratio | Allowed |
|---|---|---|
| Charcoal on White | 15.74 : 1 | All text |
| Navy on Cream | 15.09 : 1 | All text |
| Gold on Navy | 7.34 : 1 | All text |
| Slate on White | 4.14 : 1 | **Large text only** (≥ 24px, or ≥ 18.66px bold). Slate on Cream is 3.68 : 1, also large text only. Small metadata uses darker slate `#5F656E` (5.88 : 1 on white, 5.22 : 1 on cream) |
| Gold on White | 2.32 : 1 | ❌ Never for text. Decorative only |
| White on Gold | 2.32 : 1 | ❌ Gold buttons use **navy** text (7.34 : 1) |

### Focus indicators
Gold on white is only 2.32 : 1, below the 3 : 1 that WCAG 2.2 requires for focus indicators. Focus rings are therefore **3px navy on light surfaces** and **3px gold on navy surfaces** (header, footer, hero, dark sections, open menu).

## 2. Typography

| Role | Font | Notes |
|---|---|---|
| Headings | **Manrope** 600/700 (Poppins as alternate, decision D6) | Tight tracking on display sizes |
| Body | **DM Sans** 400/500/700 | 18px article body, 16px UI |
| Editorial accent | **Source Serif 4** italic | Pull quotes, standfirsts, the hero line. Used sparingly |

All are SIL Open Font License, **self-hosted** (no Google Fonts requests, which is better for privacy and performance). Only the needed weights are subset as `woff2`.

Fluid scale (`clamp`), as `theme.json` slugs: `xs` 0.8125 · `sm` 0.875 · `base` 1 · `md` 1.0625–1.1875 · `lg` 1.1875–1.5 · `xl` 1.4–2 · `xxl` 1.75–2.625 · `xxxl` 2.125–3.5 · `display` 2.625–5 rem.

> Slugs must not start with a digit: WordPress turns `2xl` into the CSS variable `--2-xl`, which silently breaks references. That is why `xxl`/`xxxl` are used.
Line height: body 1.65, headings 1.15. Measure: articles max 68ch.

## 3. Spacing & layout

- 4px base; scale 4, 8, 12, 16, 24, 32, 48, 64, 96, 128.
- Content width 720px (articles); wide 1240px; full-bleed for hero/photo bands.
- Breakpoints: 600 / 900 / 1200 / 1440.
- Radius: 2px (buttons, inputs), 4px (cards). Premium = restrained radii.
- Shadows: almost none. Separation through cream surfaces and thin gold/hairline rules.

## 4. Components (built in Phase 2 as block patterns/parts)

| Component | Key rules |
|---|---|
| Buttons | Primary: navy bg / white text. Accent: gold bg / navy text. Ghost: 1px navy border. Min 44×44px target. Visible 3px focus ring |
| Global header | Logo wordmark, 8-item nav, search, account. Collapses to an accessible drawer < 900px (`aria-expanded`, focus trap, Esc closes) |
| Footer | Charcoal; serif wordmark, 4 columns (Read, Explore, Company, Legal), affiliate note |
| Article card | 3:2 image, category name (gold-ink, sentence case, small), title, standfirst, then author, date and reading time spaced apart (no separators) |
| Product card | 1:1 image on cream, retailer name, title, "View at {Retailer}" link + affiliate marker. No fake ratings or prices that can go stale (price shown only with "checked on" date or omitted) |
| Directory card | Image, name, category, city/country, status badge: "Listed" or "Verified" (only if actually verified by staff) |
| Dog card | Portrait 4:5 photo, name, breed, owner. Respects visibility |
| Course card | Image, level, lessons count, instructor |
| Disclosure notice | Cream box with a quiet full hairline outline. Used for affiliate/sponsored |

## 4a. Implementation map (Phase 2)

| Element | Where |
|---|---|
| Tokens | `wp-content/themes/shepherd-universe/theme.json` |
| Component CSS | `assets/css/theme.css` (~16 KB, no build step) |
| Header / footer | `parts/header.html`, `parts/footer.html` (editable in Site Editor) |
| Homepage | `templates/front-page.html` → 12 patterns `patterns/home-*.php` |
| Cards | `patterns/card-*.php`; article card lives inside the Query Loop templates |
| Block styles | Paragraph: Eyebrow, Standfirst. Button: Gold accent, Ghost, Ghost (on dark) |
| Section visibility classes | `su-requires-{module}`, `su-auto-hide`, `su-preview-only` (handled by shepherd-core) |
| Placeholders | `assets/img/placeholders/*.webp`: labelled, brand-toned, no photography |

## 5. Motion

One authored moment per page, nothing else moves. On the homepage, the featured film still opens from the text column to the screen edges as it scrolls into view (CSS scroll-driven animation, no script). It runs only where `animation-timeline: view()` is supported **and** the reader has not asked for reduced motion; otherwise the still sits full width. No section fade-ins, no card hover lift or image zoom: hover is shown by underlining the headline link. Buttons may change colour on hover (200ms).

## 6. Photography direction

Natural light, real homes and outdoors, dogs at eye level, muted warm tones that match cream/gold. No clip-art or cartoon icons. German Shepherds featured in hero imagery, with breed diversity elsewhere. **Only owner-supplied or properly licensed images.** Placeholders are visibly labelled until then.

## 7. Homepage order (spec §7)

Header → Hero ("A Universe Built Around Dogs.") → brand statement → featured stories → trending → store categories → featured products → community highlights → featured dogs → academy → directory discovery → partnerships → newsletter → footer.
Sections with no real content yet are hidden automatically rather than filled with fake items.
