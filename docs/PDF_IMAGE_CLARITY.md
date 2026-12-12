# Checklist PDF: image clarity audit, fix and post-sign-off steps

Scope: the Starter Checklist PDF built from `client-preview/#/checklist` (the Kit signup download). Branch `claude/editorial-redesign-2026`.

**Build command (from the repo root):**

```bash
NODE_PATH=$(npm root -g) node tools/build-checklist-pdf.js --out dist/GSD-Starter-Checklist.pdf --previews dist/pdf-previews
```

The script exits with code 1 and prints `FAIL …` lines if any check fails. Do not upload a PDF from a failed build.

---

## 1. Audit & fix guide

### What we found (commit `b677f5f`)
- **The earlier draft PDF had no embedded photos.** `pdfimages -list` returned nothing, so any blur seen then came from another export (for example a browser's *Save as PDF* of a page with a hero photo, or a low-resolution preview). Either way, the pipeline had four real weaknesses:
  1. **Thumbnails in print.** `img()` defaults to the `-sm` file (≈720 px) with `srcset`, and print engines choose `srcset` candidates at 1× density, so a print slot can end up with the thumbnail.
  2. **Lazy loading.** `loading="lazy"` images below the fold may never load during printing, or load late at the wrong size.
  3. **No size cap.** The originals are only **1024–1600 px wide**. A photo stretched to the full 7.3 in text width is only 140–220 ppi, and it is upscaled if CSS asks for more pixels than the file has.
  4. **Not reproducible.** The PDF came from a one-off scratch script, not a committed build.

### Diagnose any PDF in 3 commands
```bash
pdfimages -list file.pdf   # each image's pixel size, encoding (jpeg/image) and x-ppi / y-ppi
pdftoppm -r 300 -f 1 -l 1 -png file.pdf p   # render at 300 dpi, then zoom in on the photo
ls -lh file.pdf            # a 1-2 page checklist should be well under 1.5 MB
```
How to read the results:
- **x-ppi below 200:** the image is printed too large for its pixels → blurry on paper and on zoom.
- **Width around 720 px:** the `-sm` thumbnail was used.
- **enc `image` (Flate) with a large size:** a lossless decoded WebP. It is sharp but heavy; re-encode it as JPEG.
- **Soft in the 300 dpi render while ppi looks fine:** the source photo itself is soft, so choose another photo.

### Rules (now enforced by the build)
| Rule | Target | How it is applied |
|---|---|---|
| Print slots never use `-sm` files | full-size `.webp` only | `printCover()` in `app.js` writes a plain `<img>` with no `srcset`, `loading="eager"` and `decoding="sync"`. The build fails on any `-sm` file or `srcset` in print. |
| Never upscale | printed size ≤ natural px ÷ 200 ppi | The cover is fixed at **2.8 in** wide in the print CSS (a 1024 px original prints at about 366 ppi). The build fails below `--min-ppi` (200). |
| Resolution | **300 ppi** target, **200 ppi** floor | Each photo is cropped to its visible area (`object-fit`/`object-position`), then resampled **down** to 300 ppi at the printed size, never up. |
| Compression | JPEG quality **0.88** | Re-encoded in-page with high-quality smoothing, so Chromium embeds the JPEG as is (DCT). |
| File size | ≤ 1.5 MB (`--max-mb`) | Current build: **0.24 MB**, with one 840×560 photo at 187 KB. |

**Size guide for choosing photos:**

| Original width | Widest print at 300 ppi | Widest print at 200 ppi |
|---|---|---|
| 1024 px | 3.4 in | 5.1 in |
| 1600 px | 5.3 in | 8.0 in |

A full-width banner (7.3 in) needs a **≥ 2200 px** original. None of the current photos qualify, so keep photos as side images, or source a larger CC0 original and record it in `media/credits.json`.

### Verify sharpness (human check, 2 minutes)
1. Open `dist/pdf-previews/cover-300dpi-1.png`, a 1:1 crop of the photo at print resolution. Fur, eyes and grass should look crisp, with no blockiness or halos.
2. Open the PDF itself at 200–400% zoom in a viewer, and print one page on a home printer.
3. Check that the build log shows `ok … 300 ppi` and `PDF size`.

Last verified run (this commit):
- `gsd-puppy-grass.webp`: 1024×683 at 2.80 in = 366 ppi → embedded as 840×560 JPEG, 300 ppi.
- PDF size: 0.24 MB.
- All 16 items present.
- The gate was also tested deliberately and works: an `-sm` file **failed**, and a 6.5 in-wide photo **failed** (158 ppi).

---

## 2. Implementation prompt (reuse for any future PDF)

> Update the PDF build so every German Shepherd photo prints crisply and the file stays small:
> 1. In the print template, render each photo as a plain `<img>` pointing at the **full-size** file (`media/<name>.webp`). Use no `srcset`/`sizes`, `loading="eager"`, `decoding="sync"`, and keep its real `width`/`height` attributes. Never reference `-sm` files in print or PDF slots.
> 2. Give each print photo a **fixed physical width** in `@media print` (inches). Choose it so that `natural px ÷ inches ≥ 300` (for example 1024 px → ≤ 3.4 in). Use `aspect-ratio` + `object-fit: cover` for the crop.
> 3. In the build script (Playwright/Chromium), serve the site over `http://127.0.0.1` (not `file://`, which taints canvases), emulate `print`, and wait for `img.decode()` on all images.
> 4. For each visible image, compute `ppi = naturalWidth ÷ (cssWidth ÷ 96)`. **Fail the build** if `ppi < 200`, if the source is an `-sm` file, or if it has a `srcset`.
> 5. Crop to the visible region (respecting `object-position`), resample **down only** to `min(natural, inches × 300)` px with `imageSmoothingQuality = 'high'`, and replace `src` with `canvas.toDataURL('image/jpeg', 0.88)`.
> 6. Render with `page.pdf({ format: 'Letter', printBackground: true, margin: 0.6in })`.
> 7. Verify the file. With `pdfimages -list`, every image must be `jpeg` and ≥ 200 ppi, and the count must match the page. With `pdftotext`, every content string must be present. The file must be ≤ 1.5 MB. Write 150 dpi page previews and a 300 dpi crop of each photo for a human check. Exit non-zero on any failure.
>
> Reference implementation: `tools/build-checklist-pdf.js` (options `--target-ppi`, `--min-ppi`, `--quality`, `--max-mb`, `--previews`, `--dir`).

---

## 3. Post-sign-off execution order

Do these steps only after `docs/vet-review/CHECKLIST_PDF_SIGNOFF.md` is signed.

1. **Apply the wording.** In `client-preview/content.js` → `site.checklist.groups`, update each item's `text` exactly as approved (CK-VAC, CK-CHIP, CK-REL). Approved supporting lines go in the item's `note`.
2. **Bloat (CK-GDV).** First update the **guide** `bloat-gdv-warning-signs` (its `vet` callout, and its list items if edited). Then set `noteFrom: 'bloat-gdv-warning-signs'` on the checklist's `bloat` item. The checklist prints the guide's own text, so the two cannot drift. The build fails if they ever differ.
3. **Update the dates.** Set `site.updated` and the guide's `updated`. Add a "Reviewed by" line only if the vet agreed to be named.
4. **Rebuild and check.** Run `python3 tools/build-client-preview.py` (content validation), then the PDF build command above. **All checks must pass.**
5. **Look at it.** Check the 150 dpi previews (layout, page break, no orphaned headings) and the 300 dpi photo crop. Print page 1 once.
6. **Get the vet's OK on the final file** (as the sign-off sheet promises), then upload the PDF to Kit as the *Starter Checklist* form's incentive download (`docs/EMAIL_CAPTURE.md` §2B). Keep the same file name for later versions, and re-upload after any wording change.
7. **Test end to end with a fresh address:** sign up → confirm → download → open the PDF on a phone and a laptop.
8. **Commit** the content changes on `claude/editorial-redesign-2026`. Do not commit `dist/`. Nothing goes live without launch approval.
