#!/usr/bin/env python3
"""Put the emails in content/emails.md into Kit as broadcasts.

  KIT_API_KEY=... python3 tools/kit-emails.py            create or update them all
  KIT_API_KEY=... python3 tools/kit-emails.py --list     show what Kit has

Broadcasts work on Kit's free plan; sequences do not. "send: draft" stays a draft.
Times are US Eastern. An email that has already been sent is left alone. Never commit the key.
"""
import html, json, os, pathlib, re, sys, urllib.error, urllib.request
from datetime import datetime, timezone
from zoneinfo import ZoneInfo

API = 'https://api.kit.com/v4/'


def call(method, path, body=None):
    req = urllib.request.Request(API + path, method=method, data=json.dumps(body).encode() if body is not None else None,
                                 headers={'X-Kit-Api-Key': os.environ['KIT_API_KEY'], 'Content-Type': 'application/json', 'User-Agent': 'curl/8'})
    try:
        with urllib.request.urlopen(req, timeout=30) as r:
            return json.loads(r.read() or b'{}')
    except urllib.error.HTTPError as e:
        sys.exit(f'{method} {path}: HTTP {e.code} {e.read().decode()[:400]}')


def inline(t):
    t = html.escape(t, quote=False)
    t = re.sub(r'\[([^\]]+)\]\((https://[^)]+)\)', r'<a href="\2">\1</a>', t)
    t = re.sub(r'\*\*(.+?)\*\*', r'<strong>\1</strong>', t)
    return re.sub(r'\*(.+?)\*', r'<em>\1</em>', t)


def to_html(md):
    out = []
    for block in re.split(r'\n\s*\n', md.strip()):
        if block.startswith('- '):
            out.append('<ul>' + ''.join(f'<li>{inline(l[2:])}</li>' for l in block.split('\n')) + '</ul>')
        else:
            out.append(f'<p>{inline(block)}</p>')
    return '\n'.join(out + ['<p>The Shepherd Universe team</p>', '<p><em>General information, not veterinary advice.</em></p>'])


def emails():
    text = (pathlib.Path(__file__).parent.parent / 'content/emails.md').read_text()
    for part in re.split(r'^=== ', text, flags=re.M)[1:]:
        head, body = part.split('\n\n', 1)
        lines = head.split('\n')
        yield lines[0].strip(), dict(l.split(': ', 1) for l in lines[1:]), to_html(body)


def main():
    existing = {b['description']: b for b in call('GET', 'broadcasts?per_page=500')['broadcasts'] if b.get('description')}
    if '--list' in sys.argv:
        for d, b in existing.items():
            print(b['id'], b.get('status'), b.get('send_at'), d, '|', b['subject'])
        return
    for name, m, content in emails():
        old = existing.get(name)
        if old and old.get('status') not in ('draft', 'scheduled', None):
            print(name, 'left alone:', old['status'])
            continue
        when = None
        if m['send'] != 'draft':
            t = datetime.fromisoformat(m['send']).replace(tzinfo=ZoneInfo('America/New_York')).astimezone(timezone.utc)
            if t <= datetime.now(timezone.utc):
                print(name, 'skipped: its date has passed')
                continue
            when = t.strftime('%Y-%m-%dT%H:%M:%SZ')
        flt = []
        if m['to'] != 'everyone':
            tag = call('POST', 'tags', {'name': m['to']})['tag']['id']
            flt = [{'all': [{'type': 'tag', 'ids': [tag]}]}]
        body = {'subject': m['subject'], 'preview_text': m['preview'], 'content': content, 'description': name, 'public': False,
                'published_at': None, 'send_at': when, 'subscriber_filter': flt}
        b = call('PUT' if old else 'POST', f"broadcasts/{old['id']}" if old else 'broadcasts', body)['broadcast']
        print(name, '->', b['id'], b.get('status'), b.get('send_at'), json.dumps(b.get('subscriber_filter')))


main()
