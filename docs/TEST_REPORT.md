# Test Report

Only results from tests that were actually executed are recorded here.

## Summary

| Date | Phase | Suite | Executed | Passed | Failed |
|---|---|---|---|---|---|
| 2026-12-11 | 0–1 | n/a (planning only) | 0 | 0 | 0 |
| 2026-12-11 | 2 | Browser suite `tests/e2e/run.mjs` (Playwright 1.63 + axe-core 4.14.1, Chromium) | 127 | 127 | 0 |
| 2026-12-11 | 2 | PHP integration checks `tests/php/run-checks.php` (inside WordPress 7.2 via WP-CLI) | 106 | 106 | 0 |
| 2026-12-11 | 3 | Browser suite (17 pages × 3 viewports + flows) | 289 | 289 | 0 |
| 2026-12-11 | 3 | PHP integration checks (roles, dogs, store lock) | 129 | 129 | 0 |
| 2026-12-11 | 3b | Browser suite (+ Editors' Picks, filter bar, problem gear, SEO, sitemap privacy, saved-article flow) | 336 | 336 | 0 |
| 2026-12-11 | 3b | PHP checks (+ saved articles, privacy export/erase, editorial checklist, Rank Math sitemap filter) | 140 | 140 | 0 |
| 2026-12-11 | 0.5.0 | Browser suite (35 pages × 3 viewports, axe, + films, 10 breed profiles, compare/pros-cons, /go/ redirect, academy honesty, directory search, partner form valid/honeypot/bad-nonce, view beacon) | 533 | 533 | 0 |
| 2026-12-11 | 0.5.0 | PHP checks (+ new post types/taxonomies, film URL parsing, breed completeness, verified-flag rules, robots, sitemap guard, privacy exporters) | 189 | 189 | 0 |
| 2026-12-11 | 0.6.0 | Browser suite (editorial homepage: 8 sections, module gating with preview off/on, no story repeated, every link has a destination, single h1; trending/filter bar now checked on /magazine/) | 535 | 532 | 3 ¹ |
| 2026-12-11 | 0.6.0 | PHP checks (+ 6 editorial blocks registered, newsletter block/module/handler/exporter/eraser, form protections, private subscriber type, one h1, empty-band removal) | 205 | 205 | 0 |
| 2026-12-11 | 0.6.0 + author photos | Browser suite (full run after replacing Gravatar) | 535 | 535 | 0 |
| 2026-12-11 | 0.6.0 + author photos | PHP checks (+ 11 avatar checks: monogram fallback, guest emails and comments, Media Library photo, sizes, deleted/non-image fallback, save nonce, non-image rejected, member cannot set another user's photo; Rank Math profile box off) | 217 | 217 | 0 |
| 2026-12-12 | 0.6.0 pass 2 | Browser suite (full run after de-templating) | 535 | 535 | 0 |
| 2026-12-12 | 0.6.0 pass 2 | PHP checks (+ 8: no eyebrows, arrows, middle dots, decorative numbering or italic accents on the homepage; photo in every Living pillar; no all-caps CSS; Films moment gated by support and reduced motion) | 225 | 225 | 0 |
| 2026-12-12 | 0.6.0 pass 2 | Computed colour-contrast scan (/, /magazine/, an article, /shop/, /films/) and horizontal-overflow check at 1440/834/390 | 5 pages, 3 widths | ✅ | 0 |
| 2026-12-11 | 3 | Static preview export check (`static-test`: 11 pages, links, console, menu drawer) | 1 run | ✅ | – |

**Environment:** local cloud container, WordPress 7.2, PHP 8.3.6, MariaDB 10.11.14, PHP built-in server on `localhost:8080`, local seed applied (design preview on, except where a test switches it off).

¹ The 3 failures were the same request on the article page at 3 widths: the author box loaded an avatar from `secure.gravatar.com`, which this build container's network blocks. Resolved by the local author photos change below.

## 0.6.0: editorial redesign
- **First run** found 16 axe failures, all the same issue: the footer's "How we choose products" link was distinguished by colour only (`link-in-text-block`). It is now underlined, and the re-run has 0 axe failures.
- The first run also showed a real regression: with design preview **off**, the new Community section still rendered although the community module is unbuilt. Fixed with `su-requires-community`; the re-run checks it.
- Tests that encoded the old 12-section homepage (`.su-hero`, `.su-feed`, `.su-films` …) were rewritten against the new sections, keeping the same guarantees: unbuilt modules hidden, no demo badges when preview is off, and the featured film not repeated in the grid.
- **Manual checks executed** (not in the suite): newsletter signup in a real browser (valid stored once; duplicate, honeypot and sub-3-second submissions not stored; consent required), privacy export/erase of the test record (record removed afterwards), computed contrast of all visible text on 5 pages (0 failures), screenshots at 1440 / 834 / 390 px (0 px horizontal overflow).

## Author photos (Gravatar removed)
- **Executed in a real browser as admin:** opened a profile, chose a photo in the Media Library dialog, saved, confirmed the article's author box served `/wp-content/uploads/…-150x150.webp`, removed the photo, saved, confirmed the monogram. 0 requests to gravatar.com, 0 page errors. The test account was left with no photo.
- **Bug found by this test:** profiles could not be saved at all (any field). Rank Math's profile SEO box script cancelled the submit and never resubmitted. Shown by blocking only Rank Math's admin scripts in the test browser (the save then worked) and then by turning the box off (the save worked with all scripts loaded).

## 0.5.0: what was added and covered
- Every new route returns 200 with no console errors, no PHP notices and no horizontal overflow at 390, 820/768 and 1440 px (separate route sweep: 72 page loads, 0 flagged).
- axe-core WCAG A/AA: no serious or critical violations on any page in the suite. One contrast issue (the "Featured film" eyebrow) was found by the suite and fixed.
- The first run found 8 failures: nav tests looked for the old "Dog Magazine" label, `/go/` for demo products lacked `X-Robots-Tag`, and the eyebrow contrast issue. All were fixed and re-run.
- A manual browser check of the partner form (outside the suite) also passed: valid → stored privately, honeypot → fake success and nothing stored, tampered nonce → error.

## How to run

```bash
tools/setup-local.sh serve                    # in one terminal
node tests/e2e/run.mjs                        # browser suite
tools/wp eval-file tests/php/run-checks.php   # PHP checks
```

## Phase 3: what was added and covered

**First run: 7 failures. All were fixed and re-run green; none were waived.**
- Accessibility (real bug): gold italic accent on cream split heroes failed WCAG contrast (about 2:1) on Community, Academy and Partnerships. Fixed with the new Gold Ink token `#856629` (4.74:1).
- Accessibility (real bug): phone swipe rows (Films, member stories) were not keyboard-focusable (axe `scrollable-region-focusable`). Replaced with "show fewer items" on phones; the breed carousel keeps swiping because its items are links.
- One PHP check assumed WooCommerce was inactive; updated now that it is installed.

**New browser checks:** all 17 preview pages return 200 with one `<h1>`, alt text, no console errors and no horizontal overflow at 390/768/1440 px; axe finds no serious or critical violations at desktop and phone widths; `/magazine/latest/` resolves; `/cart/` and `/checkout/` redirect to the shop; a private dog profile returns 404 and is absent from the dog archive; demo products show the demo notice and have **no** outbound retailer link; no cart or account icon is injected into the header; with preview off, unbuilt sections and all Example/Sample badges are hidden and the preview bar is gone; with preview on, all 12 homepage sections render; the directory filters work (`?category=groomers` gives 1 listing, country UK gives 2).

**New PHP checks:** member dog capabilities (own only); another member cannot edit or delete someone else's dog; platform manager can; private / members-only visibility rules; visibility value sanitised; future birth dates rejected; gallery capped at 12; regular (non-affiliate) products are not purchasable while checkout is locked; no payment gateway enabled; product reviews disabled.

**Static preview export:** 65 pages, 300 files, 0 remaining localhost references, 0 console errors, 0 failed requests, all internal links resolve, menu drawer opens at phone width. All third-party scripts removed; CSS reduced to a reviewed 437-rule subset.

**Not measured:** Lighthouse and Core Web Vitals. Observed: pages serve locally in about 0.1–0.17 s; the homepage HTML is about 208 KB; only the hero image loads eagerly.

## Phase 2: what was covered

### Browser suite (127 checks)
Pages under test: `/`, `/magazine/`, `/magazine/news/`, a sample article, `/about/`, `/breeds/german-shepherd/`, `/?s=sample`.

| Area | Checks |
|---|---|
| HTTP status | 200 on all pages above; 404 on an unknown URL; category feed `/magazine/news/feed/` returns 200 |
| Layout, at 390 px (phone), 768 px (tablet), 1440 px (desktop) | No horizontal overflow; exactly one `<h1>` per page; every `<img>` has an `alt` attribute; no JavaScript console errors |
| Keyboard | First Tab focuses the skip link; after activating it, the next Tab lands inside `<main>` (header skipped) |
| Navigation | Desktop: links inline, menu button hidden. Phone + tablet: menu button visible, links hidden until opened, Enter opens the drawer, Escape closes it, focus returns to the menu button |
| Accessibility (axe-core, WCAG 2.0/2.1/2.2 A + AA rules) | No serious or critical violations on any page, at desktop and phone widths. No minor/moderate violations were reported either |
| Honest homepage | With design preview OFF: Store, Products, Community, Featured Dogs, Academy, Directory and Newsletter sections are absent, no "Sample" cards render, and Magazine + Partnerships sections still show. With preview ON (local only), all 10 content sections render |

### PHP integration checks (106 checks)
| Area | Checks |
|---|---|
| Roles | All 6 custom roles exist. For each, a throwaway user is created and both **allowed and denied** capabilities are asserted. Examples: Platform Manager cannot manage options, plugins, themes, users or `unfiltered_html`; Magazine Editor cannot edit pages or see leads; Member cannot upload files or edit posts. Test users are deleted afterwards |
| Admin | Administrator holds every custom `su_*` capability |
| Registration | Default role for new accounts is `su_member` |
| Taxonomies | `su_breed` registered and attached to posts; only `manage_categories` holders can create breeds; all 8 magazine categories and the `trending` tag exist |
| Routes | Article permalinks follow `/magazine/{category}/{slug}/` and resolve back to the right post |
| Section visibility | Empty query sections hide; non-empty ones show; module-gated sections hide while the module is inactive; preview-only sections show only with preview on; unknown modules count as inactive |
| Commerce | Checkout flag is off |
| Environment guard | `wp_mail()` is short-circuited locally (nothing sent; one suppression logged) |

## Not yet tested (later phases)
Registration and login flows, dog profiles, community posting and moderation, store/affiliate handling, courses, directory submission, partnership inquiries, real email delivery. These are listed in spec §14 and will be added in their phases.

## Not measured
Core Web Vitals and Lighthouse scores have **not** been measured yet. No performance score is claimed. The page weights observed are a ~114 KB homepage HTML and a 16 KB theme stylesheet, with fonts subset to Latin `woff2` (24–52 KB each).

## Known issues
| # | Issue | Impact | Plan |
|---|---|---|---|
| T1 | `wp rewrite list --match=…` (a WP-CLI debugging command) logs a PHP warning because WP-CLI's own regex cannot parse the lookahead in our magazine route | Tool only; the site itself is unaffected (routes verified by tests) | Accept; noted for developers |
| T2 | The skip link moves the browser's focus starting point rather than `document.activeElement` (standard WordPress behaviour) | None for keyboard users (verified by test) | Accept |
