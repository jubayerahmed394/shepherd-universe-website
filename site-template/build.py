#!/usr/bin/env python3
"""Bundle the template into ONE self-contained HTML file for previews.

Usage:  python3 build.py
Output: dist/shepherd-universe-preview.html  (CSS, JS and images inlined)

The multi-file version (index.html + assets/) remains the editable source.
"""
import base64
import os
import re

HERE = os.path.dirname(os.path.abspath(__file__))
read = lambda p: open(os.path.join(HERE, p), encoding='utf-8').read()

html = read('index.html')
css = read('assets/css/styles.css')
content = read('assets/js/content.js')
app = read('assets/js/app.js')

def data_uri(path):
    with open(os.path.join(HERE, path), 'rb') as f:
        return 'data:image/webp;base64,' + base64.b64encode(f.read()).decode('ascii')

# Inline every image referenced in content.js.
content = re.sub(r"'(assets/img/[^']+\.webp)'", lambda m: "'" + data_uri(m.group(1)) + "'", content)

html = html.replace('<link rel="stylesheet" href="assets/css/styles.css">', '<style>\n' + css + '\n</style>')
html = html.replace('<script src="assets/js/content.js"></script>', '<script>\n' + content + '\n</script>')
html = html.replace('<script src="assets/js/app.js"></script>', '<script>\n' + app + '\n</script>')

os.makedirs(os.path.join(HERE, 'dist'), exist_ok=True)
out = os.path.join(HERE, 'dist', 'shepherd-universe-preview.html')
with open(out, 'w', encoding='utf-8') as f:
    f.write(html)
print(f'Built {os.path.relpath(out, HERE)} ({os.path.getsize(out) // 1024} KB)')
