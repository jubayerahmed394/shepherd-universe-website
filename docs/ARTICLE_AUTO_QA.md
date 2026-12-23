# Article Auto-QA

Run this before finishing any new or changed article, gear review, product or magazine issue. No need to ask the owner. Nothing is reported as done until every line passes.

## 1. Before you start
- [ ] Back up the live database, theme and plugins (see "Backup" below). Write the backup name in `docs/CHANGELOG.md`.
- [ ] Don't delete pages, articles, working links or ad slots. Don't remove the `shepherdunive-20` tag.

## 2. Run the script
Locally first, then on the live site after publishing:

```bash
node tools/article-qa.js https://shepherduniverse.com /wellness/bloat/ /shop/ --out ./qa-shots
```

It checks each page for:
- status 200, one main heading, search description, share image
- every image loads and has an alt attribute; product pictures are 4:3
- no broken links on our own site, and no links to Facebook Groups (the Facebook page is the only community link)
- every `/go/` link is marked sponsored and reaches Amazon with `shepherdunive-20`; a disclosure is on the page
- emergency articles (red alert box): no ads and no shop links in the article body. Gear guides with a safety box may link to gear, but carry no ads in the body
- no ad network scripts, and no analytics before cookie consent
- layout at 320, 390, 768, 1024 and 1440 px: no sideways scrolling, no script errors
- leftover placeholder text and "vet-checked" claims

The script calls itself a bot, so its visits aren't counted as affiliate clicks. On a local copy the Amazon tag check fails, because the tag is only set on the live site.

It can't open Amazon pages, because Amazon refuses automated visits. Open new product links by hand once.

## 3. Look at the screenshots
The script can't judge these:
- [ ] No clipped heads or ears, on phone or desktop. New photo: add its head position to `inc/focus.php`.
- [ ] The photo fits the story, and isn't used twice on the same page.
- [ ] Alt text says what is in the picture. Empty alt only for decoration.
- [ ] Photo license and credit are in `tools/sample-media/licensed/credits.json`. No Amazon photos unless they come through Amazon's Creators API (see `docs/LAUNCH_READINESS_2027.md`). Gear pictures: `content/products/studio.js`. Dog photos on gear and shop pages show German Shepherds. Reader photos only with permission.

## 4. Read the text
- [ ] Natural American English for US Shepherd owners. Short, clear, no filler.
- [ ] Health facts name their sources. The "no vet has reviewed" line stays until a vet signs off. No vet names or endorsements.
- [ ] Nothing invented: reviews, tests, statistics, prices, star ratings, subscriber numbers.
- [ ] Gear: "Best for" tag, a "Before you buy" note, and we say so if we haven't tested it.
- [ ] Sponsored stories carry the "Sponsored" label at the top.

Notes that must stay on these products:

| Product | Before you buy |
|---|---|
| Harness | The listing shows a leash ring on the chest, not only on the back |
| Snuffle mat | Strips don't pull out; check for tears; never alone with a chewer |
| Long line | Padded handle, gloves, never wrapped around the hand |

## 5. Publish
- [ ] Clear the WordPress cache and the Hostinger cache. Wait 20 seconds, then clear again.
- [ ] Run the script on the live address and look at the phone screenshot.
- [ ] Checkout is still off, the site is still public, and the December 30 newsletter is still an unscheduled draft.
- [ ] Update `docs/CHANGELOG.md`: what changed, the backup name, the versions.

For a magazine issue, check every article in it, plus the homepage and `/magazine/`.

## Backup
Saved on the server in `/home/u843442490/su-backups/` as `db-before-NAME.sql.gz` and `theme-plugins-before-NAME.tgz`. The last line of the database file must read "Dump completed". Never delete older backups.
