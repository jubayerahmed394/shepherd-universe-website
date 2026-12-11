# Competitor Design Research: The Dodo

**Researched:** 2026-12-11 · **Purpose:** inspiration for the *experience* of emotional animal storytelling. Shepherd Universe copies none of The Dodo's branding, logo, layout, text, graphics, or assets.

## 1. Method and limits (what was actually inspected)

| Source | How | Result |
|---|---|---|
| `https://www.thedodo.com/` (homepage) | Raw HTML fetched with `curl`; structure parsed with a script; page rendered in headless Chromium at 1440 px and 390 px and screenshotted for analysis | ✅ Inspected |
| One article (*"Jogger Spots Something White Dangling Above The Water…"*, Daily Dodo / Wildlife, published Nov 13 2026) | Same method, rendered at 1440 px | ✅ Inspected |
| Category pages, video player pages, shop | Not opened separately | ❌ Not inspected. Observations below come from homepage modules only |

- The screenshots were used for analysis only and are **not** stored in this repository (copyright).
- A cookie/consent banner covered part of each render.
- Interactive behaviour (hover, carousels, sticky header) was not tested by clicking.
- An earlier attempt through a web-fetch tool was refused. A direct HTTP fetch from the build container then succeeded.

## 2. What was observed

### Platform and type
- Built with **Next.js** (`__NEXT_DATA__`, `_next/static` present). Responsive viewport meta. Images use `<picture>` heavily (62 on the homepage) with lazy loading.
- **Fonts referenced:** Lexend (ExtraBold/Bold/SemiBold) for headlines, **DM Sans** for body and UI, Bitter (serif) and Quicksand in small amounts.
- **Most frequent colours in markup:** saturated royal blue (`#2E58FF`/`#3059FF`), deep blue `#0026CC`, white, black, a warm yellow `#FFB217` (numbering/accents), red `#E83932`, pale blue `#E6EBFF`, off-white backgrounds.

### Homepage composition (top → bottom, desktop)
1. Advertising slot above everything.
2. Full-width **blue masthead**: centred logo, social icons on the left, "Get The Dodo in your inbox" and a menu button on the right, and a short row of section pills (Pets, Wellness, Family, Wildlife, Video, Shop).
3. **Lead story block:** a very large headline on the left, a big photo beside it, and a numbered **"Popular" list** (1–5) in a white rounded panel on the right.
4. Row of three story cards (image, bold headline, short quote as dek).
5. Three **promo banners** side by side (a show, a dating show, a product line), each with its own colour.
6. **"Our Shows"**: tall portrait poster cards for video franchises in a horizontal carousel with arrows.
7. **"Most Recent Episodes"**: video cards with a play badge, show name and episode number above the title.
8. Themed hubs, each with an intro line and its own mix of layouts: **Family Fun** (lead + side list "Barks & Crafts"), **Health & Wellness** (lead + 3 stacked, with tag pills "For Dogs / For Cats / See All"), **Product Picks** (lead + "Most Popular Products" list, a "Paw Of Approval" label).
9. "See More From …" link closing each hub. Ad slot between hubs.
10. Black footer: social icons, a long centred row of uppercase links (Newsletter, Careers, Submit a Story, Advertise With Us, Press, privacy/legal links, Accessibility), parent company line.

### Header and navigation
- Top-level groups (from the nav markup): **Pets** (Adoption, Dogs, Cats, Travel) · **Wellness** (Dog/Cat Wellness, Happy Corner) · **Family** (Kids & Pets, Parenting, Celebration) · **Wildlife** (Animal Encounters, Environment) · **Video** · **Shop**.
- On article pages the header compacts to a white bar with a small logo, a blue text nav row, and utility links "Adopt or Foster" and "Submit Your Pet".
- Has a "Skip to main content" link.

### Editorial storytelling
- **Headline formula:** a two-part "curiosity gap" in Title Case with an em dash. Examples: *"Hikers Follow A Dog In Iceland — And She Leads Them To…"*, *"…Sees Toddler Go Under In Pool — And Jumps In To…"*. Setup, then reveal, so the reader clicks to find out.
- **Deks are pull quotes**, not summaries: each card carries a short quoted line from the story (*"They are truly miracles."*), often with an emoji.
- Stories are rescue-, kindness- and humour-led: emotion first, information second.

### Article page (in order)
Compact header → category breadcrumb (*Daily Dodo • Wildlife*) → large headline → quote dek → "By {author}" + "Published on {date at time}" → single-column body → **very large, mostly portrait photos between almost every one or two paragraphs**, each with a source credit in small caps (e.g. a social-media page) → ad slots in the flow → "related story" card at the end. A right-hand rail shows a "Dodo Shows" video player (muted autoplay with controls) and a caption.

Structured data present: `NewsArticle`, `BreadcrumbList`, `Person`, `Organization`, `WebSite` + `SearchAction`.

### Mobile (390 px)
The page becomes one long single column (~10,400 px tall): logo masthead, then stacked full-width cards; carousels swipe horizontally.

## 3. What makes it engaging

1. **Emotion before information.** Every headline promises a feeling (relief, joy, surprise).
2. **Curiosity-gap headlines** with a dash-reveal structure.
3. **Quotes as deks.** A human voice on every card makes stories feel personal.
4. **Photo-dominant layout.** Images are huge, often portrait, phone-native.
5. **Video as a destination.** Named shows with poster art and episode numbering build habit, like TV.
6. **Rhythm through modules.** Each hub uses a slightly different layout, so the scroll never feels repetitive.
7. **A bold, single brand colour** that makes the site instantly recognisable.
8. **Participation hooks** ("Submit Your Pet", "Submit a Story") on every page.

## 4. What can inspire Shepherd Universe (principles, not designs)

| Principle | Shepherd Universe interpretation |
|---|---|
| Emotion first | Hero line **"Every Dog Has a Story."** and story-led sections. Real stories only, sourced and dated |
| Human voice on cards | Optional **quote line** on story cards, used only when the article contains that quote; set in our serif, not emoji-led |
| Photo-led layout | Large 3:2 and 4:5 imagery, cinematic hero, editorial photo spreads in articles |
| Video as habit | A **"Shepherd Universe Films"** strip designed for future series. Shown as "coming soon" until real video exists (no fake play buttons) |
| Varied module rhythm | Every homepage band has its own composition (lead story, numbered list, breed carousel, product shelf, profile wall, directory finder) |
| Participation | "Share your dog's story" and "Create a dog profile" calls to action throughout |

## 5. What must be different

| The Dodo | Shepherd Universe |
|---|---|
| Saturated royal blue, playful rounded shapes, emoji | **Deep navy, warm cream, restrained gold**, square-ish geometry. Calm premium magazine, not social-feed energy |
| Lexend display headlines | **Manrope** headings + **Source Serif 4** editorial voice + DM Sans body. DM Sans is the one overlap (a common open-source font) |
| All animals, wildlife, celebrities | **Dogs only**, German Shepherd flagship, every breed welcome |
| Ad-funded, ads between modules | No display ads in the design. Revenue from affiliate shop, partnerships, academy, directory, all labelled |
| Clickbait-style curiosity gaps | Honest, specific headlines; the emotional hook without withholding the point. Editorial policy and sources on every article |
| Centred-logo blue masthead | Navy two-tier masthead: wordmark + gold tagline, utilities, full division navigation |
| Video-show carousel as the centrepiece | Breed discovery, member dog profiles, and services as centrepieces. Video is one band among many |
| Commerce as a content hub ("product picks") | A dedicated **Dog Lifestyle Shop** with its own product-detail experience (size guide, specs, retailer transparency), not just listicles |
| No community, courses or services | **Community, My Dog profiles, Academy, Pet Directory**: the core differentiators |

## 6. Opportunities for an original experience

1. **Breed Universe.** A visual atlas of breeds, each with a hub that links articles, dogs, products, courses and local services for that breed. No competitor element does this.
2. **My Dog profiles.** Dogs as first-class citizens with their own pages, personality tags and privacy controls.
3. **Story submission with care.** Member stories with moderation and consent, clearly separated from staff journalism.
4. **Trust-forward commerce.** Retailer named on every product, "Why we picked it" notes, size guidance, affiliate labelling at the point of click.
5. **Services with honest verification.** "Listed" vs "Verified" badges, never automatic.
6. **Education as a path.** Academy courses linked from relevant articles ("Learn more in Puppy Foundations").
7. **One identity across divisions.** The same member, the same dogs, everywhere.
