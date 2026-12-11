# SHEPHERD UNIVERSE

**DOGS • LIFESTYLE • COMMUNITY • PRODUCTS**

Source code and documentation for ShepherdUniverse.com: a WordPress platform combining a dog magazine, an affiliate catalogue store, a member community, an academy, a pet directory, and brand partnerships.

## Status

Phase 1 (planning) drafted. No WordPress install, theme, or plugin code exists yet. Nothing is deployed.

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

## Local development (from Phase 2)

1. Copy `.env.example` to `.env` and fill in local values.
2. Run `tools/setup-local.sh` (to be written in Phase 2).
3. Or use LocalWP / wp-env on your own computer and point it at this `wp-content/` folder.

## Rules

No secrets in git. No purchases, deployment, DNS changes, or public publishing without the owner's explicit approval.

Start with `docs/PROJECT_PLAN.md`.
