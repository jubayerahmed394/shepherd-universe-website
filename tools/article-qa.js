// QA for one or more pages. See docs/ARTICLE_AUTO_QA.md.
// Run: node tools/article-qa.js https://shepherduniverse.com /wellness/bloat/ /gear/ [--out folder]
// Exit code 1 when a check fails. Look at the saved sheet yourself: the script can't see a clipped ear.
const { chromium } = require('playwright'); const path = require('path'); const fs = require('fs');
const a = process.argv.slice(2), o = a.indexOf('--out'); const out = o > -1 ? a.splice(o, 2)[1] : require('os').tmpdir();
const base = a.shift().replace(/\/$/, ''), pages = a, TAG = 'shepherdunive-20', WIDTHS = [320, 390, 768, 1024, 1440];
if (!pages.length) { console.error('No pages given, nothing was checked.'); process.exit(1); }
const linkCache = {};
let free = 8; const wait = []; // At most eight requests at a time, to be gentle on the host.
const slot = async fn => { if (free) free--; else await new Promise(r => wait.push(r)); try { return await fn(); } finally { wait.length ? wait.shift()() : free++; } };
const local = u => u.startsWith(base) || u.startsWith('/');
async function status(u) { // Our own addresses only. Amazon and others refuse automated visits.
  return linkCache[u] ??= slot(async () => { for (let i = 0; i < 2; i++) try { const r = await fetch(u, { redirect: u.includes('/go/') ? 'manual' : 'follow', headers: { 'user-agent': 'Mozilla/5.0 (compatible; ShepherdQA-bot)' } }); await r.arrayBuffer(); return { code: r.status, to: r.headers.get('location') || '' }; } catch (e) { if (i) return { code: 0, to: '' }; } });
}
(async () => {
  const b = await chromium.launch(); let failed = 0; fs.mkdirSync(out, { recursive: true });
  const check = async u => {
    const bad = [], note = [];
    await Promise.all(WIDTHS.map(async w => {
      const p = await b.newPage({ viewport: { width: w, height: 850 } }); p.on('pageerror', e => bad.push(`${w}px script error: ${e.message}`));
      const r = await p.goto(base + u); if (r.status() !== 200) { bad.push(`${w}px status ${r.status()}`); return p.close(); }
      const wide = await p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth); if (wide > 0) bad.push(`${w}px page is ${wide}px too wide`);
      if (w !== 390 && w !== 1440) return p.close();
      await p.evaluate(async () => { for (const i of document.images) i.loading = 'eager'; await Promise.all([...document.images].map(i => i.decode().catch(() => {}))); });
      if (w === 1440) {
        const d = await p.evaluate(() => {
          const m = document.querySelector('main') || document.body, seen = e => e.getClientRects().length;
          const body = document.querySelector('.callout--alert')?.parentElement;
          return {
            h1: document.querySelectorAll('h1').length, title: document.title, desc: document.querySelector('meta[name=description]')?.content || '', og: document.querySelector('meta[property="og:image"]')?.content || '',
            imgs: [...m.querySelectorAll('img')].filter(seen).map(i => { const r = i.getBoundingClientRect(); return { src: i.currentSrc || i.src, ok: i.naturalWidth > 0, alt: i.getAttribute('alt'), hidden: !!i.closest('[aria-hidden=true],a[tabindex="-1"]'), w: Math.round(r.width), h: Math.round(r.height), n: i.naturalWidth, card: !!i.closest('.product-card,li.product') }; }),
            links: [...new Set([...document.querySelectorAll('a[href]')].map(x => x.href.split('#')[0]).filter(Boolean))],
            go: [...m.querySelectorAll('a[href*="/go/"]')].map(x => ({ href: x.href, rel: x.rel })), direct: [...m.querySelectorAll('a[href*="amazon."]')].map(x => x.href),
            text: m.innerText, alert: !!body, adsInBody: body ? body.querySelectorAll('.spot,ins,iframe[src*=ads]').length : 0, shopInBody: body ? body.querySelectorAll('a[href*="/go/"],a[href*="amazon."]').length : 0, gear: document.querySelector('meta[property="article:section"]')?.content === 'Gear',
            adScripts: [...document.scripts].filter(s => /googlesyndication|doubleclick|taboola|outbrain/.test(s.src)).length, ga: [...document.scripts].some(s => /googletagmanager|google-analytics|fbevents/.test(s.src)),
          };
        });
        if (d.h1 !== 1) bad.push(`${d.h1} main headings`); if (!d.desc) bad.push('no search description'); if (!d.og) bad.push('no share image');
        for (const i of d.imgs) {
          const n = i.src.split('/').pop().slice(0, 60);
          if (!i.ok) bad.push('image does not load: ' + n); if (i.alt === null) bad.push('image without alt: ' + n); else if (!i.alt && !i.hidden) note.push('empty alt, right only for decoration: ' + n);
          if (i.card && Math.abs(i.w / i.h - 4 / 3) > .03) bad.push(`product image is not 4:3 (${i.w}×${i.h}): ` + n); if (i.ok && i.n < i.w * .95) note.push(`small image, ${i.n}px shown at ${i.w}px: ` + n);
        }
        await Promise.all(d.links.filter(local).filter(x => !/wp-admin|wp-login|add-to-cart/.test(x)).map(async x => { const s = await status(x); if (![200, 301, 302].includes(s.code)) bad.push(`broken link (${s.code}): ${x}`); if (x.includes('/go/') && /amazon\.com\//.test(s.to) && !s.to.includes('tag=' + TAG)) bad.push('Amazon link without our tag: ' + x); }));
        for (const x of d.links) if (/facebook\.com\/groups/i.test(x)) bad.push('Facebook Group link, only our page is allowed: ' + x);
        for (const g of d.go) if (!/sponsored/.test(g.rel)) bad.push('affiliate link not marked sponsored: ' + g.href);
        for (const x of d.direct) if (!x.includes('tag=' + TAG)) bad.push('direct Amazon link without our tag: ' + x);
        if (d.go.length && !/Amazon Associate|affiliate|earn (a|from)/i.test(d.text)) bad.push('affiliate links but no disclosure');
        if (d.adsInBody) bad.push(`${d.adsInBody} ads inside an article with a safety box`); if (d.shopInBody && !d.gear) bad.push(`${d.shopInBody} shop links inside an emergency article`); // Gear guides may link to gear next to a safety box. if (d.adScripts) bad.push('ad network script on the page'); if (d.ga) bad.push('analytics loads before consent');
        const m = d.text.match(/lorem ipsum|vet[- ](checked|approved)|TODO|\{\{|loyalpaw/i); if (m) bad.push('text to remove: ' + m[0]);
        note.push(`${d.imgs.length} images, ${d.links.length} links, ${d.go.length} affiliate links` + (d.alert ? (d.gear ? ', gear guide with a safety box' : ', emergency article') : ''));
      }
      await p.addStyleTag({ content: '.masthead{position:relative!important}' });
      const h = await p.evaluate(() => document.documentElement.scrollHeight); await p.screenshot({ path: path.join(out, `qa${u.replace(/\W+/g, '-')}${w}.png`), fullPage: true, clip: { x: 0, y: 0, width: w, height: Math.min(h, 7500) } }); await p.close();
    }));
    failed += bad.length; console.log(`${bad.length ? 'FAIL' : 'PASS'} ${u}`); for (const x of new Set(bad)) console.log('  ✗ ' + x); for (const x of new Set(note)) console.log('  · ' + x);
  };
  for (let i = 0; i < pages.length; i += 3) await Promise.all(pages.slice(i, i + 3).map(check)); // Three pages at a time.
  await b.close(); console.log(failed ? `\n${failed} problems. Fix them before publishing.` : '\nAll automatic checks pass.'); console.log('Now look at the pictures in ' + out); process.exit(failed ? 1 : 0);
})();
