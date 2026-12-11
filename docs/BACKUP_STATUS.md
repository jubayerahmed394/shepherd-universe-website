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

## GitHub (`jubayerahmed394/shepherd-universe-website`, private)
- The repository was empty. On 2026-12-11 the full history was pushed and verified: remote and local commit IDs match.
  - `claude/full-history-backup` holds all 16 commits (`main` from this repository). GitHub made it the default branch because it was the first branch pushed.
  - `claude/deploy-wp-content` holds only the deployable code (`themes/shepherd-universe`, `plugins/shepherd-core`, `mu-plugins/su-env.php`), split out from `wp-content/`.
- **`main` deliberately does not exist on GitHub yet.** Hostinger auto-deploys `main`, so creating it is a public launch and needs the owner's explicit approval. When approved, `main` should get the contents of `claude/deploy-wp-content`, and Hostinger's Git install path should be the WordPress site's `public_html/wp-content`, not `public_html`.
- Claude Code cloud sessions may only push branches named `claude/...`. A push of other branch names and the tag was refused (HTTP 403). The recovery tag therefore exists only locally and in the bundle; the tagged commit itself is on `claude/full-history-backup`.

## Live domain (read-only check, 2026-12-11)
- `shepherduniverse.com` resolves to 2.57.91.91 with Hostinger nameservers (`dns-parking.com`). It serves Hostinger's "Parked Domain" page, so there is no existing production site to overwrite.
