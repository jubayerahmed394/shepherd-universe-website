# Pre-publish review: Shepherd Universe client preview

Date: 2026-12-12. Reviewer roles: US digital editor, conversion copywriter, front-end QA.
Scope: `client-preview/` as of this commit. Status: **not ready to publish yet.** The design and interactions are ready. Content depth, real URLs, email delivery and legal pages are not. Fixes made in this pass are marked **Fixed**. Items that need the owner, a vet or a lawyer are marked **Open**.

## 1. US audience appeal audit

### What already works
- **Voice.** Warm, specific and US-native: "land shark", "velcro dog", "sled-dog drag", Texas sidewalks and Arizona trailheads, a "couch in Ohio", OFA/PennHIP, the city or county dog license. There are no British spellings and no metric units (checked across all of `content.js`).
- **Story angles.** These follow real owner search intent and real emotional moments: the ear timeline, biting, shedding, velcro behavior, rescue settling, bloat, hips, heat. Each one pairs feeling with a practical takeaway, which is the right balance: warm, not saccharine.
- **Not a store.** Gear notes name product types, never brands or prices, and say "Editorial notes, not ads." With the problem → why it helps → guide layout, gear reads as advice.
- **Not a copycat.** It has its own palette, type, single-breed focus and structure. There are no borrowed names, layouts or phrases.

### Friction points and trust gaps (ranked)

| # | Issue | Why US visitors bounce | Status |
|---|---|---|---|
| 1 | **Articles are thin.** 88 to 267 words each, and every one shows "2 min read". | Someone arriving from Google for "German Shepherd bloat" expects depth. A short page feels like filler, and search engines treat health pages (YMYL) strictly. | **Open: blocker** |
| 2 | **No visible expertise on health content.** | Bloat, hips and heat need a credible source. "By the editors" alone is weak for health. | **Fixed (structure):** About & standards page, byline links to it, "Updated" date, optional `reviewedBy` per article. **Open:** get a licensed vet to review, then fill in `reviewedBy`. |
| 3 | **Home didn't say what the site is.** The h1 was hidden. | First-time visitors need one line of orientation. | **Fixed:** a visible promise line plus a "Start with the Starter Checklist" path. |
| 4 | **Placeholders in prime slots.** Films (all "In production") were in the top nav; Community shows example dogs. | Empty promises read as an unfinished site. | **Fixed:** Films moved out of the nav (still on Home, labeled "Coming soon"). `site.sections` can switch Films or Community off for launch without deleting anything. **Open:** the owner decides. |
| 5 | **The email promise had no delivery behind it.** The WordPress form stores subscribers as unconfirmed and sends no email, and the static forms are demos. | A visitor who signs up and hears nothing loses trust. Double opt-in is also best practice for list quality. | **Fixed (code):** static forms can post to an email service (`site.forms`). **Open:** choose a provider, turn on double opt-in, add a physical mailing address to emails (CAN-SPAM). |
| 6 | **Category label "Loyal & Emotional"** read clinical. | Topic labels should sound like the reader's feelings. | **Fixed:** "Loyalty & Love". |
| 7 | **Hero photos were stretched or cropped.** None of the 20 article heroes has a source wide enough for the full-width hero (most are 1024px or less, 7 are portrait). Bloat showed only fur. | A soft or awkward photo looks cheap. | **Fixed:** heroes under 1400px or in portrait now sit at reading width, and 3 focal points were adjusted. **Open:** commission or license 1600px+ owner photography. |
| 8 | **No privacy, about or contact pages.** | US readers look for these before giving an email address. | **Fixed (preview):** About & standards and a plain-English Privacy page. **Open:** a lawyer-reviewed privacy policy and terms of use, plus a contact route, on the live site. |
| 9 | **Copied links from the local preview are `file://` paths.** | A client pastes a link and it doesn't work. | **Fixed:** the copy message says the link works once the site is hosted. |

## 2. Pre-publish readiness checklist

### Copy and headlines
- [x] US spelling, units and idioms (no UK spellings, no metric).
- [x] Health headlines rewritten for search intent and urgency (below).
- [x] Newsletter promise made concrete: "No spam, unsubscribe anytime."
- [x] Films labeled "Coming soon" rather than "In production" (plainer US usage).
- [ ] **Expand every article.** Targets: guides 700–1,200 words, health guides 900+, stories 450–800, so read times show 3–6 minutes. Keep the "When to call your vet" box near the top of health pieces.
- [ ] **In progress:** three long-form pillar drafts (puppy biting, routines and enrichment, everyday care and gear) with 60 flagged points are in `docs/vet-review/`, with `VET_SIGNOFF_CHECKLIST.md`.
- [ ] **Vet review** of all Health & Care pieces (bloat, hips, heat, shedding, plus vet notes elsewhere), then fill `reviewedBy`.
- [ ] Final proofread by a US copy editor (house style: serial comma, numbers, capitalization in headlines).

### Images, media and credits
- [x] Every photo has both sizes, alt text and a credit; no orphans (`tools/build-client-preview.py` audits this on each build).
- [x] Accurate `srcset` widths and width/height on every image (no layout shift).
- [x] Heroes are never stretched past their source; focal points fixed for ears, harness and bloat.
- [ ] Replace the CC0 stand-ins with your own photography at 1600–2400px (the bloat close-up and the harness photo first).
- [ ] 24 of 29 credits say "Not stated by source". Fine for CC0, but keep the Photo credits page.
- [ ] Check consent for any photo showing a recognizable person (the two handler photos show legs and torso only).

### Interactive states
- [x] Save: card and reader buttons stay in sync, persist across reloads, and show a header count and a Saved page with an empty state and "clear all".
- [x] Copy link: success, failure and local-file messages; Share sheet where supported.
- [x] Checklist: ticks persist, progress, clear all, **print** (print stylesheet hides the site header, footer and forms).
- [x] Strip: dismissible, stays hidden, still reachable from the nav and footer.
- [ ] Decide whether saved stories should ever sync to an account. They are device-only now, as the Privacy page says.

### Email forms: demo to live
- [x] Code path for live: `site.forms` modes `fetch` (recommended), `native` and `proxy`, with clear Sending / success / error states, timeout, double-submit guard, honeypot and per-list URLs. See [`EMAIL_CAPTURE.md`](EMAIL_CAPTURE.md).
- [x] Provider chosen: **Kit** (see `EMAIL_CAPTURE.md`). Confirmation and welcome copy written.
- [ ] Owner creates the Kit account and **turns on double opt-in** (Incentive email on, auto-confirm off) on both forms.
- [ ] Run the CORS test on the real domain, then set `mode: 'fetch'` (or `'native'`).
- [x] WordPress signup form no longer stores addresses locally: it is hidden until a Kit form ID is set, then forwards to Kit with double opt-in. See `KIT_SETUP.md`.
- [ ] Privacy Policy section naming Kit (copy in `KIT_SETUP.md` Part 3) is published after the checks listed there.
- Release gate for the newsletter and checklist (pass/fail, in order): `RELEASE_READINESS.md` §3.
- [ ] Make the checklist actually deliverable: a PDF or welcome email with the 16 items.
- [ ] CAN-SPAM: a physical mailing address and an unsubscribe link in every email. (The provider handles the link; you supply the address.)
- [ ] On the WordPress site, connect the same provider to Shepherd Core, which currently stores subscribers as unconfirmed and sends nothing.

### SEO and metadata
- [x] Per-view `<title>` and meta description (articles use their dek), Open Graph and Twitter card tags, favicon.
- [x] `noindex` stays on the preview, with a comment explaining when to remove it.
- [ ] **This build is not the SEO launch vehicle.** Hash URLs (`#/story/...`) are not indexed as separate pages. Publish through the WordPress port: real URLs, XML sitemap, canonical tags, Article + BreadcrumbList structured data and per-post Open Graph images.
- [ ] Set `og:image` to an absolute URL on whatever host the preview is shared from.

### Legal and trust
- [x] Health disclaimer on every article and in the footer; "no paid placements" statement; About & standards; preview Privacy page.
- [ ] Lawyer-reviewed **Privacy Policy** and **Terms of Use** on the live site, linked from the footer and from every email form.
- [ ] Before adding analytics, ads or affiliate links: a cookie/consent approach, the FTC endorsement disclosure, and an update to "Gear and money" on the About page.
- [ ] A contact route (form or address) for corrections, linked from About.
- [ ] Optional: an accessibility statement (the build passes automated WCAG 2.2 AA checks; see below).

## 3. Copy revisions

### Applied in `content.js`
| Where | Before | After |
|---|---|---|
| Guide headline | Bloat (GDV): The Emergency Every Shepherd Owner Should Know | Bloat in German Shepherds: The Warning Signs That Mean Go to the ER Vet Now |
| Story headline | Hip Health 101: What Every Shepherd Owner Should Know | Hip Dysplasia in German Shepherds: What to Watch For and What Helps |
| Topic | Loyal & Emotional | Loyalty & Love |
| Newsletter | …the gear notes we wish we had on day one. | …the gear notes we wish we’d had on day one. No spam, unsubscribe anytime. |
| Films badge | In production | Coming soon |
| Nav | Stories, Films, Guides, Community, Gear, Saved | Stories, Guides, Gear, Community, Checklist, Saved |
| Home | (hidden h1 only) | **Stories, guides and gear notes for people who share their life with a German Shepherd.** New here? Start with the Starter Checklist. |

### Proposed (not applied; owner's call)
- **Join band title:** keep "Join the Pack". A/B test the button "Get the weekly letter".
- **Community CTA**, once real submissions exist: "Show off your Shepherd. Send a photo and one great story, and we might feature your dog."
- **Checklist strip**, once there is a PDF: "Free printable: The US Shepherd Starter Checklist."
- **Lead story dek:** add a payoff, e.g. "…and the one sign that means it’s time to call a pro."

## 4. Code and config changes in this pass
- `content.js`: `site.url`, `site.updated`, `site.sections`, `site.forms`, `site.about`, `site.privacy`, new `ui` strings, nav and footer links, copy changes above, three focal points.
- `assets/app.js`: home intro line; About and Privacy views; byline linking to standards, an Updated date and optional reviewer; per-view title and description (`setMeta`); section switches; email forms in demo or post mode with a honeypot; a copy-link note for local files; checklist print; heroes that never upscale (`heroBlock`).
- `assets/styles.css`: intro, prose pages, honeypot, print stylesheet, narrow and portrait heroes, vet-note wrapping in narrow cards.
- `index.html`: Open Graph and Twitter tags, favicon, `noindex` note.

## 5. Checks run (headless Chromium, `file://`)
- 16 routes × 3 widths (1440, 834, 390): one h1, no broken images, no overflow, no dead links, no console errors: **passed**.
- 28 interaction assertions (filters, save, saved view, copy, next, gear, checklist, strip, srcset): **passed**.
- 19 launch-config assertions (intro, nav, meta and title per view, updated date, byline link, local copy note, print view, post-mode action and field name, real POST body to a stubbed service, honeypot blocks the send, sections off hides the bands and routes): **passed**.
- axe-core WCAG 2.0/2.1/2.2 A and AA on 13 views × 2 widths: **0 violations**.
