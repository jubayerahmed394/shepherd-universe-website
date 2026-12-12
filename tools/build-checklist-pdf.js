#!/usr/bin/env node
/*
 * Build the Starter Checklist PDF from the client preview's #/checklist print view,
 * with crisp images and a hard sharpness gate.
 *
 *   NODE_PATH=$(npm root -g) node tools/build-checklist-pdf.js \
 *     --out dist/GSD-Starter-Checklist.pdf [--previews dist/pdf-previews] \
 *     [--target-ppi 300] [--min-ppi 200] [--quality 0.88] [--max-mb 1.5]
 *
 * What it guarantees (or the build fails with exit code 1):
 *   - No -sm (720px) thumbnails in the PDF: every <img> must use the full-size file.
 *   - No upscaling: every image is printed at >= --min-ppi (natural px / printed inches).
 *   - Each photo is cropped to exactly what is visible (object-fit/object-position),
 *     resampled DOWN to --target-ppi (never up), and embedded as a JPEG at --quality.
 *     Chromium would otherwise embed a decoded WebP losslessly, which is large.
 *   - Every checklist item's wording appears in the PDF text, and any noteFrom
 *     note (e.g. bloat red flags pulled from the bloat guide) matches that guide.
 * Needs: Playwright + Chromium. Optional: poppler-utils (pdfimages, pdftotext,
 * pdftoppm) for the verification and preview steps; without them those checks are
 * skipped with a warning, so the build is NOT considered verified.
 * Sends nothing anywhere: it serves the preview on 127.0.0.1 only.
 */
'use strict';
const fs = require('fs');
const path = require('path');
const http = require('http');
const { execFileSync } = require('child_process');

function loadPlaywright() {
  try { return require('playwright'); } catch (e) { /* fall through */ }
  const root = execFileSync('npm', ['root', '-g'], { encoding: 'utf8' }).trim();
  return require(path.join(root, 'playwright'));
}
function args() {
  const a = { dir: path.join(__dirname, '..', 'client-preview'), out: 'GSD-Starter-Checklist.pdf', previews: '',
    targetPpi: 300, minPpi: 200, quality: 0.88, maxMb: 1.5 };
  const v = process.argv.slice(2);
  for (let i = 0; i < v.length; i += 2) {
    const k = v[i].replace(/^--/, '').replace(/-([a-z])/g, (_, c) => c.toUpperCase());
    if (!(k in a)) { console.error('Unknown option ' + v[i]); process.exit(2); }
    a[k] = typeof a[k] === 'number' ? Number(v[i + 1]) : v[i + 1];
  }
  return a;
}
function have(cmd) { try { execFileSync('which', [cmd], { stdio: 'ignore' }); return true; } catch (e) { return false; } }
const TYPES = { '.html': 'text/html', '.js': 'application/javascript', '.css': 'text/css', '.webp': 'image/webp',
  '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg', '.json': 'application/json', '.woff2': 'font/woff2' };
function serve(dir) {
  const srv = http.createServer((req, res) => {
    const rel = decodeURIComponent(req.url.split('?')[0]).replace(/^\/+/, '') || 'index.html';
    const f = path.join(dir, rel);
    if (!f.startsWith(dir)) { res.writeHead(403); return res.end(); }
    fs.readFile(f, (err, buf) => {
      if (err) { res.writeHead(404); return res.end(); }
      res.writeHead(200, { 'Content-Type': TYPES[path.extname(f)] || 'application/octet-stream' }); res.end(buf);
    });
  });
  return new Promise(r => srv.listen(0, '127.0.0.1', () => r(srv)));
}
const norm = s => String(s).replace(/[’‘]/g, "'").replace(/[“”]/g, '"').replace(/[­\s]+/g, '').toLowerCase();

(async () => {
  const o = args(); const dir = path.resolve(o.dir); let failed = 0;
  const fail = m => { failed++; console.error('FAIL ' + m); };
  const ok = m => console.log('ok   ' + m);
  const { chromium } = loadPlaywright();
  const srv = await serve(dir); const base = 'http://127.0.0.1:' + srv.address().port + '/';
  const browser = await chromium.launch();
  const page = await (await browser.newContext({ viewport: { width: 1100, height: 1400 }, deviceScaleFactor: 2 })).newPage();
  const errors = []; page.on('pageerror', e => errors.push(e.message));
  await page.goto(base + 'index.html#/checklist');
  await page.waitForSelector('.su-check');
  await page.emulateMedia({ media: 'print' });
  await page.evaluate(() => document.documentElement.classList.add('su-pdf'));
  await page.evaluate(() => Promise.all([...document.images].map(i => (i.decode ? i.decode() : Promise.resolve()).catch(() => {}))));

  /* 1) Audit every visible image, then crop + downsample + JPEG-encode it. */
  const report = await page.evaluate(async ({ targetPpi, minPpi, quality }) => {
    const out = [];
    for (const im of [...document.images]) {
      const r = im.getBoundingClientRect();
      if (!r.width || getComputedStyle(im).display === 'none') continue;
      const src = im.currentSrc || im.src, nw = im.naturalWidth, nh = im.naturalHeight;
      const inches = r.width / 96, ppi = nw / inches;
      const row = { src: src.split('/').pop(), natural: nw + 'x' + nh, printedIn: inches.toFixed(2), ppi: Math.round(ppi), problems: [] };
      if (/-sm\.\w+$/.test(src)) row.problems.push('uses -sm thumbnail');
      if (im.srcset) row.problems.push('has srcset (print may pick a small candidate)');
      if (!nw) row.problems.push('did not load');
      if (ppi < minPpi) row.problems.push('only ' + Math.round(ppi) + ' ppi (< ' + minPpi + '): print it smaller or use a larger original');
      // Visible crop for object-fit: cover + object-position.
      const cs = getComputedStyle(im), boxAR = r.width / r.height, imgAR = nw / nh;
      let sx = 0, sy = 0, sw = nw, sh = nh;
      const pos = cs.objectPosition.split(' ').map(v => parseFloat(v) / 100);
      if (cs.objectFit === 'cover') {
        if (imgAR > boxAR) { sw = nh * boxAR; sx = (nw - sw) * (pos[0] || 0.5); }
        else { sh = nw / boxAR; sy = (nh - sh) * (isNaN(pos[1]) ? 0.5 : pos[1]); }
      }
      const tw = Math.min(Math.round(sw), Math.ceil(inches * targetPpi)); // never upscale
      const th = Math.round(tw / boxAR);
      const c = document.createElement('canvas'); c.width = tw; c.height = th;
      const g = c.getContext('2d'); g.imageSmoothingEnabled = true; g.imageSmoothingQuality = 'high';
      g.fillStyle = '#fff'; g.fillRect(0, 0, tw, th);
      g.drawImage(im, sx, sy, sw, sh, 0, 0, tw, th);
      const url = c.toDataURL('image/jpeg', quality);
      im.removeAttribute('srcset'); im.style.objectFit = 'fill'; im.src = url; await im.decode().catch(() => {});
      row.embedded = tw + 'x' + th + ' JPEG q' + quality + ' (' + Math.round(tw / inches) + ' ppi, ' + Math.round(url.length * 0.75 / 1024) + ' KB)';
      out.push(row);
    }
    return out;
  }, { targetPpi: o.targetPpi, minPpi: o.minPpi, quality: o.quality });
  if (!report.length) console.log('note no images in the print view');
  report.forEach(r => r.problems.length ? fail(r.src + ': ' + r.problems.join('; ')) :
    ok(r.src + ' ' + r.natural + ' at ' + r.printedIn + 'in = ' + r.ppi + ' ppi -> embedded ' + r.embedded));

  const cl = await page.evaluate(() => {
    const k = window.SU_CONTENT.site.checklist, guides = window.SU_CONTENT.guides || [];
    return k.groups.flatMap(g => g.items).map(i => {
      const gd = i.noteFrom && guides.find(x => x.slug === i.noteFrom);
      const vet = gd && (gd.body || []).find(b => b && b.vet);
      return { id: i.id, text: i.text, note: i.note || '', noteFrom: i.noteFrom || '', guideVet: vet ? vet.vet : null, link: i.link || '',
        linkOk: !i.link || !!(guides.find(x => x.slug === i.link) || (window.SU_CONTENT.stories || []).find(x => x.slug === i.link)) };
    });
  });

  /* 2) Render. */
  fs.mkdirSync(path.dirname(path.resolve(o.out)), { recursive: true });
  await page.pdf({ path: o.out, format: 'Letter', printBackground: true, margin: { top: '0.6in', bottom: '0.6in', left: '0.6in', right: '0.6in' } });
  await browser.close(); srv.close();
  errors.length ? fail('page errors: ' + errors.join(' | ')) : ok('no page errors');
  const mb = fs.statSync(o.out).size / 1048576;
  mb > o.maxMb ? fail('PDF is ' + mb.toFixed(2) + ' MB (> ' + o.maxMb + ')') : ok('PDF size ' + mb.toFixed(2) + ' MB');

  /* 3) Verify the file itself. */
  if (have('pdfimages')) {
    const rows = execFileSync('pdfimages', ['-list', o.out], { encoding: 'utf8' }).split('\n').slice(2).filter(Boolean)
      .map(l => l.trim().split(/\s+/)).filter(c => c[2] === 'image');
    rows.forEach(c => {
      const d = 'page ' + c[0] + ' image ' + c[3] + 'x' + c[4] + ' ' + c[8] + ' ' + c[12] + ' ppi';
      (Number(c[12]) < o.minPpi) ? fail(d + ' (below ' + o.minPpi + ')') : ok(d);
    });
    rows.length === report.length ? ok(rows.length + ' embedded image(s), matches the page') : fail('PDF has ' + rows.length + ' images, page had ' + report.length);
  } else console.warn('WARN pdfimages not installed: embedded-image check skipped (not verified)');

  if (have('pdftotext')) {
    const txt = norm(execFileSync('pdftotext', ['-layout', o.out, '-'], { encoding: 'utf8' }));
    const missing = cl.filter(i => !txt.includes(norm(i.text)));
    missing.length ? missing.forEach(i => fail('item "' + i.id + '" wording not found in PDF')) : ok('all ' + cl.length + ' checklist items present, wording matches content.js');
    cl.filter(i => i.link && !i.linkOk).forEach(i => fail('item "' + i.id + '" links to missing guide ' + i.link));
    cl.filter(i => i.noteFrom).forEach(i => {
      if (!i.guideVet) return fail('item "' + i.id + '" noteFrom ' + i.noteFrom + ' has no vet callout');
      txt.includes(norm(i.guideVet)) ? ok('item "' + i.id + '" note matches guide ' + i.noteFrom) : fail('item "' + i.id + '" note does not match guide ' + i.noteFrom);
    });
    const b = cl.find(i => i.id === 'bloat');
    if (b && !b.noteFrom) console.log('note bloat item prints no red-flag note (set noteFrom after vet sign-off CK-GDV)');
  } else console.warn('WARN pdftotext not installed: wording check skipped (not verified)');

  if (o.previews && have('pdftoppm')) {
    fs.mkdirSync(o.previews, { recursive: true });
    execFileSync('pdftoppm', ['-r', '150', '-png', o.out, path.join(o.previews, 'page')]);
    execFileSync('pdftoppm', ['-r', '300', '-png', '-f', '1', '-l', '1', '-x', '1500', '-y', '150', '-W', '1000', '-H', '700', o.out, path.join(o.previews, 'cover-300dpi')]);
    ok('previews in ' + o.previews + ' (page-*.png at 150 dpi; cover-300dpi-*.png is a 1:1 crop of the photo to inspect)');
  }
  console.log(failed ? '\n' + failed + ' check(s) FAILED: do not upload this PDF.' : '\nAll checks passed: ' + o.out);
  process.exit(failed ? 1 : 0);
})().catch(e => { console.error(e); process.exit(1); });
