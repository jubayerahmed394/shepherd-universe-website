# Release readiness: newsletter (Kit) + Starter Checklist

Site: **Shepherduniverse.com** · Branch: `claude/editorial-redesign-2026`
Purpose:
1. The browser test plan for the **connected** newsletter state, now implemented.
2. How to add more such tests without live network calls.
3. A single pass/fail gate before publishing.

---

## 1. Browser test plan: connected newsletter state

**Where:** `tests/e2e/run.mjs`, section **6b** (it runs right after section 6, which covers the hidden state).
**State under test:** the real visitor view (design preview **off**), with Kit connected through a **stand-in**, so no request leaves the machine.

| ID | Case | Steps | Expected |
|---|---|---|---|
| C1 | Visible when connected | Stand-in on, preview off, open `/` | The plugin reports connected; the `.su-letter` band and the form are visible |
| C2 | Form structure | Inspect the form | It POSTs to `admin-post.php`, never to Kit. It has a nonce, signed timestamp and `action`. The honeypot is **off-screen, aria-hidden and not tabbable**. Email is `type=email required`; consent is `required`. It links to the privacy policy. The page contains no `kit.com` and no API key |
| C3 | Accessibility | axe (WCAG 2 A/AA) on `#newsletter` | 0 violations, both before submitting and in the success state |
| C4 | Browser-side bad input | Submit an invalid email, then a valid one without consent | Blocked in the browser (URL unchanged); **0** requests to Kit |
| C5 | Valid sign-up | Wait 3.2 s (time trap), fill, tick, submit | Redirect to `?newsletter=joined#newsletter`. `role=status` says *"Check your inbox for a confirmation email…"* with a spam tip. **Exactly 1** request to `https://app.kit.com/forms/1234567/subscriptions`, `POST`, body exactly `{ email_address: "e2e.reader@example.com" }` (lowercased). Nothing stored in WordPress |
| C6 | Spam traps | (a) Fill the honeypot; (b) submit within 3 s of page load | Both show "joined" (bots learn nothing); **0** requests to Kit |
| C7 | Server-side bad input | Bypass browser validation (`noValidate`): invalid email, no consent, forged nonce | `?newsletter=error`, `role=alert` message; **0** requests to Kit |
| C8 | Kit failures | Stand-in replies `{"status":"failed"}`, HTTP 500, or a network error | `?newsletter=retry`, alert *"Sorry, we couldn't sign you up…"*, **no** success message. Exactly 1 attempt; the form is shown again for a retry |
| C9 | Rate limit | 6 sign-ups from one connection within the hour | The first 5 are `joined` and sent; the 6th is `error` and **not** sent |
| C10 | Zero external calls | Watch all browser requests during 6b | No request from the browser to `kit.com` |
| C11 | Teardown | After 6b | The stand-in file is removed, the options are deleted, and the band is hidden again (connected = false) |

**Results (local WordPress 7.2, this commit):**
- Section 6b: **38/38 passed**.
- **Mutation check:** I planted two bugs in the plugin, (1) "joined" even when Kit fails and (2) the honeypot ignored. 6b failed **7 checks**, each pointing at the right behavior. I restored the plugin from a backup with no diff.
- Full browser suite: **574/574** (536 before + 38 new). PHP checks: **243/243**. Afterwards the stand-in file was gone, the test options were deleted and the design preview was restored.

**Not covered (manual, needs the real Kit account):** that Kit actually emails the confirmation, the content of that email, the confirm-button redirect, the PDF download, and unsubscribing. See `KIT_SETUP.md` §1.6 and the end-to-end test in the gate below.

---

## 2. Implementation guidance (no live network calls)

### How it works
- **Stand-in:** `tests/e2e/fixtures/kit-stand-in.php`, a WordPress must-use plugin.
  - The suite copies it into `wp-content/mu-plugins/zz-e2e-kit-stand-in.php` for one run, then deletes it in `finally`.
  - That path is **gitignored**, so it can't be committed by accident.
  - It is **inert unless** the environment is `local` **and** the option `su_e2e_kit` exists, so even a stray copy on a server does nothing.
- **What it does when active:**
  - It sets the newsletter's Kit form ID to `1234567` (through the `shepherd_core_kit_form_id` filter) and allows sending (`shepherd_core_kit_live`).
  - It answers **every** `*.kit.com` / `convertkit.com` request itself through `pre_http_request`, so WordPress's HTTP layer never opens a connection.
  - Each intercepted request (URL, method, body) is appended to the option `su_e2e_kit_log`.
  - The reply is chosen by `su_e2e_kit.reply`: `success` | `failed` | `500` | `network`.
- **Test helpers in 6b:**
  - `setReply()` picks the stand-in's reply; `kitLog()` and `resetLog()` read and clear its request log.
  - `resetRate()` clears the 5-per-hour limit for 127.0.0.1, using the plugin's own key function.
  - `openForm()` loads `/` and waits out the 3-second time trap.

### Run
```bash
tools/setup-local.sh serve        # in another terminal (local site on :8080)
```
```bash
node tests/e2e/run.mjs            # full suite, section 6b included
```

### Adding a case (template)
```js
setReply('success'); await openForm(); resetLog();      // fresh page, clean log, rate limit reset
await fillValid('someone@example.com'); await submit(); // waits for the ?newsletter= redirect
check('My case: what should happen', state() === 'joined' && kitLog().length === 1, JSON.stringify(kitLog()));
```

### Rules for these tests
1. **Never** point a test at the real Kit. Always go through the stand-in. If a new code path calls another host, add it to the stand-in's host match first.
2. Assert **both** sides: what the visitor sees (URL state, `role=status` / `role=alert` text) **and** what was sent (the stand-in log, including "0 requests" for rejected input).
3. Wait **≥ 3 s** after page load before a real submit, or the time trap silently "succeeds".
4. Call `resetRate()` before each submit. More than 5 sign-ups per hour from 127.0.0.1 return `error`.
5. Always restore `su_design_preview` to `1`, delete the stand-in file and remove both options in `finally`. C11 verifies this.

---

## 3. Pre-publish gate (pass/fail)

Status as of this commit. **Overall: ❌ NOT READY TO PUBLISH.** These are the remaining newsletter and checklist items. Site-wide items (legal pages, content depth) stay in `PREPUBLISH_REVIEW.md`.

| # | Gate | Status | Evidence / what's left |
|---|---|---|---|
| 1 | Automated tests green | ✅ PASS | Re-run 2026-12-12 on the final wording: PHP 243/243 · browser 574/574 (incl. 6b connected state; stand-in removed; no browser request to kit.com) · preview checks (16 routes × 3 widths, 28 interactions, launch, form checks, axe 0 violations) · checklist PDF build *All checks passed* |
| 2 | **Vet sign-off** on vaccines (CK-VAC), microchip (CK-CHIP), bloat (CK-GDV) and bloat guide claims (BG-01–08) | ⚠️ WAIVED BY OWNER | 2026-12-12: no veterinarian was available. The owner decided to publish the checklist and bloat guide as **general educational information without veterinary review**, with an explicit disclaimer on the guide and the PDF. No "Reviewed by" credit is shown anywhere. A vet review is still recommended; the sign-off sheet stays ready |
| 3 | Final wording applied in `content.js`, bloat guide updated **first**, `noteFrom` set on the bloat item | ✅ PASS | Bloat guide = `BLOAT_GUIDE_REVIEW.md` revision + disclaimer; 16 checklist items with vaccine, microchip and vet-timing notes; `bloat` → `noteFrom: 'bloat-gdv-warning-signs'` (bold emergency note) |
| 4 | Final checklist PDF rebuilt and checked | ✅ PASS | `tools/build-checklist-pdf.js`: *All checks passed*. Cover 300 ppi JPEG, 16/16 items, bloat note = guide, 0.24 MB, 2 pages, disclaimer footer. Previews reviewed |
| 5 | **Kit:** account, 2FA, sender name, **postal address** | ❌ FAIL | Owner action: `KIT_SETUP.md` §1.1–1.2 |
| 6 | **Kit:** both forms with **double opt-in** (incentive email ON, auto-confirm OFF), confirmation copy, tags, live test | ❌ FAIL | Owner action: §1.4–1.6 |
| 7 | **Kit:** final PDF uploaded as the Starter Checklist download, download test passed | ❌ FAIL | Blocked by #4 and #6. §1.7 |
| 8 | **WordPress form wiring** | ⚠️ PARTIAL | ✅ Code is done and tested: the form stays hidden until a form ID is set, then forwards to Kit and stores nothing. ❌ `SU_KIT_FORM_NEWSLETTER` is not set in production `wp-config.php` (production change, needs approval). ✅ No older sign-ups can exist on production: the deployed plugin (`31256bd`) has no newsletter storage, and the local database has 0. Still check Hostinger's Reach plugin (`LAUNCH_RUNBOOK.md` C8) |
| 8b | **Production code release** | ❌ FAIL | Production runs `31256bd` (0.5.0), without the redesign or Kit wiring. Backup, refresh the deploy branch, one-shot deploy to a new folder, re-point the link, all behind maintenance mode (`LAUNCH_RUNBOOK.md` Phase C) |
| 9 | Static-preview forms (only if the preview is used live) | ❌ FAIL | Form URLs in `site.forms`, then the CORS test from the real domain, then `mode: 'fetch'` or `'native'` (`EMAIL_CAPTURE.md` §4d) |
| 10 | **Privacy Policy names Kit** | ⚠️ PARTIAL | ✅ The clause is written (`KIT_SETUP.md` Part 3) and the preview privacy page names Kit. ❌ The live WordPress privacy page is still a stub. ❌ The bracketed items aren't filled. ❌ Not lawyer-reviewed |
| 11 | End-to-end on the real domain | ❌ FAIL | After #5–#10: fresh address → confirmation email → confirm → thank-you page / PDF → subscriber Confirmed + tagged in Kit → unsubscribe works |
| 12 | Domain spelling `Shepherduniverse.com` in reader-facing text | ✅ PASS | Preview footer, PDF footer, theme footer and vet sheet updated. Older internal planning docs still use the old capitalization (doesn't block launch) |
| 13 | Launch rules respected | ✅ PASS | Maintenance mode and Store Coming Soon untouched, no `main` branch, no auto-deploy, no DNS changes, nothing published, no emails sent. Kit domain authentication (DNS) waits for launch approval |

**Release order:** 2 → 3 → 4 → (5, 6 in parallel) → 7 → 8b → 8 → 9 if used → 10 → 11 → owner approval to lift maintenance mode. Step-by-step: `LAUNCH_RUNBOOK.md`.
