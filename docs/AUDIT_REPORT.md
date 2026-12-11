# Phase 0 — Project Audit Report

**Date:** 2026-12-11
**Scope:** The development environment available to the AI engineer (a cloud container), plus information from the owner's specification. No hosting, DNS, or live website was accessed.

## 1. Existing project files

| Check | Result |
|---|---|
| Working directory `/home/user` | **Empty.** No files, no git repository. |
| Existing WordPress install | **None found.** |
| Existing theme/plugin code | **None.** |
| Existing database or backups | **None.** |
| Hosting / DNS config files | **None.** Nothing is known about where ShepherdUniverse.com currently points. |

Nothing was deleted or overwritten. This is a greenfield project.

## 2. Environment and tools

| Tool | Status | Notes |
|---|---|---|
| OS | Ubuntu 24.04.5 LTS | Cloud container, 4 CPU, 15 GB RAM |
| PHP | **8.3.6** ✅ | Has `mysqli`, `pdo_mysql`, `pdo_sqlite`, `sqlite3`, `gd`, `intl`, `zip`, `exif`, `curl`, `mbstring`, `redis` — everything WordPress and WooCommerce need |
| Composer | Installed | Plugins disabled in this session (safety setting) |
| Node.js / npm | **v22.23.5 / 10.9.9** ✅ | For build tooling and Playwright |
| Playwright + Chromium | Pre-installed ✅ | For browser, mobile, and accessibility tests |
| Git | 2.43.0 ✅ | |
| WP-CLI | ❌ Not installed | Downloadable (wp-cli.phar is reachable) |
| MySQL / MariaDB | ❌ Not installed | Package lists are empty; installing would need `apt-get update` (not attempted) |
| Docker | Client only — **no daemon** | So `wp-env` and Docker Compose **cannot run here** |
| Network | WordPress.org API, plugin downloads, GitHub, and npm are all reachable ✅ | |

**Latest WordPress core (from api.wordpress.org):** 7.2.

> **Update (Phase 2, owner-approved):** MariaDB 10.11.14, WP-CLI and WordPress 7.2 are now installed in this container. WP-CLI runs with `--allow-root` here only because the sandbox runs as root; the scripts add it automatically only when the user is root.

## 3. Important environment risk: this session is temporary

This container is **ephemeral**. Files here disappear when the session ends unless they are pushed to a git remote (for example a private GitHub repository the owner creates). A local git repository was created, but **it has no remote yet**. This is the most urgent thing to resolve. See "Owner decisions needed" in `PROJECT_PLAN.md`.

## 4. Can WordPress be developed locally?

**Yes, with one of these options:**

| Option | Where | Runs the full stack? | Cost | Recommendation |
|---|---|---|---|---|
| A. PHP built-in server + MariaDB (apt) + WP-CLI | This cloud container | Yes. Real MySQL-compatible DB, so WooCommerce, BuddyPress, and GeoDirectory behave as in production | Free | **Recommended for AI-driven build and testing** |
| B. PHP built-in server + SQLite Database Integration plugin | This cloud container | Partly. Core works. WooCommerce, BuddyPress, and especially GeoDirectory (custom tables, location queries) are **not reliable on SQLite** | Free | Only for quick theme previews |
| C. LocalWP or wp-env (Docker) | Owner's own computer | Yes | Free | Recommended for the **owner** to review work locally |
| D. Staging site on paid hosting | Host | Yes | Paid | Later (Phase 10), needs approval |

The code is portable. The theme and custom plugin are plain `wp-content` folders that work in all four options.

## 5. Plugin verification (WordPress.org API, checked 2026-12-11)

| Plugin | Version | Requires WP | Tested to | Requires PHP | Active installs | Last updated |
|---|---|---|---|---|---|---|
| WooCommerce | 11.3.2 | 7.0 | 7.1.5 | 7.4 | 7,000,000+ | 2026-12-10 |
| BuddyPress | 14.5.7 | 6.1 | 7.1.5 | 5.6 | 90,000+ | 2026-11-25 |
| Tutor LMS | 4.2.4 | 5.3 | 7.1.5 | 7.4 | 90,000+ | 2026-12-01 |
| GeoDirectory | 2.8.211 | 6.0 | 7.2 | 5.6 | 10,000+ | 2026-12-09 |
| Rank Math SEO | 1.0.284 | 6.7 | 7.2 | 7.4 | 4,000,000+ | 2026-12-08 |
| Wordfence | 9.2.1 | 4.7 | 7.2 | 7.0 | 5,000,000+ | 2026-12-09 |
| UpdraftPlus | 1.26.17 | 3.9 | 7.2 | — | 4,000,000+ | 2026-12-08 |
| FluentSMTP | 2.5.0 | 6.5 | 7.2 | 7.4 | 700,000+ | 2026-12-07 |
| Fluent Forms | 6.2.18 | 6.5 | 7.1.5 | 7.4 | 800,000+ | 2026-12-02 |
| Site Kit by Google | 1.193.0 | 5.2 | 7.2 | 7.4 | 5,000,000+ | 2026-11-30 |
| Pods | 3.3.9.2 | 6.3 | 7.1.5 | 7.2 | 100,000+ | 2026-08-31 |

All are actively maintained and compatible with PHP 8.3. Several are "tested to 7.1.5" while core is at 7.2. That is normal lag, but it must be re-checked when installing. See `PLUGIN_PLAN.md` for which are recommended, which are deferred, and where free versions fall short.

## 6. Risks identified

| # | Risk | Severity | Mitigation |
|---|---|---|---|
| R1 | Work lost when the cloud session ends | **High** | Owner creates a private git remote; push after every phase |
| R2 | Four heavy plugins (Woo, BuddyPress, Tutor, GeoDirectory) on one site, so performance suffers on budget hosting | High | Load per-module assets only where needed; object cache; choose host with enough PHP memory (≥256 MB); activate modules phase by phase |
| R3 | Free-tier gaps: GeoDirectory multi-country/city locations, BuddyPress photo uploads and reporting/blocking, Tutor advanced features | Medium | Custom code in `shepherd-core` where small; verify each gap before deciding (see `PLUGIN_PLAN.md`) |
| R4 | Payment gateway eligibility from Bangladesh not confirmed | Medium | Checkout disabled by design; WooCommerce "External/Affiliate" products only |
| R5 | Community spam and abuse from day one | Medium | Email verification, moderation queue for new members, report/block, rate limits |
| R6 | Legal/privacy obligations (GDPR/UK GDPR for UK users, affiliate disclosure under US FTC rules, cookie consent) | Medium | Privacy and disclosure templates flagged for **owner/legal review**; no legal claims made by us |
| R7 | Imagery: the design depends on high-quality dog photography, and none has been supplied | Medium | Use clearly-marked placeholders; owner supplies own or properly licensed photos |
| R8 | Budget (<$500) must cover hosting, email, possibly paid add-ons | Medium | Free-first plan; every paid item listed with justification for approval |
| R9 | Block-theme compatibility of BuddyPress/GeoDirectory templates | Low–Med | Test early in Phase 2 with each plugin active |

## 7. Proposed folder structure

See `TECHNICAL_ARCHITECTURE.md` §3.
