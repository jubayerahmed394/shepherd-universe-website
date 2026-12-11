# Technical Architecture

## 1. Stack

| Layer | Choice | Reason |
|---|---|---|
| CMS | WordPress 7.x (latest stable at install time) | Owner preference, ecosystem |
| PHP | 8.3 (8.2+ required on host) | Supported by all chosen plugins |
| DB | MySQL 8 / MariaDB 10.6+ | Required for WooCommerce/BuddyPress/GeoDirectory reliability (SQLite not used) |
| Theme | **Custom block theme** `shepherd-universe` (Full Site Editing, `theme.json`) | Premium custom look, no paid theme, minimal JS, editable by owner in Site Editor |
| Custom logic | **One plugin** `shepherd-core` | Keeps business logic out of the theme; survives a theme change |
| Commerce | WooCommerce, external/affiliate products only | Future checkout-ready |
| Community | BuddyPress | Profiles, activity, groups, friendships, notifications |
| LMS | Tutor LMS (free) | Courses, lessons, quizzes, progress |
| Directory | GeoDirectory (free core) | Listings, categories, search, moderation |
| SEO | Rank Math (free) | Sitemap, schema, breadcrumbs |
| Forms | Fluent Forms (free) | Contact, partner inquiry, newsletter capture |
| Security | Wordfence (free), including its 2FA | Firewall, login security, 2FA, so no separate 2FA plugin |
| Backups | UpdraftPlus (free) | Scheduled backups to remote storage |
| Email | FluentSMTP (free) + SMTP provider TBD | Reliable delivery |
| Analytics | Site Kit (free) | GA4 + Search Console |

## 2. Principles

1. **Plugin = data and behaviour; theme = presentation.** CPTs, taxonomies, roles, meta, and REST endpoints live in `shepherd-core`.
2. **One identity.** A single `wp_users` account works across Woo, BuddyPress, Tutor, and GeoDirectory. No separate logins.
3. **Feature flags.** `shepherd-core` exposes `SU_CHECKOUT_ENABLED` (default `false`), plus per-module toggles, so modules can be enabled phase by phase.
4. **Conditional asset loading.** Plugin CSS/JS is dequeued on pages that don't need it, for example no BuddyPress assets on magazine articles.
5. **No secrets in code.** `wp-config.php` reads from environment variables; only `.env.example` is tracked.
6. **Security baseline in every custom endpoint:** capability check → nonce check → sanitize input → escape output.

## 3. Repository / folder structure

```
shepherd-universe/                 (git repo root — tracks ONLY our code + docs)
├── README.md
├── .env.example                   placeholders only
├── .gitignore                     ignores .env, wordpress/, uploads, third-party plugins
├── docs/                          all project documentation
├── design/                        mockups, tokens export, image briefs
├── tools/
│   ├── setup-local.sh             reproducible local install (WP-CLI); `serve` starts the dev server
│   ├── wp                         WP-CLI wrapper for ./wordpress
│   ├── router.php                 PHP dev-server router
│   ├── seed-local.php             local pages + labelled sample content (and `remove`)
│   ├── make-placeholders.php      labelled placeholder images
│   ├── sample-media/              placeholder JPGs for seeding
│   └── plugins.txt                pinned plugin list (from Phase 3)
├── tests/
│   ├── php/                       PHPUnit (WP test suite) for shepherd-core
│   └── e2e/                       Playwright: flows, mobile, a11y (axe)
├── wp-content/
│   ├── themes/shepherd-universe/  custom block theme
│   │   ├── theme.json             design tokens (colors, type, spacing)
│   │   ├── templates/  parts/  patterns/
│   │   ├── assets/{css,js,fonts,img}
│   │   └── functions.php          (thin)
│   ├── plugins/shepherd-core/     custom platform plugin
│   │   ├── shepherd-core.php
│   │   ├── src/
│   │   │   ├── Roles/             role + capability definitions
│   │   │   ├── Dogs/              su_dog CPT, meta, privacy, BP tab
│   │   │   ├── Taxonomies/        su_breed (shared)
│   │   │   ├── Magazine/          reading time, sources, TOC, saved articles
│   │   │   ├── Store/             affiliate handling, checkout lock
│   │   │   ├── Moderation/        reports, blocks, rate limits
│   │   │   ├── Partners/          lead pipeline
│   │   │   └── Privacy/           personal-data exporters/erasers
│   │   └── uninstall.php
│   └── mu-plugins/
│       └── su-env.php             environment guards (e.g. block outgoing mail locally)
└── wordpress/                     (untracked) local WP core install
```

Third-party plugins are **not committed**. They are installed by version from `tools/plugins.txt`.

## 4. Module integration map

```
                ┌──────────── su_breed taxonomy ────────────┐
                │                                           │
  Magazine(post) ─ Store(product) ─ Dogs(su_dog) ─ Academy(courses) ─ Directory(gd_place)
                │                    │
                │              owner = wp_users ── BuddyPress profile/activity/groups
                │                    │
                └──── Rank Math schema / breadcrumbs / sitemap ────┘
```

- Articles can reference products (`su_related_products` meta) for "Shop the story".
- Products in a review article are linked as *affiliate* with automatic `rel="sponsored nofollow"` and a disclosure notice.
- Creating a public dog profile posts a BuddyPress activity item ("X added a dog").
- Directory listings use the shared breed taxonomy for breeders/rescues.

## 4a. Implemented in Phase 2

| Component | File | Purpose |
|---|---|---|
| Module detection | `shepherd-core/src/Modules.php` | A division is "active" only when its plugin is loaded; checkout flag; local-only design preview |
| Roles | `src/Roles.php` | 6 custom roles, versioned re-sync, `su_member` default role |
| Taxonomies | `src/Taxonomies.php` | `su_breed` shared taxonomy, seeded categories/tags |
| Section visibility | `src/SectionVisibility.php` | Hides homepage sections that would be empty or link to unbuilt features |
| Magazine routes | `src/MagazineRoutes.php` | Makes `/magazine/{category}/{article}/` resolve. Needed because the category base and permalink prefix are both `magazine` |
| Environment guard | `mu-plugins/su-env.php` | No outgoing email and `noindex` outside production |

**Local runtime:** PHP built-in server + `tools/router.php` (pretty permalinks without Apache). On real hosting, Apache/Nginx rewrite rules replace the router.

## 5. Checkout lock (Store)

- All v1 products use the WooCommerce **External/Affiliate** product type, which shows a "Buy at {retailer}" button and has no cart.
- `shepherd-core` additionally (when `SU_CHECKOUT_ENABLED` is false): redirects cart/checkout to `/shop/`, makes simple/variable products non-purchasable, hides cart UI, and shows an admin notice explaining the lock.
- No payment gateway is installed or configured.

## 6. Environments

| Env | Purpose | Mail | Indexing |
|---|---|---|---|
| local | Development/tests | Blocked/logged by `su-env.php` | Discouraged |
| staging | Owner review (later, approved host) | Owner-only | Discouraged + password |
| production | Live (only after approval) | Live SMTP | Allowed |

## 7. Website preview architecture (Phase 3)

**Decision:** the preview *is* the WordPress site. No separate React or Next.js prototype was built, so nothing is thrown away later.

| Area | In the preview | Production path |
|---|---|---|
| Magazine | Real posts, categories, breed taxonomy, TOC and sources (`shepherd-core/src/Blocks.php`) | Same; add Rank Math schema (Phase 3b) |
| Breed Universe | Real `su_breed` terms with image and tagline term meta; breed hub template | Same; editors add breeds |
| Shop | **WooCommerce 11.3 installed locally**: external (affiliate) products flagged `_su_demo`; checkout lock, mini-cart removal, affiliate `rel` attributes and demo buy notice (`src/Store.php`); order-attribution tracking disabled | Replace demo products with real affiliate items once affiliate accounts exist |
| My Dog profiles | **Real `su_dog` post type** with typed meta, ownership via `map_meta_cap`, visibility rules (`src/Dogs.php`) | Phase 5 adds front-end create/edit forms for members |
| Community feed, groups, discussions, member stories | Static interface prototype in theme pattern `page-community.php` (clearly labelled) | Phase 5: BuddyPress activity/groups render into the same layout |
| Academy | Static prototype `page-academy.php` | Phase 6: Tutor LMS course archive/single templates styled with the same card component |
| Directory | Static prototype `page-directory.php` + `assets/js/directory.js` filter over demo listings | Phase 7: GeoDirectory listings with `su_location` taxonomy; finder form submits to real search |
| Partnerships | Real page; inquiry form is a disabled preview | Phase 8: Fluent Forms + `su_partner_lead` |
| Preview bar and demo badges | `src/Preview.php` (only when `WP_ENV=local` and `su_design_preview` is on) | Never active in production |

**Static export for review:** `tools/export-static.py` mirrors the local site, rewrites URLs, and then (for distribution safety) removes all third-party scripts and styles. It ships `tools/preview-assets/preview.js` (drawer, tabs, gallery) and `preview/vendor.css`, the subset of WordPress/WooCommerce CSS actually used, generated by `tools/preview-assets/collect-css.js` and reviewed before sharing. The export is a snapshot, not a deployment.

**Local environment notes:** the mu-plugin passes the container's HTTPS proxy and CA bundle to WordPress, and drops the localhost URL from the User-Agent (WordPress.org rejects it with HTTP 434). Local only.
