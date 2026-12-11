# Preview Instructions

The preview is the real WordPress site (theme, `shepherd-core` plugin, WooCommerce) running on demonstration content. Nothing is deployed and no hosting has been bought.

## What you can open

| Option | Status | How |
|---|---|---|
| A. Download and open on your computer | ✅ Available | Unzip `shepherd-universe-preview.zip` (sent in chat) and open `index.html` in Chrome, Edge, Safari or Firefox. All pages link to each other. |
| B. Private preview link on claude.ai (artifact visible only to you) | ⏸ Needs your approval | Static export published as a private Claude artifact. Blocked pending your OK. |
| C. Local WordPress on your own computer (full site, admin included) | Optional | Install [LocalWP](https://localwp.com) (free), create a site, copy `wp-content/themes/shepherd-universe`, `wp-content/plugins/shepherd-core`, `wp-content/mu-plugins` into it, install WooCommerce, then run `tools/seed-local.php` with WP-CLI. |
| D. Public temporary link | ❌ Not done | Would require external hosting or a tunnel service. Needs your explicit approval first. |

The development server inside the build environment runs at `http://localhost:8080`, but that address exists only inside the cloud build container: it will not open on your device.

## Pages to review

| Page | Path in the export | What to look at |
|---|---|---|
| Homepage | `index.html` | Hero, featured story, Universe Feed, Films concept, Breed Universe, shop, community, dog profiles, academy, directory, partnerships, newsletter |
| Dog Magazine | `magazine/index.html` | Lead story, category chips, latest stories |
| Article | `magazine/breed-guides/the-german-shepherd-explained-…/index.html` | Table of contents, pull quote, sources, share, author box, related stories |
| Shop | `shop/index.html` | Category tiles, product grid, affiliate disclosure |
| Product | `shop/product/rope-tug-toy/index.html` | Gallery, "why we picked it", demo buy notice, tabs, size guide (harness, collar, coats), related products |
| Community | `community/index.html` | Feed, groups, discussions prototypes; real dog profiles |
| Dog profile | `community/dogs/nova/index.html` | Facts, personality, privacy label |
| Breed hub | `breeds/german-shepherd/index.html` | Breed hero, stories, dogs, gear |
| Academy | `academy/index.html` | Course layout by topic |
| Directory | `directory/index.html` | Finder with working demo filters (service, country, city) |
| Partnerships | `partners/index.html` | Opportunities, principles, media-kit stance, inquiry form preview |
| About / Join | `about/index.html`, `community/join/index.html` | Brand story, sign-up preview |

## How to read the preview

- **Gold bar at the top:** "Website preview, includes demonstration content and interface prototypes."
- **Demo / Example / Sample badges** mark content that is not real: demo products (no retailer link), demo dog profiles, example member stories, sample courses, demo directory listings.
- **"Interface prototype" notes** mark areas whose live features arrive in later phases (community posting, courses, directory submissions, forms).
- Articles are general, factual and sourced, but are still demonstration content to be reviewed before launch.

## What does not work in the static preview

Search, log in and registration, forms, comments, saving articles. These need the WordPress server. Links in the menu still go to the right pages.

## Regenerating the preview (developer)

```bash
tools/setup-local.sh serve                     # start WordPress locally
tools/wp eval-file tools/seed-local.php        # demo content (idempotent)
python3 tools/export-static.py preview-export  # static export + reviewed CSS subset
```
