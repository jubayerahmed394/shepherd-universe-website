/*
 * Shepherd Universe client preview: renders every view from content.js.
 * Plain script (no modules, no build step) so the preview opens straight from
 * the file system or any static host. Routes are hash-based:
 *   #/  #/stories  #/stories/<category>  #/story/<slug>  #/guides  #/guide/<slug>
 *   #/films  #/community  #/gear  #/credits
 */
(function () {
  'use strict';
  var C = window.SU_CONTENT;
  var CREDITS = window.SU_CREDITS || [];
  var app = document.getElementById('app');
  C.stories.forEach(function (s) { s.type = 'story'; });
  C.guides.forEach(function (g) { g.type = 'guide'; });

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function cat(id) { return C.categories.filter(function (c) { return c.id === id; })[0] || { id: id, label: id }; }
  function allArticles() {
    return C.stories.concat(C.guides);
  }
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

  /* Responsive image from the MEDIA registry. */
  function img(key, opts) {
    opts = opts || {};
    var m = C.media[key];
    if (!m) return '';
    var base = 'media/' + m.file;
    return '<img src="' + base + '-sm.webp" srcset="' + base + '-sm.webp 720w, ' + base + '.webp 1600w" sizes="' +
      (opts.sizes || '(min-width: 1000px) 33vw, 100vw') + '" alt="' + esc(opts.decorative ? '' : m.alt) + '"' +
      ' style="object-position:' + esc(m.pos || '50% 50%') + '"' +
      (opts.eager ? ' fetchpriority="high"' : ' loading="lazy"') + ' decoding="async">';
  }

  function pill(a) {
    return '<span class="su-tag su-tag--' + esc(a.category) + '">' + esc(cat(a.category).label) + '</span>';
  }
  function meta(a) {
    return '<span class="su-read">' + (a.type === 'guide' ? 'Guide, ' : '') + minutes(a) + ' min read</span>';
  }

  /* Story card. Whole card is one link; the headline carries the accessible name. */
  function card(a, size) {
    return '<article class="su-card su-card--' + (size || 'std') + '">' +
      '<a class="su-card__link" href="' + href(a) + '">' +
      '<span class="su-card__media">' + img(a.image, { decorative: true, sizes: size === 'lead' ? '(min-width: 1000px) 60vw, 100vw' : '(min-width: 1000px) 30vw, (min-width: 640px) 50vw, 100vw', eager: size === 'lead' }) + '</span>' +
      '<span class="su-card__body">' + pill(a) +
      '<span class="su-card__title">' + esc(a.title) + '</span>' +
      (size === 'lead' ? '<span class="su-card__dek">' + esc(a.dek) + '</span>' : '') +
      meta(a) + '</span></a></article>';
  }

  function sectionHead(title, dek, link, linkLabel) {
    return '<header class="su-head"><div><h2 class="su-head__title">' + esc(title) + '</h2>' +
      (dek ? '<p class="su-head__dek">' + esc(dek) + '</p>' : '') + '</div>' +
      (link ? '<a class="su-head__more" href="' + link + '">' + esc(linkLabel) + '</a>' : '') + '</header>';
  }

  function filterBar(active, base) {
    var items = [{ id: '', label: 'All Stories' }].concat(C.categories);
    return '<nav class="su-filters" aria-label="Filter stories by topic"><ul role="list">' + items.map(function (c) {
      var on = (active || '') === c.id;
      return '<li><a class="su-filter" href="' + base + (c.id ? '/' + c.id : '') + '"' + (on ? ' aria-current="true"' : '') + '>' + esc(c.label) + '</a></li>';
    }).join('') + '</ul></nav>';
  }

  /* ---------- shared blocks ---------- */
  function joinBand() {
    var n = C.site.newsletter;
    return '<section class="su-join" aria-labelledby="join-title" id="join">' +
      '<div class="su-join__media">' + img('hero', { decorative: true, sizes: '(min-width: 1000px) 50vw, 100vw' }) + '</div>' +
      '<div class="su-join__body"><h2 id="join-title" class="su-join__title">' + esc(n.title) + '</h2><p>' + esc(n.text) + '</p>' +
      '<form class="su-join__form" novalidate>' +
      '<label class="su-visually-hidden" for="join-email">Email address</label>' +
      '<div class="su-join__row"><input id="join-email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required>' +
      '<button type="submit">' + esc(n.button) + '</button></div>' +
      '<label class="su-join__consent"><input type="checkbox" name="consent" required> <span>' + esc(n.consent) + '</span></label>' +
      '<p class="su-join__msg" role="status" aria-live="polite"></p></form></div></section>';
  }

  function filmsBand(limit) {
    var films = C.films.slice(0, limit || C.films.length);
    var lead = films[0];
    return '<section class="su-films" aria-labelledby="films-title"><div class="su-wrap">' +
      sectionHead('Shepherd Universe Films', 'Short films about working dogs, puppies and second chances.', limit ? '#/films' : '', 'All films').replace('<h2 class="su-head__title">', '<h2 id="films-title" class="su-head__title">') +
      '<article class="su-film su-film--lead"><div class="su-film__media">' + img(lead.image, { sizes: '100vw' }) + '<span class="su-film__status">' + esc(lead.status) + '</span></div>' +
      '<div class="su-film__body"><h3 class="su-film__title">' + esc(lead.title) + '</h3><p>' + esc(lead.dek) + '</p></div></article>' +
      '<ul class="su-film-row" role="list">' + films.slice(1).map(function (f) {
        return '<li class="su-film"><div class="su-film__media">' + img(f.image, { sizes: '(min-width: 1000px) 30vw, 80vw' }) + '<span class="su-film__status">' + esc(f.status) + '</span></div><h3 class="su-film__title">' + esc(f.title) + '</h3><p>' + esc(f.dek) + '</p></li>';
      }).join('') + '</ul></div></section>';
  }

  function communityBand(full) {
    return '<section class="su-community" aria-labelledby="community-title"><div class="su-wrap">' +
      sectionHead('Community Dogs', 'Every Shepherd has a story. These example profiles show how members’ dogs will appear.', full ? '' : '#/community', 'Meet the dogs').replace('<h2 class="su-head__title">', '<h2 id="community-title" class="su-head__title">') +
      '<ul class="su-dogs" role="list">' + C.community.map(function (d) {
        return '<li class="su-dog"><div class="su-dog__media">' + img(d.image, { sizes: '(min-width: 1000px) 22vw, 45vw' }) + '</div>' +
          '<h3 class="su-dog__name">' + esc(d.name) + '</h3><p class="su-dog__blurb">' + esc(d.blurb) + '</p><span class="su-dog__badge">' + esc(d.detail) + '</span></li>';
      }).join('') + '</ul>' +
      '<div class="su-community__cta"><p>Share your Shepherd with the Pack: profiles, photos and stories from members, moderated with care.</p><a class="su-btn su-btn--dark" href="#join">Join the Pack</a></div>' +
      '</div></section>';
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
      '<section class="su-top su-wrap" aria-label="Top stories">' + card(lead, 'lead') +
      '<div class="su-top__picks"><h2 class="su-top__label">Editors’ picks</h2>' + picks.map(function (a) { return card(a, 'row'); }).join('') + '</div></section>' +
      '<section class="su-feed su-wrap" aria-labelledby="feed-title">' +
      sectionHead('The Shepherd feed', 'Real behavior, real care, and plenty of land-shark energy.', '#/stories', 'All stories').replace('<h2 class="su-head__title">', '<h2 id="feed-title" class="su-head__title">') +
      filterBar('', '#/stories') +
      '<div class="su-grid">' + feed.slice(0, 6).map(function (a) { return card(a); }).join('') + '</div></section>' +
      filmsBand(4) +
      '<section class="su-guides su-wrap" aria-labelledby="guides-title">' +
      sectionHead('Care & Training Guides', 'Step-by-step help for the moments every owner hits.', '#/guides', 'All guides').replace('<h2 class="su-head__title">', '<h2 id="guides-title" class="su-head__title">') +
      '<div class="su-grid su-grid--4">' + guides.map(function (a) { return card(a); }).join('') + '</div></section>' +
      communityBand(false) +
      gearBand(true) +
      joinBand();
  }

  function storiesView(active) {
    var list = C.stories.filter(function (s) { return !active || s.category === active; });
    var c = active ? cat(active) : null;
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">' + esc(c ? c.label : 'Stories') + '</h1>' +
      '<p class="su-page__dek">' + esc(c ? c.blurb : 'Funny, moving and useful stories about life with a German Shepherd.') + '</p></header>' +
      filterBar(active || '', '#/stories') +
      (list.length ? '<div class="su-grid">' + list.map(function (a) { return card(a); }).join('') + '</div>'
        : '<p class="su-empty">No stories in this topic yet. <a href="#/stories">See all stories</a>.</p>') +
      '</section>' + joinBand();
  }

  function guidesView() {
    var groups = [['training', 'Training'], ['care', 'Health & Care']];
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">Care & Training Guides</h1>' +
      '<p class="su-page__dek">Clear, step-by-step guides you can use today. Health guides are general information; your vet knows your dog best.</p></header>' +
      groups.map(function (g) {
        var list = C.guides.filter(function (a) { return a.category === g[0]; });
        return '<section class="su-guide-group"><h2 class="su-guide-group__title">' + g[1] + '</h2><div class="su-grid">' + list.map(function (a) { return card(a); }).join('') + '</div></section>';
      }).join('') + '</section>' + joinBand();
  }

  function gearBand(teaser) {
    var items = teaser ? C.gear.slice(0, 4) : C.gear;
    return '<section class="su-gear' + (teaser ? ' su-gear--teaser' : '') + '" aria-labelledby="gear-title"><div class="su-wrap">' +
      (teaser ? sectionHead('Gear That Works', 'What we look for, and why. Editorial notes, not ads.', '#/gear', 'Gear & Playbooks').replace('<h2 class="su-head__title">', '<h2 id="gear-title" class="su-head__title">')
        : '<h2 id="gear-title" class="su-gear__title">Gear notes</h2>') +
      '<ul class="su-gear__list" role="list">' + items.map(function (g) {
        var s = find(g.story);
        return '<li class="su-gear__item"><span class="su-gear__cat">' + esc(g.category) + '</span><h3 class="su-gear__name">' + esc(g.name) + '</h3>' +
          '<p class="su-gear__why">' + esc(g.why) + '</p>' +
          (teaser ? '' : '<h4 class="su-gear__look-title">What to look for</h4><ul class="su-gear__look">' + g.look.map(function (l) { return '<li>' + esc(l) + '</li>'; }).join('') + '</ul>') +
          (s ? '<a class="su-gear__more" href="' + href(s) + '">Read: ' + esc(s.title) + '</a>' : '') + '</li>';
      }).join('') + '</ul></div></section>';
  }

  function gearView() {
    return '<section class="su-page su-wrap"><header class="su-page__head"><h1 class="su-page__title">Gear & Playbooks</h1>' +
      '<p class="su-page__dek">Gear we would actually use with a German Shepherd, and reading lists for the big moments. We don’t sell anything here, and no brand pays to be mentioned.</p></header>' +
      '<h2 class="su-guide-group__title">Playbooks</h2><div class="su-playbooks">' + C.playbooks.map(function (p) {
        return '<article class="su-playbook"><div class="su-playbook__media">' + img(p.image, { decorative: true, sizes: '(min-width: 1000px) 30vw, 100vw' }) + '</div>' +
          '<div class="su-playbook__body"><h3 class="su-playbook__title">' + esc(p.title) + '</h3><p>' + esc(p.dek) + '</p><ol class="su-playbook__list">' +
          p.items.map(function (slug) { var a = find(slug); return a ? '<li><a href="' + href(a) + '">' + esc(a.title) + '</a></li>' : ''; }).join('') + '</ol></div></article>';
      }).join('') + '</div></section>' + gearBand(false) + joinBand();
  }

  function filmsView() {
    return '<h1 class="su-visually-hidden">Shepherd Universe Films</h1>' + filmsBand(0) + joinBand();
  }

  function communityView() {
    return '<h1 class="su-visually-hidden">Community Dogs</h1>' + communityBand(true) + joinBand();
  }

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
    if (b.img) return '<figure class="su-figure">' + img(b.img, { sizes: '(min-width: 900px) 760px, 100vw' }) + (b.caption ? '<figcaption>' + esc(b.caption) + '</figcaption>' : '') + '</figure>';
    return '';
  }

  function reader(a) {
    var related = allArticles().filter(function (x) { return x !== a && x.category === a.category; })
      .concat(allArticles().filter(function (x) { return x !== a && x.category !== a.category; })).slice(0, 3);
    var gear = C.gear.filter(function (g) { return g.story === a.slug; })[0];
    document.title = a.title + ' | ' + C.site.name;
    return '<article class="su-article">' +
      '<header class="su-article__head su-wrap"><p class="su-article__crumbs"><a href="' + (a.type === 'guide' ? '#/guides">Guides' : '#/stories">Stories') + '</a> <span aria-hidden="true">/</span> <a href="#/stories/' + esc(a.category) + '">' + esc(cat(a.category).label) + '</a></p>' +
      '<h1 class="su-article__title">' + esc(a.title) + '</h1><p class="su-article__dek">' + esc(a.dek) + '</p>' +
      '<p class="su-article__meta"><span>By the Shepherd Universe editors</span><span>' + meta(a) + '</span></p></header>' +
      '<div class="su-article__hero">' + img(a.image, { sizes: '(min-width: 1200px) 1200px, 100vw', eager: true }) + '</div>' +
      '<div class="su-article__body">' + a.body.map(block).join('') +
      (gear ? '<aside class="su-note su-note--gear"><h2 class="su-note__title">Gear note</h2><p><strong>' + esc(gear.name) + '.</strong> ' + esc(gear.why) + ' <a href="#/gear">See all gear notes</a>.</p></aside>' : '') +
      '<p class="su-article__disclaimer">' + esc(C.site.footer.health) + '</p></div>' +
      '<section class="su-related su-wrap" aria-labelledby="related-title"><h2 id="related-title" class="su-head__title">Keep reading</h2><div class="su-grid">' + related.map(function (x) { return card(x); }).join('') + '</div></section>' +
      '</article>' + joinBand();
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
    document.title = C.site.name + ': ' + C.site.tagline;
    if (!p.length) html = home();
    else if (p[0] === 'stories') html = storiesView(p[1] && cat(p[1]).blurb ? p[1] : '');
    else if ((p[0] === 'story' || p[0] === 'guide') && find(p[1])) { html = reader(find(p[1])); section = p[0] === 'guide' ? 'guides' : 'stories'; }
    else if (p[0] === 'guides') html = guidesView();
    else if (p[0] === 'gear') html = gearView();
    else if (p[0] === 'films') html = filmsView();
    else if (p[0] === 'community') html = communityView();
    else if (p[0] === 'credits') html = creditsView();
    else html = notFound();

    var filterOnly = route.last && route.last.split('/')[1] === 'stories' && p[0] === 'stories';
    app.innerHTML = html;
    route.last = h;
    document.querySelectorAll('.su-nav a').forEach(function (a) {
      var on = a.getAttribute('href') === '#/' + section;
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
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

  /* ---------- chrome: header, menu, footer, form ---------- */
  function chrome() {
    var s = C.site;
    document.getElementById('nav').innerHTML = s.nav.map(function (n) { return '<li><a href="' + n.href + '">' + esc(n.label) + '</a></li>'; }).join('');
    document.querySelectorAll('[data-site-name]').forEach(function (e) { e.textContent = s.name; });
    document.querySelectorAll('[data-tagline]').forEach(function (e) { e.textContent = s.tagline; });
    document.querySelectorAll('[data-join-label]').forEach(function (e) { e.textContent = s.joinLabel; });
    document.getElementById('footer').innerHTML =
      '<div class="su-wrap su-footer__grid"><div><p class="su-footer__brand">' + esc(s.name) + '</p><p class="su-footer__tag">' + esc(s.tagline) + '</p><p>' + esc(s.footer.about) + '</p></div>' +
      '<nav aria-label="Footer"><ul role="list" class="su-footer__links">' + s.footer.links.map(function (l) { return '<li><a href="' + l.href + '">' + esc(l.label) + '</a></li>'; }).join('') + '</ul></nav></div>' +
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

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (!f.classList.contains('su-join__form')) return;
    e.preventDefault();
    var msg = f.querySelector('.su-join__msg');
    var email = f.querySelector('input[type=email]');
    var consent = f.querySelector('input[name=consent]');
    if (!email.value || !email.checkValidity()) { msg.textContent = 'Please enter a valid email address.'; email.focus(); return; }
    if (!consent.checked) { msg.textContent = 'Please tick the box to confirm you want the newsletter.'; consent.focus(); return; }
    msg.textContent = 'Welcome to the Pack! ' + C.site.newsletter.previewNote;
    f.reset();
  });

  /* #join links scroll to the signup band on the current page. */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href="#join"]');
    if (!a) return;
    e.preventDefault();
    var j = document.getElementById('join');
    if (!j) { location.hash = '#/'; setTimeout(function () { var k = document.getElementById('join'); if (k) { k.scrollIntoView(); k.querySelector('input').focus({ preventScroll: true }); } }, 0); return; }
    if (j) { j.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); j.querySelector('input').focus({ preventScroll: true }); }
    closeMenu();
  });

  chrome();
  window.addEventListener('hashchange', route);
  route();
})();
