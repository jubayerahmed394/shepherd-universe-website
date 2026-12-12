#!/usr/bin/env python3
"""Validate and package the client preview (client-preview/).

    python3 tools/build-client-preview.py [output.zip]

1. Regenerates media/credits.js from media/credits.json.
2. Checks content.js: every image key exists in MEDIA, every MEDIA file exists
   in /media (both sizes), every gear/playbook link points to a real story or
   guide, and every slug is unique. Needs Node.js for this step.
3. Zips the folder (default: dist/shepherd-universe-client-preview.zip).
Exits non-zero, and writes no zip, if a check fails.
"""
import json, os, subprocess, sys, zipfile

ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'client-preview')
ROOT = os.path.normpath(ROOT)
OUT = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, '..', 'dist', 'shepherd-universe-client-preview.zip')

credits = json.load(open(os.path.join(ROOT, 'media', 'credits.json'), encoding='utf-8'))
with open(os.path.join(ROOT, 'media', 'credits.js'), 'w', encoding='utf-8') as f:
    f.write('/* Photo credits. Generated from media/credits.json by tools/build-client-preview.py. */\n')
    f.write('window.SU_CREDITS = ' + json.dumps(credits, indent=1, ensure_ascii=False) + ';\n')

CHECK = r"""
global.window = {}; require(process.argv[1]);
const fs = require('fs'), path = require('path'), C = window.SU_CONTENT, dir = path.dirname(process.argv[1]);
const errors = [], keys = Object.keys(C.media);
const articles = C.stories.concat(C.guides), slugs = articles.map(a => a.slug);
const used = articles.map(a => a.image).concat(C.films.map(f => f.image), C.community.map(d => d.image), C.playbooks.map(p => p.image), ['hero']);
articles.forEach(a => a.body.forEach(b => b && b.img && used.push(b.img)));
used.filter(k => !keys.includes(k)).forEach(k => errors.push('image key not in MEDIA: ' + k));
keys.forEach(k => ['.webp', '-sm.webp'].forEach(s => { if (!fs.existsSync(path.join(dir, 'media', C.media[k].file + s))) errors.push('missing file: media/' + C.media[k].file + s); }));
keys.forEach(k => { if (!C.media[k].alt) errors.push('missing alt text: ' + k); });
C.gear.forEach(g => { if (g.story && !slugs.includes(g.story)) errors.push('gear links to unknown slug: ' + g.story); });
C.playbooks.forEach(p => p.items.forEach(s => { if (!slugs.includes(s)) errors.push('playbook links to unknown slug: ' + s); }));
articles.forEach(a => { if (!C.categories.some(c => c.id === a.category)) errors.push('unknown category on ' + a.slug + ': ' + a.category); });
slugs.filter((s, i) => slugs.indexOf(s) !== i).forEach(s => errors.push('duplicate slug: ' + s));
console.log(JSON.stringify({ errors, stories: C.stories.length, guides: C.guides.length, photos: keys.length }));
"""
res = subprocess.run(['node', '-e', CHECK, os.path.join(ROOT, 'content.js')], capture_output=True, text=True)
if res.returncode:
    sys.exit('content.js could not be loaded:\n' + res.stderr)
report = json.loads(res.stdout)
if report['errors']:
    sys.exit('Content check failed:\n  ' + '\n  '.join(report['errors']))
print('Content OK: %(stories)d stories, %(guides)d guides, %(photos)d photos.' % report)

os.makedirs(os.path.dirname(os.path.abspath(OUT)), exist_ok=True)
with zipfile.ZipFile(OUT, 'w', zipfile.ZIP_DEFLATED) as z:
    for base, _, files in os.walk(ROOT):
        for name in files:
            full = os.path.join(base, name)
            z.write(full, os.path.join('shepherd-universe-client-preview', os.path.relpath(full, ROOT)))
print('Wrote', os.path.abspath(OUT), '(%.1f MB)' % (os.path.getsize(OUT) / 1e6))
