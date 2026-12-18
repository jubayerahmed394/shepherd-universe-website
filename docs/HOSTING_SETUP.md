# Hostinger Setup (Steps 1–3)

_Done on 2026-12-11 through Hostinger's official API (`developers.hostinger.com`), with a token the owner entered in a secure form. The token is never stored in this repository or shown in logs._

## What exists now
| Item | Value | Evidence |
|---|---|---|
| Hosting order | Premium (`hostinger_premium_v6`), order 1010537005, active | `GET /api/hosting/v1/orders` |
| Hosting account | `u843442490`, datacenter **Boston, USA** (Hostinger's first-choice datacenter for this order; US-first audience) | onboarding response |
| Website | `shepherduniverse.com`, document root `public_html` | onboarding `status: completed` at 14:33:55 UTC |
| WordPress | installed in the site root, installation id `32013315`, admin user `su_owner`, admin email = the owner's address (owner approved) | `GET /api/hosting/v1/wordpress/installations` |
| PHP | 8.3.37 (the local test environment uses PHP 8.3) | `GET …/php/details` |
| SSL | active (Hostinger lifetime SSL), HTTP → HTTPS redirect on | `GET …/ssl/status` |
| Maintenance mode | **enabled**: visitors see "Coming Soon" | `GET …/maintenance/status` → `enabled` |
| WooCommerce | 11.3.2, active (same version tested locally) | `GET …/plugins` |
| Rank Math SEO | 1.0.284, active (same version tested locally) | `GET …/plugins` |
| Hostinger defaults left in place | plugins `hostinger`, `hostinger-ai-assistant`, `hostinger-easy-onboarding`, `hostinger-reach`; themes `ipsum` and Twenty* (installed, inactive since integration) | `GET …/plugins`, `…/themes` |

The admin password was generated randomly and never printed. Use a Hostinger auto-login link or "Lost your password?" (the admin email receives it), and then set your own password.

## Git deployment: why not straight into `wp-content`
Hostinger rejects a Git deployment into a folder that already holds other files. WordPress's `wp-content` always does (`plugins/`, `themes/`, `mu-plugins/`, uploads), so deploying directly into it cannot work. Instead:

- **Deploy folder:** `public_html/wp-content/shepherd-preview`. It was empty, and received a clone of `claude/deploy-wp-content` (commit `31256bd`). The deploy log reads: clone 0.4 s, publish 0.2 s, success. 152 files were deployed, matching the branch exactly (129 theme, 22 plugin, 1 must-use plugin).
- **Auto-deploy is currently OFF** (`is_enabled: false`). It was switched on only for that single deploy, so later pushes change nothing on the server.
- **Public exposure check:** directory listing → 403. Direct requests to plugin PHP files → empty response (every file exits without `ABSPATH`). Theme CSS is readable, as on every WordPress site.

### WordPress integration (done 2026-12-11, owner-approved; maintenance mode ON throughout)
**Backup first** (Premium plans cannot request a Hostinger backup: the API returns 422). The private backup is in `~/su-bk`: the folder is 700 and each file is 600, all outside `public_html`.
- `db.sql`: full mysqldump, 53 tables, 239,938 bytes, ends with "Dump completed", no errors. SHA-256 `bda1d8cd…c5ca`.
- `wp-config.php` and `.htaccess` copies.
- Recorded before-state: `options-before.txt`, `options-before-fix2.txt`, `active_plugins-before.json`, `wp-content-before.txt` and a full `files.txt` listing.
- The run logs `backup.log`, `link.log` and `activate.log` are in the same folder.

**Symlinks.** All targets were verified. They are owned by `u843442490`, with folders 755 and files 644, and none of the 152 deployed files is world-writable.
| Link | Points to | Resolves to |
|---|---|---|
| `wp-content/shepherd-current` | `shepherd-preview` | `…/wp-content/shepherd-preview` |
| `wp-content/themes/shepherd-universe` | `../shepherd-current/themes/shepherd-universe` | 129 files |
| `wp-content/plugins/shepherd-core` | `../shepherd-current/plugins/shepherd-core` | 22 files |
| `wp-content/mu-plugins/su-env.php` | `../shepherd-current/mu-plugins/su-env.php` | does nothing in production (it only acts in non-production environments) |

Nothing existing was deleted or replaced. The `ipsum` and Twenty* themes stay installed (inactive), and Hostinger's plugins stay active.

**Database changes** (every previous value is recorded in `~/su-bk`):
| Setting | Before | After | Why |
|---|---|---|---|
| `active_plugins` | Hostinger ×4, Rank Math, WooCommerce | + `shepherd-core` | approved activation |
| `template` / `stylesheet` | `ipsum` | `shepherd-universe` | approved activation |
| shepherd-core activation hook | | custom roles, admin capabilities, film/academy/directory/breed terms, `su_core_content_version=0.5.0`, `su_roles_version=2` | runs on activation |
| `permalink_structure` | `/%postname%/` | `/magazine/%category%/%postname%/` | magazine routes (same as tested locally) |
| `category_base` | empty | `magazine` | same |
| `timezone_string` | empty (UTC) | `America/New_York` | US-first |
| `blogname` | `shepherduniverse.com` | `Shepherd Universe` | brand name; the long title pushed the mobile menu off-screen |
| `blogdescription` | empty | `DOGS • LIFESTYLE • COMMUNITY • PRODUCTS` | tagline |
| `comment_moderation` / `comment_registration` | 0 / 0 | 1 / 1 | every comment is held for review and commenters must be logged in |
| `show_on_front` / `page_on_front` / `page_for_posts` | posts / 0 / 0 | page / 11 (Home) / 12 (Dog Magazine) | front page |
| Pages created (published, tagged `_su_seeded`) | | #11 home, #12 magazine, #13 about, #14 editorial-policy, #15 affiliate-disclosure, #16 contact, #17 terms, #18 community-guidelines, #19 community, #20 community/join, #21 academy, #22 directory, #23 partners, #24 saved-articles, #27 breeds | division pages are empty (the theme's templates design them); legal pages say "being prepared, will be reviewed by the owner". No demo content, users, products or reviews. |
| `rank-math-options-sitemap` | | sitemaps on for films, courses, listings and their taxonomies | same as tested locally |
| `rank_math_registration_skip` / `rank_math_wizard_completed` | unset | 1 / 1 | without these Rank Math loads neither its admin nor its sitemap (both returned 404). No Rank Math account is connected. The setup wizard can still be run at any time. |
| `rank_math_modules` | 13 modules, including analytics, content-ai, instant-indexing and ai-visibility | link-counter, seo-analysis, sitemap, rich-snippet, woocommerce | locally tested set. The removed modules need outside accounts or notify outside services (instant indexing sends new URLs to search engines). |
| rewrite rules | | flushed (386 rules; Rank Math sitemaps included) | |

Left unchanged: `blog_public=1`, the draft Privacy Policy (#3), the draft refund_returns page (#10), WordPress's sample "Hello world!" post (#1), and maintenance mode (**enabled**).

**Rollback** (any step, nothing to re-download):
1. Re-activate the old theme and deactivate the plugin: `wp theme activate ipsum`, `wp plugin deactivate shepherd-core`.
2. Remove the 4 symlinks. The deploy folder stays.
3. Restore the database if needed: `mysql … < ~/su-bk/db.sql`.

**Test evidence (logged in as admin through Hostinger's one-time login links, Playwright, 1440×900 and 390×844):**
- 80 page loads returned 200, across the 31 front-end routes on desktop and mobile plus the admin screens: dashboard, plugins, themes, site editor, pages, WooCommerce settings and Rank Math.
- The only 404 is the deliberate missing-page test, which shows the theme's 404 page.
- 0 PHP errors, warnings or notices.
- No front-end horizontal scrolling on mobile. The only flags are Rank Math's XML sitemap viewer, plus WordPress's own admin-bar name label for logged-in admins.
- Cart and checkout send visitors to the shop: checkout is disabled by design.
- The sitemap index and the page sitemap return 200.
- Logged-out visitors get Hostinger's "Coming Soon" page on every route.
- Console noise that is not a site defect: Hostinger's AI-assistant plugin returns 401 for its own auth ticket, and Gravatar and Hostinger's CDN are blocked by the test machine's network.
- One admin-only warning: "Block validation failed" for a `core/cover` block on the Pages list screen. To review in the editor.

**Problems found and fixed during integration:**
1. Cron output is cut at the first `'`, keeps only the last lines, and only the final command's stdout is captured. Fixed by joining output with `paste -sd,` and putting the steps in script files.
2. `wp db export` and `wp rewrite structure` need `proc_open`, which is disabled. The backup uses `mysqldump` directly (credentials read by WP-CLI into an environment variable, never printed), and the rewrite rules are flushed separately.
3. `/breeds/` returned 404. Created the Breed Universe page the footer links to.
4. The Rank Math sitemap and admin returned 404. Fixed by the registration-skip, wizard-completed and module settings above.
5. The mobile menu was off-screen. Fixed by the site title above.
6. The plugin header said 0.4.0 while the code constant is 0.5.0. Fixed in the repository; it reaches the server with the next deployment.

### Step 4 (launch, separate approval)
1. Create `main` from the deploy branch.
2. Point auto-deploy at `main`, deploying into a new empty folder `wp-content/shepherd-main`, with `is_enabled: true`.
3. Re-point the single `shepherd-current` link to `shepherd-main`. Rolling back means pointing it back.
4. Turn maintenance mode off.

## Temporary cron jobs
The API offers no shell, so read-only diagnostics run as one-off cron jobs. They are deleted immediately after one run and listed as removed in the report.

### Diagnostic log
| Cron | Command | Result | Removed |
|---|---|---|---|
| `mW1XqnN5xe` | read-only listing | no output within ~5 min | deleted (HTTP 200) |
| `FP5CE8UiYz` | `cd public_html; pwd; ls wp-content; wp --version` | only `wp: command not found` returned: WP-CLI is not on the cron `PATH`, and the panel captures only stderr | deleted (HTTP 200); job list afterwards: `[]` |

No diagnostic files were written to the server: each command ran inline in the cron job, with no script on disk.

### Release 0.6.0 switched in (2026-12-18; maintenance mode ON throughout)
- **Backup first:** `~/su-bk/2026-12-18/db.sql`. mysqldump of 57 tables, 971,462 bytes, ends "Dump completed on 2026-12-18 17:55:26". SHA-256 `58320eac1bfb198bc8b2e991b9644143d1e4854a05d6cf8073f1062325259536`. `wp-config.php`, `.htaccess` and `link.log` (previous link target) are in the same folder (700/600). The Dec 11 backup is untouched.
- **Deploy:** `git clone --depth 1 --branch claude/deploy-wp-content-rc` (commit `6f8cd4b`) into a new folder, `wp-content/shepherd-rc`. Hostinger Git auto-deploy was **not** used or enabled. The clone's `.git` was moved out of the web root to `~/su-releases/shepherd-rc.git`. 174 files: folders 755, files 644, none world-writable, `php -l` clean.
- **Switch:** `shepherd-current → shepherd-rc`, done atomically (`ln -s` + `mv -T`). `shepherd-preview` (0.5.0) is untouched as the rollback target. WordPress reports shepherd-core 0.6.0, theme 0.6.0 and `su_core_content_version` 0.6.0.
- **Smoke test** (admin session generated on the server, then destroyed; desktop + mobile UA): home, magazine, about, academy, courses, breeds, German Shepherd, community, join, directory, partners, films, shop, terms, community guidelines, saved articles, latest, sitemap and robots all returned 200. No PHP warnings, notices or fatals. Cart and checkout → 302 to shop (checkout still disabled), unknown URL → 404. Visitors still see "Coming Soon".
- **Rollback (R3):** from `public_html/wp-content`, run `ln -s shepherd-preview shepherd-current.new && mv -T shepherd-current.new shepherd-current`
