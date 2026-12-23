# Launch readiness report

December 23, 2026. Theme 1.4.1, plugin 1.6.1. The site has been public since December 23, 2026.

## Audit: what was there, what was done

| Requirement | Before | Now |
|---|---|---|
| Homepage | Complete | Unchanged design. Section texts are editable |
| Stories, Training, Puppies, Wellness, Nutrition, Lifestyle, Sports, Rescue archives | Complete | More articles in each main section |
| Dog breeds and German Shepherd hub | Partial: 80 to 150 words per profile | Full German Shepherd guide, longer profiles for nine breeds |
| Product reviews | Partial: two guides | Four, including two comparisons |
| Shop, categories, product pages | Complete for affiliate products | Apparel and Accessories categories are ready, hidden while empty |
| Academy | Partial: waitlist page only | Course system plus one free seven-lesson course |
| Digital products | Complete, bundle not on sale | Same |
| Club | Partial: waitlist only | Membership system, two draft passes without a price, waitlist |
| Brand partnerships | Complete | Same |
| About, Contact, Affiliate Disclosure, Privacy, Terms | Complete | Terms and cookie policy cover courses |
| Refund policy | Missing | Published, approved by the owner |
| Second shops (Chewy and others) | Missing | Ready, needs program approval |
| Click tracking | Partial: totals only | Per month and per program |
| Empty categories from the first version, guessed addresses | Broken | Redirected |

## Content

35 articles, 10 breed profiles, 1 course with 7 lessons, 37 pages, 13 products (10 affiliate, 3 digital). Health sources are named. No article claims a vet review.

## Tests

| Test | Where | Result |
|---|---|---|
| All internal links | Live | 225 addresses, none broken |
| The 86 addresses from before this update | Live | All still open |
| Contact, story, media kit forms | Live | Received by info@shepherduniverse.com |
| Academy and Club waitlists | Live | Saved and synced to Kit with their own tags |
| Affiliate links | Live | Tag `shepherdunive-20` present, clicks counted |
| 320 to 1440 px, 18 pages | Live | Nothing overflows, no script errors |
| Accessibility (axe, WCAG 2.2 AA), 18 pages | Live | 0 violations |
| Speed, simulated slow 4G phone | Live | Main content in 1.0 to 3.2 s, no layout shift |
| Titles, descriptions, sitemap, robots | Live | Present; sitemap lists 36 post, 8 course addresses |
| Orders, download delivery, Club days, refunds, locked lessons | Local copy | Pass |
| Google Analytics loads only after consent | Local copy, test ID | Pass |
| Backend: 23 owner screens, publish, edit, image, category, tag, product | Local copy | Pass |

Not verified: a real payment, Google Lighthouse (the host refuses it from the test server), Gmail inbox placement, the Amazon product pages behind the links (Amazon refuses automated visits), Google's indexing.

## Owner decisions, December 23, 2026

- The site stays public.
- Checkout stays off, and ShepherdGear stays behind its password.
- Refund policy approved: 30 days for paid guides once checkout opens.
- Health articles keep the "no vet has reviewed" line. No vet names.
- Amazon only for now. Chewy and pet insurance wait for traffic and eligibility.
- The December 30 newsletter stays an unscheduled draft until the Kit plan is settled.
- GA4 stays behind cookie consent. The owner will send the Measurement ID.

## Open

1. Gumroad, the planned checkout for digital guides and bundles.
   - Done: account verified (owner, December 23, 2026).
   - Done: Bangladesh payout settings saved in Gumroad (owner, December 23, 2026).
   - Done: the bundle is published at `shepherduniverse.gumroad.com/l/bundle` ($27).
   - Waiting for the owner, before the link goes into the settings: add the 16-page bonus PDF to the bundle, set the 30-day refund policy, and share the two paid PDFs for the page count and old-brand check.
   - Terms, from Gumroad's own pages (December 23, 2026): bank payouts to Bangladesh in BDT, $100 minimum balance, 10% + $0.50 plus card processing 2.9% + $0.30. eBooks, courses and memberships. Acts as merchant of record. No Payoneer. https://gumroad.com/help/article/13-getting-paid
   - To open sales: paste the URL under Settings > Bundle product page. The buy button appears after the next hourly check. Then change "isn't on sale yet" on the bundle and terms pages. Club memberships sold there would need a link to the site's member accounts (not built).
   - Ruled out: Dodo Payments (no new merchants from Bangladesh since March 23, 2026) and Lemon Squeezy (closed to new sign-ups, shuts down March 31, 2027).
   - Shopify and the ShepherdGear store are separate and unchanged, behind the store password.
2. GA4 Measurement ID.
3. Kit plan before January 6, 2027.
4. Amazon product photos. Only Amazon's Creators API may supply them (it replaced PA-API). It needs 10 qualifying sales in the last 30 days, and the images may be linked for up to 24 hours but not stored. https://affiliate-program.amazon.com/creatorsapi/docs/ Until then the shop uses our own drawings. Not built yet.

## Restore

`/home/u843442490/su-backups/db-before-completion.sql.gz` and `theme-plugins-before-completion.tgz`.
