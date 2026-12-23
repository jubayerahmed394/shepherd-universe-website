# Shepherd Universe: launch-readiness report

Checked 22 December 2026 on shepherduniverse.com, behind maintenance mode. The public sees only “Coming Soon”.

## Verdict
The website is built, installed and tested. It can open as a free magazine with email sign-ups. It can't earn money yet: the Owner's Guide isn't on sale and the affiliate links carry no tracking ID.

## What is live behind maintenance mode
| Part | Content |
|---|---|
| Articles | 20, in Stories, Breeds, German Shepherd, Training, Wellness, Nutrition, Lifestyle and Product Reviews |
| Breed profiles | 10 |
| Pages | Homepage, 8 topic hubs, Shop, Academy, Digital Products, Club, Partnerships, About, Contact, policies |
| Campaign pages | Free guide, 30-Day Reset, quiz, Dog of the Week, brush and toy guides, Owner's Guide waitlist |
| Shop | 10 gear picks (affiliate), 2 free downloads and the $27 bundle, which is sold on Shopify. Cart and checkout here are closed. Hidden from the menu until launch |
| Downloads | “10 Mistakes” PDF (14 pages) and Reset calendar PDF (2 pages) |
| Facebook links | 9 short links, `/fb/d02/` to `/fb/d29/`, with click counts |

## Test results
| Test | Result |
|---|---|
| Links | 230 pages and 10 shop links checked on the live site, 0 broken |
| Speed (Lighthouse) | 100 on phone and desktop for the home page, 100 on phone for an article (22 December, new design). SEO shows 61 only because maintenance mode blocks search engines |
| Accessibility | 100 in Lighthouse on those pages. A separate check of 20 page types is clean after one contrast fix |
| Layout | 11 screen widths from 320 to 1920 px, no sideways scrolling |
| Forms | Live: story form with a video clip. Test copy: all forms, including photo, video clip and link, fake and oversized files, missing usage rights and the spam trap |
| SEO | Titles, descriptions, sharing images, structured data and sitemap in place |
| Email | Live, Dec 23: free guide email sent from info@shepherduniverse.com reached a Gmail inbox with SPF, DKIM and DMARC pass; contact form message reached the info@ inbox |
| **Not verified** | Real purchases; each email platform with a real key |

## Needed from the owner
| Item | Where it goes | Without it |
|---|---|---|
| Email platform (MailerLite or Kit) API key | Shepherd Universe → Settings | Sign-ups are saved on the site, but no weekly or Reset emails go out |
| ShepherdGear store: remove the storefront password, **only after a payment provider is confirmed** | Shopify → Online Store → Preferences | The $27 button opens a waitlist. It switches to checkout by itself within an hour of the store opening |
| Payout check: which Shopify payment provider can pay you in Bangladesh | Confirm with the provider | Don't start selling |
| Amazon Associates ID | Settings | Links work but earn nothing |
| Google Analytics 4 ID | Settings | No visitor statistics |
| Vet or qualified reviewer | Health articles | Articles say “general information” and name no reviewer |

## Before opening: owner checks
0. Confirm the rights for the four homepage Reels. See `MEDIA_RIGHTS_AUDIT.md`.
1. Read the bloat, dangerous foods, feeding and exercise articles. No vet has reviewed them.
2. Read the privacy policy, terms and affiliate disclosure. They are plain-language drafts, not legal advice.
3. The gear pages use drawings and link to Amazon searches, not specific products. Pick products you trust, then change them under Shepherd Universe → Links.
4. The site describes the 30-Day Reset as starting 11 January. Change the date if the plan moves.
5. The quiz offers “just show my result” without an email. The content calendar says the result comes after sign-up.

## Going public
Hostinger → Tools → Maintenance mode → off. The search-engine block and the hidden sitemap lift by themselves. Then submit `sitemap_index.xml` in Google Search Console.

## Undo
The old theme and plugin are still installed but switched off. A database backup and a copy of the old theme and plugin from before the redesign are in the hosting account, outside the public folder, in `su-backups`. The version just before the warm redesign is there too (`db-before-warm.sql.gz`, `theme-plugin-before-warm.tgz`).

## Updating
The site sends email from `info@shepherduniverse.com`. Access is a Hostinger Mail API token limited to that mailbox (`SU_MAIL_TOKEN` and `SU_MAIL_BOX` in `wp-config.php`), so changing the mailbox password doesn’t affect it. Deleting the token in hPanel stops all site email.

The backup from just before the launch checks is `db-before-launch-qa.sql.gz` and `theme-plugin-before-launch-qa.tgz`.

Code lives on the branch `claude/premium-redesign-2027`. On the server, `su-update.sh` pulls it and copies the theme and plugin into place. `tools/seed-editorial.php` adds content and leaves alone anything the owner has edited.
