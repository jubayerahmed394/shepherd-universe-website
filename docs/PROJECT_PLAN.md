# SHEPHERD UNIVERSE — Project Plan

**Tagline:** DOGS • LIFESTYLE • COMMUNITY • PRODUCTS
**Domain:** https://ShepherdUniverse.com (owned; no changes made)
**Language:** English · **Markets:** US (primary), UK, CA, AU
**Budget:** under $500 initial

## 1. Goal

One WordPress platform, one login, six connected divisions:

1. **Dog Magazine** `/magazine/`: the editorial heart and main traffic driver
2. **Online Store** `/shop/`: catalogue plus affiliate links; checkout **off**
3. **Dog Community** `/community/`: members, My Dogs, feed, groups, moderation
4. **Dog Academy** `/academy/`: courses, lessons, quizzes, progress
5. **Pet Directory** `/directory/`: moderated listings of dog services
6. **Brand Partnerships** `/partners/`: media kit and inquiry pipeline

German Shepherds are the flagship breed, but every breed is supported. A shared **Breed** taxonomy links articles, dogs, products, courses, and listings across divisions.

## 2. Guiding principles

- Use WordPress-native structures first. Custom code goes in one plugin (`shepherd-core`) and one block theme (`shepherd-universe`).
- Start with free features. Any paid item needs a written justification and owner approval.
- Do not fabricate anything: no fake reviews, ratings, statistics, testimonials, logos, credentials, or "verified" badges.
- Build one phase at a time. Each phase is tested, documented, and pushed before the next begins.
- Nothing goes public without explicit approval.

## 3. Phases (summary — detail in `DEVELOPMENT_ROADMAP.md`)

| Phase | Output | Status |
|---|---|---|
| 0 Audit | `AUDIT_REPORT.md` | ✅ Done |
| 1 Architecture & planning | The docs in `/docs` | ✅ Initial drafts done, need owner review |
| 2 Core design | Block theme, design tokens, header/footer/home, cards | ✅ Done, pending owner review |
| 3 Website design & live preview (owner brief) | All division pages, shop, dog profiles, breed hubs, preview | ✅ Done, pending owner review |
| 3b Magazine completion | Rank Math SEO, editorial workflow, save article | ⏳ Next |
| 4 Store | WooCommerce catalogue + affiliate, checkout disabled | — |
| 5 Community | BuddyPress + My Dogs + moderation | — |
| 6 Academy | Tutor LMS structure and templates | — |
| 7 Directory | GeoDirectory listings, filters, moderation | — |
| 8 Partnerships | Landing pages, inquiry form, lead pipeline | — |
| 9 Integration & testing | Cross-module tests, a11y, performance | — |
| 10 Launch readiness | Owner review package; no deployment without approval | — |

## 4. Owner decisions needed

| # | Decision | Why it matters | Blocking? |
|---|---|---|---|
| D1 | **OPEN:** **Create a private GitHub repo** (or approve me to push to one you name) | This cloud session is temporary, so work is lost without a remote | **Yes, before Phase 2 ends** |
| D2 | ✅ Approved 2026-12-11. Local dev setup in this container: install MariaDB from Ubuntu packages, download WP-CLI and WordPress core | Needed to run and test WordPress here. Free, and affects this container only | **Yes, for Phase 2** |
| D3 | Hosting choice (later) | Staging and launch | No, Phase 10 |
| D4 | Email (SMTP) provider | Registration and notification email delivery | No, Phase 5 |
| D5 | Photography source: your own photos, or a licensed stock source | Premium look depends on it | No, placeholders until then |
| D6 | Heading font: **Manrope** (implemented) or Poppins | Design system | No. Switching is a one-line change in `theme.json` |
| D7 | Group discussions: BuddyPress group activity (no extra plugin) vs. adding bbPress forums | Plugin count vs. threaded forums | No, Phase 5 |

## 5. What is explicitly out of scope until approved

Purchases of any kind, payment gateways, supplier accounts, public deployment, DNS changes, sending email to real people, and publishing content.
