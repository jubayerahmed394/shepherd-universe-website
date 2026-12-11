# Design System

Premium editorial dog-media brand. Calm, confident, photo-led. Not a dropshipping storefront.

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

## 2. Typography

| Role | Font | Notes |
|---|---|---|
| Headings | **Manrope** 600/700 (Poppins as alternate, decision D6) | Tight tracking on display sizes |
| Body | **DM Sans** 400/500/700 | 18px article body, 16px UI |
| Editorial accent | **Source Serif 4** italic | Pull quotes, standfirsts, the hero line. Used sparingly |

All are SIL Open Font License, **self-hosted** (no Google Fonts requests, which is better for privacy and performance). Only the needed weights are subset as `woff2`.

Fluid scale (`clamp`): xs 0.8125 · sm 0.875 · base 1 · md 1.125 · lg 1.375 · xl 1.75 · 2xl 2.25 · 3xl 3 · display 3.5–4.5 rem.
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
| Footer | Navy; 4 columns (divisions, about, legal, newsletter); tagline in gold small caps |
| Article card | 3:2 image, category eyebrow (gold, uppercase, small), title, standfirst, author · date · reading time |
| Product card | 1:1 image on cream, retailer name, title, "View at {Retailer}" link + affiliate marker. No fake ratings or prices that can go stale (price shown only with "checked on" date or omitted) |
| Directory card | Image, name, category, city/country, status badge: "Listed" or "Verified" (only if actually verified by staff) |
| Dog card | Portrait 4:5 photo, name, breed, owner. Respects visibility |
| Course card | Image, level, lessons count, instructor |
| Disclosure notice | Cream box with gold left rule. Used for affiliate/sponsored |

## 5. Motion

Only opacity/transform, 150–250ms, ease-out. Image fade-in on load, subtle card lift on hover. All disabled under `prefers-reduced-motion`.

## 6. Photography direction

Natural light, real homes and outdoors, dogs at eye level, muted warm tones that match cream/gold. No clip-art or cartoon icons. German Shepherds featured in hero imagery, with breed diversity elsewhere. **Only owner-supplied or properly licensed images.** Placeholders are visibly labelled until then.

## 7. Homepage order (spec §7)

Header → Hero ("A Universe Built Around Dogs.") → brand statement → featured stories → trending → store categories → featured products → community highlights → featured dogs → academy → directory discovery → partnerships → newsletter → footer.
Sections with no real content yet are hidden automatically rather than filled with fake items.
