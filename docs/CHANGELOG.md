# Changelog

## 2026-12-11: Phase 2 (Core design + local environment)
### Added
- Local environment (owner-approved): MariaDB 10.11 from Ubuntu packages, WP-CLI, WordPress 7.2 in `./wordpress/` (git-ignored).
- `tools/setup-local.sh` (idempotent install, `serve` mode), `tools/wp` wrapper, `tools/router.php`, `tools/seed-local.php` (create/remove sample content), `tools/make-placeholders.php`.
- `wp-config.php` generated to read `.env`; random local DB password and salts; admin password written only to the git-ignored `.local-credentials`.
- **shepherd-core 0.2.0**: module detection + checkout flag (off), 6 least-privilege roles with versioned sync, shared `su_breed` taxonomy (`/breeds/{breed}/`), seeded magazine categories and `trending` tag, section-visibility rules (`su-requires-*`, `su-auto-hide`, `su-preview-only`), magazine routing fix, uninstall that removes roles but never member data.
- **mu-plugin `su-env.php`**: blocks all outgoing email and adds `noindex` outside production.
- **shepherd-universe theme 0.2.0** (block theme): `theme.json` tokens, self-hosted Manrope / DM Sans / Source Serif 4 (OFL, licences included), header with responsive drawer, footer, 9 templates, 12 homepage section patterns in spec order, 4 card patterns (product, dog, directory, course), button styles, labelled placeholder images.
- Tests: `tests/e2e/run.mjs` (127 browser checks) and `tests/php/run-checks.php` (106 checks). All passing; see `TEST_REPORT.md`.
- Review screenshots in `design/screenshots/`.
### Fixed during the phase
- Article URLs 404'd because the category base and permalink prefix are both `magazine`; added a precise rewrite rule (feeds, pagination and embeds excluded).
- Font-size slugs `2xl`/`3xl` produced unusable CSS variables (`--2-xl`); renamed to `xxl`/`xxxl`.
- Gold focus ring failed 3:1 against white; focus is now navy on light surfaces and gold on dark.
### Decisions
- Heading font: Manrope (default; Poppins still possible).
- "Trending" is editor-curated (articles tagged `trending`), not based on view counts we don't have.
- Homepage sections for unbuilt divisions are hidden on non-local sites; a local-only design preview shows them with labelled sample cards.

## 2026-12-11: Phase 0 & 1
### Added
- Project audit (`docs/AUDIT_REPORT.md`).
- Planning docs: PROJECT_PLAN, SITEMAP, TECHNICAL_ARCHITECTURE, DATABASE_SCHEMA, DESIGN_SYSTEM, PLUGIN_PLAN, SECURITY_PLAN, DEVELOPMENT_ROADMAP, TEST_REPORT, DEPLOYMENT_GUIDE.
- Repo skeleton, `.gitignore`, `.env.example` (placeholders only), local git repository (no remote).
### Decisions
- Custom block theme + single custom plugin (`shepherd-core`); no page builder.
- Pods and the separate Two Factor plugin not used (overlap with custom code / Wordfence 2FA).
- MySQL/MariaDB, not SQLite, for local development.
- Checkout disabled; WooCommerce External/Affiliate products only.
