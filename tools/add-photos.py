"""Adds licensed photos picked from Flickr search results to tools/sample-media/licensed. Usage: add-photos.py <dir with list.json and f<N>.jpg>"""
import json, sys, os
from PIL import Image
src = sys.argv[1]; out = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'sample-media/licensed')
L = json.load(open(src + '/list.json')); C = json.load(open(out + '/credits.json'))
# Always keep the whole photo: the site frames it (inc/focus.php). index: (name, alt, crop as fractions of width/height or None)
P = {
 0: ('gsd-lying-grass', 'German Shepherd lying in long grass with ears up', None),
 18: ('gsd-resting', 'Long-coated black and tan German Shepherd stretched out on a lawn', None),
 65: ('gsd-snow', 'German Shepherd sitting in deep snow with flakes on its chest', None),
 9: ('gsd-chew', 'Young German Shepherd sitting on grass with a large chew in its mouth', None),
 49: ('gsd-leash', 'German Shepherd walking ahead at the end of a tight leash', None),
 23: ('gsd-garden-run', 'Long-coated German Shepherd running across a lawn', None),
 17: ('gsd-ball', 'German Shepherd carrying a yellow ball on a rope', None),
 4: ('gsd-waiting', 'German Shepherd sitting and looking up at the camera', None),
 5: ('gsd-patio', 'Older German Shepherd lying on a patio', None),
 44: ('gsd-indoors', 'German Shepherd relaxing indoors beside a staircase', None),
 56: ('gsd-stick-walk', 'German Shepherd carrying a long stick along a quiet road', None),
 19: ('gsd-fluffy', 'Long-coated German Shepherd with a thick ruff lying on grass', None),
 30: ('gsd-puppy-ears', 'German Shepherd puppy with soft, folded ears sitting on someone’s lap', None),
 32: ('gsd-puppy-yard', 'Fluffy German Shepherd puppy standing in the sun with its tongue out', None),
 46: ('gsd-friendly', 'Close view of a red and black German Shepherd with a soft expression', (0, .03, 1, .8)),
 22: ('gsd-sitting', 'German Shepherd sitting on grass and watching the camera', None),
 12: ('gsd-profile', 'Long-coated German Shepherd resting on a lawn in evening light, looking to the side', None),
 3: ('gsd-lawn', 'German Shepherd lying on a sunny lawn with a stick between its paws', None),
 51: ('gsd-curb', 'German Shepherd sitting at the curb, looking to the side with an open mouth', None),
 7: ('gsd-leaves', 'German Shepherd resting on fall leaves', None),
}
for i, (n, alt, crop) in P.items():
    d = L[i]; im = Image.open(f'{src}/f{i}.jpg').convert('RGB')
    if crop:
        w, h = im.size; im = im.crop((int(crop[0]*w), int(crop[1]*h), int(crop[2]*w), int(crop[3]*h)))
    im.save(f'{out}/{n}.jpg', quality=90, optimize=True)
    lic = {'4': ('by', '2.0', 'https://creativecommons.org/licenses/by/2.0/'), '9': ('cc0', '1.0', 'https://creativecommons.org/publicdomain/zero/1.0/')}[str(d['lic'])]
    page = 'https://www.flickr.com/photos/' + (d['alias'] or d['owner'])
    C[n] = dict(title=d['title'] or 'Untitled', creator=d['user'], creator_url=page, foreign_landing_url=page + '/' + d['id'], source='flickr', provider='flickr', license=lic[0], license_version=lic[1], license_url=lic[2], alt=alt, size=list(im.size))
    if crop: C[n]['changes'] = 'cropped'
json.dump(C, open(out + '/credits.json', 'w'), indent=1, ensure_ascii=False)
