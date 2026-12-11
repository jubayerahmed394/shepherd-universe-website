# Test Report

Only results from tests that were actually executed are recorded here.

## Summary

| Date | Phase | Suite | Executed | Passed | Failed |
|---|---|---|---|---|---|
| 2026-12-11 | 0–1 | n/a (planning only) | 0 | 0 | 0 |
| 2026-12-11 | 2 | Browser suite `tests/e2e/run.mjs` (Playwright 1.63 + axe-core 4.14.1, Chromium) | 127 | 127 | 0 |
| 2026-12-11 | 2 | PHP integration checks `tests/php/run-checks.php` (inside WordPress 7.2 via WP-CLI) | 106 | 106 | 0 |

**Environment:** local cloud container, WordPress 7.2, PHP 8.3.6, MariaDB 10.11.14, PHP built-in server on `localhost:8080`, local seed applied (design preview on, except where a test switches it off).

## How to run

```bash
tools/setup-local.sh serve                    # in one terminal
node tests/e2e/run.mjs                        # browser suite
tools/wp eval-file tests/php/run-checks.php   # PHP checks
```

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
