# SHEPHERD UNIVERSE

**DOGS • LIFESTYLE • COMMUNITY • PRODUCTS**

Source code and documentation for ShepherdUniverse.com: a WordPress platform combining a dog magazine, an affiliate catalogue store, a member community, an academy, a pet directory, and brand partnerships.

## Status

Phase 2 (core design + local environment) complete and pending owner review. Runs locally only. Nothing is deployed. Tests: 127 browser + 106 PHP checks passing (`docs/TEST_REPORT.md`).

## What's in this repo

| Path | Contents |
|---|---|
| `docs/` | Audit, plan, sitemap, architecture, data model, design system, plugins, security, roadmap, tests, changelog |
| `wp-content/themes/shepherd-universe/` | Custom block theme (Phase 2+) |
| `wp-content/plugins/shepherd-core/` | Custom platform plugin (Phase 2+) |
| `wp-content/mu-plugins/` | Environment guards |
| `tools/` | Local setup scripts |
| `tests/` | PHPUnit + Playwright tests |

Only our own code is tracked. WordPress core, third-party plugins, uploads, and `.env` are git-ignored.

## Local development

Needs PHP 8.1+ (with mysqli), MariaDB/MySQL, curl, Node 18+ (tests only).

```bash
tools/setup-local.sh                      # installs/repairs everything; creates .env with random local secrets
tools/wp eval-file tools/seed-local.php   # optional: pages + clearly labelled sample articles
tools/setup-local.sh serve                # http://localhost:8080
```

- Admin login: user `su_admin`; the password is in `.local-credentials` (git-ignored, local only).
- Remove sample content: `tools/wp eval-file tools/seed-local.php remove`.
- Design preview (local only) shows homepage sections for divisions not built yet: `tools/wp option update su_design_preview 1` (or `0`).
- Tests: `cd tests/e2e && npm install`, then `node tests/e2e/run.mjs` and `tools/wp eval-file tests/php/run-checks.php`.
- Alternatively, use LocalWP on your own computer and copy or symlink `wp-content/themes/shepherd-universe`, `wp-content/plugins/shepherd-core` and `wp-content/mu-plugins` into it.

## Rules

No secrets in git. No purchases, deployment, DNS changes, or public publishing without the owner's explicit approval.

Start with `docs/PROJECT_PLAN.md`.
