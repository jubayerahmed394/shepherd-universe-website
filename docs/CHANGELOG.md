# Changelog

## 2026-12-24: indexing fixes and full-page cache (plugin 1.7.5)
- **Duplicates:** made-up page numbers (`/about/page/2/`, `/page/2/`) showed the same page again with status 200. They now 301 to the first page. Page 2 and 3 of the German Shepherd hub have their own canonical address and description.
- **404s:** addresses of the first site version now 301 to their successor; the old directory, saved articles and sample pages answer 410.
- Old category addresses use 301 instead of 302. Feeds and gear category pages are `noindex`.
- **Cache:** LiteSpeed Cache keeps full pages (`tools/cache-settings.sh`), cleared on content, menu, settings, ad and link changes and once per day. `tools/warm-cache.sh` fills it after a deploy and once an hour (server cron), and WordPress jobs run from a server cron every 15 minutes. Forms, `/go/`, `/visit/`, cart and member lessons are never kept.

## 2026-12-23: Bundle staged, "publishing pending PDF verification" (plugin 1.7.3)
- The Gumroad link is saved, but the buy button needs a second switch, "The Gumroad listing is checked and ready to sell". The owner's overview shows the status; visitors still see "Checkout opens soon".
- `tools/check-guides.py FOLDER` checks the three PDFs: page counts, old brand names, links, vet claims, disclaimer. The 16-page bonus passes. The two paid PDFs were not available to check.
- Backup: `db-before-bundle-stage.sql.gz`, `theme-plugins-before-bundle-stage.tgz`.

## 2026-12-23: Bundle launch prepared (plugin 1.7.2)
- `[su_sale when="on|off"]`: the wording on the bundle page, terms and refund policy now follows the buy button. Pasting the Gumroad link in the settings changes everything together.
- The bundle is already published on Gumroad (`shepherduniverse.gumroad.com/l/bundle`, $27). Not wired yet: the listing holds two guides, not the third bonus PDF we promise, shows no 30-day refund policy, and the two paid PDFs have not been audited.
- Backup: `db-before-bundle-launch.sql.gz`, `theme-plugins-before-bundle-launch.tgz`, `wp-content-before-bundle-launch.tgz`.

## 2026-12-23: Facebook Groups removed (theme 1.5.2, plugin 1.7.1)
- The groups row and its settings are gone. The Facebook page is the only community link, and the QA script now fails on a Groups link.
- Notes: Gumroad is verified; the payout confirmation and the product URL are still open. No buy button until both are in.
- Backup: `db-before-groups-removal.sql.gz`, `theme-plugins-before-groups-removal.tgz`, `wp-content-before-groups-removal.tgz`.

## 2026-12-23: Shop polish (theme 1.5.1)
- The ten gear picks have new studio-style pictures, drawn by us (`content/products/studio.js`), in place of dog photos with a corner badge. Amazon's own images need Creators API access, see `docs/LAUNCH_READINESS_2027.md`.
- "Not sure which one you need?" is a full-width band under the product grid. A single card left in the last row now fills the row.
- Shorter Amazon disclosure on shop, gear and product pages. Feeding section header shows a German Shepherd.
- Backup: `db-before-shop-polish.sql.gz`, `theme-plugins-before-shop-polish.tgz`.

## 2026-12-23: Gear and shop upgrade, Facebook groups, Gumroad notes, Auto-QA (theme 1.5.0, plugin 1.7.0)
- Gear and shop: 4:3 pictures (licensed dog photo plus a drawing of the product, `content/products/scenes.js`), a "Best for" tag and a "Before you buy" note on every gear pick. Both texts can be edited on the product screen. /gear/ (Gear Guides) now lists the ten picks under the articles. Shop and shop sections have a photo header and the Amazon disclosure at the top.
- The Shepherd Club: the Facebook page stays the main button. A second row names the two groups; paste their addresses under Settings to switch the links on.
- Gumroad is the planned checkout for guides. The bundle no longer falls back to the Shopify product page: with no address under Settings > Bundle product page, nothing is on sale. Bundle, privacy, cookie, terms and refund pages updated.
- `docs/ARTICLE_AUTO_QA.md` and `tools/article-qa.js`: checks to run before any article, gear review or magazine issue is finished.
- Our own test visits before this date were counted as affiliate clicks. They no longer are.
- Backup: `db-before-gear-upgrade.sql.gz`, `theme-plugins-before-gear-upgrade.tgz`, `wp-content-before-gear-upgrade.tgz`.

## 2026-12-23: Phone cover story, media kit PDF, refund terms (theme 1.4.1, plugin 1.6.1)
- Phone cover story (768 px and narrower): button and whole dog fit in the first screen. The hero now ends at about 624 px instead of 909 px on a 412 px phone. Cause: `.hero .hero__art` and `.hero__copy` in `main.css` had no height limit on phones. The new rules are the last hero block in that file.
- Media kit PDF: `content/pdf/media-kit.pdf`, download on /advertise/#media-kit. Verified facts only.
- Refund policy: 30 days for paid guides once checkout opens, separate terms for downloaded and free guides.

## 2026-12-23: Business model completed (theme 1.4.0, plugin 1.6.0)
- Academy: courses with lessons (admin menu Academy). A course can be free, for Club members, or for buyers of one product. First course: Puppy Foundations, free, seven lessons, no account. Progress stays in the reader's browser.
- Shepherd Club: membership until a date, sold as passes for a number of days ("Shepherd Club days" on a product). Paid orders add the days, refunds take them back. Two draft passes without a price wait under Products. Articles can be limited to members. The public page shows the waitlist until a pass is on sale. No automatic renewal.
- Affiliate: a link named like `slow-feeder-chewy` adds a second shop button (Chewy, Petco, PetSmart, Walmart, Amazon UK, Canada, Australia). The Links screen shows the program, clicks this month and last month.
- Homepage texts can be edited under Appearance > Customize > Shepherd Universe > Homepage texts. The design didn't change.
- Shepherd Universe > Overview shows the status of all six income streams.
- New: /refund-policy/, a full German Shepherd guide, longer profiles for the nine other breeds, and seven articles (harness comparison, food puzzle comparison, crate training, potty training, socialization, home grooming, older Shepherds).
- Kit tags for the Academy and Club waitlists. Redirects for guessed addresses and for the empty categories of the first site version. Shop categories Apparel and Accessories, hidden until they hold a product.

## 2026-12-23: Insurance guide, puppy calculator, story form, media kit (theme 1.3.0, plugin 1.5.0)
- /best-pet-insurance-for-german-shepherds/: what the breed goes to the vet for, Fetch, Pets Best and Lemonade compared from their own websites (checked December 23, 2026), seven questions, and a disclosure. No prices. Facts live in `inc/insurance.php`; recheck them and update the date every few months.
- Partner buttons: paste the affiliate URL under Shepherd Universe > Links (Fetch, Pets Best or Lemonade pet insurance). The button, its label and the disclosure change by themselves. Until then the button opens the checklist on the page.
- /puppy-weight-calculator/: adult weight range and growth line from age, weight and sex, 12 weeks to 2 years. Curves read from Figure 11 of Salt et al. 2017 (PLOS ONE, CC BY 4.0), `inc/weight.php`.
- /dog-of-the-week/: Shepherd of the Week, with a shorter three-step form and a country list. Same address, same inbox.
- /advertise/#media-kit: facts and a request form. Upload the PDF, paste its URL under Settings > Free downloads > Media kit PDF URL, and a download button appears.
- Both new pages are in the Guides menu, the footer and /guides/. The homepage keeps its sections.

## 2026-12-23: Media and advertising platform (theme 1.2.0, plugin 1.4.0)
- Photos: eight pictures had been cut down before upload; the whole originals are back. Cards, heroes and breed tiles use one 4:3 frame, article photos show uncut, and nothing zooms on hover.
- Ad slots: homepage billboard, section billboard, homepage feed, middle of articles, end of articles, and a sticky sidebar on desktop. Empty slots say "Your Brand Here". Fill one under Shepherd Universe > Ads > Add ad (card, or a finished banner shown uncut). Choose what an empty slot shows under Shepherd Universe > Settings.
- Articles with an emergency warning carry no ad in the middle of the text.
- /advertise/ is a media portal: five formats, a billboard preview, specifications, rules and a request form that goes to info@shepherduniverse.com.
- Homepage: Rescue, Sports and Lifestyle share one section. Copy rewritten across the main pages. Shorter on phones.
- The ten /go/ gear links open the approved Amazon products instead of searches.

## 2026-12-23: Visitor check before the Facebook announcement (theme 1.1.1)
- Facebook: the site links to https://www.facebook.com/ShepherdUniverseOfficial in the header (desktop), phone menu, footer, homepage story section, The Shepherd Club, Reset and Contact. One setting controls the theme links: Shepherd Universe > Settings > Facebook URL.
- Homepage: a line at the top says what the site is. Buttons for the guide bundle say it isn't on sale yet.
- Sports guides no longer carry the "No vet has reviewed this article" line. Health, nutrition and puppy guides keep it.
- Privacy policy names the regulators in Canada and Australia. The affiliate page tells UK, Canadian and Australian readers what to do.
- Link previews on Facebook: every page now has a 1200 × 630 JPEG with the dog's head in view (`inc/share-image.php`, files in uploads/share/). Before, they were WebP files labeled as JPEG.
- Kit test 6 reached the Hostinger inbox with SPF, DKIM and DMARC passing. The December 30 newsletter is still a draft.

## 2026-12-23: Final design and content check
- Photo framing: every photo has a head box in the theme (`inc/focus.php`), so ears and faces stay in view at any crop. Cards and heroes now load the whole photo instead of a copy already cut around its middle. New photos: Media Library > Head position.
- Phones: text no longer covers the dog on the wellness lead card and the quiz banner.
- Ads: the empty billboard and article card now say “Sponsor Shepherd Universe / Your brand here” and link to /advertise/. Change either under Shepherd Universe > Settings.
- The sitemap lists the short address of the two gear guides.
- Kit test 5: SPF, DKIM and DMARC pass, but Hostinger still files it as spam. The December 30 newsletter stays a draft until it reaches the inbox.
- Three unfinished duplicate pages under /about/ (contact, editorial policy, affiliate disclosure) are drafts and redirect to the finished pages. /partnerships/, /sponsor/, /gear/, /privacy/ and /newsletter/ redirect too.

## 2026-12-23: Amazon Associates connected
- The US tracking ID is saved in Shepherd Universe > Settings and added to every /go/ link to amazon.com. Links and articles did not need editing.
- The affiliate disclosure page carries Amazon's required statement. UK, Canada and Australia need their own IDs.

## 2026-12-23: Kit connected
- Sign-ups go to Kit and get a tag for what they asked for (Weekly email, Free guide, 30-Day Reset, Quiz, waitlists). Any that fail are retried every hour for two days. The key is stored in Shepherd Universe > Settings, never in this repository.
- The seven 30-Day Reset emails (January 11 to February 9) and the weekly emails live in `content/emails.md`. `tools/kit-emails.py` puts them into Kit as broadcasts, because Kit's free plan has no sequences.
- The privacy policy names Kit.
- Kit forms are not used: adding someone to one sends Kit's own confirmation email.
- Before the first send: verify shepherduniverse.com in Kit (Settings > Email > Verified Sending Domains). Until then Kit email fails DMARC alignment and a test landed in spam.

## 2026-12-23: Site opened to the public
The owner approved opening. Maintenance mode is off. The Shopify store password stays on.
- All four homepage Reels are drafts until their rights are confirmed (Shepherd Universe > Reels). The Reels section returns when one is published.
- To close the site again: Hostinger > Tools > Maintenance mode > on.

## 2026-12-23: Ads, Sports and Guides (plugin 1.2.0)
Site stays in maintenance mode.
- Ads: homepage billboard, homepage sponsored card and article card. Labeled “Sponsored” or “Partner”, with start and end dates and a click count. No tracking code, no pop-ups. Empty places show our own promo or nothing.
- `/advertise/`: placements, ad rules and a request form. Each request is emailed to info@ and saved as a draft ad.
- New Sports section with three guides, a Guides page, and a shorter menu: Shepherds, Guides, Sports, Lifestyle, Stories, Gear.
- Copy polish across homepage, footer, partner, about, story and policy pages. Teasers end on a full sentence.
- Phones: larger tap areas, no stray dots in date lines, better photo crops, Escape closes menus.

### Running an ad
1. Shepherd Universe > Ads: open the draft made by the request, or press Add ad.
2. Check the placement, label, text, link, image and dates. Agree on price and rights in writing first.
3. Press Publish. It shows between the two dates, then our own promo returns.
4. Two ads in one place: the lowest Order number shows first.
5. Settings > “Ads: what an empty placement shows” picks the promo, or nothing.

## 2026-12-23: info@ mailbox and Owner Care Guide review (plugin 1.1.2)
Site stays in maintenance mode.
- All site email is sent from info@shepherduniverse.com through the Hostinger Mail API; form messages, WordPress and WooCommerce notices go there. Address shown on Contact, Privacy, Terms and in the footer.
- Owner Care Guides: sources on all 13, softer puppy sleep figure, matching brushing advice, metric sizes, US wording, corrected road-trip caption, tappable poison line numbers.
- Free guide PDF: clearer disclaimer, sources, poison line numbers, better photo crops.
- Phones: product drawings no longer cropped; no stray dot under author names; no comment box when visitors can't comment.

## 2026-12-22: Launch checks (plugin 1.1.1)
Site stays in maintenance mode.
- The gear store is now ShepherdGear (dooglike.myshopify.com) everywhere. The old store was deleted.
- Health articles: corrected puppy exercise (no “five minutes per month” rule), heatstroke first aid (cool first, then travel), raised bowls, poison line hours. Source lists on 11 articles. “Owner Care Guide, not a substitute for veterinary advice” note on Wellness, Nutrition, Puppies and every sourced article.
- American spelling throughout, metric sizes next to pounds and inches, shorter lines in articles on desktop.
- Emails can go through a mailbox on the domain (login in wp-config.php).
- Image and video rights audit: `docs/MEDIA_RIGHTS_AUDIT.md`.

## 2026-12-22: Warm redesign (theme 1.1.0, plugin 1.1.0)
Safety branch: `backup/before-warm-redesign`. Site stays in maintenance mode.
### Added
- Cream, espresso, amber and olive design with Fredoka and Nunito Sans, on every page type, the PDFs and their covers.
- Homepage: hero story button, topic tiles, Reels, Puppies, Rescue, Recommended Gear & Tools ($27 bundle, gear store, launch waitlist), Editorial Standards & About band.
- Puppies and Rescue hubs with 5 new articles; Photo Credits page; Reels editor in the admin.
- Story form: video clip (up to 50 MB) or link, and a usage-rights checkbox.
- Store check every hour: checkout and store buttons appear only when those shops answer.
### Removed
- Shepherd Soul link, header social icons, Shop menu tab, "Vet-checked", follower counts, Gumroad wording, all placeholder strings.

## 2026-12-12: Editorial pass 2, de-templating (theme 0.6.0), awaiting owner review
Not deployed. Maintenance mode and WooCommerce "coming soon" stay on; auto-deploy stays off.
### Changed
- Removed generated-template tells across the theme and the plugin's front-end output: eyebrow labels above headings, all-caps labels/nav/buttons, "→" on links, middle-dot meta, decorative 01/02 numbering, italic accent words in headlines, gold side bars, decorative section rules, and hover zoom or lift on cards. Details and reasoning: `REDESIGN_EDITORIAL_2026.md` §10.
- Section headings now name their section and carry a short plain dek.
- Living with dogs shows a CC0 photograph in each pillar until it has stories.
- The featured film block requests the full-size still (`sizes="100vw"`).
### Added
- One designed moment: in Shepherd Universe Films the featured still opens from the text column to the screen edges as it scrolls in (CSS only; skipped with reduced motion or without browser support).
- 8 PHP checks guarding the above.
### Deploy note
- Clear the theme pattern cache after deploying (patterns changed).

## 2026-12-11: Premium Editorial Magazine redesign (theme 0.6.0, shepherd-core 0.6.0), awaiting owner review
Not deployed. Production is unchanged: maintenance mode and WooCommerce "coming soon" stay on, and auto-deploy stays off.
### Changed
- **Design system**: charcoal `#171918`, ivory `#F3EFE6`, muted gold `#B8A47A` (dark surfaces only) with gold-ink `#6B5B33` for gold text on light, and white. Cormorant Garamond headlines and DM Sans body, both self-hosted under OFL. Square buttons, hairline rules, mixed light and dark bands. Existing palette slugs are kept, so content is unaffected.
- **Header**: ivory masthead with a centred serif wordmark and the line "The magazine for life with dogs", search, Log in / Join, and an uppercase section row. The mobile drawer is ivory with a serif section hierarchy. Partnerships moved from the main nav to the footer.
- **Footer**: serif wordmark masthead plus four columns (Read, Explore, Company, Legal) and the affiliate note.
- **Homepage**: rebuilt as ten editorial sections (`templates/front-page.html`), each a reusable pattern (`patterns/home-*.php`) backed by a server-rendered theme block (`inc/editorial.php`). No story repeats on the page, and empty sections are not rendered.
- **Archives and articles** inherit the new type and colour. Archives open with a full-width lead story; articles use a centred serif header, a 680px measure, a drop cap and editorial pull quotes.
### Added
- **Newsletter** (`src/Newsletter.php`): working signup stored as private `su_subscriber` posts (unconfirmed). Protections: nonce, honeypot, signed time trap, hashed rate limit, required consent. Included in privacy export and erase. No email is sent; choosing a provider is an owner decision.
- `shepherd/newsletter-form` block. The newsletter module is now active without Fluent Forms.
### Fixed during the redesign
- The cover band overflowed by 40px at desktop widths.
- The Long Read could repeat the cover story or be used up by The Latest; it is now reserved first.
- Focus outlines on dark bands now use gold, so they stay visible.
### Author photos (no Gravatar)
- Every avatar is now served from the site (`src/Avatars.php`): an author photo chosen from the Media Library on the profile screen, else the Shepherd Universe monogram. No request goes to gravatar.com.
- Turned off Rank Math's SEO box on user profiles. Its script blocked every profile from being saved. Author pages stay `noindex`.
### Deploy note
- On production, set Rank Math `author_add_meta_box` to off (in Rank Math's Titles & Meta settings, Authors section: the option that adds SEO controls to user profiles), or profiles cannot be saved.
- Clear WordPress's theme pattern cache after deploying (see `REDESIGN_EDITORIAL_2026.md` §5).

## 2026-12-11: Editorial Noir redesign + platform modules (shepherd-core 0.5.0, theme 0.5.0)
Approved by the owner: the design switch, new categories, breeds, shop features, the redesigned homepage, Shepherd Universe Films and the remaining phases. The brief arrived cut off partway through Phase 9 ("Advanced Training"), so **Phase 9 onwards (Academy, Directory, Partnerships, SEO and launch readiness) was inferred** from the earlier phases and the site's existing divisions. Please confirm or correct this scope.
### Changed
- **Palette "Editorial Noir"**: espresso black `#141210`, charcoal `#2E2A25`, warm cream `#F3EDE2`, page `#FAF7F1`, muted gold `#C2A162` (accents only), `#7A5A26` for gold text on light backgrounds, white. The old slugs are kept, so content keeps working. Contrast pairs checked (all ≥ 4.5:1 for text).
- **Hero**: "Life With Dogs. Stories Worth Sharing." plus the approved supporting line, German Shepherd photography, and the CTAs "Explore Stories" and "Discover Products". The division strip now has 7 items, including Films and Partnerships.
- **Homepage order**: hero → filter bar → featured story + Trending → latest articles → German Shepherd Universe → Breed Universe → Films → featured products → community → dog profiles → Academy → Directory → Partnerships → newsletter.
- **Header**: Magazine, Films, Breeds, Shop, Community, Academy, Directory, Partnerships, About (submenus). **Footer**: adds Films and the Breed Universe hub.
### Added
- **Magazine categories** (12 in the nav): German Shepherds, Training, Behaviour, Health, Nutrition, Puppies, Senior Dogs added. Existing categories and article URLs are unchanged (verified).
- **Trending** (`src/Trending.php`): a cookieless view beacon (`POST /wp-json/shepherd/v1/view/<id>`, 30-minute salted dedupe, bots ignored). The panel shows "Most read" only once at least 3 stories have 5 or more views in 14 days. Until then it honestly shows "Editors' picks".
- **Breed Universe** (`src/Breeds.php`): 10 breed profiles (GSD, Golden, Labrador, French Bulldog, Goldendoodle, Border Collie, Rottweiler, Husky, Beagle, Dachshund). Each covers overview, history, temperament, exercise, grooming, training, general health (with a vet disclaimer), lifestyle and sources (AKC, OFA, The Kennel Club; links checked). There is a facts strip, on-page navigation and a `/breeds/` hub. New breeds are added as terms with fields, with no code changes.
- **Shepherd Universe Films** (`src/Films.php`): `su_film` (`/films/`), with categories (7) and playlists. Supported sources are YouTube (privacy-enhanced embeds) and Vimeo (`dnt=1`) only, using a click-to-load player with a consent line. A film without a video shows "In production"; **there are no fake players**. Also feature, grid, chips and related films.
- **Shop features** (`src/Affiliate.php`): pros, cons and recommended dog sizes on product pages, plus comparison tables on category and problem pages. Tracked affiliate links go through `/go/<id>/` (302, noindex, bot-filtered click counts, disallowed in robots.txt); demo or invalid products go to the shop. External prices appear only with an editor's "price checked" date. New Training Equipment category.
- **Academy** (`src/Academy.php`): `su_course` (`/academy/courses/`), with topics (7), level, length, lessons, outcomes and outline. Statuses are In development / Waitlist / Open. All 7 sample courses are "In development", with **no enrolment or payment**.
- **Directory** (`src/Directory.php`): `su_listing`, with services (7) and countries US, UK, CA and AU. Server-side search by service, country and keyword. Sample listings are labelled "Sample listing: not a real business" and show no website link. Only staff can set "Verified", never on samples.
- **Partnerships** (`src/Partnerships.php`): a working enquiry form stored as private `su_enquiry` posts. Protections: nonce, honeypot, signed time trap, rate limit of 5 per hour per hashed IP, and required consent. It is included in personal-data export and erase. **No email is sent.**
- **SEO guard** (`src/Seo.php`): sample films, courses and listings are `noindex` and left out of the Rank Math sitemaps. Sitemaps are enabled for the new types.
### Fixed
- Film category and playlist URLs returned 404 because the post type's attachment rule shadowed them. Taxonomies are now registered first.
- Old warm-palette colours (`rgba(242,193,78…)`, `rgba(26,20,9…)`) left in CSS have been replaced.
- Copy that over-promised was rewritten: "Your dashboard keeps your place" (no dashboard exists) and "responsible breeders" in the directory (there is no breeder category).
### Tests
- **533 browser checks** (Playwright + axe-core, 3 viewports) and **189 PHP checks**, all passing on 2026-12-11.

## 2026-12-11: Magazine completion + template features in WordPress (shepherd-core 0.4.0)
### Added
- **Rank Math SEO 1.0.284** (free), installed locally and configured: titles and meta descriptions, Organization / WebSite / Article / BreadcrumbList / Person schema, XML sitemap (posts, pages, products, public dog profiles, categories, breeds, product categories). Disabled for privacy and cost: Instant Indexing (external IndexNow pings), Analytics connect, Content AI, AI Visibility, unused integrations; usage tracking off.
- **Editorial workflow** (`src/Editorial.php`): "Sources & references" box in the post editor; "Editorial checklist" sidebar (featured image + alt text, standfirst, category, sources, affiliate reminder when linking to the shop).
- **Saved articles** (`src/Saved.php`, `assets/saved.js`): save/unsave via authenticated REST (`/wp-json/shepherd/v1/saved/<id>`, nonce-protected), "Saved articles" page, capped at 500, included in WordPress personal-data export/erase.
- **Editors' Picks** numbered panel beside the featured story (tag `editors-pick`).
- **Magazine filter bar**: category chips (current highlighted) + search, on home, magazine hub, archives and search.
- **Problem-first gear**: `su_problem` taxonomy (`/shop/problem/<problem>/`), "Solves: …" eyebrow and "Good to know" caveat (`su_good_to_know`) on every product card and product page; "Shop by problem" chips.
### Fixed
- **Privacy:** the private demo dog appeared in Rank Math's sitemap (its direct queries bypass WordPress query filters). Now excluded via `rank_math/sitemap/entry`, with regression tests.
- The dog-visibility filter applied to WP-CLI, so the seed could not see the private dog and created a duplicate. It is now front-end only; duplicate removed.
### Tests
- 336 browser checks and 140 PHP checks passing.

## 2026-12-11: Kennel & Hearth re-skin (WordPress theme 0.4.0)
### Changed
- WordPress theme re-skinned to the US German Shepherd blueprint (`US_GSD_WEB_TEMPLATE_BLUEPRINT.md`): espresso / cocoa / terracotta / ribbon gold / cream palette (existing color slugs kept, values changed; new `warm` and `terracotta` tokens), warm white page background.
- Fonts: Poppins (headings), Inter (body), Oswald (labels and eyebrows), Lora italic (standfirsts and quotes), all self-hosted (OFL). Manrope, DM Sans and Source Serif 4 removed.
- Hero now uses "Every Look, Every Phase, Every Mile With Your German Shepherd." with "Explore Stories & Guides" and "Shop Top Picks".
### Fixed
- Wider Poppins headings caused 2–7 px horizontal overflow on Community, Join and Partners at phone and tablet widths: grid tracks now `minmax(0, 1fr)`, form fields `box-sizing: border-box`, post action buttons wrap.
### Tests
- 289 browser checks and 129 PHP checks passing after the re-skin.

## 2026-12-11: Static website template (`site-template/`)
- Standalone, responsive HTML/CSS/JS template (Home, feed, article, Gear & Guides) with all copy in `assets/js/content.js` and a single-file preview build. 93 browser and accessibility checks passing.

## 2026-12-11: Phase 3 (Website design & live preview)
### Added
- `docs/COMPETITOR_DESIGN_RESEARCH.md`: The Dodo homepage and article inspected by direct fetch and headless render. What to learn, what must differ, opportunities.
- Homepage rebuilt to the 16-part brief: cinematic hero "Every Dog Has a Story." with division strip, featured story, Universe Feed, Films concept (preview-only, planned series), Breed Universe, photo shop tiles, WooCommerce featured products, community stories, My Dog profiles, Academy, Directory finder, partnerships, newsletter.
- Header with full dropdown navigation per brief plus Join button; footer links updated.
- Division pages: Magazine hub, article (TOC, sources, share, related), Shop + category + product (gallery, "Why we picked it", size guide, related), Community, Dog profiles archive + profile, Breed hubs, Academy, Directory (working demo filters), Partnerships (inquiry preview), About, Join, Privacy stub.
- `shepherd-core` 0.3.0: `Store` (checkout lock, affiliate link attributes, demo buy notice, size-guide tab, mini-cart removal), `Dogs` (`su_dog` post type, typed meta, ownership, visibility, personality taxonomy), `Blocks` (breed grid/hero/items, dog facts/grid, related posts, share/save, demo notice, product retailer, TOC + sources), `Preview` (local preview bar), `/magazine/latest/` route. Roles v2 with dog capabilities.
- WooCommerce 11.3.2 installed locally (free); no payment gateway; reviews off; order attribution off.
- 37 CC0 photos via Openverse with credits (`docs/IMAGE_CREDITS.md`); 47 WebP crops (`tools/make-demo-assets.py`).
- Demo content (`tools/seed-local.php`): 8 sourced articles, 11 demo affiliate products, 8 breeds, 8 dog profiles (1 private), demo users, privacy stub.
- Static preview export tooling (`tools/export-static.py`, `tools/preview-assets/`).
- Docs: `BRAND_DESIGN_SYSTEM.md` (renamed and extended), `WEBSITE_SITEMAP.md` (renamed and updated), `PREVIEW_INSTRUCTIONS.md`, `IMAGE_CREDITS.md`; architecture, roadmap and test report updated.
### Fixed
- Cover block forced the hero content to half width; WordPress grid columns broke with custom gaps; inherited query ignored "exclude sticky"; two WCAG contrast and keyboard issues (see `TEST_REPORT.md`).
- Local WordPress could not reach WordPress.org (proxy, CA, and the 434 User-Agent rejection): handled in the local-only mu-plugin.
### Not done (needs owner approval)
- Private claude.ai preview link (publishing was blocked pending approval). A downloadable zip was provided instead.

## 2026-12-11: Phase 2 (Core design + local environment)
### Added
- Local environment (owner-approved): MariaDB 10.11 from Ubuntu packages, WP-CLI, WordPress 7.2 in `./wordpress/` (git-ignored).
- `tools/setup-local.sh` (idempotent install, `serve` mode), `tools/wp` wrapper, `tools/router.php`, `tools/seed-local.php` (create/remove sample content), `tools/make-placeholders.php`.
- `wp-config.php` generated to read `.env`; random local DB password and salts; admin password written only to the git-ignored `.local-credentials`.
- **shepherd-core 0.2.0**: module detection + checkout flag (off), 6 least-privilege roles with versioned sync, shared `su_breed` taxonomy (`/breeds/{breed}/`), seeded magazine categories and `trending` tag, section-visibility rules (`su-requires-*`, `su-auto-hide`, `su-preview-only`), magazine routing fix, uninstall that removes roles but never member data.
- **mu-plugin `su-env.php`**: blocks all outgoing email and adds `noindex` outside production.
- **shepherd-universe theme 0.2.0** (block theme): `theme.json` tokens, self-hosted Manrope / DM Sans / Source Serif 4 (OFL, licences included), header with responsive drawer, footer, 9 templates, 12 homepage section patterns in spec order, 4 card patterns (product, dog, directory, course), button styles, labelled placeholder images.
- Tests: `tests/e2e/run.mjs` (127 browser checks) and `tests/php/run-checks.php` (106 checks). All passing; see `TEST_REPORT.md`.
- Review screenshots in `design/screenshots/`.
### Fixed during the phase
- Article URLs 404'd because the category base and permalink prefix are both `magazine`; added a precise rewrite rule (feeds, pagination and embeds excluded).
- Font-size slugs `2xl`/`3xl` produced unusable CSS variables (`--2-xl`); renamed to `xxl`/`xxxl`.
- Gold focus ring failed 3:1 against white; focus is now navy on light surfaces and gold on dark.
### Decisions
- Heading font: Manrope (default; Poppins still possible).
- "Trending" is editor-curated (articles tagged `trending`), not based on view counts we don't have.
- Homepage sections for unbuilt divisions are hidden on non-local sites; a local-only design preview shows them with labelled sample cards.

## 2026-12-11: Phase 0 & 1
### Added
- Project audit (`docs/AUDIT_REPORT.md`).
- Planning docs: PROJECT_PLAN, SITEMAP, TECHNICAL_ARCHITECTURE, DATABASE_SCHEMA, DESIGN_SYSTEM, PLUGIN_PLAN, SECURITY_PLAN, DEVELOPMENT_ROADMAP, TEST_REPORT, DEPLOYMENT_GUIDE.
- Repo skeleton, `.gitignore`, `.env.example` (placeholders only), local git repository (no remote).
### Decisions
- Custom block theme + single custom plugin (`shepherd-core`); no page builder.
- Pods and the separate Two Factor plugin not used (overlap with custom code / Wordfence 2FA).
- MySQL/MariaDB, not SQLite, for local development.
- Checkout disabled; WooCommerce External/Affiliate products only.

## 0.6.1 (theme) + production content importer — 2026-12-18
- **Navigation** follows the owner's structure: Stories, Breeds, Training, Wellness, Lifestyle, Shop, Academy, Club, About. Each has a dropdown; Films sits under Stories and the Pet Directory under Club. Shop sub-links use the 8 new store categories.
- **Article callout styles** (`.su-callout`, `-tip`, `-vet`, `.su-disclaimer`) for paragraph blocks.
- **`tools/import-production.php`**: an idempotent WP-CLI importer, with a `dry-run` mode, for:
  - 20 articles as **Pending Review**, each with a featured image, alt text, CC0 credit caption, one category, Rank Math title and description, verified "Sources & references", and an educational disclaimer on health posts;
  - 10 breed profiles, including a new Belgian Malinois profile (no photo yet);
  - 8 WooCommerce product categories.

  It never overwrites existing content or deletes anything.
- **`tools/build-production-content.js`** builds `tools/data/articles.json` from `client-preview/content.js`. Every reference link was checked on 2026-12-18 (HTTP 200, matching title).
- Breed data moved to `tools/data/breeds.php`, shared by the local seed and the production importer.
- **`docs/BUSINESS_RESEARCH_BD.md`**: payment gateway, affiliate and supplier research for a Bangladesh-based operator.
- Tests: PHP 243/243 · browser 574/574 (the e2e nav check now looks for "Stories").
