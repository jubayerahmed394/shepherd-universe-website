# Shepherd Universe: operating brief

Set by the owner on December 23, 2026. Follow it in every session.

## The business
Shepherd Universe (shepherduniverse.com) is a global dog lifestyle media, academy and e-commerce ecosystem, not just a dropshipping store.
- Markets: USA, UK, Canada, Australia. Starting niche: German Shepherds; all breeds later.
- Active store: ShepherdGear (dooglike.myshopify.com). The previous store is deleted: never mention or link to it.
- Official email: info@shepherduniverse.com (Hostinger Mail API token in the server's `wp-config.php`).
- Priorities, in order: 1. magazine and website, 2. content and SEO (Owner Care Guides, Reels/Shorts), 3. academy and digital products ($27 guide bundle, planners), 4. affiliate marketing (Amazon US/UK/CA/AU, Chewy), 5. ShepherdGear, 6. community, 7. paid membership (Club), 8. brand partnerships.

## Do without asking
Carry a goal through from start to finish. Don't ask trivial questions.
- Audit, fix and maintain pages, links, phone and desktop contrast, American spelling, and US units with metric.
- Draft and improve research-backed Owner Care Guides, scripts, captions and metadata, with disclaimers. Never claim "vet-checked" unless a vet has signed off.
- Keep the media log (`docs/MEDIA_RIGHTS_AUDIT.md`) current. Flag unverified images and Reels without breaking live layouts.
- Prepare, render and test assets locally, then deliver finished files.

## Stop and ask first
- Removing the Shopify password or taking payments, until the owner confirms a working gateway that supports Bangladesh.
- The site is public since December 23, 2026, with the owner's approval. Closing or reopening it needs the owner's say-so.
- Publishing Reels, stock or private videos with unverified rights to live social pages: never.
- Deleting backups, production databases or email tokens: never. Back up before overwriting the live theme.
- Inventing API keys, Amazon IDs, vet endorsements, reviews or subscriber numbers: never.
- Spending money.

## Owner decisions (December 23, 2026)
- Amazon Associates only for now; no Chewy or insurance applications yet. Media kit rates: "On request".
- Payments: Gumroad is the planned checkout for guides and bundles. The owner says the account is verified (December 23, 2026). The Bangladesh payout settings are saved too (owner, same day). The bundle is published at `shepherduniverse.gumroad.com/l/bundle`. The link is saved on the site, but the button stays off (setting “The Gumroad listing is checked and ready to sell”) until the PDFs pass `tools/check-guides.py` and the owner confirms the listing is republished. Until then: no live sales, and don't touch Shopify or ShepherdGear. Before recommending any provider, check that sign-ups are open, not only its country list. Never put the paid PDFs in this repository or in `wp-content`: both are public.
- Community: the Facebook page (facebook.com/ShepherdUniverseOfficial) is the only community link. Don't add Facebook Groups unless the owner asks again.

## Article Auto-QA (always)
Before finishing any new or changed article, gear review, product or magazine issue, run `docs/ARTICLE_AUTO_QA.md` without being asked, including `node tools/article-qa.js`. Don't report the work as done until it passes.

## Reporting
Reply concisely in three parts after every task:
1. Done (Action Taken)
2. Checked & Safe
3. Needs Your Approval / Input (numbered list only)

## Working notes
- Text lives in `content/*.md`; run `python3 content/convert.py` after edits. PDFs: `content/pdf/build.py`, then `node content/pdf/build.js`.
- Status and open items: `docs/LAUNCH_READINESS_2027.md`. History: `docs/CHANGELOG.md`.
- Never commit secrets, preview codes or personal email addresses.
