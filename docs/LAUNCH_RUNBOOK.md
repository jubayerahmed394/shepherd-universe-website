# Launch runbook: Shepherduniverse.com (newsletter, Starter Checklist, release)

Branch `claude/editorial-redesign-2026` · Gate: `RELEASE_READINESS.md` §3 (currently **NOT READY**)
Related: `KIT_SETUP.md` (Kit steps and privacy clause), `PDF_IMAGE_CLARITY.md` §3 (wording → PDF), `HOSTING_SETUP.md` (production layout, backup and rollback).

> **Rules that stay in force until the owner says otherwise.** Hostinger maintenance mode stays **on** and WooCommerce Store "Coming soon" stays **on**. No `main` branch, no production auto-deploy, no DNS changes, nothing published, no emails sent on the owner's behalf. Every step marked 🔒 needs the owner's **explicit written approval at the time it's done**. Approval of an earlier step doesn't carry over.

---

## 0. Read first: production is two releases behind

| Fact | Evidence | Consequence |
|---|---|---|
| Production runs `claude/deploy-wp-content` at **`31256bd`** (Dec 11), linked through `wp-content/shepherd-current → shepherd-preview` | `HOSTING_SETUP.md` | The editorial redesign, the Kit wiring and the new tests are **not on the server**. 64 theme files plus `Newsletter.php` differ from this branch. **Launching needs a code release (Phase C), not just a settings change.** |
| The deployed `shepherd-core` has **no newsletter storage** (no `Newsletter.php`; the module is only active with Fluent Forms) | `git grep su_subscriber origin/claude/deploy-wp-content` → 0 files | "Older stored sign-ups" **can't exist on production** from our plugin. The local test database also has 0. Phase C8 still checks the dashboard and Hostinger's own **Reach** email plugin, which is active there. |
| The production Privacy Policy (#3) is WordPress's **draft** template; the other legal pages say "being prepared" | `HOSTING_SETUP.md` | The footer's privacy link would show a draft or a 404. Phase C7 is a hard blocker. |
| Hostinger Premium can't take a panel backup through the API (422) | `HOSTING_SETUP.md` | Take a fresh `mysqldump` before any change (C1). |

---

## 1. Action plan (in order)

Columns: **Who** (O = owner, V = vet, E = engineer), **Done when**, **Evidence to keep**.

### Phase A: Content and Starter Checklist PDF
| # | Step | Who | Done when | Evidence |
|---|---|---|---|---|
| A0 | **2026-12-12 owner decision:** vet sign-off waived (no vet available). A1 and A5 are optional and recommended; A2–A4 and A6 are done with the `BLOAT_GUIDE_REVIEW.md` wording plus an educational disclaimer. Never add "Reviewed by" | O | — | This row |
| A1 | (Optional, recommended) Send `vet-review/Vet-SignOff-Starter-Checklist.pdf` (Parts 1–5, including 3b BG-01–08) to the vet | O | The vet returns it signed, with a decision on every ID and **one** chosen warning wording (Part 3b) | Signed PDF kept privately (not in the repo if it has personal details) |
| A2 | Update the **bloat guide first** (`guides → bloat-gdv-warning-signs`) with the approved text (`BLOAT_GUIDE_REVIEW.md` proposal, edited per the vet) | E | The guide's `vet` block matches the approved wording word for word | Diff + `build-client-preview.py` shows "Content OK" |
| A3 | Update `site.checklist` items (CK-VAC, CK-CHIP, CK-REL) and set `noteFrom: 'bloat-gdv-warning-signs'` on `bloat`; update `site.updated` and the guide date; add "Reviewed by" **only if** the vet agreed | E | Wording equals the sign-off exactly | Commit on the branch |
| A4 | Rebuild the PDF: `node tools/build-checklist-pdf.js --out dist/GSD-Starter-Checklist.pdf --previews dist/pdf-previews` | E | **"All checks passed"**: cover ≥ 300 ppi JPEG, all items present, bloat note = guide, ≤ 1.5 MB. Previews reviewed, one page printed | Build log + `cover-300dpi-1.png` |
| A5 | The vet sees the **final** PDF | O/V | Written OK on the final file (not the draft) | Email/reply saved |
| A6 | Run all tests again (PHP, browser, preview, PDF) | E | All green | Totals in the commit message |

### Phase B: Kit account and double opt-in (can run alongside A)
| # | Step | Who | Done when | Evidence |
|---|---|---|---|---|
| B1 | Create the Kit account (free plan), turn on 2FA, sender `Shepherd Universe`, a monitored reply-to (`KIT_SETUP.md` §1.1–1.2) | O | You can log in with 2FA | n/a |
| B2 | Add the **postal address** (PO box or mail-receiving agency is fine) | O | It shows in a test email footer | Screenshot of the footer |
| B3 | Two forms, **Weekly Stories** and **Starter Checklist**: incentive email **ON**, auto-confirm **OFF**, confirmation copy pasted, tags `src-newsletter` / `src-checklist` (§1.3–1.5) | O | Settings saved on both forms | Screenshot of each Incentive tab |
| B4 | Test double opt-in from Kit's own form pages (§1.6) | O | Subscriber is *Unconfirmed* until the click, then *Confirmed* and tagged; unsubscribe works; test subscribers deleted | Screenshots |
| B5 | Upload the **final** PDF (A5 done) to the Starter Checklist form as the download. File name `Shepherduniverse-GSD-Starter-Checklist.pdf` (§1.7) | O | A fresh test address gets the PDF after confirming, and the PDF opens on a phone and a laptop | Downloaded file's SHA-256 matches `dist/` |
| B6 | Record both **form IDs** (public, not secret) | O → E | IDs shared with the engineer | n/a |

### Phase C: Production release (🔒 each step approved separately; maintenance mode stays ON)
| # | Step | Who | Done when | Evidence |
|---|---|---|---|---|
| C1 | 🔒 **Fresh backup**: `mysqldump` → `~/su-bk/<date>/db.sql` (folder 700, file 600), plus copies of `wp-config.php` and `.htaccess` | E | Dump ends "Dump completed"; SHA-256 recorded | Hash in `HOSTING_SETUP.md` |
| C2 | Refresh the deploy branch from this branch's `wp-content/` (theme, plugin, `su-env.php` only; never the test fixtures). Run all tests on that exact commit | E | `claude/deploy-wp-content` (or `…-rc`) = current `wp-content` minus test-only files; tests green | Commit hash; `git ls-tree` shows no `fixtures/`, no `zz-e2e-*` |
| C3 | 🔒 **Deploy into a new empty folder** `wp-content/shepherd-rc`, using the same one-shot method as Dec 11: auto-deploy on for **one** deploy, then **off** again. *(The alternative in `HOSTING_SETUP.md` Step 4 creates `main` plus permanent auto-deploy. That needs its own approval and isn't required for launch.)* | E | Deploy log OK; file count matches the branch; `is_enabled: false` afterwards | Deploy log + API response |
| C4 | 🔒 Re-point **one** link: `shepherd-current → shepherd-rc`. Old release `shepherd-preview` stays as the rollback target | E | Admin (logged in) sees the 0.6.0 editorial home; 0 PHP errors | Screenshots, error log |
| C5 | Admin smoke test (logged in, so maintenance mode is bypassed): 31 routes × desktop/mobile, 200s, no PHP notices, checkout still redirects to shop, **newsletter band hidden** (no form ID yet) | E | All pass | Playwright log |
| C6 | 🔒 **Connect WordPress to Kit:** add `define( 'SU_KIT_FORM_NEWSLETTER', '<Weekly Stories ID>' );` to production `wp-config.php` (`KIT_SETUP.md` §2.1). Check `WP_ENVIRONMENT_TYPE` is not `local` there | O/E | Band visible to the admin; form posts to `admin-post.php` | Screenshot |
| C7 | 🔒 **Replace the placeholder Privacy Policy (#3)** with the Kit clause (`KIT_SETUP.md` Part 3), all brackets filled, verification list ticked, **lawyer-reviewed**, published, and set as WordPress's privacy page (Settings → Privacy) | O | `/privacy-policy/` shows the final text with today's date; the form's "Privacy policy" link opens it | Published URL + review note |
| C8 | Check for stray sign-ups: Dashboard → *Newsletter subscribers* (expected: none, or not present at all), **Hostinger Reach** (no forms on pages, no contacts collected; deactivate it if unused, but never delete data without approval), WooCommerce customers (none, checkout off) | O/E | Nothing collected outside Kit, or a decision recorded for what was found (`KIT_SETUP.md` §2.2) | Note in the release log |

### Phase D: Live end-to-end on Shepherduniverse.com (maintenance ON, logged in as admin)
Logged-in admins bypass the "Coming Soon" page, so the whole flow can be tested before the public sees anything. Use fresh addresses (`you+launch1@…`, `+launch2`…).

| # | Check | Pass when |
|---|---|---|
| D1 | Newsletter sign-up on the home page | Page shows *"Almost there! Check your inbox…"* plus the spam tip; Kit shows the subscriber **Unconfirmed** |
| D2 | Confirmation email arrives (inbox, check spam) | Arrives within 5 min; **subject, preview text, body and button match `EMAIL_CAPTURE.md` §3a** word for word; footer has the **postal address** and an **unsubscribe** link; sender name `Shepherd Universe` |
| D3 | Confirm link | Lands on the redirect/thank-you page; Kit shows **Confirmed** + `src-newsletter` |
| D4 | Starter Checklist sign-up (Kit form page, or the site's checklist form if connected) | Confirmation matches §3b; after confirming, **the PDF downloads**; its SHA-256 equals the approved build; it opens on iPhone/Android + desktop; cover sharp, wording = vet-approved |
| D5 | Unsubscribe from a received email | One click; Kit shows *Unsubscribed*; no further email |
| D6 | Failure path (optional, safe) | Temporarily set a wrong form ID → the form shows *"please try again"*, no success. Then restore the right ID |
| D7 | Duplicate and spam | Same address again: no duplicate in Kit. A sign-up within 3 s does nothing. 6th sign-up in an hour refused |
| D8 | Clean up | Delete the test subscribers in Kit (not just unsubscribe); record that it was done |

If **any** D-check fails: stop, fix, and re-run the affected D-checks. Maintenance mode stays on.

---

## 2. Release sign-off (go / no-go), right before lifting maintenance mode

Every line must be **GO**. One **NO-GO** means maintenance mode stays on.

| ✓ | Check | Evidence | GO / NO-GO |
|---|---|---|---|
| ☐ | Vet sign-off complete **or** waived by the owner (A0, 2026-12-12) with the disclaimer on the guide and the PDF | Signed sheet, or A0 + disclaimer visible | |
| ☐ | `content.js` / guide = approved wording; PDF build "All checks passed" (A2–A4) | Commit + build log | |
| ☐ | All automated suites green on the **released commit** (A6, C2) | Totals + hash | |
| ☐ | Kit: postal address, 2FA, double opt-in on **both** forms, final PDF uploaded (B1–B5) | Screenshots | |
| ☐ | Fresh production backup taken and hash recorded (C1) | `~/su-bk/<date>` | |
| ☐ | New release live behind maintenance; admin smoke test clean (C3–C5) | Logs | |
| ☐ | WordPress form connected to Kit in production (C6) | Screenshot | |
| ☐ | Privacy Policy final, names Kit, lawyer-reviewed, linked from the form and footer (C7) | URL | |
| ☐ | No addresses collected outside Kit (C8) | Note | |
| ☐ | Live end-to-end D1–D8 all pass | Checklist + screenshots | |
| ☐ | Domain shown as **Shepherduniverse.com** in footer, PDF and emails | Visual check | |
| ☐ | Store "Coming soon" stays **on** and checkout stays disabled (separate decision; launch doesn't change it) | Admin view | |
| ☐ | Rollback rehearsed: the owner knows R1 and R2 below and who does R3/R4 | Named people | |
| ☐ | **Owner's written approval to lift maintenance mode**, dated, naming the release commit | Message saved | |

**Lift:** Hostinger panel → Websites → Shepherduniverse.com → **Maintenance mode: off**. Then, logged **out**, in a private window, load `/`, `/privacy-policy/` and one guide, and do **one** real sign-up through D1–D3. Note the time and the commit in `CHANGELOG.md`.

**First 24 hours:** watch Kit (new subscribers, bounces, spam complaints), the PHP error log, and the form's `retry` rate (any `[shepherd-core] Kit signup rejected/failed` lines). After 7 days, check that the confirmation rate looks normal; if few people confirm, re-check spam placement and consider Kit domain authentication (DNS, 🔒).

---

## 3. Rollback (fastest first)

**Triggers:** sign-ups failing or showing false success; a PHP fatal or blank page; a broken or missing Privacy Policy; the wrong PDF or wording in Kit; an unexpected email sent; anything the owner is uncomfortable with.

| Level | What | How | Time | Effect |
|---|---|---|---|---|
| **R1** Newsletter only | Stop new sign-ups | Remove the `SU_KIT_FORM_NEWSLETTER` line from `wp-config.php` | ~1 min | Band hides; nothing collected; rest of the site unchanged |
| R1b Wrong PDF | Stop delivering it | Kit → Starter Checklist form → Incentive: remove the download (or switch to the thank-you redirect) | ~1 min | New confirmers get no file. People who already downloaded it: send a corrected PDF **after** vet OK |
| **R2** Whole site | Hide everything again | Hostinger panel → **Maintenance mode: on** | ~1 min | Visitors see "Coming Soon"; admins can still fix things |
| **R3** Code | Back to the previous release | Re-point `shepherd-current → shepherd-preview` (previous release folder, untouched); full old rollback in `HOSTING_SETUP.md` | ~5 min | Old 0.5.0 site (no newsletter form) |
| **R4** Database | Undo DB changes | `mysql … < ~/su-bk/<date>/db.sql` (C1 dump), with R2 on first | ~10 min | Back to the pre-launch state; anything entered since is lost |

After any rollback:
- Keep confirmed subscribers in Kit (they opted in), and don't email them about the incident unless a wrong file was sent.
- Write down what happened, with the time and commit, in `CHANGELOG.md`.
- Re-run the failed D-checks before trying again.
- **Never** delete backups, the old release folder or Kit data during a rollback.
