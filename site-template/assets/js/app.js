/* Shepherd Universe: layout and routing. Content lives in content.js.
 * Routes (hash-based, so the site works from any folder or file):
 *   #/                 Home
 *   #/feed/<cat|all>   Category / article feed (optional ?q=search)
 *   #/article/<slug>   Full article or guide
 *   #/gear             Gear & Guides
 */
( function () {
	'use strict';
	const S = window.SU;
	const $ = ( sel, el = document ) => el.querySelector( sel );
	const app = $( '#app' );

	/* ---------- helpers ---------- */
	const esc = ( s ) => String( s ?? '' ).replace( /[&<>"']/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ] ) );
	// Allow only the small set of inline tags used in content.js (strong, em).
	const rich = ( s ) => esc( s ).replace( /&lt;(\/?)(strong|em)&gt;/g, '<$1$2>' );
	const img = ( key ) => S.IMAGES[ key ] || S.IMAGES.field;
	const cat = ( id ) => S.categories.find( ( c ) => c.id === id ) || { id, label: id, short: id };
	const bySlug = ( slug ) => S.articles.find( ( a ) => a.slug === slug );
	const sample = ( on ) => ( S.SAMPLE_MODE && on ? '<span class="badge-sample">Sample</span>' : '' );
	const tag = ( id ) => `<a class="tag tag--${ esc( id ) }" href="#/feed/${ esc( id ) }">${ esc( cat( id ).label ) }</a>`;

	const state = { cat: 'all', q: '' };

	/* ---------- cards ---------- */
	function storyCard( a, size = '' ) {
		return `<article class="card card--story ${ size }">
			<a class="card__media" href="#/article/${ esc( a.slug ) }" tabindex="-1" aria-hidden="true">
				<img src="${ esc( img( a.image ) ) }" alt="" loading="lazy" decoding="async">
			</a>
			<div class="card__body">
				<div class="card__meta">${ tag( a.cat ) }<span class="readtime">${ esc( a.minutes ) } min read</span>${ sample( a.sample ) }</div>
				<h3 class="card__title"><a href="#/article/${ esc( a.slug ) }">${ esc( a.title ) }</a></h3>
				<p class="card__summary">${ esc( a.summary ) }</p>
				${ size === 'card--lead' && a.quote ? `<p class="card__quote">${ esc( a.quote ) }</p>` : '' }
			</div>
		</article>`;
	}

	function gearCard( g ) {
		return `<article class="card card--gear">
			<div class="gear__media"><img src="${ esc( img( g.image ) ) }" alt="" loading="lazy" decoding="async">${ S.SAMPLE_MODE ? '<span class="badge-sample badge-sample--float">Sample pick</span>' : '' }</div>
			<div class="card__body">
				<p class="gear__problem">Solves: ${ esc( g.problem ) }</p>
				<h3 class="gear__title">${ esc( g.title ) }</h3>
				<p class="gear__product">${ esc( g.product ) }</p>
				<p class="gear__benefit"><strong>Why it helps:</strong> ${ esc( g.benefit ) }</p>
				<p class="gear__good"><strong>Good to know:</strong> ${ esc( g.good ) }</p>
				<a class="btn btn--outline btn--block" href="${ esc( g.href ) }" rel="sponsored nofollow noopener">${ esc( g.cta ) } <span aria-hidden="true">↗</span></a>
			</div>
		</article>`;
	}

	function guideCard( g, feature = false ) {
		return `<article class="guide ${ feature ? 'guide--feature' : '' }">
			<div class="guide__media"><img src="${ esc( img( g.image ) ) }" alt="" loading="lazy" decoding="async"></div>
			<div class="guide__body">
				<p class="kicker kicker--light">${ esc( g.kicker ) }</p>
				<h3 class="guide__title">${ esc( g.title ) }</h3>
				<p class="guide__text">${ esc( g.text ) }</p>
				<ul class="badges">${ g.badges.map( ( b ) => `<li>${ esc( b ) }</li>` ).join( '' ) }</ul>
				<a class="btn btn--gold" href="${ esc( g.href ) }">${ esc( g.cta ) }</a>
			</div>
		</article>`;
	}

	const sectionHead = ( kicker, title, intro = '', link = null ) => `
		<header class="section__head">
			<div>
				<p class="kicker">${ esc( kicker ) }</p>
				<h2 class="section__title">${ esc( title ) }</h2>
				${ intro ? `<p class="section__intro">${ esc( intro ) }</p>` : '' }
			</div>
			${ link ? `<a class="more" href="${ esc( link[ 1 ] ) }">${ esc( link[ 0 ] ) } <span aria-hidden="true">→</span></a>` : '' }
		</header>`;

	/* ---------- filter bar ---------- */
	function filterBar( active ) {
		const chips = [ { id: 'all', label: 'All' }, ...S.categories ];
		$( '#filterbar' ).innerHTML = `
			<div class="wrap filterbar__inner">
				<div class="chips" role="toolbar" aria-label="Filter by category">
					${ chips.map( ( c ) => `<button type="button" class="chip chip--${ esc( c.id ) }" data-cat="${ esc( c.id ) }" aria-pressed="${ c.id === active }">${ esc( c.label ) }</button>` ).join( '' ) }
				</div>
				<form class="search" role="search" data-search>
					<label class="sr-only" for="su-search">Search stories and guides</label>
					<input id="su-search" type="search" placeholder="Search “crate”, “biting”, “shedding”…" value="${ esc( state.q ) }" autocomplete="off">
					<button type="submit" class="search__btn" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
				</form>
			</div>`;
	}

	function filtered() {
		const q = state.q.trim().toLowerCase();
		// On the home page, unfiltered, skip stories already featured above the grid.
		const featured = state.home && state.cat === 'all' && ! q ? [ S.home.hero.leadSlug, S.home.picksLeadSlug, ...S.home.picks ] : [];
		return S.articles.filter( ( a ) => ! featured.includes( a.slug ) &&
			( state.cat === 'all' || a.cat === state.cat ) &&
			( ! q || [ a.title, a.summary, cat( a.cat ).label ].join( ' ' ).toLowerCase().includes( q ) ) );
	}

	function gridMarkup( list ) {
		if ( ! list.length ) {
			return `<div class="empty"><p>No stories match yet. Try “puppy”, “crate” or “shedding”, or <button type="button" class="linklike" data-cat="all">show everything</button>.</p></div>`;
		}
		return `<div class="grid">${ list.map( ( a, i ) => storyCard( a, i === 0 && list.length > 3 ? 'card--wide' : '' ) ).join( '' ) }</div>`;
	}

	function refreshGrid() {
		const target = $( '[data-grid]' );
		if ( ! target ) {
			return;
		}
		const list = filtered();
		target.innerHTML = gridMarkup( list );
		const count = $( '[data-count]' );
		if ( count ) {
			count.textContent = `${ list.length } ${ state.home && state.cat === 'all' && ! state.q ? 'more ' : '' }${ list.length === 1 ? 'story' : 'stories' }${ state.cat !== 'all' ? ' in ' + cat( state.cat ).label : '' }${ state.q ? ` matching “${ state.q }”` : '' }`;
		}
		document.querySelectorAll( '.chip' ).forEach( ( c ) => c.setAttribute( 'aria-pressed', String( c.dataset.cat === state.cat ) ) );
	}

	/* ---------- views ---------- */
	function viewHome() {
		const h = S.home.hero;
		const lead = bySlug( h.leadSlug );
		const picksLead = bySlug( S.home.picksLeadSlug ) || lead;
		const playbook = S.guides.find( ( g ) => g.id === S.home.playbookId );
		return `
		<section class="hero">
			<div class="wrap hero__grid">
				<div class="hero__text">
					<p class="kicker">${ esc( h.kicker ) }</p>
					<h1 class="hero__title">${ esc( h.headline ) }</h1>
					<p class="hero__sub">${ esc( h.subhead ) }</p>
					<div class="hero__ctas">
						<a class="btn btn--primary" href="${ esc( h.primaryCta.href ) }">${ esc( h.primaryCta.label ) }</a>
						<a class="btn btn--gold" href="${ esc( h.secondaryCta.href ) }">${ esc( h.secondaryCta.label ) }</a>
					</div>
					<ul class="proof">${ h.proof.map( ( p ) => `<li>${ esc( p ) }</li>` ).join( '' ) }</ul>
				</div>
				<div class="hero__media">
					<picture>
						<source media="(max-width: 760px)" srcset="${ esc( img( 'heroMobile' ) ) }">
						<img src="${ esc( img( 'hero' ) ) }" alt="A German Shepherd standing in a meadow in warm evening light" fetchpriority="high">
					</picture>
					${ lead ? `<a class="hero__lead" href="#/article/${ esc( lead.slug ) }"><span class="hero__lead-label">Today’s guide</span><span class="hero__lead-title">${ esc( lead.title ) }</span><span class="hero__lead-meta">${ esc( lead.minutes ) } min read →</span></a>` : '' }
				</div>
			</div>
		</section>

		<section class="section section--picks">
			<div class="wrap picks">
				<div class="picks__lead">${ picksLead ? storyCard( picksLead, 'card--lead' ) : '' }</div>
				<aside class="picks__list" aria-labelledby="picks-title">
					<h2 id="picks-title" class="picks__title">${ esc( S.home.picksTitle ) }</h2>
					<ol>${ S.home.picks.map( bySlug ).filter( Boolean ).map( ( a ) => `<li><a href="#/article/${ esc( a.slug ) }"><span class="picks__cat">${ esc( cat( a.cat ).short ) }</span>${ esc( a.title ) }</a></li>` ).join( '' ) }</ol>
				</aside>
			</div>
		</section>

		<section class="section section--cream" id="latest">
			<div class="wrap">
				${ sectionHead( 'Stories & Guides', S.home.gridTitle, S.home.gridIntro, [ 'See all', '#/feed/all' ] ) }
				<p class="count" data-count aria-live="polite"></p>
				<div data-grid></div>
			</div>
		</section>

		${ playbook ? `<section class="section"><div class="wrap">${ guideCard( playbook, true ) }</div></section>` : '' }

		<section class="section section--cream">
			<div class="wrap">
				${ sectionHead( 'Gear Picks', S.home.gearTitle, S.home.gearIntro, [ 'All gear & guides', '#/gear' ] ) }
				<div class="gear-row">${ S.home.gearIds.map( ( id ) => S.gear.find( ( g ) => g.id === id ) ).filter( Boolean ).map( gearCard ).join( '' ) }</div>
				<p class="disclosure">${ esc( S.disclosure ) }</p>
			</div>
		</section>

		${ newsletter() }`;
	}

	function viewFeed( catId ) {
		const c = catId === 'all' ? { label: 'All Stories & Guides', blurb: 'Every story, guide and gear explainer, newest first.' } : cat( catId );
		return `
		<section class="page-head">
			<div class="wrap">
				<p class="kicker">Stories & Guides</p>
				<h1 class="page-head__title">${ esc( c.label ) }</h1>
				<p class="page-head__intro">${ esc( c.blurb || '' ) }</p>
			</div>
		</section>
		<section class="section section--tight">
			<div class="wrap">
				<p class="count" data-count aria-live="polite"></p>
				<div data-grid></div>
			</div>
		</section>
		${ newsletter() }`;
	}

	function block( b ) {
		if ( b.p ) {
			return `<p>${ rich( b.p ) }</p>`;
		}
		if ( b.h2 ) {
			return `<h2>${ esc( b.h2 ) }</h2>`;
		}
		if ( b.steps ) {
			return `<ol class="steps">${ b.steps.map( ( s ) => `<li>${ rich( s ) }</li>` ).join( '' ) }</ol>`;
		}
		if ( b.list ) {
			return `<ul class="list">${ b.list.map( ( s ) => `<li>${ rich( s ) }</li>` ).join( '' ) }</ul>`;
		}
		if ( b.tip ) {
			return `<aside class="callout callout--tip"><p class="callout__title">Trainer Tip</p><p>${ rich( b.tip ) }</p></aside>`;
		}
		if ( b.mistake ) {
			return `<aside class="callout callout--mistake"><p class="callout__title">Common GSD Mistake</p><p>${ rich( b.mistake ) }</p></aside>`;
		}
		if ( b.quote ) {
			return `<blockquote class="pull">${ rich( b.quote ) }</blockquote>`;
		}
		if ( b.note ) {
			return `<p class="note">${ rich( b.note ) }</p>`;
		}
		return '';
	}

	function viewArticle( slug ) {
		const a = bySlug( slug );
		if ( ! a ) {
			return viewNotFound();
		}
		const related = S.articles.filter( ( x ) => x.cat === a.cat && x.slug !== a.slug ).concat( S.articles.filter( ( x ) => x.cat !== a.cat ) ).slice( 0, 3 );
		return `
		<article class="article">
			<header class="article__head wrap wrap--narrow">
				<nav class="crumbs" aria-label="Breadcrumb"><a href="#/">Home</a> / <a href="#/feed/${ esc( a.cat ) }">${ esc( cat( a.cat ).label ) }</a></nav>
				<div class="card__meta">${ tag( a.cat ) }<span class="readtime">${ esc( a.minutes ) } min read</span>${ sample( a.sample ) }</div>
				<h1 class="article__title">${ esc( a.title ) }</h1>
				<p class="article__dek">${ esc( a.summary ) }</p>
				<p class="article__byline">By ${ esc( a.author ) } · ${ esc( a.date ) }</p>
			</header>
			<figure class="article__media wrap"><img src="${ esc( img( a.image ) ) }" alt="" fetchpriority="high"></figure>
			<div class="article__body wrap wrap--narrow">
				${ a.body.map( block ).join( '' ) }
				<div class="share" aria-label="Share this story">
					<span>Share</span>
					<a href="#" data-copy>Copy link</a>
				</div>
			</div>
		</article>
		<section class="section section--cream">
			<div class="wrap">
				${ sectionHead( 'Keep reading', 'More from the Pack' ) }
				<div class="grid grid--3">${ related.map( ( r ) => storyCard( r ) ).join( '' ) }</div>
			</div>
		</section>
		${ newsletter() }`;
	}

	function viewGear() {
		const problems = [ 'All', ...new Set( S.gear.map( ( g ) => g.problem ) ) ];
		return `
		<section class="page-head page-head--dark">
			<div class="wrap">
				<p class="kicker kicker--light">Gear & Guides</p>
				<h1 class="page-head__title">Solutions for real shepherd life.</h1>
				<p class="page-head__intro">Start with the problem you’re having. Every pick explains why it helps and what to watch out for.</p>
			</div>
		</section>
		<section class="section">
			<div class="wrap">
				${ sectionHead( 'Playbooks & Guides', 'Step-by-step help you can print' ) }
				<div class="guides">${ S.guides.map( ( g, i ) => guideCard( g, i === 0 ) ).join( '' ) }</div>
			</div>
		</section>
		<section class="section section--cream">
			<div class="wrap">
				${ sectionHead( 'Gear Picks', 'Find gear by the problem it solves' ) }
				<div class="chips chips--problems" role="toolbar" aria-label="Filter gear by problem">
					${ problems.map( ( p, i ) => `<button type="button" class="chip" data-problem="${ esc( p ) }" aria-pressed="${ i === 0 }">${ esc( p ) }</button>` ).join( '' ) }
				</div>
				<div class="gear-row gear-row--wrap" data-gear>${ S.gear.map( gearCard ).join( '' ) }</div>
				<p class="disclosure">${ esc( S.disclosure ) }</p>
			</div>
		</section>
		${ newsletter() }`;
	}

	function viewNotFound() {
		return `<section class="page-head"><div class="wrap"><p class="kicker">Page not found</p><h1 class="page-head__title">This trail went cold.</h1><p class="page-head__intro">Let’s get you back home.</p><p><a class="btn btn--primary" href="#/">Back to Home</a></p></div></section>`;
	}

	function newsletter() {
		const n = S.newsletter;
		return `
		<section class="join" id="join" aria-labelledby="join-title">
			<div class="wrap join__inner">
				<div>
					<p class="kicker kicker--light">${ esc( n.kicker ) }</p>
					<h2 id="join-title" class="join__title">${ esc( n.title ) }</h2>
					<p class="join__text">${ esc( n.text ) }</p>
				</div>
				<form class="join__form" data-join novalidate>
					<label class="sr-only" for="su-email">Email address</label>
					<div class="join__row">
						<input id="su-email" type="email" required placeholder="${ esc( n.placeholder ) }" autocomplete="email">
						<button class="btn btn--gold" type="submit">${ esc( n.button ) }</button>
					</div>
					<p class="join__consent">${ esc( n.consent ) }</p>
					<p class="join__msg" role="status" aria-live="polite"></p>
				</form>
			</div>
		</section>`;
	}

	/* ---------- chrome ---------- */
	function renderChrome() {
		$( '#site-nav' ).innerHTML = S.nav.map( ( n ) => `<li><a href="${ esc( n.href ) }">${ esc( n.label ) }</a></li>` ).join( '' );
		$( '#brand-name' ).textContent = S.brand.name;
		const f = S.footer;
		$( '#footer' ).innerHTML = `
			<div class="wrap footer__grid">
				<div class="footer__brand">
					<p class="footer__logo">${ esc( S.brand.name ) }</p>
					<p class="footer__tagline">${ esc( S.brand.tagline ) }</p>
					<p class="footer__mission">${ esc( S.brand.mission ) }</p>
				</div>
				${ f.columns.map( ( c ) => `<nav class="footer__col" aria-label="${ esc( c.title ) }"><h2>${ esc( c.title ) }</h2><ul>${ c.links.map( ( l ) => `<li><a href="${ esc( l[ 1 ] ) }">${ esc( l[ 0 ] ) }</a></li>` ).join( '' ) }</ul></nav>` ).join( '' ) }
			</div>
			<div class="wrap footer__legal">
				<p>© ${ new Date().getFullYear() } ${ esc( S.brand.name ) } · ${ esc( S.brand.domain ) } · <a href="#">Privacy</a> · <a href="#">Terms</a> · <a href="#">Affiliate Disclosure</a></p>
				<p>${ esc( f.legal ) }</p>
			</div>`;
	}

	/* ---------- router ---------- */
	function route() {
		const hash = location.hash || '#/';
		if ( hash === '#join' || hash === '#latest' ) {
			const el = document.getElementById( hash.slice( 1 ) );
			if ( el ) {
				el.scrollIntoView( { behavior: 'smooth' } );
				return;
			}
		}
		const [ path, query ] = hash.slice( 1 ).split( '?' );
		const parts = path.split( '/' ).filter( Boolean );
		state.q = new URLSearchParams( query || '' ).get( 'q' ) || '';
		let html;
		let title = S.brand.name;
		state.home = false;
		if ( parts[ 0 ] === 'feed' ) {
			state.cat = S.categories.some( ( c ) => c.id === parts[ 1 ] ) ? parts[ 1 ] : 'all';
			html = viewFeed( state.cat );
			title = ( state.cat === 'all' ? 'Stories & Guides' : cat( state.cat ).label ) + ' · ' + S.brand.name;
		} else if ( parts[ 0 ] === 'article' ) {
			html = viewArticle( parts[ 1 ] );
			const a = bySlug( parts[ 1 ] );
			title = ( a ? a.title : 'Not found' ) + ' · ' + S.brand.name;
		} else if ( parts[ 0 ] === 'gear' ) {
			html = viewGear();
			title = 'Gear & Guides · ' + S.brand.name;
		} else if ( ! parts.length ) {
			state.cat = 'all';
			state.home = true;
			html = viewHome();
		} else {
			html = viewNotFound();
		}
		app.innerHTML = html;
		document.title = title;
		filterBar( state.cat );
		$( '#filterbar' ).hidden = parts[ 0 ] === 'gear' || parts[ 0 ] === 'article';
		refreshGrid();
		closeMenu();
		document.querySelectorAll( '#site-nav a' ).forEach( ( a ) => a.setAttribute( 'aria-current', hash.startsWith( a.getAttribute( 'href' ) ) ? 'page' : 'false' ) );
		window.scrollTo( 0, 0 );
		app.focus( { preventScroll: true } );
	}

	/* ---------- interactions ---------- */
	function closeMenu() {
		document.body.classList.remove( 'menu-open' );
		$( '#menu-toggle' ).setAttribute( 'aria-expanded', 'false' );
	}

	document.addEventListener( 'click', ( e ) => {
		const chip = e.target.closest( '[data-cat]' );
		if ( chip ) {
			state.cat = chip.dataset.cat;
			if ( $( '[data-grid]' ) && location.hash.startsWith( '#/feed' ) ) {
				history.replaceState( null, '', `#/feed/${ state.cat }${ state.q ? '?q=' + encodeURIComponent( state.q ) : '' }` );
				$( '.page-head__title' ).textContent = state.cat === 'all' ? 'All Stories & Guides' : cat( state.cat ).label;
				$( '.page-head__intro' ).textContent = state.cat === 'all' ? 'Every story, guide and gear explainer, newest first.' : cat( state.cat ).blurb;
			}
			refreshGrid();
			return;
		}
		const prob = e.target.closest( '[data-problem]' );
		if ( prob ) {
			const p = prob.dataset.problem;
			document.querySelectorAll( '[data-problem]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b === prob ) ) );
			$( '[data-gear]' ).innerHTML = S.gear.filter( ( g ) => p === 'All' || g.problem === p ).map( gearCard ).join( '' );
			return;
		}
		if ( e.target.closest( '[data-copy]' ) ) {
			e.preventDefault();
			const link = e.target.closest( '[data-copy]' );
			try {
				navigator.clipboard.writeText( location.href ).then( () => ( link.textContent = 'Link copied!' ), () => ( link.textContent = 'Copy the address bar link' ) );
			} catch ( err ) {
				link.textContent = 'Copy the address bar link';
			}
		}
	} );

	document.addEventListener( 'input', ( e ) => {
		if ( e.target.id === 'su-search' ) {
			state.q = e.target.value;
			refreshGrid();
		}
	} );

	document.addEventListener( 'submit', ( e ) => {
		if ( e.target.matches( '[data-search]' ) ) {
			e.preventDefault();
			const q = $( '#su-search' ).value.trim();
			location.hash = `#/feed/${ state.cat }${ q ? '?q=' + encodeURIComponent( q ) : '' }`;
		}
		if ( e.target.matches( '[data-join]' ) ) {
			e.preventDefault();
			const input = e.target.querySelector( 'input[type=email]' );
			const msg = e.target.querySelector( '.join__msg' );
			if ( ! input.checkValidity() || ! input.value ) {
				msg.textContent = 'Please enter a valid email address.';
				input.focus();
				return;
			}
			// Preview only: connect this form to your email provider before launch.
			msg.textContent = S.newsletter.success;
			e.target.reset();
		}
	} );

	$( '#menu-toggle' ).addEventListener( 'click', () => {
		const open = document.body.classList.toggle( 'menu-open' );
		$( '#menu-toggle' ).setAttribute( 'aria-expanded', String( open ) );
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' && document.body.classList.contains( 'menu-open' ) ) {
			closeMenu();
			$( '#menu-toggle' ).focus();
		}
	} );
	window.addEventListener( 'scroll', () => document.body.classList.toggle( 'scrolled', window.scrollY > 8 ), { passive: true } );
	window.addEventListener( 'hashchange', route );

	renderChrome();
	route();
} )();
