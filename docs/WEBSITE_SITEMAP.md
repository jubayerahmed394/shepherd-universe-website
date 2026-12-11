# Website Sitemap & URL Architecture

All URLs are lowercase and hyphenated, and use the base prefixes below. "Implemented by" names the component that owns each route.

## Main navigation (implemented in `parts/header.html`)

| Menu | Submenu |
|---|---|
| Home | – |
| Dog Magazine | All stories · Latest Stories · Dog News · Breed Guides · Dog Facts · Dog Lifestyle · Product Reviews · Rescue & Adoption |
| Shop | All products · Walking Gear · Harnesses · Collars & Leashes · Toys & Play · Travel & Outdoor · Home & Comfort · Apparel |
| Community | Community Feed · Dog Profiles · Member Stories · Groups · Discussions |
| Dog Academy | All courses · Training · Behaviour · Puppy Guides · Care & Education |
| Pet Directory | Search the directory · Breeders · Trainers · Groomers · Veterinary Clinics · Boarding · Dog Walking |
| Brand Partnerships | – |
| About | – |

Utilities: Search · Log in · **Join** (gold button) · Account (Phase 5). The cart icon stays hidden while checkout is disabled (WooCommerce's auto-inserted mini-cart and account icons are removed by `shepherd-core`).
Desktop shows dropdowns; below 1100 px the menu becomes an accessible drawer.

Community, Academy and Directory submenu items currently point to sections of their landing pages (`/community/#groups`, `/academy/#training`, `/directory/?category=trainers`), which become real archive URLs when those plugins are connected.

## Tree

```
/                                   Home (block template front-page)
/about/                             About (page)
  /about/editorial-policy/          Editorial standards, sourcing, corrections
  /about/affiliate-disclosure/      Affiliate & sponsored content disclosure
  /about/contact/                   Contact (Fluent Forms)
/privacy-policy/  /terms/  /cookie-policy/  /community-guidelines/   (legal drafts need owner/legal review)

/magazine/                          Magazine hub (posts page)
  /magazine/latest/                 Latest Stories (all posts, newest first)
  /magazine/news/                   Dog News
  /magazine/breed-guides/           Breed Guides
  /magazine/dog-facts/              Dog Facts
  /magazine/lifestyle/              Dog Lifestyle
  /magazine/product-reviews/        Product Reviews
  /magazine/rescue-adoption/        Rescue & Adoption
  /magazine/owner-stories/          Dog Owner Stories
  /magazine/{category}/{post-slug}/ Article
  /magazine/author/{author}/        Author profile
  /breeds/{breed}/                  Breed hub (cross-module: articles, dogs, products, courses, listings)

/shop/                              Store home (WooCommerce shop page)
  /shop/category/walking-gear/  harnesses/  collars-leashes/  toys-play/
               travel-outdoor/  home-comfort/  apparel/  grooming/
  /shop/product/{slug}/             Product detail
  /shop/collections/{slug}/         Featured collections (product tag or custom taxonomy)
  /shop/size-guides/                Size guides (page)
  (cart, checkout: pages exist but are disabled and redirect to /shop/)

/community/                         Community hub (BuddyPress activity directory)
  /community/members/               Members directory
  /community/members/{user}/        Member profile (BuddyPress)
     .../dogs/                      That member's dogs (custom BP profile tab)
  /community/dogs/                  Featured dog profiles (archive, public dogs only)
  /community/dogs/{dog-slug}/       Dog profile
  /community/groups/                Groups directory
  /community/groups/{group}/        Group + discussions
  /community/join/  /community/login/  /community/activate/

/academy/                           Academy home
  /academy/courses/                 Course catalogue (Tutor LMS archive)
  /academy/category/puppy-training/ basic-obedience/ advanced-training/ behaviour/
                    health-care/ breed-education/ responsible-ownership/
  /academy/courses/{course}/        Course landing page
  /academy/courses/{course}/lesson/{lesson}/
  /academy/instructors/{user}/      Instructor profile
  /academy/dashboard/               Student dashboard (Tutor)

/directory/                         Directory home + search
  /directory/{category}/            breeders, trainers, groomers, vets, boarding,
                                    dog-walking, pet-photography, pet-shops, rescues
  /directory/{country}/{city}/      Location filter pages
  /directory/listing/{slug}/        Listing page
  /directory/add-listing/           Submission (logged-in Directory Professionals)

/partners/                          Partnerships landing
  /partners/advertising/  sponsored-content/  affiliate/  campaigns/  ugc/
  /partners/media-kit/              Media kit (only owner-verified figures)
  /partners/inquire/                Inquiry form → lead pipeline

/search/?s=                         Unified site search
/sitemap_index.xml                  Rank Math XML sitemap
```

## Notes

- The **breed hub** (`/breeds/{breed}/`) is the main cross-division linking surface and good for SEO.
- Exact Tutor LMS and GeoDirectory permalink bases are configurable in those plugins, so they will be set to match this tree and verified in Phases 6–7.
- Categories with no content are hidden from navigation until they have at least one item, so the site never looks empty.
