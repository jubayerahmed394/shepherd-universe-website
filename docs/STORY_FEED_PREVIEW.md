# Story-feed client preview (German Shepherd only)

Date: 2026-12-12. Status: built for owner and client review. Not deployed; the WordPress site and production are unchanged.

## 1. Diagnostic: what changes from the previous build, and why

The owner asked for a high-energy, story-first media feed in the spirit of large pet-story publishers, focused 100% on German Shepherds for US owners, with all content in one data file. The previous build (`shepherd-universe-editorial-preview.zip`, theme 0.6.0) was audited against that goal.

| Area | Previous build | Problem for the new goal | Change |
|---|---|---|---|
| Breed focus | Media library mixed 7 German Shepherd photos with Frenchie, Beagle, Dachshund, Goldendoodle, Rottweiler, Collie, Husky, Pug, Chihuahua, Westie, Dalmatian and Lab photos. Breed Universe listed 9 breeds. | Showcase slots often showed other breeds. | **29 German Shepherd–only CC0 photos** (7 from the existing set plus 22 new from Openverse, each checked by eye for breed, watermarks and identifiable faces). No other breed appears anywhere. |
| Tone and layout (`editorial.css`) | Serif-led, quiet "print magazine": Cormorant headlines, hairlines, long decks, generous whitespace. | Reads slow and formal; not scannable. | Bold DM Sans 800 headlines, curiosity-driven titles, a story card grid, topic pills, read-time badges and soft category colours. Cormorant is kept only for the wordmark, for brand continuity. |
| Routes | `/magazine/`, `/films/`, `/breeds/`, `/shop/product/...`, `/shop/problem/...`, `/academy/`, `/directory/`, `/community/` (WordPress, 125 exported pages). | Directory and catalogue feel; the shop reads as a store dump. | Six focused views: Stories (filterable), Films, Care & Training Guides, Community Dogs, Gear & Playbooks, and a full-screen reader. Shop, Academy, Directory and Breed Universe are left out of this preview. |
| Gear | WooCommerce product grid and "shop by problem". | Catalogue, not editorial. | "Gear That Works": product *types* with why each one suits a Shepherd and what to look for, each linked to a story. Plus three Playbooks (reading lists). No brands, prices or ratings. |
| Content source | WordPress database and block patterns spread across `templates/`, `patterns/` and `inc/editorial.php`. | Hard to edit for a pitch; not portable. | One file, `client-preview/content.js`, holds all copy, topics, stories, guides, films, community examples, gear, playbooks and the photo registry. |
| Build | `tools/export-static.py` crawls WordPress (needs the local stack). | Heavy to rebuild for a client demo. | Plain HTML, CSS and JS that open from disk. `tools/build-client-preview.py` validates content and zips it. |

`theme.css`, `editorial.css` and the WordPress routes are **not modified or deleted**. The preview lives alongside them in `client-preview/`, so either direction can go forward after review.

## 2. What was built

- `client-preview/index.html`, `assets/app.js` (hash router and renderers), `assets/styles.css`, `content.js`, `media/` (58 WebP files: 1600px and 720px per photo), `media/credits.json`.
- **Home:** lead story with Editors' picks; the Shepherd feed with topic pills (All Stories, Puppy & Land Shark, Loyalty & Love, Training & Brain Games, Health & Care, Gear That Works); Films band (all marked "Coming soon"); Care & Training Guides; Community Dogs (all marked "Example profile"); Gear That Works; Join the Pack; compact footer.
- **Reader view** for stories and guides: breadcrumb, headline, dek, byline, read time, hero photo, body blocks (numbered steps only for real sequences, "Good to know" and "When to call your vet" notes, in-story photos), a related gear note, a health disclaimer and "Keep reading".
- **Content:** 14 stories and 6 guides in US English about real German Shepherd behaviour and care: the velcro dog, the land-shark phase, ear timelines, vocal "talking", coat blowing, brain games, the 3-3-3 rescue rule of thumb, herding, heat safety, chew safety, hip health, harnesses, jobs for bored dogs, the first night home, bloat (GDV) warning signs, crate training, loose-leash walking, recall, double-coat grooming and the first week. Claims are general and hedged, with no statistics, and health pieces point to a vet.

## 3. Checks run (local Chromium, opened from `file://`)

- 12 routes × 3 widths (1440, 834, 390): exactly one h1, no broken images, no horizontal overflow, no empty links, no console errors. **Passed.**
- Interactions: the topic filter shows only that topic; cards open the reader; form validation (bad email, missing consent, success message); mobile menu opens, and Esc closes it. **Passed.**
- axe-core (WCAG 2.0/2.1/2.2 A and AA) on 9 views × 2 widths: **0 violations.**
- Fonts load over `file://` (a font preload that browsers block on `file://` was removed).
- `tools/build-client-preview.py`: content check OK, zip 5.4 MB.

## 4. Limits and owner decisions

- **Photo resolution.** The Openverse full-size endpoint returns at most 1024px for most images, so heroes are about 1024–1600px wide. The client's own photography (at least 2000px) will look sharper. See `client-preview/README.md` to swap.
- **Photo licences.** All are CC0 according to Openverse and the hosting platform; this was not verified with each photographer. Two working-dog photos include a handler. Before a public launch, check that no recognizable person appears without consent, or swap those photos.
- **Newsletter.** The form is a front-end demo and stores nothing. The WordPress site already has a working, consent-based signup (`shepherd-core/src/Newsletter.php`).
- **Next step if approved.** Port this design into the WordPress theme: a new front-page template, category pills mapped to WordPress categories, and stories imported as posts, keeping WooCommerce, SEO and the existing safeguards. Not started.

## 5. Interaction pass (2026-12-12)

- **Media audit.** Every MEDIA key has both sizes, alt text and a credit; there are no orphan files. One registered photo (`fenceSmile`) was unused and two hero photos were shared by two articles each; the talking story now uses `fenceSmile` and hip health uses `profileField`. The build script now reports orphans, unused keys and shared heroes on every run.
- **Accurate responsive images.** The build reads each WebP header and writes the real sizes into `media/credits.js` (`SU_MEDIA_SIZES`). `srcset` now uses true widths (several "full" files are 768 or 1024px, not 1600), and every image carries width and height to prevent layout shift. In-story photos use a fixed 3:2 crop.
- **New controls.** A Save bookmark on every card and in the reader (localStorage, Saved view at `#/saved`, header count); Copy link with "Link copied" feedback plus the system Share sheet where available; Up next (the next item in the same list, wrapping); gear for each story; topic pills with counts, a result line with a reset link, and an empty state; and a dismissible US Shepherd Starter Checklist strip with its own page (`#/checklist`, ticks saved on the device).
- **Gear & Guides.** Each gear note now runs: the problem, why it helps, what to look for, and the guide or story that shows how.
- **Copy.** Three guide headlines rewritten for cadence: "Crate Training Without the Tears (Theirs or Yours)", "Loose-Leash Walking: How to End the Sled-Dog Drag", and "Your Shepherd Puppy's First Week: The Five Things That Matter".
- **Checks run.** 14 routes at 1440, 834 and 390px passed (one h1, no broken images, no overflow, no dead links, no console errors). 28 interaction assertions passed (filter and reset, save and persistence, the saved empty state, copy to clipboard and its feedback, next and wrap, related gear, the gear flow, checklist persistence and reset, the strip form and dismiss, srcset). axe found 0 WCAG A/AA violations across 11 views at 2 widths.

## 6. Pre-publish review

See `docs/PREPUBLISH_REVIEW.md` for the US audience audit, the launch checklist and the copy revisions.
