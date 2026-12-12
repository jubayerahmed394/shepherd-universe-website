# Publish handoff: Shepherduniverse.com (2026-12-12)

This file lists what is already done and ready, and what only the owner can provide or approve. It follows `LAUNCH_RUNBOOK.md`. Rollback levels R1–R4 apply throughout, and **no backup, no older release folder (`shepherd-preview`) and no Kit data may ever be deleted**.

## 0. Status at a glance

| Area | State |
|---|---|
| Code release candidate | ✅ Branch `claude/deploy-wp-content-rc` @ `6f8cd4b` (theme + plugin 0.6.0, `su-env.php`; no test fixtures). It is built from `claude/editorial-redesign-2026` @ `cb13302`, and its parent is the production commit `31256bd`. |
| Rollback reference | ✅ `claude/deploy-wp-content` is **unchanged** at `31256bd`. That is the code running on production today, deployed to `shepherd-preview`. |
| Content | ✅ The bloat guide and 16-item checklist use the final wording, with an educational disclaimer. Vet sign-off was **waived by the owner** on 2026-12-12, and no vet-review credit is claimed anywhere. |
| Checklist PDF | ✅ `dist/GSD-Starter-Checklist.pdf`: 2 pages, 300 ppi cover, 0.24 MB. SHA-256 `103c78fd922bffd80658d91bd24a1d1c8546499f532a16e4518253f8bda58e66` |
| Automated tests (run 2026-12-12 on `cb13302`) | ✅ PHP 243/243 · browser e2e 574/574, including the connected-state checks. The Kit stand-in was removed afterwards, its options are gone and the browser made no request to kit.com · preview check/inter/launch/forms/axe/axe-err: 0 failures · PDF build: *All checks passed* |
| Hostinger connector | ❌ **Refused. It needs a fresh sign-in** (see §1). |
| Kit | ❌ No account yet (owner only; see §2). |
| Privacy Policy | ❌ Page #3 is still a WordPress draft (see §3). |
| Production | Maintenance mode **ON**, WooCommerce Coming Soon **ON**, auto-deploy **OFF**, no `main` branch, DNS untouched. |

## 1. Re-authorize the Hostinger connector (2 minutes)

1. Open claude.ai → **Settings → Connectors → Hostinger**.
2. Choose **Disconnect**, then **Connect**, and sign in to the Hostinger account that owns `Shepherduniverse.com` (u843442490).
3. Tell me "Hostinger reconnected". I will then check the account status (read-only) before asking for any 🔒 step.

## 2. Kit (owner only; `KIT_SETUP.md` Part 1)

Do these in Kit itself. I must not create accounts or send emails.

1. Sign up at kit.com on the **free** plan (no purchase). Turn on 2FA.
2. **Settings → Sender details:** use the sender name **Shepherd Universe** and a sending address on the domain, e.g. `hello@shepherduniverse.com`.
3. **Postal address.** US law (CAN-SPAM) requires one in every email. A PO box or registered-agent address works.
4. Create the tags `src-newsletter` and `src-checklist`.
5. Create **Form A, "Weekly Stories"**:
   - Turn on double opt-in: incentive email ON, auto-confirm OFF.
   - Use the confirmation copy from `EMAIL_CAPTURE.md` §3a.
6. Create **Form B, "Starter Checklist"**:
   - Use the same double opt-in settings and the copy from §3b.
   - Incentive = file upload: use `dist/GSD-Starter-Checklist.pdf`, renamed `Shepherduniverse-GSD-Starter-Checklist.pdf`.
   - After downloading it from Kit, check that its SHA-256 still matches §0.
7. Test both forms with your own address (§1.6), then delete the test subscribers.

**Send me back these public values (they are not secrets):**

| Value | Example | Used for |
|---|---|---|
| Weekly Stories form ID | `1234567` (the number in `app.kit.com/forms/1234567/…`) | `SU_KIT_FORM_NEWSLETTER` |
| Starter Checklist form ID | `7654321` | `SU_KIT_FORM_CHECKLIST` (optional on the site; the Kit-hosted form page also works) |
| Sender address | `hello@shepherduniverse.com` | Privacy Policy and footer checks |
| Business name + postal address, exactly as in Kit's footer | — | Privacy Policy |

**Never paste a Kit API key into the chat or into the site.** The integration needs only the public form ID.

## 3. Privacy Policy (page #3; `KIT_SETUP.md` Part 3)

The full clause is ready in `KIT_SETUP.md` Part 3. Only these placeholders need filling:

- `[privacy contact email]`: an inbox someone actually reads.
- `[Business name, postal address as shown in our email footer]`
- `[verify]`: Kit's data location and current privacy-policy link. Check these on kit.com's footer, and accept Kit's DPA if it offers one.
- The tracking paragraph: keep it only if Kit open/click tracking stays on.
- `Last updated: [Month Day, Year]`

A lawyer review is recommended before publishing. The clause covers **email only**. Other legal pages are still "being prepared" stubs, and need owner text or a decision to leave them unpublished: #14 editorial-policy, #15 affiliate-disclosure, #16 contact, #17 terms, #18 community-guidelines.

## 4. Approvals I need, one by one (Phase C; maintenance mode stays ON)

Reply with the codes you approve, e.g. "Approve C1, C3, C4". Each step can be undone as shown.

| Code | What I will do | Undo |
|---|---|---|
| **C1** | Take a fresh `mysqldump` and copy `wp-config.php` and `.htaccess` to `~/su-bk/2026-12-12/` (folder 700, files 600), then record the SHA-256. Existing backups stay. | Nothing to undo |
| **C3** | Deploy `claude/deploy-wp-content-rc` into a **new empty folder** `public_html/wp-content/shepherd-rc`. Auto-deploy is switched on for that single deploy, then **off** again. `shepherd-preview` is not touched. | Delete nothing; leave the folder unused |
| **C4** | Re-point one link, `wp-content/shepherd-current → shepherd-rc`, then run the admin smoke test (C5). | R3: point it back to `shepherd-preview` (~1 min) |
| **C6** | Add `define( 'SU_KIT_FORM_NEWSLETTER', '<Form A ID>' );` to `wp-config.php`, after confirming `WP_ENVIRONMENT_TYPE` is not `local`. | R1: remove the line |
| **C7** | Publish your final Privacy Policy text on page #3 and set it as the WordPress privacy page. | Set it back to draft |
| **C8** | Check for stray sign-ups and check that Hostinger Reach is collecting nothing. Deactivate Reach only if you say so; never delete it. | Reactivate |

If you'd rather run C3/C4 yourself in hPanel:
- **C3:** Websites → Shepherduniverse.com → Advanced → **Git**. Use repository `jubayerahmed394/shepherd-universe-website`, branch `claude/deploy-wp-content-rc`, install path `wp-content/shepherd-rc`. Deploy once, then make sure **Auto deployment** is OFF.
- **C4:** In the File Manager or over SSH, from `public_html/wp-content`, run:
  ```bash
  ln -sfn shepherd-rc shepherd-current
  ```

## 5. Live checks and go/no-go (Phase D; while still in maintenance mode, logged in as admin)

Run D1–D8 from `LAUNCH_RUNBOOK.md`:
- D1–D3: newsletter sign-up, confirmation email and confirm link.
- D4: checklist download, and its SHA-256 = §0.
- D5: unsubscribe.
- D6: wrong-ID failure path.
- D7: duplicate and rate-limit checks.
- D8: delete the test subscribers.

Then fill in the go/no-go table in `LAUNCH_RUNBOOK.md` §2. The vet row is satisfied by the A0 waiver plus the visible disclaimer.

## 6. Decide on content before lifting maintenance mode

Production currently has **no published articles, guides, films or demo content**, only the seeded pages. The 14 stories, 6 guides and 8 gear notes exist in the preview only. Before launch, decide whether to:
- publish the editorial content you own the rights to, or
- launch with the newsletter and pages only.

Demo or placeholder items must not go live as real content.

## 7. The final publish step (yours, or mine only on your explicit "go")

1. hPanel → Shepherduniverse.com → **Maintenance mode: OFF**.
2. WooCommerce Coming Soon stays **ON**, so checkout stays disabled. Lift it only by a separate decision.
3. Watch for 30 minutes. If anything is wrong, use **R2** (maintenance mode back on), then R1/R3/R4 as needed.

Never during rollback: delete backups, the `shepherd-preview` folder, or Kit subscribers who confirmed.
