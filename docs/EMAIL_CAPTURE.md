# Email capture: newsletter + Starter Checklist

Status: **ready to connect, not connected.** Both forms in `client-preview/` are still in demo mode, so they send and store nothing. No email account has been created, and no email has been sent. Everything below is a plan and copy for the owner to set up.

Last checked: Dec 12, 2026. ESP plans and screen labels change often, so confirm each item marked *(verify)* in your own account before launch.

---

## 1. Recommendation: Kit (formerly ConvertKit)

**Use Kit's free plan, with two forms: "Weekly Stories" and "Starter Checklist".**

### Why it fits Shepherd Universe

| Need | How Kit covers it |
|---|---|
| A free lead magnet (the Starter Checklist) | Every Kit form has an **Incentive email**. It is the double opt-in confirmation, and after the reader clicks Confirm it can hand over a file you upload, such as the checklist PDF. That delivers the checklist **without** paid automations. |
| Weekly stories | Broadcasts (one-off sends) are the core of the free plan. Send one each week to everyone, or filter by tag. |
| Lean budget, room to grow | The free plan is reported at up to **10,000 subscribers** *(verify on kit.com/pricing)*. That is plenty of runway for a new site. |
| Editorial / creator site | Kit is built for writers and creators. Its plain-text-friendly emails suit story-led newsletters better than promo-heavy templates. |
| Knowing who wants what | Each form tags subscribers by source, so you can tell checklist sign-ups from newsletter sign-ups and avoid sending puppy content to everyone. |
| Static front end | Each form has a public endpoint (`https://app.kit.com/forms/{FORM_ID}/subscriptions`) that takes a plain form POST with an `email_address` field. No API key is needed in the browser. |

### Why not MailerLite (for now)

MailerLite is a good tool with a friendlier visual builder and real automations. But its free plan was reportedly cut to **250 subscribers and 2,500 emails a month** in mid-2026 *(verify)*, so a checklist offer could outgrow it within weeks. If you later want paid, branching welcome sequences, MailerLite's paid tiers are worth a fresh price comparison.

### What to watch for with Kit

1. **Free-plan automations are unclear.** Reports differ on whether the free plan includes a sequence or visual automation, and some say that changes in 2026 *(verify)*. This plan does **not depend on it**: the checklist arrives through the Incentive email. The welcome email can be a sequence if the plan allows it, or otherwise part of your first weekly broadcast (see §3).
2. **The Incentive email only sends once per subscriber per 12 hours, and it is not retroactive.** If you test with the same address, wait or use `you+test2@yourdomain.com`. Editing the email later does not re-send it to people who already signed up.
3. **Turning off the Incentive email turns off double opt-in.** Keep it on for both forms.
4. **Free plans may show Kit branding** in emails and on hosted pages *(verify)*.
5. **CAN-SPAM (US law)** requires a valid **physical postal address** in every marketing email, plus a working unsubscribe link. Kit adds the unsubscribe link automatically. You supply the address: a PO box or a registered commercial mail-receiving agency address works. Do not use a home address you want kept private.
6. **Send from your own domain** (for example `hello@shepherduniverse.com`) and complete Kit's domain authentication (SPF/DKIM/DMARC) when you do launch. Note that this requires DNS changes, which are **on hold** under the current launch rules, so do it only when you approve go-live. Until then, Kit's default sending works for testing.
7. **Screen labels move.** Kit renames menu items now and then, so the steps below describe the intent of each setting along with its current label.
8. **The WordPress plugin's form** is now hidden until a Kit form ID is configured, then forwards sign-ups to Kit server-side (no API key, nothing stored in WordPress). See `KIT_SETUP.md` Part 2.

---

## 2. Turning on double opt-in in Kit (step by step)

Do these steps once for each form. Use the names **Weekly Stories** and **Starter Checklist**.

### A. Account basics (once)
1. **Settings → General / Email:** set the sender name to `Shepherd Universe` and the reply-to address to an inbox you actually read.
2. **Settings → Email → Address** (or the "physical address" field Kit asks for): enter your mailing address. This is required by CAN-SPAM.
3. **Subscribers → Tags:** create `src-newsletter` and `src-checklist`.

### B. Create each form
1. Go to **Grow → Landing Pages & Forms → Create new → Form** and pick **Inline** (any style works, since you only need its endpoint).
2. Name it `Weekly Stories` (then repeat for `Starter Checklist`).
3. In the form editor, open **Settings**.
4. On the **Incentive** tab (this may be labeled "Incentive email" or "Confirmation email"):
   - Make sure **"Send incentive email"** (or **"Send confirmation email"**) is **ON**. This turns on double opt-in.
   - Make sure **"Auto-confirm new subscribers"** is **OFF**. If it is checked, Kit skips confirmation.
   - Click **Edit email contents** and paste the matching confirmation copy from §3.
   - **Starter Checklist form only:** under *Incentive*, choose **Download** and upload the checklist PDF. Readers get the file right after they click Confirm.
   - **Weekly Stories form only:** choose **Redirect to a URL** and set the thank-you page you'll create, for example `https://shepherduniverse.com/confirmed/`.
5. On the **General / Post-subscribe** tab:
   - Set **"After subscribing" → Show a success message**. The site shows its own message, so this only matters if someone posts the form without JavaScript. Use: *"Almost there! Check your inbox to confirm."*
   - **Add a tag on subscribe** (`src-newsletter` or `src-checklist`) if the form offers it. Otherwise add it with a simple rule under **Automate → Rules** ("Subscribes to form → Add tag").
6. Click **Save**.
7. **Copy the form ID.** It is the number in the editor URL (`.../forms/1234567/edit`) or in the embed code (`data-uid` / `action="https://app.kit.com/forms/1234567/subscriptions"`).

### C. Test before you connect the site
1. From the form's own preview/landing page, subscribe with an address you control.
2. Confirm that you get the confirmation email, that the button works, and that you land on the thank-you page or get the PDF.
3. Under **Subscribers**, check that the address shows as **Confirmed** only *after* you click, and that it has the right tag.
4. Sign up again with the same address. You should see no duplicate (Kit dedupes by email). Remember the 12-hour throttle when re-testing.

---

## 3. Copy (US English)

Voice: warm, plain, a little playful, never pushy. Reading level about grade 7. No claims we can't back up.

### 3a. Confirmation email: Weekly Stories

- **Subject:** One tap to join the Pack 🐾
- **Preview text:** Confirm your email and we'll start sending German Shepherd stories every week.
- **Body:**

> Hi there,
>
> Thanks for signing up for Shepherd Universe. Please tap the button below to confirm it was really you.
>
> **[ Yes, sign me up ]**
>
> Once you confirm, you'll get one email a week: true German Shepherd stories, training that actually works, and care notes in plain English. No spam, and you can unsubscribe in one click anytime.
>
> Didn't sign up? No worries. Just ignore this email and you won't hear from us again.
>
> Talk soon,
> The Shepherd Universe team

### 3b. Confirmation email: Starter Checklist

- **Subject:** Confirm your email to get your Starter Checklist
- **Preview text:** One tap and your German Shepherd Starter Checklist is yours.
- **Body:**

> Hi there,
>
> Your German Shepherd Starter Checklist is ready. Tap below to confirm your email and download it.
>
> **[ Confirm and get my checklist ]**
>
> It's a one-page list of the 16 things to sort out in your first weeks: vet visit, crate, puppy-proofing, bloat warning signs and more. Print it, stick it on the fridge, and check things off as you go.
>
> We'll also send our weekly stories. If they're not for you, unsubscribe in one click anytime.
>
> Didn't request this? Just ignore this email and nothing else will happen.
>
> Happy training,
> The Shepherd Universe team

*Button labels:* Kit's button text is editable in the email editor. Keep each label to five words or fewer.

### 3c. Thank-you page (after confirming)

Put this page at `/confirmed/` on the live site.

> **You're in the Pack! 🐾**
>
> Thanks for confirming. Your first weekly email lands in your inbox soon.
>
> **One quick favor:** add **hello@shepherduniverse.com** to your contacts (or drag us to your Primary tab in Gmail) so our stories don't get lost.
>
> While you wait:
> - **Start here:** [Puppy biting: the "land shark" phase, explained →]
> - **Print it:** [The German Shepherd Starter Checklist →]
> - **Browse:** [Latest stories →]

### 3d. Welcome email (send right after confirmation)

How to send it:
- **(a)** As a one-email Sequence triggered by both forms, if your Kit plan includes sequences *(verify)*.
- **(b)** If not, open your first weekly broadcast to new subscribers with this text, or send it as a short broadcast each week filtered to "subscribed in the last 7 days."

- **Subject:** Welcome to Shepherd Universe 🐾
- **Preview text:** Here's what to expect, plus three reads to start with.
- **Body:**

> Hi there,
>
> Welcome to the Pack! We're glad you're here.
>
> Shepherd Universe is for people who love German Shepherds, from first-week puppy owners to folks on their third GSD. Here's what you'll get from us:
>
> - **One email a week** with a true story, a training idea and a care note.
> - **Plain English, no lectures.** Health topics are general information, not veterinary advice for your dog, and we'll always tell you when something means "call your vet now."
> - **No spam, ever.** Unsubscribe in one click at the bottom of any email.
>
> **Three good places to start:**
> 1. **Puppy biting**: why your GSD turns into a land shark, and what helps. [Read →]
> 2. **Calm routines**: simple daily rhythms that settle a busy Shepherd. [Read →]
> 3. **Bloat warning signs**: the one emergency every GSD owner should know. [Read →]
>
> **Got your checklist?** If you signed up for the Starter Checklist and didn't get it, just reply to this email and we'll send it over.
>
> And hit reply anytime to tell us your dog's name. We read every email.
>
> See you next week,
> The Shepherd Universe team
>
> *[Your mailing address, added automatically by Kit]* · *[Unsubscribe]*

Before sending, replace the bracketed links with live URLs. Don't promise vet review unless a named veterinarian has actually reviewed the content (see `docs/vet-review/`).

### 3e. On-site messages (already in `content.js` → `site.forms.messages`)

| State | Message |
|---|---|
| Sending | Sending… |
| Success (newsletter) | Almost there! Check your inbox for a confirmation email from Shepherd Universe and tap the button inside. No confirmation, no emails. *Nothing after five minutes? Check your spam or Promotions tab.* |
| Success (checklist) | Almost there! Check your inbox and confirm your email, and your Starter Checklist will be on its way. *(+ spam tip)* |
| Bad email | Please enter a valid email address, like name@example.com. |
| No consent tick | Please tick the box so we know you want the emails. |
| Service error | Sorry, we couldn't sign you up just now. Please try again in a minute. |
| Timeout | That took too long. Check your connection and try again. |
| Offline | You seem to be offline. Reconnect and try again. |

---

## 4. Connecting the two preview forms

Everything is configured in **one place**: `client-preview/content.js` → `site.forms`. The code is in `client-preview/assets/app.js` (`signupForm`, `sendSignup` and the submit handler).

### 4a. Modes

| `mode` | What happens on submit | When to use |
|---|---|---|
| `'demo'` (default) | Validates, shows the "design preview, nothing was sent" note, and sends nothing. | Now, until launch is approved. |
| `'fetch'` | Sends the address in the background to the Kit form URL and shows Sending → Success or a specific error on the page. | **Recommended** for launch, if the CORS test in §4d passes. |
| `'native'` | Does a classic form POST in a **new tab** (Kit's own "check your inbox" page) and shows the success message on the page. Works even if Kit blocks cross-site reading. | Fallback if the `fetch` test fails. |
| `'proxy'` | POSTs JSON `{ email, list, consent }` to **your own** endpoint, which calls the Kit API server-side. | When you want full control, extra spam checks, or the WordPress site handles it. |

A form with no URL for its list stays in **demo** automatically, so you can launch one form at a time. The old `'post'` mode still works as an alias for `'native'`.

### 4b. Launch config (fetch mode)

```js
// client-preview/content.js → site.forms
forms: {
  mode: 'fetch',
  newsletterAction: 'https://app.kit.com/forms/1234567/subscriptions', // Weekly Stories form ID
  checklistAction:  'https://app.kit.com/forms/7654321/subscriptions', // Starter Checklist form ID
  emailField: 'email_address',  // Kit's field name
  proxyUrl: '',
  timeoutMs: 12000,
  messages: { /* keep as is, or edit the wording */ }
}
```

Form IDs are **public** (they appear in every Kit embed), so they are safe in front-end code. **Never put a Kit API key or secret in `content.js`, `app.js`, or anywhere in `client-preview/`.** The API key belongs only in a server-side proxy's environment variables.

### 4c. What the code does (for review)

- **One renderer** builds both forms. Each form carries `data-list` (`newsletter` / `checklist`), `data-mode` and `data-state` (`idle | sending | success | error`).
- **Validation first:** the email is trimmed and checked; the consent box is required; nothing is sent until both pass.
- **Sending state:** the button is disabled and reads "Sending…", the form gets `aria-busy="true"`, and a second click is ignored (one request per submit).
- **The request** (`fetch` mode) is a `POST` with an `application/x-www-form-urlencoded` body containing only `email_address`, plus an `Accept: application/json` header. That makes it a CORS "simple request" with no preflight.
- **Success** only when the service returns HTTP 2xx and does not report a failure (`status: "failed"`, `ok: false` or `error`). A non-JSON 2xx page also counts as success.
- **Errors** are specific: service error, timeout (the request is aborted after `timeoutMs`), or offline. On error the email stays in the box so the reader can retry; on success the form resets.
- **No false successes:** a network failure or a CORS-blocked response shows the error message, never "Check your inbox".
- **Accessibility:** the message area is a polite live region tied to the input with `aria-describedby`. A bad email sets `aria-invalid` and moves focus. Error text is dark red with a ⚠ marker (not color alone) and passes WCAG AA contrast on both the white and gold backgrounds.
- **Spam:** a hidden honeypot field (`su_hp`). If a bot fills it, the form looks successful but sends nothing. Kit's confirmation email is the real gate: unconfirmed addresses never get mail.

### 4d. The CORS test (do this on the real domain before switching on)

Browsers only let a page read a cross-site response if the service allows it. Kit's own embed script posts to the same endpoint from any website, so it very likely allows this, but **we have not been able to test it from here** (no Kit account, no live domain).

On a staging copy served from `https://shepherduniverse.com` (or any https origin):
1. Set `mode: 'fetch'` and the real form URLs.
2. Open DevTools → Network, submit with a test address, and check the request to `app.kit.com`:
   - The response is **200** and the page shows **"Almost there!"**. ✅ Keep `fetch`.
   - The console shows **"blocked by CORS policy"** and the page shows the service error. ❌ Switch to `mode: 'native'`. The address was probably still delivered, so check Kit's Subscribers list; in this case the browser blocked the page from *reading* the reply, not from sending the request.
3. Check that the confirmation email arrives, and that the subscriber shows **Unconfirmed** until you click.

Also note: if the endpoint returns 404, the form ID is wrong or the form was deleted. If an older embed uses `app.convertkit.com`, it points to the same service; prefer `app.kit.com`.

### 4e. Proxy contract (optional)

If you use `mode: 'proxy'`, the browser sends:

```http
POST {proxyUrl}
Content-Type: application/json
Accept: application/json

{ "email": "reader@example.com", "list": "newsletter" | "checklist", "consent": true }
```

The server should:
1. Allow only `Origin: https://shepherduniverse.com` (and answer the CORS preflight `OPTIONS` for that origin).
2. Validate the email, require `consent === true`, rate-limit by IP (for example 5 per 10 minutes) and reject unknown `list` values.
3. Map `list` to a Kit form ID kept in **environment variables** (`KIT_FORM_NEWSLETTER`, `KIT_FORM_CHECKLIST`), and call Kit's v4 API ("add subscriber to form by email address") with the API key from `KIT_API_KEY`, sent in the `X-Kit-Api-Key` header. Never log the key.
4. Reply `200 { "ok": true }` on success, or `{ "ok": false }` with a 4xx/5xx on failure. Never echo internal error text to the browser.

For the WordPress build, the natural place for this is `shepherd-core`'s existing `su_newsletter` handler, which already has a nonce, HMAC timestamp, honeypot and rate limit. Add the Kit call there, read the key from `wp-config.php` or the environment (not the database, and not the repo), and keep `.env` files out of git.

### 4f. Launch checklist

- [ ] Kit account created by the owner; sender name, reply-to and **postal address** set.
- [ ] Two forms built; Incentive email **on**; auto-confirm **off**; copy from §3 pasted in.
- [ ] Checklist PDF uploaded as the Starter Checklist incentive. Its health items (bloat, vaccines, microchip) have had **vet sign-off**.
- [ ] `/confirmed/` thank-you page live.
- [ ] Form IDs pasted into `content.js`; `mode: 'fetch'`.
- [ ] CORS test passed on the real domain (otherwise `mode: 'native'`).
- [ ] End-to-end test: sign up → confirmation email → confirm → PDF / thank-you page → subscriber Confirmed and tagged.
- [ ] The Privacy page names Kit as the email provider and links to its privacy policy (clause ready: `KIT_SETUP.md` Part 3; preview updated).
- [ ] Welcome email ready (sequence or first-broadcast intro).
- [x] WordPress `shepherd-core` form: hidden until `SU_KIT_FORM_NEWSLETTER` is set, then connected to Kit (`KIT_SETUP.md` Part 2).
- [ ] Domain authentication (SPF/DKIM/DMARC) is a DNS change, so **only after go-live approval**.

---

## 5. Tests run for this change

Run locally with Playwright against `client-preview/` (all stubbed; nothing contacted a real email service):

- **Form states (26 assertions):** invalid email, missing consent, sending state with a disabled button, double-submit block, the exact POST body (`email_address=…`), the form-encoded content type, success plus reset, a JSON `failed` reply, HTTP 500, a non-JSON 200, timeout, network failure, offline, honeypot, checklist routing to its own form URL with its own copy, proxy success and failure, and fallback to demo without a URL.
- **Real cross-origin server with no CORS headers:** the request was delivered and the page showed the error message, not a false success.
- **Native/legacy mode:** opens a new tab, posts to the service URL, and the honeypot blocks the send.
- **Regression:** route checks (16 routes × 3 widths), 28 interaction checks, and axe (13 views × 2 widths, 0 violations), plus axe on the error state of both forms (0 violations after darkening the error red).

## Sources

- Kit pricing and free-plan limits: [Lilach Bullock, Kit pricing](https://www.lilachbullock.com/kit-pricing/) · [PassiveKit, Kit free plan](https://www.passivekit.com/kit-free-plan/) · [NewsletterPricing, Kit](https://newsletterpricing.com/pricing/kit/)
- MailerLite free-plan change: [The Stack Notes](https://thestacknotes.com/posts/mailerlite-free-plan/) · [GroupMail blog](https://blog.groupmail.io/mailerlite-free-plan-limits/)
- Kit Incentive email / double opt-in: [Kit Help: The incentive email](https://help.kit.com/en/articles/2502655-the-incentive-email) · [Kit Help: Troubleshooting incentive email not sending](https://intercom.help/convertkit/en/articles/4327425-troubleshooting-incentive-email-not-sending) · [Kit Help: The Kit form builder](https://help.kit.com/en/articles/2502640-the-kit-form-builder)
- Lead magnet delivery in Kit: [Ema Katiraee, lead magnet in ConvertKit](https://www.emakatiraee.com/blog/lead-magnet-convertkit)
- Form endpoint and field name: [BRIX Templates, connecting forms to Kit](https://brixtemplates.com/blog/how-to-connect-your-webflow-forms-with-kit-convertkit)
- Server-side API: [Kit API v4: add subscriber to form by email](https://developers.kit.com/api-reference/forms/add-subscriber-to-form-by-email-address)
