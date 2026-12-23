// 4:3 product pictures: a licensed dog photo plus our drawing of the product (we have no product photos).
// The numbers are the crop: x and y in percent. Sticker: tl, tr, bl or br, always away from the dog's face.
// Run: node scenes.js, then look at scenes/_sheet.png before publishing.
const { chromium } = require('playwright'); const fs = require('fs'); const path = require('path');
const lic = path.join(__dirname, '../../tools/sample-media/licensed'), pdf = path.join(__dirname, '../pdf'), img = path.join(__dirname, '../../wp-content/themes/shepherd-editorial/assets/img');
const uri = (f, t = 'jpeg') => `data:image/${t};base64,` + fs.readFileSync(f).toString('base64');
const S = {
  'undercoat-rake': ['gsd-fluffy', 50, 0, 'bl'], 'slicker-brush': ['goldendoodle-field', 50, 30, 'br'], 'deshedding-tool': ['husky-snow', 100, 30, 'bl'],
  'tough-rubber-toy': ['dog-red-toy', 50, 66, 'tr'], 'tug-toy': ['collie-play', 30, 30, 'br'], 'flirt-pole': ['gsd-garden-run', 60, 20, 'bl'],
  'snuffle-mat': ['beagle-grass', 70, 50, 'bl'], 'long-line': ['beagle-beach', 45, 50, 'br'], 'front-clip-harness': ['huskies-harness', 60, 30, 'bl'], 'slow-feeder': ['gsd-indoors', 50, 30, 'br'],
};
const corner = { tl: 'left:44px;top:44px', tr: 'right:44px;top:44px', bl: 'left:44px;bottom:44px', br: 'right:44px;bottom:44px' };
const css = '<style>*{margin:0;box-sizing:border-box}body{width:1200px;height:900px;position:relative;overflow:hidden}.p{width:100%;height:100%;object-fit:cover;display:block}.s{position:absolute;width:310px;height:310px;border-radius:50%;border:12px solid #fff;object-fit:cover;box-shadow:0 10px 30px rgba(46,28,17,.3)}.c{position:absolute;box-shadow:0 18px 44px rgba(46,28,17,.34);border-radius:12px;display:block}</style>';
const D = {
  'bundle': ['#ffc94d', `<img class="c" style="height:690px;left:150px;top:105px;transform:rotate(-5deg)" src="${uri(img + '/cover-land-shark.webp', 'webp')}"><img class="c" style="height:690px;right:150px;top:105px;transform:rotate(5deg)" src="${uri(img + '/cover-calm-leash.webp', 'webp')}">`],
  'free-guide': ['#bcd06c', `<img class="c" style="height:780px;left:299px;top:60px;transform:rotate(-3deg)" src="${uri(pdf + '/cover-free-guide.jpg')}">`],
  'reset': ['#f8eedb', `<img class="c" style="width:1000px;left:100px;top:64px;transform:rotate(-2deg)" src="${uri(pdf + '/cover-reset.jpg')}">`],
};
(async () => {
  const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1200, height: 900 } }); const all = [];
  const shot = async (n, html) => { await p.setContent(css + html); await p.evaluate(() => Promise.all([...document.images].map(i => i.decode()))); const f = path.join(__dirname, 'scenes', n + '.jpg'); await p.screenshot({ path: f, type: 'jpeg', quality: 86 }); all.push(f); };
  for (const [k, [ph, x, y, c]] of Object.entries(S)) await shot('gear-' + k, `<img class="p" style="object-position:${x}% ${y}%" src="${uri(path.join(lic, ph + '.jpg'))}"><img class="s" style="${corner[c]}" src="${uri(path.join(__dirname, k + '.jpg'))}">`);
  for (const [k, [bg, h]] of Object.entries(D)) await shot('guide-' + k, `<div style="background:${bg};width:100%;height:100%"></div>${h}`);
  // Photo credits for the licensed photos used above.
  const cr = JSON.parse(fs.readFileSync(path.join(lic, 'credits.json'))); const out = {};
  for (const [k, [ph]] of Object.entries(S)) out['gear-' + k] = { ...cr[ph], changes: 'cropped, drawing added' };
  fs.writeFileSync(path.join(__dirname, 'scenes', 'credits.json'), JSON.stringify(out, null, 1));
  await p.setViewportSize({ width: 1600, height: 1240 }); await p.setContent('<body style="margin:0;display:grid;grid-template-columns:repeat(4,1fr);gap:8px">' + all.map(f => `<img style="width:100%" src="${uri(f)}">`).join('')); await p.waitForTimeout(500); await p.screenshot({ path: path.join('/tmp/claude-0/s/625301140576/scratchpad/ads', '_sheet.png') }); await b.close();
})();
