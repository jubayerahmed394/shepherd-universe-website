# Launch readiness report

December 23, 2026. Theme 1.4.0, plugin 1.6.0. The site has been public since December 23, 2026.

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
| Refund policy | Missing | Published, waiting for the owner's approval |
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

## Blockers, all with the owner

1. Payment provider that accepts a seller in Bangladesh. None is confirmed. Until then checkout and the Shopify password stay as they are.
2. Google Analytics 4 ID (Settings > Analytics).
3. Approval of the refund policy.
4. A licensed vet for the health articles.
5. Chewy and pet insurance affiliate approval.
6. Media kit PDF and Facebook numbers.
7. Gmail test, then the December 30 newsletter (still an unscheduled draft).
8. Kit trial ends January 6, 2027.

## Restore

`/home/u843442490/su-backups/db-before-completion.sql.gz` and `theme-plugins-before-completion.tgz`.
