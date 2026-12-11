# Plugin Plan

Versions verified against the WordPress.org API on 2026-12-11 (see `AUDIT_REPORT.md` §5). Re-verify versions, compatibility, and licences at install time. All listed plugins are GPL-licensed on WordPress.org.

## 1. Install schedule (phase-gated: never all at once)

| Plugin | Purpose | Phase | Free tier enough for v1? |
|---|---|---|---|
| Rank Math SEO | SEO, schema, sitemap, breadcrumbs | 2–3 | Yes |
| Wordfence | Firewall, login security, **2FA** | 2 (local test), required before staging | Yes |
| WooCommerce | Catalogue + affiliate products | 4 | Yes (external products are core) |
| BuddyPress | Community | 5 | Mostly. Gaps below |
| Tutor LMS | Academy | 6 | Mostly. Gaps below |
| GeoDirectory | Directory | 7 | Partly. **Location gap below** |
| Fluent Forms | Contact, partner inquiry, newsletter capture | 8 | Yes |
| FluentSMTP | Email delivery | Before staging | Yes (needs an SMTP provider) |
| UpdraftPlus | Backups | Staging/production only | Yes (remote storage needs a free cloud account) |
| Site Kit | GA4 + Search Console | Production only | Yes (needs owner's Google account) |

## 2. Deliberately NOT installed

| Plugin | Reason |
|---|---|
| Pods | Overlaps with `register_post_type`/`register_post_meta` in `shepherd-core`. One fewer heavy dependency. Dog profiles are central enough to own in code |
| Two Factor (separate) | Wordfence free already provides 2FA, so it would overlap |
| Page builders (Elementor etc.) | Block theme + patterns are lighter and fit the premium custom design |
| Caching plugin | Decide per host; many budget hosts include server caching. Avoid conflicts |
| Any payment gateway | Checkout disabled (spec §2) |

## 3. Known free-tier gaps: what we do about each

Every item marked *verify* will be confirmed against official docs **before** relying on it. No pricing is stated where it couldn't be verified.

| Gap | Why it matters | Free alternative | Paid option | Can we proceed without paying? |
|---|---|---|---|---|
| **GeoDirectory multi-location (country/city filtering)**: core is built around a default location; multi-country/city is the paid *Location Manager* add-on (*verify*) | Spec requires country + city filters across 4 markets | Custom taxonomy `su_location` (Country → City, hierarchical) attached to `gd_place`, with filters in `shepherd-core` | GeoDirectory Location Manager (price to verify) | **Yes**: custom taxonomy covers filtering; no maps-based radius search |
| **BuddyPress photo posts**: core activity has no media upload (*verify current BP 14.x*) | Spec: photo posts | Small custom uploader in `shepherd-core` attaching images to activity meta (validated, resized, EXIF stripped) | BuddyBoss / rtMedia-type products (paid or heavy) | **Yes**: custom, about 1 phase-5 task |
| **BuddyPress report post / block user**: not in core (*verify*) | Spec: report + block + moderation dashboard | Custom `su_report` CPT, report button, block list, moderation admin screen | Third-party moderation add-ons | **Yes**: custom |
| **Group discussions**: BuddyPress groups have activity but no threaded forum | Spec: group discussions | (a) group activity as discussions, or (b) add **bbPress** (free) | — | **Yes**: decision D7 |
| **Tutor LMS Pro features** (e.g. certificates, advanced quiz types, some reports, *verify list*) | Not in spec as required | Free covers courses, lessons, quizzes, dashboard, progress | Tutor Pro (price to verify) | **Yes** |
| **Tutor downloadable resources**: confirm free version supports lesson/course attachments (*verify*) | Spec: downloadable resources | Lesson content file links via Media Library | Tutor Pro | **Yes** |
| **Directory listing claims / paid listings** | Not required for v1 | Manual moderation by staff | GeoDirectory add-ons | Yes |
| **Newsletter sending** | Spec: newsletter signup | Fluent Forms captures consented emails (stored only) | Email service (free tiers exist; owner choice) | **Yes** for capture; sending needs an owner-approved service |

## 4. Paid / external items that will need approval (none purchased)

| Item | When | Notes |
|---|---|---|
| Web hosting (PHP 8.2+, MySQL 8, ≥256 MB PHP memory, SSH/WP-CLI preferred, free SSL) | Phase 10 (staging earlier if you want) | Budget-friendly managed WP or VPS. Comparison to be prepared for you |
| SMTP / transactional email provider | Before public registration | Several have free tiers |
| Licensed photography | Phase 2+ | Your own photos are best |
| Off-site backup storage | Before launch | Free tiers of common cloud storage usually suffice |
| Affiliate program accounts (e.g. Amazon Associates) | Phase 4 content | Your account, your approval; program eligibility for Bangladesh-based owners must be checked by you |

## 5. Installed locally (status 2026-12-11)
| Plugin | Version | Notes |
|---|---|---|
| WooCommerce | 11.3.2 | Affiliate catalogue only; no payment gateways; reviews and order attribution off |
| Rank Math SEO | 1.0.284 | Modules on: sitemap, rich snippets, WooCommerce, SEO analysis, link counter. Off: Instant Indexing, Analytics, Content AI, AI Visibility, ACF/BuddyPress/bbPress/Web Stories. No Rank Math account connected |
