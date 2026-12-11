# Shepherd Universe: Premium Editorial Magazine Redesign (theme 0.6.0)

Owner brief (2026-12-11): a premium international dog editorial publication. USA first, then global. Mixed light and dark sections. The Dodo is a storytelling reference only; its design is not copied.

## 1. Audit of the existing theme (0.5.0, "Editorial Noir")
| Area | Finding | Decision |
|---|---|---|
| Palette | Espresso black `#141210` with cream; most homepage bands dark | Re-mapped to the brief's palette. Same token slugs, so every template and plugin block keeps working. |
| Type | Poppins 800 headlines, Inter body, Lora italic accents, Oswald labels | Cormorant Garamond for headlines and accents; DM Sans for body, navigation and labels |
| Header | Dark two-row bar with the tagline, 9 menu items and a gold Join button | Minimal ivory masthead: centred serif wordmark, thin section row, search and Join kept |
| Homepage | 13 stacked sections: hero, filter bar, featured, feed, GSD universe, breeds, films, products, community, featured dogs, academy, directory, partnerships, newsletter. Repetitive 3-column card grids. | 10 art-directed sections (below), asymmetric layouts, fewer and larger images |
| Community | Example member quotes (labelled "Example", but still invented quotes) | Removed. The section shows real dog profiles when they exist, plus an invitation to share. No invented testimonials. |
| Newsletter | Disabled preview form (needed Fluent Forms) | Working, consent-based signup stored privately in WordPress. No email service, nothing sent. Privacy export and erase supported. |
| Archives | Uniform 3-column grid | Lead story + editorial grid with consistent 3:2 images |
| Articles | Good structure: breadcrumbs, dek, meta, demo notice, share/save, author box, related, comments | Structure kept. Editorial typography added: large serif headline, centred header, 680 px measure, drop cap, pull quotes, refined captions. |

## 2. Design system
| Token (slug) | Value | Use |
|---|---|---|
| `navy` (Charcoal) | `#171918` | dark sections, text |
| `charcoal` (Charcoal soft) | `#2A2C2A` | dark surfaces |
| `cream` / `warm` (Ivory) | `#F3EFE6` | light sections, page background |
| `white` | `#FFFFFF` | paper sections |
| `gold` (Muted Gold) | `#B8A47A` | accents and text on dark (7.3:1 on charcoal); rules and borders on light |
| `gold-ink` | `#6B5B33` | gold-toned small text on ivory/white (5.8:1 on ivory, 6.6:1 on white) |
| `slate-dark` (Stone) | `#5A5A55` | secondary text on light (≥ 6:1) |
| `hairline` | `#DDD6C8` | rules |

- Headlines: Cormorant Garamond 500/600 (with italics), sizes up to clamp(3rem, 7vw, 6.5rem). Tight leading, slight negative tracking.
- Body and navigation: DM Sans (variable 100–1000).
- Labels: DM Sans 600, 0.75rem, uppercase, 0.16em tracking.
- Corners: square (0–2 px). No pill buttons. Buttons are underlined text links or rectangular blocks.
- Rhythm: light → dark → light, never two dark bands in a row on the homepage.

## 3. Homepage (front-page.html)
1. **Masthead**: ivory, centred wordmark, section row, search, Join.
2. **Cover Story** (dark): the sticky story, else the latest. 7/5 asymmetric split, full-height photograph, oversized serif headline, dek, byline, date. If there are no stories it shows a brand cover that links to the Magazine and About pages.
3. **The Latest** (ivory): one large lead plus a stacked column of three, then a numbered list. Asymmetric, not a card grid.
4. **The Long Read** (white): a featured storytelling spread with a pull-out dek. It uses a sticky story not already used as the cover, else the newest Owner Stories / Rescue / Senior Dogs / German Shepherds story. This story is reserved *before* The Latest is filled, so it is never used up there. The section is hidden if no such story exists.
5. **Shepherd Universe Films** (dark): cinematic 21:9 feature and a filmstrip of three. Films without video show "In production"; there are never fake players.
6. **Breed Universe** (ivory): asymmetric breed index (large lead breed + list).
7. **Living With Dogs** (white): three offset columns (Lifestyle, Care, Training), each with a short description and a link to its real category archive (or /magazine/ when a category does not exist yet).
8. **Community** (dark): real dog profiles (hidden when there are none) and an invitation to share. No invented quotes.
9. **Newsletter** (ivory, ruled): a working signup (see section 6).
10. **Footer** (dark): wordmark, sections, about/legal, affiliate disclosure note.

Each section is a reusable pattern (`patterns/home-*.php`) and a theme block (`shepherd-universe/*`) that renders real content and degrades gracefully.

## 4. Responsive targets
Desktop 1440, laptop 1280, tablet 834 and 1024, mobile 390 and 360. The navigation collapses to WordPress's overlay menu below 1000 px.

## 5. Implementation notes
- **No repeats**: `Shepherd_Universe_Editorial::$shown` tracks every story placed, so no story appears twice on the homepage. (`WP_Query` ignores `post__not_in` when `post__in` is set, so the sticky lookups filter IDs first.)
- **Empty sections disappear**: a `su-band` group with no text, image, video or form renders nothing (`drop_empty_band`). A new site therefore shows no empty headings.
- **Pattern cache**: WordPress caches theme pattern files. After deploying 0.6.0, clear it (`wp transient delete --all` and `wp eval 'wp_get_theme()->delete_pattern_cache();'`), or the old homepage patterns may still render.
- **Fonts**: Cormorant Garamond (500/600, roman and italic) and DM Sans (variable), self-hosted WOFF2 from Fontsource, both SIL OFL 1.1 (licences in `assets/fonts/licenses/`). The headline face and body face are preloaded. No Google Fonts requests are made.
- **Imagery**: the existing CC0 preview set only (`docs/IMAGE_CREDITS.md`); nothing was purchased.
- Palette slugs were kept (`navy` now holds charcoal `#171918`, and so on), so existing content and block colours keep working.

## 6. Newsletter (shepherd-core 0.6.0, `src/Newsletter.php`)
- Stores sign-ups as private `su_subscriber` posts: email, consent flag, source and `su_confirmed = 0`. **No email is sent** and there is no third-party service; the success message says confirmation will be asked before the first issue.
- Protections: nonce, honeypot, signed time trap (at least 3 s, at most 1 day), 5 per hour per salted hash (the IP itself is not stored), and a required consent checkbox. Duplicates and rejected bots receive the same neutral "joined" message, so nothing about the list is revealed.
- Included in WordPress personal-data export and erase.
- **Owner decision before launch**: choose an email provider (and double opt-in). Until then the list is collected only.

## 7. Results (executed 2026-12-11, local)
- Screenshots at 1440, 834 and 390 px for the homepage, plus the mobile menu, an article, the Magazine archive, the Shop and Films. No horizontal overflow at any width.
- Exactly one `<h1>` per page; header, main, footer and nav landmarks are present; every image has `alt` (decorative images use `alt=""` beside a linked headline). The cover image is `fetchpriority="high"`; the rest are lazy.
- Computed text contrast scan (all visible text on the homepage, Magazine, an article, Shop and Films): no failures at WCAG AA. Gold-on-dark focus outlines are used on all dark bands.
- Newsletter flow tested in the browser: valid → stored; duplicate → not stored twice; honeypot → dropped; submitted under 3 s → dropped; consent is required. Export returned the record; erase removed it.
- Rank Math output is untouched: JSON-LD (Organization, WebSite, Article) is still present. The local site is non-public, so Rank Math correctly prints `noindex` and omits the canonical here.
- Test suites: see `docs/TEST_REPORT.md`.

## 8. Author photos (Gravatar removed)
Decided by the owner: replace Gravatar with a local author photo.
- `shepherd-core/src/Avatars.php` answers every avatar request on the site (author box, comments, admin, Rank Math's Person schema) from this site. **No request is made to gravatar.com**, so readers' IP addresses are not shared.
- Each author picks a photo from the Media Library under **Users → Profile → Author photo** (user meta `su_author_photo`). Only users who can upload files can set one; the save is nonce-checked and only accepts images.
- Without a photo (the current "Shepherd Universe Editors" account, and all commenters), the Shepherd Universe monogram (`assets/avatar-default.svg`) is shown. No stand-in face is used for an account with no real person behind it.
- **Found while testing:** Rank Math's SEO box on user profiles stopped *every* profile from saving (its script cancels the submit and never completes it). That box is now off (`rank-math-options-titles` → `author_add_meta_box = off`). Author pages remain `noindex`. This is a database setting: apply it on production at deploy time (it is in `tools/seed-platform.php`).

## 9. Out of scope (needs owner decisions)
- Real photography (see IMAGE_CREDITS.md). Preview images stay CC0.
- An email service for the newsletter.
- Launch.
