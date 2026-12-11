# Improvement brief: Phase 1 technical audit

**Date:** 2026-12-11
**Scope:** The "Master Development & Improvement Prompt", checked against the project as it stands at commit `82a9a0b`. I read the project and changed nothing.

## 1. The live domain

| Check | Result |
|---|---|
| `https://shepherduniverse.com` and `www.` | **Do not load.** |
| Public DNS (Google resolver, A and NS records) | **NXDOMAIN.** The .com registry says the name does not exist. |

There is no live site to inspect or improve. The domain may have expired, still be in registration, or be spelled differently at the registrar. The owner should check this at their registrar. I have made no DNS or registrar changes.

**Consequence:** "the existing website" is the local WordPress build in this project. A working public site also needs hosting and a working domain, and both need the owner's approval.

## 2. Stack and architecture

| Layer | What exists |
|---|---|
| CMS | WordPress 7.2, PHP 8.3, MariaDB 10.11. Local only, in a temporary cloud container. |
| Theme | Custom block theme `shepherd-universe` 0.4.0: `theme.json` design tokens, 23 templates, about 30 patterns. |
| Plugin | Custom `shepherd-core` 0.4.0. Modules: roles, taxonomies, section visibility, magazine routes, store, dog profiles, blocks, editorial, saved articles and preview. |
| Commerce | WooCommerce 11.3.2, set up for external (affiliate) products only. Checkout is locked and no payment gateways are installed. |
| SEO | Rank Math 1.0.284, configured locally. `noindex` is set on purpose for the local site. |
| Tests | 140 PHP checks and 336 browser checks (19 pages × 3 screen widths, plus axe accessibility scans). All passed at the last run. |
| Source control | Local git only. **Not pushed anywhere yet. Work will be lost if the container is reclaimed.** |
| Separate static template | `site-template/`: a standalone HTML/CSS/JS story template. It does not connect to WordPress. |

## 3. Real or demonstration

| Feature | Status |
|---|---|
| Article publishing, categories, search, related posts, table of contents, sources box, reading time (WordPress counts the words in the actual content), share links, SEO URLs `/magazine/{category}/{slug}/` | **Real** |
| Saved articles (logged-in members) | **Real** (REST API, privacy export and erase) |
| Dog profiles with public, members-only and private visibility | **Real** (private profiles return 404 and are left out of sitemaps) |
| Breed taxonomy pages | **Real**, but each has only a short description |
| Shop: categories, problem-first browsing, product pages, size guides | **Real** structure. **All 11 products are labelled demo items** with no retailer or price. |
| Films section | **Demo only.** It is hidden outside the preview and has no videos. |
| Academy, directory, partnerships | **Demo pages.** Course and listing cards are sample content. No LMS, directory plugin or forms yet. |
| Community: registration, groups, comments, moderation | **Not built.** BuddyPress is planned and not installed. |
| Newsletter | **Not connected.** No email provider has been chosen. |
| Email sending | Turned off locally on purpose. No SMTP provider yet. |

## 4. The new brief compared with the build

| Brief | Gap |
|---|---|
| Phase 2 palette: charcoal/black, cream, muted gold, white | The current theme uses "Kennel & Hearth": espresso, terracotta, gold and cream. **Changing direction is the owner's decision.** It is cheap to do because the colours live in `theme.json`. |
| Phase 3 headline: "Life With Dogs. Stories Worth Sharing." | Current hero: "Every Look, Every Phase, Every Mile With Your German Shepherd." **Owner's decision.** |
| Phase 3: 14 home sections | Most exist. Missing: a German Shepherd Universe band, and a real Trending section (see below). |
| Phase 4: 12 magazine categories | 8 exist. Missing: German Shepherds, Dog Training, Dog Behaviour, Dog Health, Nutrition, Puppies and Senior Dogs. "Dog Facts" and "Dog Owner Stories" are not in the new list. |
| Phase 4: trending stories | There is no view data. A genuine "trending" list needs a privacy-friendly view counter, or should be labelled "Editors' picks". |
| Phase 4: author profiles | Only an "Editorial team" user exists. Real author bios need real people. I won't invent experts. |
| Phase 5: films | Needs a video post type with playlists and categories, using YouTube or Vimeo embeds. **The owner must supply real videos.** Videos without a source will not show a player. |
| Phase 6: 10 breeds with full sections | 8 exist. Missing: Goldendoodle (a crossbreed, which major kennel clubs do not recognise as a breed) and Rottweiler. Each breed needs structured sections: history, temperament, exercise, grooming, training, health and lifestyle. |
| Phase 7: shop | Missing: a Training Equipment category; pros and cons, comparisons and buying-guide fields; trackable affiliate links (a `/go/` redirect with a click count). Real products and prices need the owner's affiliate accounts. |
| Phase 8: community | Needs BuddyPress, SMTP email, anti-spam (for example Cloudflare Turnstile, which needs an account) and moderation roles. I can build and test all of it locally. Real accounts only become possible once the site is hosted. |
| Phases 9 onwards | **The brief was cut off mid-way through Phase 9 ("Advanced Training").** The rest is needed before I plan those phases. |

## 5. Blockers that need the owner

1. **Repository:** the name of a private GitHub repository, so the work is saved.
2. **Domain:** the domain does not resolve. Check it at the registrar.
3. **Design direction:** keep Kennel & Hearth, or switch to the charcoal, cream and gold palette and the new headline.
4. **The rest of the brief:** Phase 9 onwards.
5. **Later, paid or external:** hosting, an SMTP provider, affiliate accounts, an anti-spam account, a video channel and original photography. None of these will be set up without explicit approval.
