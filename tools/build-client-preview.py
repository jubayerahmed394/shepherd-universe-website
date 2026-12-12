#!/usr/bin/env python3
"""Validate and package the client preview (client-preview/).

    python3 tools/build-client-preview.py [output.zip]

1. Regenerates media/credits.js from media/credits.json, adding
   window.SU_MEDIA_SIZES (the real pixel size of every .webp and -sm.webp,
   read from the files) so srcset width descriptors are always accurate.
2. Checks content.js (needs Node.js): every image key exists in MEDIA, every
   MEDIA file exists in /media at both sizes with alt text and a credit,
   every gear/playbook/checklist link points to a real story or guide, every
   gear item has a problem and a why, and every slug is unique.
3. Reports media audit notes: files in /media that MEDIA does not use
   (orphans), MEDIA keys no page uses, and credits with no MEDIA entry.
4. Zips the folder (default: dist/shepherd-universe-client-preview.zip).
Exits non-zero, and writes no zip, if a check fails. Audit notes do not fail.
"""
import json, os, struct, subprocess, sys, zipfile

ROOT = os.path.normpath(os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'client-preview'))
MEDIA = os.path.join(ROOT, 'media')
OUT = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, '..', 'dist', 'shepherd-universe-client-preview.zip')


def webp_size(path):
    """Width and height from a WebP header (VP8, VP8L or VP8X). No Pillow needed."""
    with open(path, 'rb') as f:
        head = f.read(30)
    if head[:4] != b'RIFF' or head[8:12] != b'WEBP':
        raise ValueError('not a WebP file: ' + path)
    chunk = head[12:16]
    if chunk == b'VP8X':
        return 1 + int.from_bytes(head[24:27], 'little'), 1 + int.from_bytes(head[27:30], 'little')
    if chunk == b'VP8L':
        b = int.from_bytes(head[21:25], 'little')
        return (b & 0x3FFF) + 1, ((b >> 14) & 0x3FFF) + 1
    if chunk == b'VP8 ':
        w, h = struct.unpack('<HH', head[26:30])
        return w & 0x3FFF, h & 0x3FFF
    raise ValueError('unknown WebP chunk in ' + path)


# 1. credits.js with real sizes
credits = json.load(open(os.path.join(MEDIA, 'credits.json'), encoding='utf-8'))
sizes, bad = {}, []
for name in sorted(os.listdir(MEDIA)):
    if not name.endswith('.webp') or name.endswith('-sm.webp'):
        continue
    base = name[:-5]
    small = os.path.join(MEDIA, base + '-sm.webp')
    try:
        w, h = webp_size(os.path.join(MEDIA, name))
        sw, sh = webp_size(small) if os.path.exists(small) else (w, h)
    except ValueError as e:
        bad.append(str(e))
        continue
    sizes[base] = {'w': w, 'h': h, 'sw': sw, 'sh': sh}
if bad:
    sys.exit('Media check failed:\n  ' + '\n  '.join(bad))
with open(os.path.join(MEDIA, 'credits.js'), 'w', encoding='utf-8') as f:
    f.write('/* Photo credits and image sizes. Generated from media/credits.json and the\n')
    f.write('   .webp files by tools/build-client-preview.py. Do not edit by hand. */\n')
    f.write('window.SU_CREDITS = ' + json.dumps(credits, indent=1, ensure_ascii=False) + ';\n')
    f.write('window.SU_MEDIA_SIZES = ' + json.dumps(sizes, separators=(',', ':')) + ';\n')

# 2 and 3. content checks and media audit
CHECK = r"""
global.window = {}; require(process.argv[1]); require(process.argv[2]);
const fs = require('fs'), path = require('path'), C = window.SU_CONTENT, dir = path.dirname(process.argv[1]);
const errors = [], notes = [], keys = Object.keys(C.media);
const articles = C.stories.concat(C.guides), slugs = articles.map(a => a.slug);
const used = articles.map(a => a.image).concat(C.films.map(f => f.image), C.community.map(d => d.image), C.playbooks.map(p => p.image), ['hero']);
articles.forEach(a => a.body.forEach(b => b && b.img && used.push(b.img)));
used.filter(k => !keys.includes(k)).forEach(k => errors.push('image key not in MEDIA: ' + k));
keys.forEach(k => ['.webp', '-sm.webp'].forEach(s => { if (!fs.existsSync(path.join(dir, 'media', C.media[k].file + s))) errors.push('missing file: media/' + C.media[k].file + s); }));
keys.forEach(k => { if (!C.media[k].alt) errors.push('missing alt text: ' + k); });
const credited = window.SU_CREDITS.map(c => c.file);
keys.forEach(k => { if (!credited.includes(C.media[k].file)) errors.push('no credit in media/credits.json for: ' + C.media[k].file); });
C.gear.forEach(g => {
  if (g.story && !slugs.includes(g.story)) errors.push('gear links to unknown slug: ' + g.story);
  if (!g.problem || !g.why) errors.push('gear item needs problem and why: ' + g.name);
  (g.for || []).forEach(c => { if (!C.categories.some(x => x.id === c)) errors.push('gear "for" has unknown topic: ' + c); });
});
C.playbooks.forEach(p => p.items.forEach(s => { if (!slugs.includes(s)) errors.push('playbook links to unknown slug: ' + s); }));
const ids = [];
C.site.checklist.groups.forEach(g => g.items.forEach(i => {
  if (i.link && !slugs.includes(i.link)) errors.push('checklist links to unknown slug: ' + i.link);
  if (ids.includes(i.id)) errors.push('duplicate checklist id: ' + i.id); ids.push(i.id);
}));
articles.forEach(a => { if (!C.categories.some(c => c.id === a.category)) errors.push('unknown category on ' + a.slug + ': ' + a.category); });
slugs.filter((s, i) => slugs.indexOf(s) !== i).forEach(s => errors.push('duplicate slug: ' + s));
const files = [...new Set(fs.readdirSync(path.join(dir, 'media')).filter(f => f.endsWith('.webp')).map(f => f.replace(/(-sm)?\.webp$/, '')))];
const registered = keys.map(k => C.media[k].file);
files.filter(f => !registered.includes(f)).forEach(f => notes.push('orphan file (not in MEDIA): media/' + f + '.webp'));
keys.filter(k => !used.includes(k)).forEach(k => notes.push('MEDIA key not used on any page: ' + k));
credited.filter(f => !registered.includes(f)).forEach(f => notes.push('credit with no MEDIA entry: ' + f));
const heroes = {}; articles.forEach(a => (heroes[a.image] = heroes[a.image] || []).push(a.slug));
Object.keys(heroes).filter(k => heroes[k].length > 1).forEach(k => notes.push('hero photo shared by ' + heroes[k].join(', ') + ': ' + k));
console.log(JSON.stringify({ errors, notes, stories: C.stories.length, guides: C.guides.length, photos: keys.length, gear: C.gear.length }));
"""
res = subprocess.run(['node', '-e', CHECK, os.path.join(ROOT, 'content.js'), os.path.join(MEDIA, 'credits.js')], capture_output=True, text=True)
if res.returncode:
    sys.exit('content.js could not be loaded:\n' + res.stderr)
report = json.loads(res.stdout)
if report['errors']:
    sys.exit('Content check failed:\n  ' + '\n  '.join(report['errors']))
print('Content OK: %(stories)d stories, %(guides)d guides, %(gear)d gear notes, %(photos)d photos.' % report)
print('Media audit: ' + ('clean (no orphans, unused keys or stray credits).' if not report['notes'] else '\n  ' + '\n  '.join(report['notes'])))

# 4. package
os.makedirs(os.path.dirname(os.path.abspath(OUT)), exist_ok=True)
with zipfile.ZipFile(OUT, 'w', zipfile.ZIP_DEFLATED) as z:
    for base, _, files in os.walk(ROOT):
        for name in sorted(files):
            full = os.path.join(base, name)
            z.write(full, os.path.join('shepherd-universe-client-preview', os.path.relpath(full, ROOT)))
print('Wrote', os.path.abspath(OUT), '(%.1f MB)' % (os.path.getsize(OUT) / 1e6))
