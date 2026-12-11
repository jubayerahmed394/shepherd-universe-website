# Changelog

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
