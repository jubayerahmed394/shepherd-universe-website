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
media/credits.json  photo credits (source of truth); credits.js is generated from it
```

Views (all from `content.js`): Home, Stories (with topic filters), story reader, Care & Training Guides, guide reader, Films, Community Dogs, Gear & Playbooks, Photo credits. Links look like `index.html#/stories/puppy` or `index.html#/story/land-shark-survival-guide`, so you can send a client straight to one view.

## Change the copy

Everything is in `content.js`, in plain text:

- **Site text** (`site`): tagline, menu, Join the Pack wording, footer.
- **Topics** (`categories`): the filter pills. A story's `category` must match one of these ids.
- **Stories** (`stories`) and **guides** (`guides`): `slug` (the link), `title`, `dek` (the line under the headline), `image` (a media key), `featured: true` (puts it on the homepage top), and `body`, a list of blocks: a string is a paragraph; `{ h }` a subheading; `{ list }` bullets; `{ steps }` numbered steps; `{ tip }` "Good to know"; `{ vet }` "When to call your vet"; `{ img, caption }` a photo.
- **Films**, **community**, **gear** and **playbooks** follow the same pattern.

Read times are calculated from the text, so you never set them by hand.

## Swap a photo

Every photo has a short key in `media` at the top of `content.js`, for example:

```js
puppyTrio: { file: 'gsd-puppy-trio', alt: 'Three German Shepherd puppies sitting side by side, one howling', pos: '50% 45%' },
```

- **Same photo everywhere it's used:** replace `media/gsd-puppy-trio.webp` (about 1600px wide) and `media/gsd-puppy-trio-sm.webp` (about 720px wide) with your own files of the same names. Or add new files and change `file`.
- **Update `alt`** so it describes the new photo for screen-reader users.
- **`pos`** is the focal point used when a photo is cropped (`'50% 30%'` keeps faces near the top in frame).
- **Use a different photo in one place only:** add a new key and point that story's `image` at it.
- **Credit it:** add an entry to `media/credits.json`, then run the build step below. Your own photos can say "Shepherd Universe" as the creator.

Tip: export photos as WebP (quality 75–80). Landscape 3:2 or 4:3 works best for cards; hero shots look best at 1600px or wider.

## Check and package

```bash
python3 tools/build-client-preview.py
```

This checks that every image key, file, link and topic in `content.js` exists, regenerates `media/credits.js`, and writes `dist/shepherd-universe-client-preview.zip`. If anything is broken it says what and writes nothing.

## Presenting it to a client

1. Start on the homepage at desktop width: lead story, Editors' picks, then scroll the feed.
2. Click a topic pill (Puppy & Land Shark) to show filtering, then open a story to show the reader view (tips, vet notes, related stories).
3. Show Guides, then Gear & Playbooks: gear is editorial advice, not a store.
4. Resize the window or open it on a phone to show the mobile menu and swipeable topic pills.
5. Point out the **Client preview** bar: content is sample editorial and photos are CC0 stand-ins for the client's own photography.

## Honest-content rules this preview follows

- No invented events, people, quotes, statistics, prices, ratings or reviews.
- Community dogs are labelled **Example profile**; films are labelled **In production**.
- Gear notes name product types, not brands, and nothing is for sale.
- Health copy is general information and tells readers when to call a vet.
- The Join the Pack form validates input but sends and stores nothing, and says so.

Keep these when you add real content: replace example profiles with real members' dogs (with permission) and add films when they exist.
