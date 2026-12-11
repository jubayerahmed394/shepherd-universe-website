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
| Hostinger defaults left in place | plugins `hostinger`, `hostinger-ai-assistant`, `hostinger-easy-onboarding`, `hostinger-reach`; theme `ipsum` (active); default Twenty* themes | `GET …/plugins`, `…/themes` |

The admin password was generated randomly and never printed. Use a Hostinger auto-login link or "Lost your password?" (the admin email receives it), and then set your own password.

## Git deployment: why not straight into `wp-content`
Hostinger rejects a Git deployment into a folder that already holds other files. WordPress's `wp-content` always does (`plugins/`, `themes/`, `mu-plugins/`, uploads), so deploying directly into it cannot work. Instead:

- **Deploy folder:** `public_html/wp-content/shepherd-preview`. It was empty, and received a clone of `claude/deploy-wp-content` (commit `31256bd`). The deploy log reads: clone 0.4 s, publish 0.2 s, success. 152 files were deployed, matching the branch exactly (129 theme, 22 plugin, 1 must-use plugin).
- **Auto-deploy is currently OFF** (`is_enabled: false`). It was switched on only for that single deploy, so later pushes change nothing on the server.
- **Public exposure check:** directory listing → 403. Direct requests to plugin PHP files → empty response (every file exits without `ABSPATH`). Theme CSS is readable, as on every WordPress site.

### Still to do (needs owner approval: it changes WordPress files)
WordPress only loads themes from `wp-content/themes` and plugins from `wp-content/plugins`. Three links connect the deployed code to those folders:
```
wp-content/shepherd-current          -> shepherd-preview                       (swap target)
wp-content/themes/shepherd-universe  -> ../shepherd-current/themes/shepherd-universe
wp-content/plugins/shepherd-core     -> ../shepherd-current/plugins/shepherd-core
wp-content/mu-plugins/su-env.php     -> ../shepherd-current/mu-plugins/su-env.php
```
After that, the plugin is activated and the theme can be tested behind maintenance mode.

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
