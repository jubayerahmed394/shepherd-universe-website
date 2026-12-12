# Kit setup runbook: Shepherduniverse.com

**For:** the site owner. **Purpose:** connect email sign-ups (the weekly newsletter and the Starter Checklist) to Kit with double opt-in, decide how the WordPress form behaves, and publish an honest privacy clause.
**Companion docs:** `EMAIL_CAPTURE.md` (why Kit, all email copy, the static-preview integration), `PDF_IMAGE_CLARITY.md` (checklist PDF build and post-sign-off order), `vet-review/CHECKLIST_PDF_SIGNOFF.md` (vet gate).

**Ground rules:** nothing here has been done for you. No Kit account exists, no email has been sent, and nothing is live. Steps marked ⛔ change something public or in production, so do them only once you approve launch. Kit renames screens now and then: each step says what a setting *does* as well as its current label *(verify)*.

---

## Part 1: Kit account, postal address and double opt-in

### 1.1 Create the account (owner)
1. Go to **kit.com**, sign up with a business inbox you'll keep (for example `hello@shepherduniverse.com`, or your own address until that exists), and choose the **free (Newsletter) plan**. No card is needed for the free plan *(verify)*.
2. During onboarding, set the **creator / brand name** to `Shepherd Universe` and the **website** to `https://shepherduniverse.com`. Skip the importing and "build a landing page" steps.
3. Turn on **two-factor authentication** (Account settings → Security / Password & security). The list is personal data.

### 1.2 Sender details and postal address (required before any send)
1. **Settings → Email** *(verify)*:
   - **From name:** `Shepherd Universe`
   - **From/Reply-to email:** an inbox you read.
   - **Address:** the mailing address printed in every email footer. US law (CAN-SPAM) requires a valid physical postal address. A **PO box** or a registered commercial mail-receiving agency (CMRA) mailbox works. Don't use a home address you want private. Kit will not send without one.
2. **Sending domain:** Kit can authenticate `shepherduniverse.com` (SPF/DKIM/DMARC) so emails come from your domain and avoid spam folders. ⛔ This needs **DNS records**, and DNS is frozen until launch approval. Until then, send tests from Kit's default sending.

### 1.3 Tags (once)
Go to **Subscribers → Tags** and create two tags: `src-newsletter` and `src-checklist`.

### 1.4 Form A: "Weekly Stories" (newsletter), with double opt-in on
1. **Grow → Landing Pages & Forms → Create new → Form → Inline**, any template. Name it `Weekly Stories`.
2. Open **Settings → Incentive** (may be labeled "Incentive email" / "Confirmation email"):
   - ✅ **Send incentive email: ON.** This *is* double opt-in. Turning it off turns double opt-in off.
   - ⬜ **Auto-confirm new subscribers: OFF.** If it's checked, people skip confirmation.
   - **Edit email contents:** paste *Confirmation email: Weekly Stories* from `EMAIL_CAPTURE.md` §3a.
   - **Incentive type → Redirect to a URL:** `https://shepherduniverse.com/confirmed/` (the thank-you page, copy in §3c). Until that page exists, use the home page.
3. **Settings → General / Post-subscribe:** "Show a success message", text: *Almost there! Check your inbox to confirm.* Add the tag `src-newsletter` (or add an **Automate → Rules** rule: *Subscribes to form → Add tag*).
4. **Save**, then copy the **form ID**: it's the number in the editor URL (`…/forms/1234567/edit`) or in the embed code (`app.kit.com/forms/1234567/subscriptions`).

### 1.5 Form B: "Starter Checklist", built now but kept switched off
Build it now so it's ready, but **don't connect it to the site** until the PDF is final (§1.7).
1. Create a second inline form, `Starter Checklist`, with the same Incentive settings: incentive email **ON**, auto-confirm **OFF**.
2. Paste *Confirmation email: Starter Checklist* from `EMAIL_CAPTURE.md` §3b.
3. **Incentive type → Download:** leave it empty for now, or point it at the thank-you page. **Do not upload the draft PDF.** The draft has unreviewed health wording.
4. Tag `src-checklist`, then save and copy the form ID.

### 1.6 Test double opt-in (before touching the site)
1. Open each form's **share/preview link** and subscribe with an address you control (use `you+t1@…`, `you+t2@…` for repeats; Kit only re-sends the confirmation once per 12 hours).
2. You should get the confirmation email, with the right copy, sender and postal address in the footer.
3. Under **Subscribers**, the address shows **Unconfirmed / Inactive** *until* you click, and **Confirmed** with the right tag after.
4. Clicking the confirm button lands on the redirect (Form A) or the thank-you page (Form B for now).
5. Unsubscribe from the footer link and check the status changes. Then delete the test subscribers.

### 1.7 Starter Checklist delivery (only after vet sign-off)
**Gate:** don't start until all of these are true:
- ☐ `vet-review/CHECKLIST_PDF_SIGNOFF.md` is signed, including vaccines (CK-VAC), microchip (CK-CHIP), bloat (CK-GDV) and the bloat guide claims (BG-01–08).
- ☐ The approved wording is in `client-preview/content.js` (checklist items, and the bloat guide updated first).
- ☐ The bloat item has `noteFrom: 'bloat-gdv-warning-signs'`, so the guide and PDF share one warning text.
- ☐ The PDF has been rebuilt with `tools/build-checklist-pdf.js`, showing **"All checks passed"**: 300 ppi cover (from `site.checklist.pdf.image`), all items present, bloat note matching the guide.
- ☐ The vet has seen the final PDF.

**Then:**
1. Kit → **Starter Checklist** form → **Settings → Incentive → Download → Upload file**: upload the final PDF. Name it `Shepherduniverse-GSD-Starter-Checklist.pdf` and keep the same name for future versions.
2. Run the §1.6 test again with a fresh address. After confirming, the PDF should download. Open it on a phone and a laptop.
3. Only now connect the checklist form to the site:
   - Static preview: set `site.forms.checklistAction` to `https://app.kit.com/forms/<CHECKLIST_ID>/subscriptions`.
   - WordPress: set `SU_KIT_FORM_CHECKLIST` (reserved for when WordPress gets a checklist form; the newsletter wiring below uses `SU_KIT_FORM_NEWSLETTER`).
4. **When the wording changes later:** rebuild the PDF, re-run the checks, re-upload it to the same form, and send yourself a test. Kit doesn't re-send the confirmation to existing subscribers, so mention a significant update in the weekly email.

---

## Part 2: WordPress signup form, decided and wired

**Decision: hide it until Kit is connected, then connect it. Never collect addresses that go nowhere.** This is now built into the `shepherd-core` plugin (commit with this doc), so there's nothing to toggle by hand.

| State | What visitors see | What happens on submit |
|---|---|---|
| **No Kit form ID** (today) | The newsletter band is **hidden** (its section uses `su-requires-newsletter`, which now requires Kit). In the local design preview a labelled stub shows: *"not connected to Kit yet, so nothing is stored or sent."* | Nothing is stored or sent (state `off`). |
| **Kit form ID set** | The band and form appear. | The plugin checks the nonce, signed timestamp, honeypot, rate limit (5 per hour per connection), email and consent, then POSTs **server-side** to `https://app.kit.com/forms/<ID>/subscriptions` with `email_address`. Kit sends the double opt-in email. **Nothing is stored in WordPress.** |

**Messages:**
- Success: *"Almost there! Check your inbox for a confirmation email from Shepherd Universe…"* plus a spam-folder tip.
- Kit error or timeout: *"Sorry, we couldn't sign you up just now. Please try again in a minute."* There is never a false success.

**Why no API key:** the plugin uses the form's public endpoint (the same one Kit's own embed uses). Form IDs are public, so there's no secret to store, leak or rotate. If you later want tags or custom fields from WordPress, switch to Kit's v4 API with a key kept only in `wp-config.php` / the server environment. Never put a key in the repo, the database or front-end code.

**Safety in development:** on a `local` environment the plugin never contacts Kit unless `SU_KIT_ALLOW_LOCAL=true`. It logs `Kit signup not sent: local environment` instead.

### 2.1 Connect it (at launch) ⛔ production config change
1. Hostinger → **File Manager** → `public_html/wp-config.php` → before the line `/* That's all, stop editing! */` add:
   ```php
   define( 'SU_KIT_FORM_NEWSLETTER', '1234567' ); // Kit "Weekly Stories" form ID (public, not a secret)
   ```
   (Or set the `SU_KIT_FORM_NEWSLETTER` environment variable. The plugin reads either. Locally it goes in `.env`; see `.env.example`.)
2. Visit the home page: the newsletter band should now appear. Subscribe with a test address, confirm the email arrives, and check the subscriber shows in Kit as Unconfirmed, then Confirmed after clicking.
3. To **turn it off again**, remove the line. The band hides immediately.

### 2.2 Addresses already stored locally (from the old behavior)
Earlier versions saved sign-ups as private **Newsletter subscribers** (Dashboard → Newsletter subscribers) with `su_confirmed = 0`, and told people *"We will ask you to confirm your address before the first issue."*
- **Check the list on production** (the site is in maintenance mode, so it's probably empty, or only has tests).
- **Don't import them into Kit as confirmed.** If there are real people, either (a) import them as **unconfirmed** into the Weekly Stories form so Kit sends them its confirmation email (only people who click are added), or (b) delete them. Both honor what they were told. Delete them from WordPress afterwards. The exporter and eraser still work for privacy requests until you do.

### 2.3 What was tested (local WordPress 7.2, stubbed Kit; nothing left the machine)
`tools/wp eval-file tests/php/run-checks.php`: **243 passed, 0 failed** (two consecutive runs). The newsletter checks cover:
- **Not connected:** the module is inactive, so the band hides; the form is hidden (or a labelled stub in the design preview); a submit stores and sends nothing; invalid form IDs are rejected.
- **Connected:** the form has a nonce, a honeypot and a required consent box, and puts no Kit URL or key in the page. A submit posts to `app.kit.com/forms/<ID>/subscriptions` with only `email_address` (lowercased) and stores nothing in WordPress.
- **Kit failures:** a JSON `failed` reply, HTTP 500, HTTP 404 and a network error each show `retry`, never a false success.
- **Bad input:** honeypot submits look like success but send nothing; a bad email, missing consent or a bad nonce shows an error and sends nothing.
- **Local environment:** Kit is never called by default.

`tests/e2e/run.mjs` (browser, local dev server): **536 passed, 0 failed**, including *"Preview OFF: newsletter band hidden (Kit not connected)"*. It expects the band shown once a form ID is configured. That connected case is checked at the PHP level above, not yet in the browser.

---

## Part 3: Privacy Policy clause (copy-paste, US English)

Paste this as its own section of the Privacy Policy at `https://shepherduniverse.com/privacy-policy/`. Bracketed items **must** be filled in or checked.

> ### Email newsletter and Starter Checklist
>
> **What we collect.** If you sign up for our weekly newsletter or our free German Shepherd Starter Checklist, we collect your email address and a record of your consent: what you signed up for, and when. We don't ask for your name, and you never need to share anything about your dog.
>
> **Who sends our emails.** We use **Kit** (kit.com) to manage our email list and send our emails, including the confirmation email and the Starter Checklist download. When you sign up, your email address is sent to Kit and stored on its systems, which are located in the United States [verify]. Kit processes this information for us under its own terms and privacy policy: [kit.com/privacy, verify the current link]. We do not sell or rent your email address, and we don't share it with advertisers.
>
> **Double opt-in.** After you sign up, Kit sends you a confirmation email. You won't receive our newsletter or the checklist until you click the button in that email. If you don't confirm, you won't get marketing emails from us.
>
> **What our emails track.** Like most email services, Kit records whether an email was opened and which links were clicked, using small images and tracked links. We use this only in aggregate, to learn which stories and guides are useful. [If you turn off open/click tracking in Kit, change this paragraph.]
>
> **Unsubscribing.** Every email has an unsubscribe link at the bottom. One click removes you from future emails. You can also email us at [privacy contact email] and we'll remove you.
>
> **How long we keep it.** We keep your email address while you're subscribed. If you unsubscribe, Kit keeps a record that you unsubscribed so we don't email you again by mistake. To have your address deleted entirely, email [privacy contact email] and we'll delete it from Kit and confirm when it's done [verify that this matches Kit's process and timing].
>
> **Your choices and rights.** You can ask us what information we hold about you, ask us to correct it, or ask us to delete it, by emailing [privacy contact email]. Depending on where you live, you may have additional rights under state privacy laws; we'll honor these requests wherever they apply.
>
> **Children.** Our emails are meant for adults. We don't knowingly collect email addresses from children under 13. If you believe a child has signed up, email us and we'll delete the address.
>
> **Our mailing address.** [Business name, postal address as shown in our email footer].
>
> *Last updated: [Month Day, Year]*

**Short notice by the forms** (optional; the forms already link to the policy). Under the consent checkbox:
> *We use Kit to send our emails. See our [Privacy Policy](/privacy-policy/).*

### Verify before publishing
- ☐ **Kit's privacy policy URL and data location.** Open kit.com's footer and confirm the current privacy link, where data is stored, and whether Kit offers a data processing agreement (DPA). Accept it if offered.
- ☐ **Open/click tracking** matches your Kit settings. Delete or reword that paragraph if you disable tracking.
- ☐ **The deletion process.** In Kit, check how to permanently delete a subscriber (not just unsubscribe), and that you can do it within a reasonable time (30–45 days is a common benchmark in US state laws).
- ☐ **The contact email exists** and someone reads it.
- ☐ **The postal address** matches the one in Kit's email footer.
- ☐ **Other tools on the site** (analytics, ads, comments, WooCommerce, embedded video) need their own sections. This clause covers **email only**. The current WordPress privacy page is a stub: *"This page is being prepared…"*.
- ☐ **State laws.** California (CCPA/CPRA) and other state laws mostly apply above revenue or volume thresholds a new site is unlikely to meet. The "your choices and rights" paragraph is good practice either way. Have a lawyer review the whole policy before launch (this is already an open item in `PREPUBLISH_REVIEW.md` §8).
- ☐ **No promises you can't keep.** Only say "weekly" if you'll really send weekly, and only say "we never share" if no other tool receives the address.
- ☐ **Date it**, and update the date whenever you change it.

**Already updated in the preview:** `client-preview` → Privacy page → *Email forms* now names Kit: *"On the live site, sign-ups go to our email provider, Kit (kit.com), which sends a confirmation email first and delivers the newsletter and the Starter Checklist."*
