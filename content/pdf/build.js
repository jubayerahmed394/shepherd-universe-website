const { chromium } = require('playwright'); const path = require('path');
(async () => {
  const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1056, height: 1056 }, deviceScaleFactor: 1.3 });
  const open = f => p.goto('file://' + path.join(__dirname, f), { waitUntil: 'networkidle' });
  for (const [f, w, h] of [['free-guide', '8.5in', '11in'], ['reset-calendar', '11in', '8.5in']]) { await open(f + '.html'); await p.pdf({ path: path.join(__dirname, f + '.pdf'), width: w, height: h, printBackground: true, tagged: true }); }
  for (const [f, o] of [['free-guide', 'cover-free-guide'], ['reset-calendar', 'cover-reset'], ['owners-cover', 'cover-owners-guide']]) { await open(f + '.html'); await p.locator('.page').first().screenshot({ path: path.join(__dirname, o + '.jpg'), type: 'jpeg', quality: 84 }); }
  await b.close();
})();
