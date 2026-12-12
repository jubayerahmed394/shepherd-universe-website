/*
 * Shepherd Universe client preview: renders every view from content.js.
 * Plain script (no modules, no build step) so the preview opens straight from
 * the file system or any static host. Routes are hash-based:
 *   #/  #/stories  #/stories/<category>  #/story/<slug>  #/guides  #/guide/<slug>
 *   #/gear  #/saved  #/checklist  #/films  #/community  #/credits
 *
 * Saved stories, checklist ticks and a hidden checklist strip live in
 * localStorage on the reader's device only. Nothing is sent anywhere.
 */
(function () {
  'use strict';
  var C = window.SU_CONTENT;
  var U = C.site.ui;
  var F = C.site.forms || { mode: 'demo' };
  var SECTIONS = C.site.sections || {};
  var CREDITS = window.SU_CREDITS || [];
  var SIZES = window.SU_MEDIA_SIZES || {};
  var app = document.getElementById('app');
  var announcer = document.getElementById('su-announcer');
  C.stories.forEach(function (s) { s.type = 'story'; });
  C.guides.forEach(function (g) { g.type = 'guide'; });

  /* ---------- storage (falls back to memory if localStorage is blocked) ---------- */
  var store = (function () {
    try { localStorage.setItem('su-test', '1'); localStorage.removeItem('su-test'); return localStorage; } catch (e) {
      var m = {};
      return { getItem: function (k) { return k in m ? m[k] : null; }, setItem: function (k, v) { m[k] = String(v); }, removeItem: function (k) { delete m[k]; } };
    }
  })();
  function readJSON(k, d) { try { var v = JSON.parse(store.getItem(k)); return v == null ? d : v; } catch (e) { return d; } }
  function writeJSON(k, v) { try { store.setItem(k, JSON.stringify(v)); } catch (e) { /* storage full or blocked */ } }
  var KEY_SAVED = 'su-saved-v1', KEY_CHECK = 'su-checklist-v1', KEY_STRIP = 'su-strip-hidden-v1';

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function cat(id) { return C.categories.filter(function (c) { return c.id === id; })[0] || { id: id, label: id }; }
  function allArticles() { return C.stories.concat(C.guides); }
  function find(slug) { return allArticles().filter(function (a) { return a.slug === slug; })[0]; }
  function href(a) { return '#/' + a.type + '/' + a.slug; }
  function words(a) {
    var n = (a.title + ' ' + a.dek).split(/\s+/).length;
    a.body.forEach(function (b) {
      var t = typeof b === 'string' ? b : b.h || b.tip || b.vet || (b.list || []).join(' ') ||
        (b.steps || []).map(function (s) { return s.title + ' ' + s.text; }).join(' ') || '';
      n += t.split(/\s+/).length;
    });
    return n;
  }
  function minutes(a) { return Math.max(2, Math.round(words(a) / 200)); }
  function has(a, key) { return a.body.some(function (b) { return b && typeof b === 'object' && b[key]; }); }
  function announce(msg) { announcer.textContent = ''; setTimeout(function () { announcer.textContent = msg; }, 30); }
  var uid = 0;

  var ICON_SAVE = '<svg class="su-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4.5L5 21V4a1 1 0 0 1 1-1z"/></svg>';
  var ICON_LINK = '<svg class="su-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10 14a4.5 4.5 0 0 0 6.4 0l3.2-3.2a4.5 4.5 0 0 0-6.4-6.4L12 5.6M14 10a4.5 4.5 0 0 0-6.4 0l-3.2 3.2a4.5 4.5 0 0 0 6.4 6.4l1.2-1.2"/></svg>';
  var ICON_SHARE = '<svg class="su-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v12M7 8l5-5 5 5M5 13v7h14v-7"/></svg>';

  /* Responsive image from the MEDIA registry: the -sm file (about 720px) for
     cards and phones, the full file for heroes. Width descriptors and
     width/height come from media/credits.js, generated from the real files. */
  function img(key, opts) {
    opts = opts || {};
    var m = C.media[key];
    if (!m) return '';
    var base = 'media/' + m.file, d = SIZES[m.file] || { w: 1600, h: 1067, sw: 720, sh: 480 };
    var srcset = d.w > d.sw ? base + '-sm.webp ' + d.sw + 'w, ' + base + '.webp ' + d.w + 'w' : base + '.webp ' + d.w + 'w';
    return '<img src="' + base + (opts.eager ? '.webp' : '-sm.webp') + '" srcset="' + srcset + '" sizes="' +
      (opts.sizes || '(min-width: 1000px) 33vw, 100vw') + '" width="' + d.w + '" height="' + d.h + '" alt="' + esc(opts.decorative ? '' : m.alt) + '"' +
      ' style="object-position:' + esc(m.pos || '50% 50%') + '"' +
      (opts.eager ? ' fetchpriority="high"' : ' loading="lazy"') + ' decoding="async">';
  }

  /* ---------- saved stories ---------- */
  function savedList() { return readJSON(KEY_SAVED, []).filter(function (s) { return !!find(s); }); }
  function isSaved(slug) { return savedList().indexOf(slug) > -1; }
  function toggleSaved(slug) {
    var l = savedList(), i = l.indexOf(slug);
    if (i > -1) l.splice(i, 1); else l.unshift(slug);
    writeJSON(KEY_SAVED, l);
    return i < 0;
  }
  function saveBtn(a, withText) {
    var on = isSaved(a.slug);
    return '<button type="button" class="su-save' + (withText ? ' su-action' : '') + '" data-save="' + esc(a.slug) + '" aria-pressed="' + on + '"' +
      (withText ? '' : ' aria-label="' + esc(U.saveLabel + ': ' + a.title) + '"') + '>' + ICON_SAVE +
      (withText ? '<span class="su-save__text">' + esc(on ? U.saved : U.save) + '</span>' : '') + '</button>';
  }
  function syncSaved(slug) {
    var on = isSaved(slug);
    document.querySelectorAll('[data-save="' + slug + '"]').forEach(function (b) {
      b.setAttribute('aria-pressed', String(on));
      var t = b.querySelector('.su-save__text');
      if (t) t.textContent = on ? U.saved : U.save;
    });
    savedCount();
  }
  function savedCount() {
    var n = savedList().length;
    document.querySelectorAll('.su-nav__saved').forEach(function (a) {
      var c = a.querySelector('.su-count');
      if (!c) { c = document.createElement('span'); c.className = 'su-count'; a.appendChild(c); }
      c.innerHTML = n ? '<span class="su-visually-hidden">, </span>' + n : '';
      c.hidden = !n;
    });
    document.querySelectorAll('.su-filter--saved .su-filter__n').forEach(function (c) {
      c.innerHTML = '<span class="su-visually-hidden">, </span>' + n;
    });
  }

  /* ---------- cards ---------- */
  function pill(a) {
    return '<span class="su-tag su-tag--' + esc(a.category) + '">' + esc(cat(a.category).label) + '</span>';
  }
  function badges(a, size) {
    var b = [];
    if (size === 'std' && a.featured) b.push('<span class="su-badge su-badge--pick">' + esc(U.editorsPick) + '</span>');
    if (a.type === 'guide' && has(a, 'steps')) b.push('<span class="su-badge">' + esc(U.stepByStep) + '</span>');
    return '<span class="su-card__tags">' + pill(a) + b.join('') + '</span>';
  }
  function meta(a) {
    return '<span class="su-read">' + (a.type === 'guide' ? 'Guide, ' : '') + minutes(a) + ' min read' +
      (has(a, 'vet') ? '<span class="su-read__vet">' + esc(U.vetNote) + '</span>' : '') + '</span>';
  }

  /* Story card: the card is one link (the headline names it); the save button sits beside it. */
  function card(a, size) {
    size = size || 'std';
    return '<article class="su-card su-card--' + size + '">' +
      '<a class="su-card__link" href="' + href(a) + '">' +
      '<span class="su-card__media">' + img(a.image, { decorative: true, sizes: size === 'lead' ? '(min-width: 1000px) 60vw, 100vw' : size === 'row' ? '(min-width: 1000px) 140px, (min-width: 640px) 30vw, 34vw' : '(min-width: 1000px) 30vw, (min-width: 640px) 50vw, 100vw', eager: size === 'lead' }) + '</span>' +
      '<span class="su-card__body">' + badges(a, size) +
      '<span class="su-card__title">' + esc(a.title) + '</span>' +
      (size === 'lead' ? '<span class="su-card__dek">' + esc(a.dek) + '</span>' : '') +
      meta(a) + '</span></a>' + saveBtn(a) + '</article>';
  }

  function sectionHead(title, dek, link, linkLabel, id) {
    return '<header class="su-head"><div><h2 class="su-head__title"' + (id ? ' id="' + id + '"' : '') + '>' + esc(title) + '</h2>' +
      (dek ? '<p class="su-head__dek">' + esc(dek) + '</p>' : '') + '</div>' +
      (link ? '<a class="su-head__more" href="' + link + '">' + esc(linkLabel) + '</a>' : '') + '</header>';
  }

  /* Topic pills with counts, plus a Saved pill. active: category id, '' for all, 'saved'. */
  function filterBar(active) {
    var items = [{ id: '', label: U.filterAll, href: '#/stories', n: C.stories.length }].concat(C.categories.map(function (c) {
      return { id: c.id, label: c.label, href: '#/stories/' + c.id, n: C.stories.filter(function (s) { return s.category === c.id; }).length };
    }));
    var saved = savedList().length;
    return '<nav class="su-filters" aria-label="Filter stories by topic"><ul role="list">' + items.map(function (c) {
      var on = (active || '') === c.id;
      return '<li><a class="su-filter" href="' + c.href + '"' + (on ? ' aria-current="true"' : '') + '>' + esc(c.label) +
        '<span class="su-filter__n"><span class="su-visually-hidden">, </span>' + c.n + '<span class="su-visually-hidden"> stories</span></span></a></li>';
    }).join('') +
      '<li><a class="su-filter su-filter--saved" href="#/saved"' + (active === 'saved' ? ' aria-current="true"' : '') + '>' + ICON_SAVE + esc(U.filterSaved) +
      '<span class="su-filter__n"><span class="su-visually-hidden">, </span>' + saved + '</span></a></li>' +
      '</ul></nav>';
  }

  /* ---------- gear: Problem -> Why it helps -> Guide ---------- */
  function gearCard(g, full) {
    var s = find(g.story);
    return '<li class="su-gear__item"><span class="su-gear__cat">' + esc(g.category) + '</span><h3 class="su-gear__name">' + esc(g.name) + '</h3>' +
      '<dl class="su-gear__flow">' +
      '<div class="su-gear__step su-gear__step--problem"><dt>The problem</dt><dd>' + esc(g.problem) + '</dd></div>' +
      '<div class="su-gear__step su-gear__step--why"><dt>Why it helps</dt><dd>' + esc(g.why) + '</dd></div>' +
      (full ? '<div class="su-gear__step su-gear__step--look"><dt>What to look for</dt><dd><ul class="su-gear__look">' + g.look.map(function (l) { return '<li>' + esc(l) + '</li>'; }).join('') + '</ul></dd></div>' : '') +
      '</dl>' +
      (s ? '<a class="su-gear__action" href="' + href(s) + '"><span class="su-gear__action-label">' + (s.type === 'guide' ? 'Read the guide' : 'Read the story') + '</span>' + esc(s.title) + '</a>' : '') + '</li>';
  }
  function gearFor(a) {
    var direct = C.gear.filter(function (g) { return g.story === a.slug; });
    var topical = C.gear.filter(function (g) { return direct.indexOf(g) < 0 && (g.for || []).indexOf(a.category) > -1; });
    return direct.concat(topical).slice(0, 2);
  }

  /* ---------- shared blocks ---------- */
  /* ---------- email forms ----------
     One renderer for both forms. site.forms.mode decides what happens on submit:
     demo (nothing sent), fetch (in-page POST to the service form URL), native
     (classic POST in a new tab) or proxy (JSON to your own server endpoint).
     'post' is kept as an alias of 'native' for older configs. */
  var FM = F.messages || {};
  function formMode() { return F.mode === 'post' ? 'native' : (F.mode || 'demo'); }
  function formAction(list) { return list === 'checklist' ? F.checklistAction : F.newsletterAction; }
  function isLive(list) {
    var m = formMode();
    return (m === 'proxy' && !!F.proxyUrl) || ((m === 'fetch' || m === 'native') && !!formAction(list));
  }

  function signupForm(o) {
    var id = 'su-email-' + (++uid), live = isLive(o.list), mode = live ? formMode() : 'demo', action = formAction(o.list);
    return '<form class="su-signup ' + o.cls + '" novalidate data-list="' + esc(o.list) + '" data-mode="' + mode + '" data-state="idle"' +
      ' data-success="' + esc(o.success) + '" data-note="' + esc(o.note) + '"' +
      (mode === 'fetch' || mode === 'native' ? ' method="post" action="' + esc(action) + '"' : '') + (mode === 'native' ? ' target="_blank"' : '') + '>' +
      '<label class="su-visually-hidden" for="' + id + '">Email address</label>' +
      '<div class="su-hp" aria-hidden="true"><label for="' + id + '-hp">Leave this empty</label><input id="' + id + '-hp" name="su_hp" tabindex="-1" autocomplete="off"></div>' +
      '<div class="su-signup__row"><input id="' + id + '" type="email" name="' + esc(F.emailField || 'email_address') + '" autocomplete="email" inputmode="email" placeholder="you@example.com" maxlength="120" required aria-describedby="' + id + '-msg">' +
      '<button type="submit" data-label="' + esc(o.button) + '">' + esc(o.button) + '</button></div>' +
      '<label class="su-signup__consent"><input type="checkbox" name="consent" required> <span>' + esc(o.consent) + '</span></label>' +
      '<p class="su-signup__msg" id="' + id + '-msg" role="status" aria-live="polite"></p></form>';
  }

  function joinBand() {
    var n = C.site.newsletter;
    return '<section class="su-join" aria-labelledby="join-title" id="join">' +
      '<div class="su-join__media">' + img('hero', { decorative: true, sizes: '(min-width: 1000px) 50vw, 100vw' }) + '</div>' +
      '<div class="su-join__body"><h2 id="join-title" class="su-join__title">' + esc(n.title) + '</h2><p>' + esc(n.text) + '</p>' +
      signupForm({ cls: 'su-join__form', list: 'newsletter', button: n.button, consent: n.consent, success: 'Welcome to the Pack! ', note: n.previewNote }) +
      '</div></section>';
  }

  /* Slim, dismissible Starter Checklist strip. Stays hidden once dismissed (on this device). */
  function checklistStrip() {
    if (readJSON(KEY_STRIP, false)) return '';
    var k = C.site.checklist, id = 'strip-title-' + (++uid);
    return '<aside class="su-strip su-wrap" aria-labelledby="' + id + '"><div class="su-strip__inner">' +
      '<div class="su-strip__text"><h2 class="su-strip__title" id="' + id + '">' + esc(k.title) + '</h2><p>' + esc(k.strip) + ' <a href="#/checklist">' + esc(k.link) + '</a></p></div>' +
      signupForm({ cls: 'su-strip__form', list: 'checklist', button: k.button, consent: k.consent, success: k.success, note: k.previewNote }) +
      '<button type="button" class="su-strip__close" data-hide-strip aria-label="' + esc(k.dismiss) + '"><span aria-hidden="true">×</span></button>' +
      '</div></aside>';
  }

  function filmsBand(limit) {
    var films = C.films.slice(0, limit || C.films.length);
    var lead = films[0];
    return '<section class="su-films" aria-labelledby="films-title"><div class="su-wrap">' +
      sectionHead('Shepherd Universe Films', 'Short films about working dogs, puppies and second chances.', limit ? '#/films' : '', 'All films', 'films-title') +
      '<article class="su-film su-film--lead"><div class="su-film__media">' + img(lead.image, { sizes: '(min-width: 1000px) 66vw, 100vw' }) + '<span class="su-film__status">' + esc(lead.status) + '</span></div>' +
      '<div class="su-film__body"><h3 class="su-film__title">' + esc(lead.title) + '</h3><p>' + esc(lead.dek) + '</p></div></article>' +
      '<ul class="su-film-row" role="list">' + films.slice(1).map(function (f) {
        return '<li class="su-film"><div class="su-film__media">' + img(f.image, { sizes: '(min-width: 1000px) 30vw, 80vw' }) + '<span class="su-film__status">' + esc(f.status) + '</span></div><h3 class="su-film__title">' + esc(f.title) + '</h3><p>' + esc(f.dek) + '</p></li>';
      }).join('') + '</ul></div></section>';
  }

  function communityBand(full) {
    return '<section class="su-community" aria-labelledby="community-title"><div class="su-wrap">' +
      sectionHead('Community Dogs', 'Every Shepherd has a story. These example profiles show how members’ dogs will appear.', full ? '' : '#/community', 'Meet the dogs', 'community-title') +
      '<ul class="su-dogs" role="list">' + C.community.map(function (d) {
        return '<li class="su-dog"><div class="su-dog__media">' + img(d.image, { sizes: '(min-width: 1000px) 22vw, 45vw' }) + '</div>' +
          '<h3 class="su-dog__name">' + esc(d.name) + '</h3><p class="su-dog__blurb">' + esc(d.blurb) + '</p><span class="su-dog__badge">' + esc(d.detail) + '</span></li>';
      }).join('') + '</ul>' +
      '<div class="su-community__cta"><p>Share your Shepherd with the Pack: profiles, photos and stories from members, moderated with care.</p><a class="su-btn su-btn--dark" href="#join">Join the Pack</a></div>' +
      '</div></section>';
  }

  function gearBand(teaser) {
    var items = teaser ? C.gear.slice(0, 4) : C.gear;
    return '<section class="su-gear' + (teaser ? ' su-gear--teaser' : '') + '" aria-labelledby="gear-title"><div class="su-wrap">' +
      (teaser ? sectionHead('Gear That Works', 'Start with the problem, then the fix. Editorial notes, not ads.', '#/gear', 'Gear & Guides', 'gear-title')
        : '<h2 id="gear-title" class="su-gear__title">Gear notes</h2><p class="su-gear__intro">Every pick starts with a real Shepherd problem, explains why it helps, and links to the guide that shows you how.</p>') +
      '<ul class="su-gear__list" role="list">' + items.map(function (g) { return gearCard(g, !teaser); }).join('') + '</ul></div></section>';
  }

  /* ---------- views ---------- */
  function home() {
    var stories = C.stories;
    var lead = stories.filter(function (s) { return s.featured; })[0] || stories[0];
    var picks = allArticles().filter(function (a) { return a.featured && a !== lead; }).slice(0, 3);
    var used = [lead].concat(picks);
    var feed = stories.filter(function (s) { return used.indexOf(s) < 0; });
    var guides = C.guides.filter(function (g) { return used.indexOf(g) < 0; }).slice(0, 4);

    return '<h1 class="su-visually-hidden">Shepherd Universe: stories, guides and gear for German Shepherd owners</h1>' +
      '<div class="su-intro su-wrap"><p><strong>' + esc(C.site.promise) + '</strong> ' + esc(U.intro) + ' <a href="#/checklist">' + esc(U.introLink) + '</a>.</p></div>' +
      '<section class="su-top su-wrap" aria-label="Top stories">' + card(lead, 'lead') +
      '<div class="su-top__picks"><h2 class="su-top__label">Editors’ picks</h2>' + picks.map(function (a) { return card(a, 'row'); }).join('') + '</div></section>' +
      '<section class="su-feed su-wrap" aria-labelledby="feed-title">' +
      sectionHead('The Shepherd feed', 'Real behavior, real care, and plenty of land-shark energy.', '#/stories', 'All stories', 'feed-title') +
      filterBar('') +
      '<div class="su-grid">' + feed.slice(0, 6).map(function (a) { return card(a); }).join('') + '</div></section>' +
      checklistStrip() +
      (SECTIONS.films === false ? '' : filmsBand(4)) +
      '<section class="su-guides su-wrap" aria-labelledby="guides-title">' +
      sectionHead('Care & Training Guides', 'Step-by-step help for the moments every owner hits.', '#/guides', 'All guides', 'guides-title') +
      '<div class="su-grid su-grid--4">' + guides.map(function (a) { return card(a); }).join('') + '</div></section>' +
      (SECTIONS.community === false ? '' : communityBand(false)) +
      gearBand(true) +
      joinBand();
  }

  function storiesView(active) {
    var list = C.stories.filter(function (s) { return !active || s.category === active; });
    var c = active ? cat(active) : null;
    var body;
    if (list.length) {
      body = (c ? '<p class="su-results">' + list.length + (list.length === 1 ? ' story' : ' stories') + ' in ' + esc(c.label) + '. <a href="#/stories">' + esc(U.showAll) + '</a></p>' : '') +
        '<div class="su-grid">' + list.map(function (a) { return card(a); }).join('') + '</div>';
    } else {
      var guides = C.guides.filter(function (g) { return g.category === active; });
      body = '<div class="su-empty"><p class="su-empty__title">' + esc(U.filterEmpty) + '</p><a class="su-btn su-btn--dark" href="#/stories">' + esc(U.showAll) + '</a></div>' +
        (guides.length ? '<h2 class="su-guide-group__title">Guides in ' + esc(c.label) + '</h2><div class="su-grid">' + guides.map(function (a) { return card(a); }).join('') + '</div>' : '');
    }
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">' + esc(c ? c.label : 'Stories') + '</h1>' +
      '<p class="su-page__dek">' + esc(c ? c.blurb : 'Funny, moving and useful stories about life with a German Shepherd.') + '</p></header>' +
      filterBar(active || '') + body + '</section>' + checklistStrip() + joinBand();
  }

  function savedView() {
    var list = savedList().map(find);
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">' + esc(U.savedTitle) + '</h1>' +
      '<p class="su-page__dek">' + esc(U.savedDek) + '</p></header>' + filterBar('saved') +
      '<div class="su-saved">' + savedBody(list) + '</div></section>' + joinBand();
  }
  function savedBody(list) {
    if (!list.length) return '<div class="su-empty"><p class="su-empty__title">' + esc(U.savedEmpty) + '</p><a class="su-btn su-btn--dark" href="#/stories">' + esc(U.browse) + '</a></div>';
    return '<p class="su-results"><span data-saved-n>' + list.length + ' saved.</span> <button type="button" class="su-linkbtn" data-clear-saved>' + esc(U.clearSaved) + '</button></p>' +
      '<div class="su-grid">' + list.map(function (a) { return card(a); }).join('') + '</div>';
  }

  function guidesView() {
    var groups = [['training', 'Training'], ['care', 'Health & Care']];
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">Care & Training Guides</h1>' +
      '<p class="su-page__dek">Clear, step-by-step guides you can use today. Health guides are general information; your vet knows your dog best.</p></header>' +
      groups.map(function (g) {
        var list = C.guides.filter(function (a) { return a.category === g[0]; });
        return '<section class="su-guide-group"><h2 class="su-guide-group__title">' + g[1] + '</h2><div class="su-grid">' + list.map(function (a) { return card(a); }).join('') + '</div></section>';
      }).join('') + '</section>' + checklistStrip() + joinBand();
  }

  function gearView() {
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">Gear & Guides</h1>' +
      '<p class="su-page__dek">Gear we would actually use with a German Shepherd, and reading lists for the big moments. We don’t sell anything here, and no brand pays to be mentioned.</p></header>' +
      '<h2 class="su-guide-group__title">Playbooks</h2><div class="su-playbooks">' + C.playbooks.map(function (p) {
        return '<article class="su-playbook"><div class="su-playbook__media">' + img(p.image, { decorative: true, sizes: '(min-width: 1000px) 30vw, 100vw' }) + '</div>' +
          '<div class="su-playbook__body"><h3 class="su-playbook__title">' + esc(p.title) + '</h3><p>' + esc(p.dek) + '</p><ol class="su-playbook__list">' +
          p.items.map(function (slug) { var a = find(slug); return a ? '<li><a href="' + href(a) + '">' + esc(a.title) + '</a></li>' : ''; }).join('') + '</ol></div></article>';
      }).join('') + '</div></section>' + gearBand(false) + joinBand();
  }

  function checklistIds() {
    var all = [];
    C.site.checklist.groups.forEach(function (g) { g.items.forEach(function (i) { all.push(i.id); }); });
    return all;
  }
  function countDone(done, all) { return all.filter(function (id) { return done[id]; }).length; }
  function pct(done, all) { return Math.round(countDone(done, all) / all.length * 100); }
  function progressText(done, all) { return countDone(done, all) + ' of ' + all.length + ' done'; }

  /* Print/PDF cover photo. Always the FULL-size file: no srcset (print picks
     candidates at 1x and would take the 720px -sm file) and no lazy loading
     (print may never scroll it into view). Its printed width is capped by CSS
     so the photo stays at or above about 300 ppi; see tools/build-checklist-pdf.js. */
  function printCover(key) {
    var m = key && C.media[key];
    if (!m) return '';
    var d = SIZES[m.file] || { w: 1024, h: 683 };
    return '<figure class="su-print-cover su-print-only"><img src="media/' + esc(m.file) + '.webp" width="' + d.w + '" height="' + d.h + '" alt="' + esc(m.alt) + '"' +
      ' style="object-position:' + esc(m.pos || '50% 50%') + '" loading="eager" decoding="sync" data-print-img></figure>';
  }

  /* Optional note under a checklist item. noteFrom pulls the 'vet' callout
     from a guide, so the checklist and that guide can never disagree. */
  function checkNote(i) {
    var text = i.note || '';
    if (i.noteFrom) {
      var g = find(i.noteFrom), v = g && (g.body || []).filter(function (b) { return b && b.vet; })[0];
      text = v ? v.vet : text;
    }
    return text ? '<p class="su-check__note' + (i.noteFrom ? ' su-check__note--alert' : '') + '">' + esc(text) + '</p>' : '';
  }

  function checklistView() {
    var k = C.site.checklist, pdf = k.pdf || {}, done = readJSON(KEY_CHECK, {}), all = checklistIds();
    return '<section class="su-page su-wrap su-checklist"><header class="su-page__head su-checklist__head"><div><h1 class="su-page__title">' + esc(k.title) + '</h1>' +
      '<p class="su-page__dek' + (pdf.dek ? ' su-screen-only' : '') + '">' + esc(k.dek) + '</p>' +
      (pdf.dek ? '<p class="su-page__dek su-print-only">' + esc(pdf.dek) + '</p>' : '') + '</div>' + printCover(pdf.image) + '</header>' +
      '<div class="su-progress"><p class="su-progress__text" role="status" aria-live="polite" data-progress-text>' + progressText(done, all) + '</p>' +
      '<div class="su-progress__bar" aria-hidden="true"><span data-progress-bar style="width:' + pct(done, all) + '%"></span></div>' +
      '<button type="button" class="su-linkbtn" data-print>' + esc(U.print) + '</button>' +
      '<button type="button" class="su-linkbtn" data-reset-checklist>Clear all ticks</button></div>' +
      k.groups.map(function (g) {
        return '<section class="su-check-group"><h2 class="su-check-group__title">' + esc(g.title) + '</h2><ul class="su-check-list" role="list">' + g.items.map(function (i) {
          var a = i.link && find(i.link);
          return '<li class="su-check"><input type="checkbox" id="ck-' + esc(i.id) + '" data-check="' + esc(i.id) + '"' + (done[i.id] ? ' checked' : '') + '>' +
            '<label for="ck-' + esc(i.id) + '">' + esc(i.text) + checkNote(i) + '</label>' +
            (a ? '<a class="su-check__link" href="' + href(a) + '">' + (a.type === 'guide' ? 'Guide' : 'Story') + '<span class="su-visually-hidden">: ' + esc(a.title) + '</span></a>' : '') + '</li>';
        }).join('') + '</ul></section>';
      }).join('') +
      (pdf.footer ? '<p class="su-print-only su-print-footer">' + esc(pdf.footer) + '</p>' : '') +
      '<div class="su-checklist__mail"><h2 class="su-strip__title">Want it in your inbox?</h2>' +
      signupForm({ cls: 'su-strip__form', list: 'checklist', button: k.button, consent: k.consent, success: k.success, note: k.previewNote }) + '</div>' +
      '</section>';
  }

  function filmsView() { return '<h1 class="su-visually-hidden">Shepherd Universe Films</h1>' + filmsBand(0) + joinBand(); }
  function communityView() { return '<h1 class="su-visually-hidden">Community Dogs</h1>' + communityBand(true) + joinBand(); }

  function creditsView() {
    return '<section class="su-page su-wrap su-credits"><header class="su-page__head"><h1 class="su-page__title">Photo credits</h1>' +
      '<p class="su-page__dek">Every photograph in this preview is released under CC0 1.0 (public domain) and was found through the Openverse catalog. We credit the sources anyway.</p></header>' +
      '<table><thead><tr><th scope="col">Photo</th><th scope="col">Description</th><th scope="col">Creator</th><th scope="col">Source</th></tr></thead><tbody>' +
      CREDITS.map(function (c) {
        return '<tr><td><img src="media/' + esc(c.file) + '-sm.webp" alt="" loading="lazy" width="96" height="64"></td><td>' + esc(c.description) + '</td><td>' + esc(c.creator) + '</td><td><a href="' + esc(c.link) + '" rel="noopener" target="_blank">' + esc(c.source) + '</a>, ' + esc(c.license) + '</td></tr>';
      }).join('') + '</tbody></table></section>';
  }

  function block(b) {
    if (typeof b === 'string') return '<p>' + esc(b) + '</p>';
    if (b.h) return '<h2>' + esc(b.h) + '</h2>';
    if (b.list) return '<ul>' + b.list.map(function (i) { return '<li>' + esc(i) + '</li>'; }).join('') + '</ul>';
    if (b.steps) return '<ol class="su-steps">' + b.steps.map(function (s) { return '<li><h3>' + esc(s.title) + '</h3><p>' + esc(s.text) + '</p></li>'; }).join('') + '</ol>';
    if (b.tip) return '<aside class="su-note su-note--tip"><h2 class="su-note__title">Good to know</h2><p>' + esc(b.tip) + '</p></aside>';
    if (b.vet) return '<aside class="su-note su-note--vet"><h2 class="su-note__title">When to call your vet</h2><p>' + esc(b.vet) + '</p></aside>';
    if (b.img) return '<figure class="su-figure">' + img(b.img, { sizes: '(min-width: 800px) 720px, 100vw' }) + (b.caption ? '<figcaption>' + esc(b.caption) + '</figcaption>' : '') + '</figure>';
    return '';
  }

  /* Full-width 16:9 hero only when the photo is wide enough (1400px+). Smaller or
     portrait photos sit at reading width, so they are never stretched or cut to fur. */
  function heroBlock(key) {
    var d = SIZES[(C.media[key] || {}).file] || { w: 1600, h: 1067 };
    var mode = d.h > d.w ? ' su-article__hero--portrait' : d.w < 1400 ? ' su-article__hero--narrow' : '';
    return '<div class="su-article__hero' + mode + '">' + img(key, { sizes: mode ? '(min-width: 800px) 760px, 100vw' : '(min-width: 1200px) 1200px, 100vw', eager: true }) + '</div>';
  }

  function actions(a) {
    return '<div class="su-actions" role="group" aria-label="Story actions">' + saveBtn(a, true) +
      (navigator.share ? '<button type="button" class="su-action" data-share>' + ICON_SHARE + '<span>' + esc(U.share) + '</span></button>' : '') +
      '<button type="button" class="su-action" data-copy>' + ICON_LINK + '<span class="su-action__text">' + esc(U.copy) + '</span></button></div>';
  }

  /* Next item in the same list (stories or guides), wrapping at the end. */
  function nextOf(a) {
    var list = a.type === 'guide' ? C.guides : C.stories;
    return list[(list.indexOf(a) + 1) % list.length];
  }

  function reader(a) {
    var next = nextOf(a);
    var related = allArticles().filter(function (x) { return x !== a && x !== next && x.category === a.category; })
      .concat(allArticles().filter(function (x) { return x !== a && x !== next && x.category !== a.category; })).slice(0, 3);
    var gear = gearFor(a);
    setMeta(a.title + ' | ' + C.site.name, a.dek);
    return '<article class="su-article">' +
      '<header class="su-article__head su-wrap"><p class="su-article__crumbs"><a href="' + (a.type === 'guide' ? '#/guides">Guides' : '#/stories">Stories') + '</a> <span aria-hidden="true">/</span> <a href="#/stories/' + esc(a.category) + '">' + esc(cat(a.category).label) + '</a></p>' +
      '<h1 class="su-article__title">' + esc(a.title) + '</h1><p class="su-article__dek">' + esc(a.dek) + '</p>' +
      '<div class="su-article__bar"><p class="su-article__meta"><span><a href="#/about">' + esc(U.byline) + '</a></span>' +
      (a.reviewedBy ? '<span>' + esc(U.reviewed) + ' ' + esc(a.reviewedBy) + '</span>' : '') +
      '<span>' + esc(U.updated) + ' <time datetime="' + esc(a.updated || C.site.updated) + '">' + niceDate(a.updated || C.site.updated) + '</time></span>' + meta(a) + '</p>' + actions(a) + '</div></header>' +
      heroBlock(a.image) +
      '<div class="su-article__body">' + a.body.map(block).join('') +
      '<p class="su-article__disclaimer">' + esc(C.site.footer.health) + '</p>' +
      '<div class="su-article__end"><p>Found this useful?</p>' + actions(a) + '</div></div>' +
      (gear.length ? '<section class="su-gear su-gear--reader" aria-labelledby="rgear-title"><div class="su-wrap su-reader-wrap"><h2 id="rgear-title" class="su-reader-head">' + esc(U.relatedGear) + '</h2>' +
        '<ul class="su-gear__list" role="list">' + gear.map(function (g) { return gearCard(g, false); }).join('') + '</ul>' +
        '<a class="su-head__more" href="#/gear">All gear notes</a></div></section>' : '') +
      '<nav class="su-next su-wrap su-reader-wrap" aria-labelledby="next-title"><h2 id="next-title" class="su-reader-head">' + esc(U.upNext) + '</h2>' +
      '<a class="su-next__link" href="' + href(next) + '"><span class="su-next__media">' + img(next.image, { decorative: true, sizes: '(min-width: 800px) 280px, 40vw' }) + '</span>' +
      '<span class="su-next__body">' + pill(next) + '<span class="su-next__title">' + esc(next.title) + '</span><span class="su-next__dek">' + esc(next.dek) + '</span>' + meta(next) + '</span></a></nav>' +
      '</article>' +
      checklistStrip() +
      '<section class="su-related su-wrap" aria-labelledby="related-title"><h2 id="related-title" class="su-head__title">' + esc(U.keepReading) + '</h2><div class="su-grid">' + related.map(function (x) { return card(x); }).join('') + '</div></section>' +
      joinBand();
  }

  function proseView(page) {
    return '<section class="su-page su-wrap su-prose"><header class="su-page__head"><h1 class="su-page__title">' + esc(page.title) + '</h1>' +
      '<p class="su-page__dek">' + esc(page.dek) + '</p></header>' +
      page.sections.map(function (x) { return '<h2>' + esc(x.h) + '</h2><p>' + esc(x.text) + '</p>'; }).join('') + '</section>';
  }

  function niceDate(iso) {
    var d = new Date(iso + 'T12:00:00');
    return isNaN(d) ? esc(iso) : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }

  /* Page title and description for browser tabs and share previews. */
  function setMeta(title, desc) {
    document.title = title;
    [['name', 'description'], ['property', 'og:description']].forEach(function (k) {
      var m = document.querySelector('meta[' + k[0] + '="' + k[1] + '"]'); if (m) m.setAttribute('content', desc);
    });
    var t = document.querySelector('meta[property="og:title"]'); if (t) t.setAttribute('content', title);
  }

  function notFound() {
    return '<section class="su-page su-wrap"><h1 class="su-page__title">Page not found</h1><p class="su-page__dek">This trail went cold. <a href="#/">Back to the homepage</a>.</p></section>';
  }

  /* ---------- router ---------- */
  function route() {
    var h = (location.hash || '#/').replace(/^#/, '');
    if (h.charAt(0) !== '/') return; /* in-page anchors such as #join */
    var p = h.split('/').filter(Boolean);
    var html, section = p[0] || '';
    setMeta(C.site.name + ': ' + C.site.tagline, C.site.promise);
    if (!p.length) html = home();
    else if (p[0] === 'stories') html = storiesView(p[1] && cat(p[1]).blurb ? p[1] : '');
    else if ((p[0] === 'story' || p[0] === 'guide') && find(p[1])) { html = reader(find(p[1])); section = p[0] === 'guide' ? 'guides' : 'stories'; }
    else if (p[0] === 'guides') html = guidesView();
    else if (p[0] === 'gear') html = gearView();
    else if (p[0] === 'saved') html = savedView();
    else if (p[0] === 'checklist') html = checklistView();
    else if (p[0] === 'films' && SECTIONS.films !== false) html = filmsView();
    else if (p[0] === 'community' && SECTIONS.community !== false) html = communityView();
    else if (p[0] === 'credits') html = creditsView();
    else if (p[0] === 'about') html = proseView(C.site.about);
    else if (p[0] === 'privacy') html = proseView(C.site.privacy);
    else html = notFound();
    var pageMeta = {
      stories: p[1] && cat(p[1]).blurb ? [cat(p[1]).label + ': German Shepherd stories', cat(p[1]).blurb] : ['German Shepherd stories', 'Funny, moving and useful stories about life with a German Shepherd.'],
      guides: ['German Shepherd care & training guides', 'Clear, step-by-step guides for German Shepherd owners.'],
      gear: ['German Shepherd gear & guides', 'Gear that holds up to a German Shepherd: the problem, why it helps, and the guide that shows how. No ads.'],
      checklist: [C.site.checklist.title, C.site.checklist.dek],
      about: [C.site.about.title, C.site.about.dek]
    }[p[0]];
    if (pageMeta) setMeta(pageMeta[0] + ' | ' + C.site.name, pageMeta[1]);

    var feedish = /^\/(stories|saved)(\/|$)/;
    var filterOnly = route.last && feedish.test(route.last) && feedish.test(h);
    app.innerHTML = html;
    route.last = h;
    document.querySelectorAll('.su-nav a').forEach(function (a) {
      var on = a.getAttribute('href') === '#/' + section;
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
    savedCount();
    closeMenu();
    if (filterOnly) {
      var f = document.querySelector('.su-filter[aria-current]');
      if (f) f.focus({ preventScroll: true });
    } else {
      window.scrollTo(0, 0);
      var h1 = app.querySelector('h1');
      if (h1) { h1.setAttribute('tabindex', '-1'); h1.focus({ preventScroll: true }); }
    }
  }

  /* ---------- chrome: header, menu, footer ---------- */
  function chrome() {
    var s = C.site;
    document.getElementById('nav').innerHTML = s.nav.map(function (n) {
      var saved = n.href === '#/saved';
      return '<li><a href="' + n.href + '"' + (saved ? ' class="su-nav__saved"' : '') + '>' + (saved ? ICON_SAVE : '') + esc(n.label) + '</a></li>';
    }).join('');
    document.querySelectorAll('[data-site-name]').forEach(function (e) { e.textContent = s.name; });
    document.querySelectorAll('[data-tagline]').forEach(function (e) { e.textContent = s.tagline; });
    document.querySelectorAll('[data-join-label]').forEach(function (e) { e.textContent = s.joinLabel; });
    document.getElementById('footer').innerHTML =
      '<div class="su-wrap su-footer__grid"><div><p class="su-footer__brand">' + esc(s.name) + '</p><p class="su-footer__tag">' + esc(s.tagline) + '</p><p>' + esc(s.footer.about) + '</p></div>' +
      '<nav aria-label="Footer"><ul role="list" class="su-footer__links">' + s.footer.links.map(function (l) { return '<li><a href="' + l.href + '">' + esc(l.label) + '</a></li>'; }).join('') +
      '<li><a href="#/checklist">Starter Checklist</a></li></ul></nav></div>' +
      '<div class="su-wrap su-footer__base"><p>' + esc(s.footer.health) + '</p><p>' + esc(s.footer.legal) + '</p></div>';
  }

  var menuBtn = document.getElementById('menu-toggle');
  var header = document.querySelector('.su-header');
  function closeMenu() { header.classList.remove('is-open'); menuBtn.setAttribute('aria-expanded', 'false'); }
  menuBtn.addEventListener('click', function () {
    var open = !header.classList.contains('is-open');
    header.classList.toggle('is-open', open);
    menuBtn.setAttribute('aria-expanded', String(open));
    if (open) { var first = document.querySelector('.su-nav a'); if (first) first.focus(); }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && header.classList.contains('is-open')) { closeMenu(); menuBtn.focus(); }
  });

  /* ---------- form submit: validate, send, show one clear state ---------- */
  function formState(f, state, text) {
    var btn = f.querySelector('button[type=submit]'), msg = f.querySelector('.su-signup__msg');
    f.setAttribute('data-state', state);
    f.classList.toggle('is-done', state === 'success');
    f.setAttribute('aria-busy', state === 'sending' ? 'true' : 'false');
    btn.disabled = state === 'sending';
    btn.textContent = state === 'sending' ? (FM.sending || 'Sending…') : btn.getAttribute('data-label');
    msg.textContent = text || '';
  }

  /* Resolves when the service accepted the address; rejects with { kind }. */
  function sendSignup(f, email) {
    var mode = f.getAttribute('data-mode'), list = f.getAttribute('data-list');
    var ctrl = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (ctrl) ctrl.abort(); }, F.timeoutMs || 12000);
    var opts = { method: 'POST', headers: { Accept: 'application/json' }, signal: ctrl ? ctrl.signal : undefined };
    var url;
    if (mode === 'proxy') {
      url = F.proxyUrl;
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify({ email: email, list: list, consent: true });
    } else {
      url = f.getAttribute('action');
      var body = new URLSearchParams();
      body.set(F.emailField || 'email_address', email); /* a "simple" CORS request: no preflight */
      opts.body = body;
    }
    return fetch(url, opts).then(function (res) {
      clearTimeout(timer);
      return res.text().then(function (t) {
        var j = null;
        try { j = JSON.parse(t); } catch (err) { /* not JSON: judge by status code */ }
        if (!res.ok || (j && (j.status === 'failed' || j.ok === false || j.error))) throw { kind: 'service', status: res.status, detail: j };
        return j;
      });
    }, function (err) {
      clearTimeout(timer);
      if (err && err.name === 'AbortError') throw { kind: 'timeout' };
      if (navigator.onLine === false) throw { kind: 'offline' };
      /* Network failure or a CORS block. If this happens on every try from
         the live domain, switch site.forms.mode to 'native' or 'proxy'. */
      if (window.console) console.warn('[signup] request failed: network or CORS. See docs/EMAIL_CAPTURE.md.');
      throw { kind: 'network' };
    });
  }

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (!f.classList.contains('su-signup')) return;
    e.preventDefault();
    if (f.getAttribute('data-state') === 'sending') return; /* no double submits */
    var email = f.querySelector('input[type=email]');
    var consent = f.querySelector('input[name=consent]');
    var hp = f.querySelector('[name=su_hp]');
    var list = f.getAttribute('data-list'), mode = f.getAttribute('data-mode');
    email.value = email.value.trim();
    if (!email.value || !email.checkValidity()) { formState(f, 'error', FM.invalidEmail || 'Please enter a valid email address.'); email.setAttribute('aria-invalid', 'true'); email.focus(); return; }
    email.removeAttribute('aria-invalid');
    if (!consent.checked) { formState(f, 'error', FM.needConsent || 'Please tick the box to confirm you want the emails.'); consent.focus(); return; }
    var ok = (list === 'checklist' ? FM.checklistSuccess : FM.success) + ' ' + (FM.spamTip || '');
    var done = function (text) { formState(f, 'success', text); f.reset(); };
    if (hp && hp.value) { done(ok); return; } /* bots see success; nothing is sent */
    if (mode === 'demo') { done(f.getAttribute('data-success') + f.getAttribute('data-note')); return; }
    if (mode === 'native') { f.submit(); done(ok); return; }
    formState(f, 'sending');
    sendSignup(f, email.value).then(function () { done(ok); }, function (err) {
      var text = err.kind === 'timeout' ? FM.timeout : err.kind === 'offline' ? FM.offline : FM.serviceError;
      formState(f, 'error', text || 'Something went wrong. Please try again.');
      email.focus();
    });
  });

  /* ---------- copy link, with a fallback for older browsers ---------- */
  function copyText(t) {
    function legacy() {
      return new Promise(function (resolve, reject) {
        var ta = document.createElement('textarea');
        ta.value = t; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
        ta.remove();
        if (ok) resolve(); else reject(new Error('copy failed'));
      });
    }
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(t).catch(legacy);
    return legacy();
  }
  function flash(btn, text, cls) {
    var t = btn.querySelector('.su-action__text');
    clearTimeout(btn._t);
    btn.classList.remove('is-done', 'is-error');
    btn.classList.add(cls);
    if (t) t.textContent = text;
    announce(text);
    btn._t = setTimeout(function () { btn.classList.remove(cls); if (t) t.textContent = U.copy; }, 2500);
  }

  function updateProgress() {
    var done = readJSON(KEY_CHECK, {}), all = checklistIds();
    var txt = document.querySelector('[data-progress-text]'), bar = document.querySelector('[data-progress-bar]');
    if (txt) txt.textContent = progressText(done, all);
    if (bar) bar.style.width = pct(done, all) + '%';
  }

  /* ---------- clicks: save, copy, share, strip, saved list, checklist, #join ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target;
    var save = t.closest('[data-save]');
    if (save) {
      var slug = save.getAttribute('data-save');
      var on = toggleSaved(slug);
      syncSaved(slug);
      announce(on ? U.savedNote : U.unsavedNote);
      /* On the Saved page, unsaving removes the card (and shows the empty state at zero). */
      if (!on && /^#\/saved/.test(location.hash)) {
        var box = document.querySelector('.su-saved'), c = save.closest('.su-card');
        if (box && c) {
          var n = savedList().length;
          if (!n) box.innerHTML = savedBody([]);
          else { c.remove(); box.querySelector('[data-saved-n]').textContent = n + ' saved.'; }
          app.querySelector('h1').focus();
        }
      }
      return;
    }
    var copy = t.closest('[data-copy]');
    if (copy) {
      copyText(location.href).then(function () { flash(copy, location.protocol === 'file:' ? U.copiedLocal : U.copied, 'is-done'); }, function () { flash(copy, U.copyFail, 'is-error'); });
      return;
    }
    if (t.closest('[data-share]')) {
      navigator.share({ title: document.title, url: location.href }).catch(function () { /* cancelled */ });
      return;
    }
    if (t.closest('[data-hide-strip]')) {
      writeJSON(KEY_STRIP, true);
      var strip = t.closest('.su-strip');
      var nextHead = strip.nextElementSibling && strip.nextElementSibling.querySelector('h2');
      strip.remove();
      if (nextHead) { nextHead.setAttribute('tabindex', '-1'); nextHead.focus({ preventScroll: true }); }
      announce('Checklist hidden. You can still find it in the footer.');
      return;
    }
    if (t.closest('[data-clear-saved]')) {
      if (!window.confirm('Remove all saved stories from this device?')) return;
      writeJSON(KEY_SAVED, []);
      route.last = null; route();
      announce('Saved stories cleared.');
      return;
    }
    if (t.closest('[data-print]')) { window.print(); return; }
    if (t.closest('[data-reset-checklist]')) {
      writeJSON(KEY_CHECK, {});
      document.querySelectorAll('[data-check]').forEach(function (i) { i.checked = false; });
      updateProgress();
      return;
    }
    var a = t.closest('a[href="#join"]');
    if (!a) return;
    e.preventDefault();
    var j = document.getElementById('join');
    if (!j) { location.hash = '#/'; setTimeout(function () { var k = document.getElementById('join'); if (k) { k.scrollIntoView(); k.querySelector('input').focus({ preventScroll: true }); } }, 0); return; }
    j.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    j.querySelector('input').focus({ preventScroll: true });
    closeMenu();
  });

  document.addEventListener('change', function (e) {
    var id = e.target.getAttribute && e.target.getAttribute('data-check');
    if (!id) return;
    var done = readJSON(KEY_CHECK, {});
    if (e.target.checked) done[id] = true; else delete done[id];
    writeJSON(KEY_CHECK, done);
    updateProgress();
  });

  chrome();
  window.addEventListener('hashchange', route);
  route();
})();
