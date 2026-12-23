// 4:3 pictures of our own guides and printables. The gear pictures are drawn by studio.js.
// Run: node scenes.js, then look at the sheet it saves before publishing.
const { chromium } = require('playwright'); const fs = require('fs'); const path = require('path');
const pdf = path.join(__dirname, '../pdf'), img = path.join(__dirname, '../../wp-content/themes/shepherd-editorial/assets/img');
const uri = (f, t = 'jpeg') => `data:image/${t};base64,` + fs.readFileSync(f).toString('base64');
const css = '<style>*{margin:0;box-sizing:border-box}body{width:1200px;height:900px;position:relative;overflow:hidden}.p{width:100%;height:100%;object-fit:cover;display:block}.s{position:absolute;width:310px;height:310px;border-radius:50%;border:12px solid #fff;object-fit:cover;box-shadow:0 10px 30px rgba(46,28,17,.3)}.c{position:absolute;box-shadow:0 18px 44px rgba(46,28,17,.34);border-radius:12px;display:block}</style>';
const D = {
  'bundle': ['#ffc94d', `<img class="c" style="height:690px;left:150px;top:105px;transform:rotate(-5deg)" src="${uri(img + '/cover-land-shark.webp', 'webp')}"><img class="c" style="height:690px;right:150px;top:105px;transform:rotate(5deg)" src="${uri(img + '/cover-calm-leash.webp', 'webp')}">`],
  'free-guide': ['#bcd06c', `<img class="c" style="height:780px;left:299px;top:60px;transform:rotate(-3deg)" src="${uri(pdf + '/cover-free-guide.jpg')}">`],
  'reset': ['#f8eedb', `<img class="c" style="width:1000px;left:100px;top:64px;transform:rotate(-2deg)" src="${uri(pdf + '/cover-reset.jpg')}">`],
};
(async () => {
  const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1200, height: 900 } }); const all = [];
  const shot = async (n, html) => { await p.setContent(css + html); await p.evaluate(() => Promise.all([...document.images].map(i => i.decode()))); const f = path.join(__dirname, 'scenes', n + '.jpg'); await p.screenshot({ path: f, type: 'jpeg', quality: 86 }); all.push(f); };
  for (const [k, [bg, h]] of Object.entries(D)) await shot('guide-' + k, `<div style="background:${bg};width:100%;height:100%"></div>${h}`);
  await p.setViewportSize({ width: 1600, height: 1240 }); await p.setContent('<body style="margin:0;display:grid;grid-template-columns:repeat(4,1fr);gap:8px">' + all.map(f => `<img style="width:100%" src="${uri(f)}">`).join('')); await p.waitForTimeout(500); await p.screenshot({ path: path.join(require('os').tmpdir(), 'guide-sheet.png') }); await b.close();
})();
