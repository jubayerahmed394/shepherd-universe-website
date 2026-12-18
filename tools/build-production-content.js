#!/usr/bin/env node
/*
 * Build tools/data/articles.json from client-preview/content.js (the single
 * editorial source) for tools/import-production.php.
 *
 * Usage: node tools/build-production-content.js
 *
 * Every link under SOURCES was checked on 2026-12-18 and loaded with HTTP 200
 * and a matching page title. Add a link here only after checking it the same way.
 * Links are shown as "Further reading". They point to trusted background
 * reading; they are not a claim that the organization reviewed our article.
 */
'use strict';
const fs = require('fs');
const path = require('path');

const ROOT = path.join(__dirname, '..');
global.window = {};
require(path.join(ROOT, 'client-preview/content.js'));
const C = window.SU_CONTENT;
const credits = JSON.parse(fs.readFileSync(path.join(ROOT, 'client-preview/media/credits.json'), 'utf8'));

const SOURCES = {
  akcGsd: ['American Kennel Club: German Shepherd Dog breed information', 'https://www.akc.org/dog-breeds/german-shepherd-dog/'],
  akcFollow: ['American Kennel Club: Why does my dog follow me everywhere?', 'https://www.akc.org/expert-advice/lifestyle/why-does-my-dog-follow-me-everywhere/'],
  akcBiting: ['American Kennel Club: How to stop puppy biting and train bite inhibition', 'https://www.akc.org/expert-advice/training/stop-puppy-biting/'],
  akcCrate: ['American Kennel Club: How to crate train your dog', 'https://www.akc.org/expert-advice/training/how-to-crate-train-dog/'],
  akcRecall: ['American Kennel Club: Reliable recall, teaching your dog to come when called', 'https://www.akc.org/expert-advice/training/reliable-recall-train-dogs-to-come-when-called/'],
  akcSocial: ['American Kennel Club: Puppy socialization', 'https://www.akc.org/expert-advice/training/puppy-socialization/'],
  akcCoat: ['American Kennel Club: How should you groom a double-coated dog?', 'https://www.akc.org/expert-advice/grooming/how-to-groom-a-double-coated-dog/'],
  akcBloat: ['American Kennel Club: Bloat (GDV) in dogs', 'https://www.akc.org/expert-advice/health/bloat-in-dogs/'],
  acvsGdv: ['American College of Veterinary Surgeons: Gastric dilatation-volvulus', 'https://www.acvs.org/small-animal/gastric-dilatation-volvulus/'],
  acvsHip: ['American College of Veterinary Surgeons: Hip dysplasia in dogs', 'https://www.acvs.org/small-animal/hip-dysplasia/'],
  akcHip: ['American Kennel Club: Hip dysplasia in dogs', 'https://www.akc.org/expert-advice/health/hip-dysplasia-in-dogs/'],
  ofa: ['Orthopedic Foundation for Animals (OFA): health screening databases', 'https://ofa.org/'],
  aspcaHot: ['ASPCA: Hot weather safety tips', 'https://www.aspca.org/pet-care/general-pet-care/hot-weather-safety-tips'],
  aspcaAdopt: ['ASPCA: Adoption tips', 'https://www.aspca.org/adopt-pet/adoption-tips'],
  aspcaChew: ['ASPCA: Destructive chewing', 'https://www.aspca.org/pet-care/dog-care/common-dog-behavior-issues/destructive-chewing'],
  aspcaCare: ['ASPCA: General dog care', 'https://www.aspca.org/pet-care/dog-care/general-dog-care'],
  avmaChip: ['American Veterinary Medical Association: Microchips reunite pets with families', 'https://www.avma.org/resources-tools/pet-owners/petcare/microchips-reunite-pets-families'],
  avmaVacc: ['American Veterinary Medical Association: Vaccinations', 'https://www.avma.org/resources-tools/pet-owners/petcare/vaccinations'],
  akcShots: ['American Kennel Club: Puppy vaccination schedule', 'https://www.akc.org/expert-advice/health/puppy-shots-complete-guide/'],
};

// slug => [WordPress category slug, [source keys]]
const MAP = {
  'why-your-german-shepherd-follows-you-everywhere': ['german-shepherds', ['akcFollow', 'akcGsd']],
  'land-shark-survival-guide': ['puppies', ['akcBiting', 'akcSocial']],
  'when-do-german-shepherd-ears-stand-up': ['puppies', ['akcGsd']],
  'german-shepherds-talk-back': ['german-shepherds', ['akcGsd']],
  'surviving-german-shepherd-shedding-season': ['health', ['akcCoat', 'akcGsd']],
  'ten-minute-brain-games-for-german-shepherds': ['training', ['aspcaChew', 'aspcaCare']],
  'bringing-home-a-rescue-german-shepherd': ['rescue-adoption', ['aspcaAdopt']],
  'why-german-shepherds-herd-their-families': ['training', ['akcGsd']],
  'summer-heat-rules-for-german-shepherds': ['health', ['aspcaHot']],
  'chew-toys-that-survive-a-german-shepherd': ['lifestyle', ['aspcaChew']],
  'german-shepherd-hip-health': ['health', ['acvsHip', 'akcHip', 'ofa']],
  'front-clip-or-back-clip-harness': ['lifestyle', ['aspcaCare']],
  'bored-german-shepherd-needs-a-job': ['training', ['aspcaChew', 'akcGsd']],
  'puppy-first-night-home': ['puppies', ['akcCrate', 'akcShots']],
  'bloat-gdv-warning-signs': ['health', ['akcBloat', 'acvsGdv']],
  'crate-training-without-tears': ['training', ['akcCrate']],
  'loose-leash-walking-for-strong-pullers': ['training', ['aspcaCare']],
  'teaching-a-reliable-recall': ['training', ['akcRecall']],
  'grooming-a-double-coat': ['health', ['akcCoat']],
  'puppy-first-week-plan': ['puppies', ['akcShots', 'avmaVacc', 'avmaChip', 'akcSocial']],
};

const media = (key) => {
  const m = C.media[key];
  if (!m) throw new Error('Unknown media key ' + key);
  const cr = credits.find((c) => c.file === m.file);
  if (!cr) throw new Error('No credit for ' + m.file);
  return { file: m.file, alt: m.alt, credit: cr.creator && !/not stated/i.test(cr.creator) ? cr.creator : '', source: cr.source, link: cr.link, license: cr.license };
};

const trim = (s, n) => (s.length <= n ? s : s.slice(0, s.lastIndexOf(' ', n - 1)) + '…');
const out = [];
for (const [kind, list] of [['story', C.stories], ['guide', C.guides]]) {
  for (const a of list) {
    const map = MAP[a.slug];
    if (!map) throw new Error('No category/sources mapping for ' + a.slug);
    const body = a.body.map((b) => (b && b.img ? Object.assign({}, b, { img: media(b.img) }) : b));
    out.push({
      slug: a.slug,
      kind,
      title: a.title,
      dek: a.dek,
      category: map[0],
      image: media(a.image),
      body,
      sources: map[1].map((k) => { if (!SOURCES[k]) throw new Error('Unknown source ' + k); return SOURCES[k]; }),
      seo: { title: trim(a.title, 60), description: trim(a.dek, 158) },
    });
  }
}
fs.mkdirSync(path.join(ROOT, 'tools/data'), { recursive: true });
fs.writeFileSync(path.join(ROOT, 'tools/data/articles.json'), JSON.stringify(out, null, 1) + '\n');
console.log('Wrote tools/data/articles.json: ' + out.length + ' articles, ' + out.reduce((n, a) => n + a.sources.length, 0) + ' source links.');
