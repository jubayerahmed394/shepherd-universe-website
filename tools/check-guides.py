#!/usr/bin/env python3
"""Check the bundle PDFs before they are sold. Keep the PDFs outside this repository.

python3 -I tools/check-guides.py FOLDER
Finds the three guides by file name and checks page count, old brand names, links,
"vet-checked" style claims, the disclaimer and blank pages. Exit code 1 = not ready.
"""
import re, sys, pathlib
import pypdf

WANT = {'Land Shark to Best Friend': (r'land.?shark', 52), 'Calm on the Leash': (r'calm.*leash', 59),
        '10 Mistakes bonus': (r'10.?mistakes', 16)}
BRANDS = re.compile(r'loyal\s*paw\w*|shepherd\s?gear\w*|dooglike|myshopify', re.I)
CLAIMS = re.compile(r'vet(?:erinarian)?[- ](?:checked|approved|reviewed|endorsed)', re.I)
LINKS = re.compile(r'(?:https?://|www\.)\S+|\b[\w.-]+\.(?:com|co|net|org)\b\S*|[\w.+-]+@[\w.-]+', re.I)

def check(path, pages):
    r = pypdf.PdfReader(str(path)); bad = []; note = []
    if len(r.pages) != pages: bad.append(f'{len(r.pages)} pages, expected {pages}')
    text = [p.extract_text() or '' for p in r.pages]; links = set()
    for n, (p, t) in enumerate(zip(r.pages, text), 1):
        found = [t] + LINKS.findall(t)
        for a in p.get('/Annots') or []:
            uri = (a.get_object().get('/A') or {}).get('/URI')
            if uri: found.append(str(uri)); links.add(str(uri))
        links.update(LINKS.findall(t))
        for m in {m.group(0) for f in found for m in BRANDS.finditer(f)}: bad.append(f'page {n}: old or wrong brand "{m}"')
        for m in CLAIMS.findall(t): bad.append(f'page {n}: claim "{m}"')
        if not t.strip() and '/XObject' not in (p.get('/Resources') or {}): bad.append(f'page {n}: blank')
    if not ''.join(text).strip(): bad.append('no readable text: check it by eye')
    meta = ' '.join(str(v) for v in (r.metadata or {}).values())
    if BRANDS.search(meta): bad.append('old brand in the file properties')
    if not re.search(r'not a substitute|not replace|n.t replace|general educational', ' '.join(text), re.I): bad.append('no "not a substitute for your vet" note found')
    return bad, sorted(links)

def main():
    files = sorted(pathlib.Path(sys.argv[1]).glob('**/*.pdf')); ok = True
    for name, (pat, pages) in WANT.items():
        hits = [f for f in files if re.search(pat, f.name, re.I)]
        if len(hits) != 1:
            ok = False; print(f'MISSING  {name}' if not hits else f'TWICE    {name}: {[f.name for f in hits]}'); continue
        bad, links = check(hits[0], pages); ok &= not bad
        print(f'{"FAIL" if bad else "PASS"}     {name}: {hits[0].name}'); [print('         -', b) for b in bad]
        print('         links:', ', '.join(links) or 'none')
    print('\nReady to sell.' if ok else '\nNot ready.'); sys.exit(0 if ok else 1)
main()
