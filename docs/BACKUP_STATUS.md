# Backup & Recovery Status

_Last checked: 2026-12-11 (Phase One of the "Ultimate Master Prompt")._

## Local repository (cloud work container)
- Path: `/home/user/shepherd-universe` (temporary container: it is deleted after inactivity, so off-container backups matter).
- Branches: `main` only. Remotes: **none**. Working tree: clean. `git fsck --full`: no errors.
- History: **15 commits** (the brief mentions 4; the real count is 15, from the Phase 0–1 audit, `d36f474`, to the 0.5.0 platform work). None have been rewritten or squashed.
- Tracked files: 263 (theme `wp-content/themes/shepherd-universe`, plugin `wp-content/plugins/shepherd-core`, `docs/`, `tools/`, `tests/`, `design/`, `site-template/`, `.env.example`, `README.md`).
- Not tracked, by design (`.gitignore`): `.env`, `.local-credentials`, `wp-config.php`, SQL dumps, WordPress core (`/wordpress/`), third-party plugins (WooCommerce, Rank Math), uploads, preview zips and exports. A secret scan of all history found no secrets.

## Recovery point
- Tag `recovery/2026-12-11-pre-launch` on the commit that adds this file.
- Git bundle `shepherd-universe-full-history-2026-12-11.bundle` holds every commit, branch and tag. It was sent to the owner as a download. To restore:
  `git clone shepherd-universe-full-history-2026-12-11.bundle shepherd-universe`

## GitHub (`shepherd-universe-website`, private)
- **Not pushed yet.** This session's GitHub access cannot see a repository with that name. The only Shepherd repository visible is `ShepherdContentPipeline`. Either the repository does not exist yet under the connected account, or the Claude GitHub App is not installed on it.
- **Deployment caution:** the brief says the repository is connected to Hostinger. If Hostinger auto-deploys a branch, pushing to that branch publishes files to the live domain. This repository is **not** a deployable WordPress root: it holds docs, tests and tools, and WordPress core is not in it. Before the first push, confirm which branch Hostinger deploys and whether auto-deploy is on. See the launch plan.

## Live domain (read-only check, 2026-12-11)
- `shepherduniverse.com` resolves to 2.57.91.91 with Hostinger nameservers (`dns-parking.com`). It serves Hostinger's "Parked Domain" page, so there is no existing production site to overwrite.
