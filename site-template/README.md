# Shepherd Universe: Website Template

A modern, responsive, story-driven website template for **ShepherdUniverse.com**, built for US German Shepherd families. Plain HTML, CSS and JavaScript: no build tools, frameworks or server needed.

## Preview it
- **Fastest:** open `dist/shepherd-universe-preview.html` in any browser. It's one self-contained file (CSS, JS and photos inlined), so you can email it to a client or double-click it.
- **Editable version:** open `index.html` directly, or serve the folder (for example `python3 -m http.server` → http://localhost:8000).

## Pages (hash routes, so links work from any folder)
| View | Route | What's on it |
|---|---|---|
| Home | `#/` | Sticky nav and filter bar, hero ("Every Look, Every Phase, Every Mile…"), lead story + Editors' Picks, filterable "Latest From the Pack" grid, Playbook highlight, "Tested Gear for Shepherds" row, Join the Pack, footer |
| Feed | `#/feed/all`, `#/feed/stories`, `#/feed/puppy`, `#/feed/training`, `#/feed/gear` | Category header, filter chips, live search (`?q=`), cards with tag, read time, headline and summary |
| Article / guide | `#/article/<slug>` | Breadcrumb, tag, title, dek, byline, photo, body with numbered steps, Trainer Tip and Common GSD Mistake callouts, pull quotes, notes, related stories |
| Gear & Guides | `#/gear` | Playbooks and printable guides, gear filtered by problem, each card showing problem solved, key benefit, a caveat and a CTA |

## Edit the copy and photos (no coding)
Everything lives in **`assets/js/content.js`**:
- `brand`, `nav`, `home`, `newsletter`, `footer`: all headlines, subheads and button labels
- `categories`: the four categories (names, short labels, blurbs)
- `articles`: stories and guides. Body blocks are `p`, `h2`, `steps`, `list`, `tip`, `mistake`, `quote` and `note`.
- `gear`: problem, product, benefit, caveat, CTA and link
- `guides`: playbooks and printables
- `IMAGES`: photo slots. Replace a path with your own photo (keep a similar shape).

Then run `python3 build.py` to refresh the single-file preview.

## Change the look
Colors, fonts, radius and spacing are CSS variables at the top of **`assets/css/styles.css`** (the "Kennel & Hearth" palette from the brand blueprint). Category tag colors are `.tag--stories`, `.tag--puppy`, `.tag--training` and `.tag--gear`.

## Before going live (honesty checklist)
- `SAMPLE_MODE: true` shows **Sample** badges. Switch it off only when the content is real.
- **Heartfelt Stories** are sample composites. Replace them with real reader stories shared with permission.
- **Gear picks** are sample products with `#` links. Only call gear "tested" once you've tested it, add real affiliate links, and keep the disclosure.
- The **newsletter form** only shows a success message. Connect it to your email provider (Mailchimp, ConvertKit, Brevo and so on).
- **Photos** are CC0 placeholders (credits in `../docs/IMAGE_CREDITS.md`). Use your own photography or licensed photos with releases for launch.
- Fonts load from Google Fonts. Self-host them if you need to avoid third-party requests.

## Accessibility & quality (tested)
Mobile-first; tested at 390, 768 and 1440 px with no horizontal overflow; one `<h1>` per view; keyboard skip link; visible focus rings; filter chips use `aria-pressed`; the mobile menu closes with Escape; axe-core finds no serious or critical WCAG issues; color pairs meet WCAG AA (see notes at the top of `styles.css`).
