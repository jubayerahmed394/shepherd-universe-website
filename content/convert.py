"""Turns the .md content files into content/seed.json (WordPress blocks). Run: python3 convert.py"""
import re, json, html, pathlib
here = pathlib.Path(__file__).parent

def inline(t):
    t = t.strip()
    t = re.sub(r'\[btn ([^\]]+)\]\(([^)]+)\)', lambda m: f'<a class="btn btn--sable" href="{url(m[2])}">{m[1]}</a>', t)
    t = re.sub(r'(?<!!)\[([^\]]+)\]\(([^)]+)\)', lambda m: f'<a href="{url(m[2])}">{m[1]}</a>', t)
    t = re.sub(r'\*\*(.+?)\*\*', r'<strong>\1</strong>', t)
    t = re.sub(r'(?<!\w)\*([^*\s][^*]*?)\*(?!\w)', r'<em>\1</em>', t)
    return t.replace(' & ', ' &amp; ')
def url(u): return '{{home}}' + u if u.startswith('/') else u
def block(name, inner, attrs=None):
    a = ' ' + json.dumps(attrs, ensure_ascii=False) if attrs else ''
    return f'<!-- wp:{name}{a} -->\n{inner}\n<!-- /wp:{name} -->'
def para(t, c=''):
    return block('paragraph', f'<p{f" class={chr(34)}{c}{chr(34)}" if c else ""}>{inline(t)}</p>', {'className': c} if c else None)
def head(t, l, c=''):
    at = {} if l == 2 else {'level': l}
    if c: at['className'] = c
    return block('heading', f'<h{l} class="wp-block-heading{" " + c if c else ""}">{inline(t)}</h{l}>', at or None)
def lst(items, ordered=False, c=''):
    tag = 'ol' if ordered else 'ul'
    at = ({'ordered': True} if ordered else {}) | ({'className': c} if c else {})
    li = '\n'.join(block('list-item', f'<li>{inline(i)}</li>') for i in items)
    return block('list', f'<{tag} class="wp-block-list{" " + c if c else ""}">{li}</{tag}>', at or None)
def table(rows):
    r = [[inline(c) for c in x.strip().strip('|').split('|')] for x in rows]
    h = ''.join(f'<th>{c}</th>' for c in r[0]); b = ''.join('<tr>' + ''.join(f'<td>{c}</td>' for c in x) + '</tr>' for x in r[1:])
    return block('table', f'<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr>{h}</tr></thead><tbody>{b}</tbody></table></figure>')
def callout(line):
    c = 'callout callout--alert' if line.startswith('!!') else 'callout'
    t, _, b = line[2:].partition('|')
    parts = [x.strip() for x in b.split('☐')]
    body = lst(parts[1:], c='checklist') if len(parts) > 2 else para(b)
    return block('group', f'<div class="wp-block-group {c}">{head(t, 3)}\n{body}</div>', {'className': c})
def image(m):
    n = m[2]
    return block('image', f'<figure class="wp-block-image size-full"><img src="{{{{img:{n}:url}}}}" alt="{html.escape(m[1])}" class="wp-image-{{{{img:{n}:id}}}}"/></figure>', {'id': f'{{{{img:{n}:id}}}}', 'sizeSlug': 'full'}).replace(f'"{{{{img:{n}:id}}}}"', f'{{{{img:{n}:id}}}}', 1)

def convert(text, name):
    lines = text.strip('\n').split('\n'); out = []; stack = []; i = 0; prev = ''
    while i < len(lines):
        l = lines[i].strip()
        if not l: i += 1; continue
        if l.startswith(':::'):
            c = l[3:].strip()
            if not c and ('lp-hero__grid' in prev or prev.endswith('lp-two')): c = 'div'
            if c:
                cls = {'div': '', 'x': 'lp-item'}.get(c, c)
                stack.append(c); at = {'className': cls} if cls else None
                out.append(f'<!-- wp:group{" " + json.dumps(at) if at else ""} -->\n<div class="wp-block-group{" " + cls if cls else ""}">')
            else:
                assert stack, f'{name}: extra close at line {i}'
                stack.pop(); out.append('</div>\n<!-- /wp:group -->')
            prev = l; i += 1; continue
        prev = l
        m = re.match(r'\{([\w -]+)\} (.*)', l); c = ''
        if m: c, l = m[1], m[2]
        if re.match(r'(!!|\+\+) ', l): out.append(callout(l))
        elif (h := re.match(r'(#{1,4}) (.*)', l)): out.append(head(h[2], len(h[1]), c))
        elif l.startswith('> '): out.append(block('quote', f'<blockquote class="wp-block-quote">{para(l[2:])}</blockquote>'))
        elif l.startswith('|'):
            r = []
            while i < len(lines) and lines[i].strip().startswith('|'): r.append(lines[i]); i += 1
            out.append(table(r)); continue
        elif re.match(r'(- |\d+\. )', l):
            o = l[0].isdigit(); r = []
            while i < len(lines) and re.match(r'(- |\d+\. )', lines[i].strip()): r.append(re.sub(r'^(- |\d+\. )', '', lines[i].strip())); i += 1
            out.append(lst(r, o)); continue
        elif (im := re.match(r'!\[([^\]]*)\]\(img:([\w-]+)\)$', l)): out.append(image(im))
        elif l.startswith('[su_'): out.append(block('shortcode', l))
        elif l.startswith('<'): out.append(block('html', l))
        else: out.append(para(l, c))
        i += 1
    assert not stack, f'{name}: unclosed {stack}'
    return '\n\n'.join(out)

def load(f):
    res = []
    for part in re.split(r'^=== ', (here / f).read_text(), flags=re.M)[1:]:
        slug, _, rest = part.partition('\n'); meta, _, body = rest.partition('\n\n')
        d = {'slug': slug.strip()}
        for l in meta.strip().split('\n'):
            k, _, v = l.partition(':'); d[k.strip()] = v.strip()
        d['content'] = convert(body, slug); d['words'] = len(re.findall(r'\w+', body)); res.append(d)
    return res

data = {'posts': load('articles-1.md') + load('articles-2.md') + load('articles-3.md') + load('articles-4.md') + load('articles-5.md'), 'courses': load('courses.md'), 'breeds': load('breeds.md'), 'pages': load('pages.md')}
for d in data['posts'] + data['pages']:
    if len(d.get('seo', '')) > 62: print('long title', d['slug'], len(d['seo']))
    if not 110 <= len(d.get('desc', '')) <= 160: print('desc length', d['slug'], len(d.get('desc', '')))
(here / 'seed.json').write_text(json.dumps(data, ensure_ascii=False, indent=1))
print({k: len(v) for k, v in data.items()})
