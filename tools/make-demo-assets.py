"""Builds the theme's demo image crops (WebP) from tools/sample-media/licensed.

Usage: python3 tools/make-demo-assets.py
All sources are CC0 (see docs/IMAGE_CREDITS.md). Re-run after changing a source.
"""
import os
from PIL import Image

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, 'tools/sample-media/licensed')
OUT = os.path.join(ROOT, 'wp-content/themes/shepherd-universe/assets/img/demo')

# output name: (source, width, height, focal x 0-1, focal y 0-1)
JOBS = {
    'hero-2400': ('gsd-hero', 2400, 1200, 0.62, 0.45),
    'hero-1400': ('gsd-hero', 1400, 900, 0.66, 0.45),
    'hero-800':  ('gsd-hero', 800, 1000, 0.70, 0.45),
    # Films (planned series posters, 4:5)
    'film-work': ('huskies-harness', 720, 900, 0.5, 0.5),
    'film-rescue': ('senior-lab', 720, 900, 0.5, 0.5),
    'film-puppy': ('gsd-puppy-grass', 720, 900, 0.45, 0.5),
    # Shop category tiles (4:5)
    'cat-walking-gear': ('beagle-beach', 640, 800, 0.45, 0.5),
    'cat-harnesses': ('beagle-harness', 640, 800, 0.4, 0.5),
    'cat-collars-leashes': ('dane-collar', 640, 800, 0.45, 0.5),
    'cat-toys-play': ('collie-play', 640, 800, 0.62, 0.5),
    'cat-travel-outdoor': ('frenchie-lifevest', 640, 800, 0.4, 0.5),
    'cat-home-comfort': ('dachshund-sofa', 640, 800, 0.5, 0.55),
    'cat-apparel': ('westie-coat', 640, 800, 0.5, 0.5),
    'cat-grooming': ('gsd-longcoat', 640, 800, 0.5, 0.4),
    # Community (3:2 and 1:1)
    'story-hug': ('golden-cream', 900, 600, 0.5, 0.45),
    'story-arms': ('puppy-arms', 900, 600, 0.5, 0.5),
    'story-car': ('dog-car-window', 900, 600, 0.5, 0.5),
    'feed-beach': ('dalmatian-beach', 800, 800, 0.4, 0.5),
    'feed-glasses': ('dog-glasses', 800, 800, 0.5, 0.5),
    'feed-yawn': ('basset-yawn', 800, 800, 0.6, 0.5),
    'feed-park': ('dogs-park', 800, 800, 0.35, 0.6),
    'avatar-1': ('gsd-portrait', 160, 160, 0.5, 0.35),
    'avatar-2': ('golden-grass', 160, 160, 0.55, 0.3),
    'avatar-3': ('beagle-grass', 160, 160, 0.4, 0.45),
    'avatar-4': ('husky-blue', 160, 160, 0.5, 0.4),
    'group-gsd': ('gsd-dandelions', 640, 400, 0.6, 0.4),
    'gsd-feature': ('gsd-running', 900, 1100, 0.5, 0.45),
    'group-puppy': ('frenchie-blanket', 640, 400, 0.5, 0.5),
    'group-outdoor': ('husky-snow', 640, 400, 0.5, 0.5),
    # Academy (3:2)
    'course-puppy': ('gsd-puppy-deck', 900, 600, 0.45, 0.5),
    'course-walking': ('chihuahua-sweater', 900, 600, 0.45, 0.5),
    'course-body': ('basset-yawn', 900, 600, 0.6, 0.5),
    'course-senior': ('senior-lab', 900, 600, 0.5, 0.5),
    'course-recall': ('collie-play', 900, 600, 0.6, 0.5),
    'course-breed': ('gsd-closeup', 900, 600, 0.5, 0.4),
    # Directory (3:2)
    'dir-trainer': ('chihuahua-sweater', 720, 480, 0.3, 0.5),
    'dir-groomer': ('westie-coat', 720, 480, 0.5, 0.5),
    'dir-vet': ('lab-heather', 720, 480, 0.5, 0.5),
    'dir-boarding': ('dachshund-sofa', 720, 480, 0.5, 0.5),
    'dir-walker': ('beagle-beach', 720, 480, 0.45, 0.5),
    'dir-breeder': ('gsd-puppy-grass', 720, 480, 0.45, 0.5),
    # Pages
    'partners': ('dogs-park', 1400, 900, 0.4, 0.55),
    'about': ('gsd-dandelions', 1400, 900, 0.6, 0.45),
    'join': ('golden-grass', 1000, 1100, 0.5, 0.45),
    'academy-hero': ('collie-woods', 1000, 1100, 0.5, 0.45),
    'directory-hero': ('lab-heather', 1400, 800, 0.45, 0.5),
    'community-hero': ('dogs-park', 1400, 800, 0.4, 0.55),
    'newsletter': ('pug-sleep', 900, 600, 0.6, 0.5),
}

def crop(im, w, h, fx, fy):
    sw, sh = im.size
    scale = max(w / sw, h / sh)
    im = im.resize((round(sw * scale), round(sh * scale)), Image.LANCZOS)
    sw, sh = im.size
    left = min(max(round(fx * sw - w / 2), 0), sw - w)
    top = min(max(round(fy * sh - h / 2), 0), sh - h)
    return im.crop((left, top, left + w, top + h))

for name, (src, w, h, fx, fy) in JOBS.items():
    im = Image.open(os.path.join(SRC, src + '.jpg')).convert('RGB')
    crop(im, w, h, fx, fy).save(os.path.join(OUT, name + '.webp'), quality=78, method=6)
print(len(JOBS), 'demo assets written to', OUT)
