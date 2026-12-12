# Shepherd Universe: client preview

A story-first, German Shepherd–only preview of ShepherdUniverse.com that you can show to clients. It runs from a folder: no server, no install, no build step.

## Open it

- **On your computer:** unzip, then double-click `index.html`. Chrome, Edge, Safari and Firefox all work.
- **On a phone or for a remote client:** upload the folder to any static host (Netlify Drop, GitHub Pages, a Hostinger subfolder) and share the link. The page is marked `noindex`, so search engines will not list it.

## What is in the folder

```
index.html          page shell (header, menu, footer)
content.js          ALL copy and content: edit this file
assets/app.js       renders every view from content.js (no need to edit)
assets/styles.css   design system and layout
assets/fonts/       DM Sans and Cormorant Garamond (SIL OFL, licences included)
media/              German Shepherd photos, two sizes each (name.webp, name-sm.webp)
media/credits.json  photo credits (source of truth)
media/credits.js    generated: credits plus the real pixel size of every photo (do not edit)
```

Views (all from `content.js`): Home, Stories (topic filters with counts), story and guide reader, Care & Training Guides, Gear & Guides, Saved, Starter Checklist, Films, Community Dogs, Photo credits. Links look like `index.html#/stories/puppy` or `index.html#/story/land-shark-survival-guide`, so you can send a client straight to one view.

## Interactive features (all stored on the reader's device only)

- **Save**: the bookmark on every card, and Save in the reader. Saved items appear at `#/saved` (the header's Saved link shows a count). Stored in `localStorage`, so nothing leaves the browser. Clearing browser data clears the list.
- **Copy link / Share**: in the reader, at the top and at the end. Copy shows "Link copied" for a few seconds. Share appears on phones and other browsers that support the system share sheet. On a hosted preview the link is a real URL; opened from disk it is a `file://` path.
- **Up next and gear**: every story ends with the next story in the same list (it wraps around), then up to two gear notes. Gear linked to that story comes first, then gear whose `for` list includes the story's topic.
- **Topic filters**: pills show counts. A topic with no stories shows a friendly empty state, a Show all stories button and any guides in that topic.
- **Starter Checklist**: a slim strip on Home, Stories, Guides and the reader. Readers can hide it with ×, and it stays hidden on that device (the footer still links to the checklist). The `#/checklist` page saves ticks on the device.

To reset everything during a demo, clear the site's storage in the browser (or open a private window).

## Change the copy

Everything is in `content.js`, in plain text:

- **Site text** (`site`): tagline, menu, Join the Pack wording, footer.
- **Topics** (`categories`): the filter pills. A story's `category` must match one of these ids.
- **Stories** (`stories`) and **guides** (`guides`): `slug` (the link), `title`, `dek` (the line under the headline), `image` (a media key), `featured: true` (puts it on the homepage top), and `body`, a list of blocks: a string is a paragraph; `{ h }` a subheading; `{ list }` bullets; `{ steps }` numbered steps; `{ tip }` "Good to know"; `{ vet }` "When to call your vet"; `{ img, caption }` a photo.
- **Gear** (`gear`): `problem` (the owner's pain, in their words), `why` (why this helps), `look` (what to look for), `story` (the slug of the guide or story that shows how), and `for` (the topics where it appears in the reader). No brands, prices or ratings.
- **Starter Checklist** (`site.checklist`): strip text, button and consent text, and the `groups` of items. Each item has an `id` (keep it stable, because ticks are saved by id), `text`, and an optional `link` to a story or guide slug.
- **Buttons and labels** (`site.ui`): Save/Saved, Copy link, Up next, empty-state wording and so on.
- **Films**, **community** and **playbooks** follow the same pattern as stories.

Read times are calculated from the text, so you never set them by hand.

## Swap a photo

Every photo has a short key in `media` at the top of `content.js`, for example:

```js
puppyTrio: { file: 'gsd-puppy-trio', alt: 'Three German Shepherd puppies sitting side by side, one howling', pos: '50% 45%' },
```

- **Same photo everywhere it's used:** replace `media/gsd-puppy-trio.webp` (the full size, ideally 1600px or wider) and `media/gsd-puppy-trio-sm.webp` (about 720px wide) with your own files of the same names. Or add new files and change `file`. Cards and phones load the `-sm` file and heroes load the full one; the browser picks using the sizes the build step records.
- **Update `alt`** so it describes the new photo for screen-reader users.
- **`pos`** is the focal point used when a photo is cropped (`'50% 30%'` keeps faces near the top in frame).
- **Use a different photo in one place only:** add a new key and point that story's `image` at it.
- **Credit it:** add an entry to `media/credits.json`, then run the build step below. Your own photos can say "Shepherd Universe" as the creator.

Tip: export photos as WebP (quality 75–80). Landscape 3:2 or 4:3 works best for cards; hero shots look best at 1600px or wider.

## Going live: switches in `content.js`

- **`site.forms`**: `mode: 'demo'` (default) sends nothing. To go live, paste each Kit form's URL (`https://app.kit.com/forms/{ID}/subscriptions`) into `newsletterAction` / `checklistAction` and set `mode: 'fetch'` (in-page, with Sending / success / error states). Use `'native'` (new-tab POST) if the CORS test fails, or `'proxy'` for your own server endpoint. A form without a URL stays in demo. Wording lives in `forms.messages`. Never put an API key here. Full setup, double opt-in steps and email copy: [`docs/EMAIL_CAPTURE.md`](../docs/EMAIL_CAPTURE.md).
- **`site.sections`**: set `films: false` or `community: false` to hide a section that has no real content yet. Its home band, page and route disappear, and its content stays in the file.
- **`site.updated`**, or `updated` on an article: the "Updated" date in the byline. Change it whenever you check or revise an article.
- **`reviewedBy`** on an article (e.g. `'Jane Doe, DVM'`): shows "Reviewed by …" in the byline. Only add it after a real review.
- **`site.about` and `site.privacy`**: the About & standards and Privacy pages. Keep every line true. On the live site, link the full privacy policy and terms of use.
- In `index.html`, keep `noindex` while this is a preview, and set `og:image` to an absolute URL before sharing links.

See `docs/PREPUBLISH_REVIEW.md` for the full launch checklist.

## Check and package

```bash
python3 tools/build-client-preview.py
```

This checks that every image key, file, credit, link, checklist item and topic in `content.js` is valid, and that every gear note has a problem and a why. It reads the real size of every photo into `media/credits.js` (needed whenever you swap a photo) and writes `dist/shepherd-universe-client-preview.zip`. If anything is broken it says what and writes nothing.

It also prints a **media audit**: files in `media/` that nothing uses (orphans), registered photos no page shows, credits without a photo, and hero photos shared by two articles. These are notes, not errors.

## Presenting it to a client

1. Start on the homepage at desktop width: lead story, Editors' picks, then scroll the feed.
2. Click a topic pill (Puppy & Land Shark) to show filtering, then open a story to show the reader view (tips, vet notes, related stories).
3. Tap the bookmark on two cards, then open Saved from the header. Open a story and use Copy link, then follow Up next.
4. Show Gear & Guides: each note runs problem, why it helps, then the guide. It's editorial advice, not a store.
5. Open the Starter Checklist and tick a few items; reload to show they stay.
6. Resize the window or open it on a phone to show the mobile menu and swipeable topic pills.
7. Point out the **Client preview** bar: content is sample editorial and photos are CC0 stand-ins for the client's own photography.

## Honest-content rules this preview follows

- No invented events, people, quotes, statistics, prices, ratings or reviews.
- Community dogs are labelled **Example profile**; films are labelled **Coming soon**.
- Gear notes name product types, not brands, and nothing is for sale.
- Health copy is general information and tells readers when to call a vet.
- The Join the Pack and checklist forms validate input but send and store nothing, and say so. Saved stories and checklist ticks stay in the browser.

Keep these when you add real content: replace example profiles with real members' dogs (with permission) and add films when they exist.
