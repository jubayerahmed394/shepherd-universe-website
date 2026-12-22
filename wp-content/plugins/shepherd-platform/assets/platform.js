/* Shepherd Universe Platform: forms, quiz and cookie choice. */
( function () {
	'use strict';
	function all( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); }

	function notice( form, ok, html ) {
		var box = form.querySelector( '.su-form__msg' );
		if ( ! box ) {
			box = document.createElement( 'div' );
			box.setAttribute( 'role', 'status' );
			form.appendChild( box );
		}
		box.className = 'su-form__msg' + ( ok ? '' : ' su-form__msg--error' );
		box.innerHTML = html;
	}

	all( '[data-su-form]' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var btn = form.querySelector( '[type=submit]' );
			var big = all( 'input[type=file][data-max]', form ).filter( function ( f ) { return f.files[ 0 ] && f.files[ 0 ].size > +f.dataset.max; } )[ 0 ];
			if ( big ) {
				notice( form, false, 'That file is too large. The limit is ' + Math.floor( big.dataset.max / 1048576 ) + ' MB. For a longer video, paste a link instead.' );
				big.focus();
				return;
			}
			var data = new FormData( form );
			data.append( 'su_js', '1' );
			btn.disabled = true;
			if ( all( 'input[type=file]', form ).some( function ( f ) { return f.files.length; } ) ) { notice( form, true, 'Sending your files. Please keep this page open…' ); }
			fetch( form.action, { method: 'POST', body: data, credentials: 'omit' } )
				.then( function ( r ) { return r.json(); } )
				.then( function ( r ) {
					notice( form, r.ok, r.html || 'Something went wrong. Please try again.' );
					if ( r.ok ) {
						if ( window.gtag ) { window.gtag( 'event', 'generate_lead', { form: data.get( 'su_type' ), list: data.get( 'lead' ) || '' } ); }
						form.dispatchEvent( new CustomEvent( 'su:done', { bubbles: true } ) );
						form.reset();
					}
				} )
				.catch( function () { notice( form, false, 'We couldn’t reach the server. Please check your connection and try again.' ); } )
				.then( function () { btn.disabled = false; } );
		} );
	} );

	all( '[data-quiz]' ).forEach( function ( root ) {
		var data = JSON.parse( root.querySelector( 'script' ).textContent );
		var stage = root.querySelector( '[data-quiz-stage]' );
		var gate = root.querySelector( '[data-quiz-gate]' );
		var score = { g: 0, v: 0, a: 0, c: 0 };
		var step = 0;
		function el( tag, cls, text ) {
			var n = document.createElement( tag );
			if ( cls ) { n.className = cls; }
			if ( text ) { n.textContent = text; }
			return n;
		}
		function winner() {
			return Object.keys( score ).sort( function ( x, y ) { return score[ y ] - score[ x ]; } )[ 0 ];
		}
		function result() {
			var r = data.r[ winner() ];
			gate.hidden = true;
			stage.textContent = '';
			var box = el( 'div', 'quiz__result' );
			box.appendChild( el( 'p', 'eyebrow', 'Your dog is' ) );
			var h = el( 'h2', '', r[ 0 ] );
			h.tabIndex = -1;
			box.appendChild( h );
			box.appendChild( el( 'p', 'lp-lead', r[ 1 ] ) );
			box.appendChild( el( 'p', '', r[ 2 ] ) );
			var a = el( 'a', 'btn', r[ 4 ] );
			a.href = r[ 3 ];
			box.appendChild( a );
			stage.appendChild( box );
			h.focus();
		}
		function ask() {
			stage.textContent = '';
			var bar = el( 'div', 'quiz__bar' );
			var fill = el( 'span' );
			fill.style.width = ( step / data.q.length * 100 ) + '%';
			bar.appendChild( fill );
			stage.appendChild( bar );
			stage.appendChild( el( 'p', 'quiz__count', 'Question ' + ( step + 1 ) + ' of ' + data.q.length ) );
			var h = el( 'h2', 'quiz__q', data.q[ step ][ 0 ] );
			h.tabIndex = -1;
			stage.appendChild( h );
			var opts = el( 'div', 'quiz__opts' );
			data.q[ step ][ 1 ].forEach( function ( o ) {
				var b = el( 'button', '', o[ 1 ] );
				b.type = 'button';
				b.addEventListener( 'click', function () {
					score[ o[ 0 ] ]++;
					step++;
					if ( step < data.q.length ) { ask(); return; }
					stage.textContent = '';
					gate.hidden = false;
					var hidden = el( 'input' );
					hidden.type = 'hidden';
					hidden.name = 'result';
					hidden.value = data.r[ winner() ][ 0 ];
					gate.querySelector( 'form' ).appendChild( hidden );
					gate.querySelector( 'input[type=email]' ).focus();
				} );
				opts.appendChild( b );
			} );
			stage.appendChild( opts );
			if ( step > 0 ) { h.focus(); }
		}
		gate.addEventListener( 'su:done', result );
		root.querySelector( '[data-quiz-skip]' ).addEventListener( 'click', result );
		ask();
	} );

	var bar = document.getElementById( 'su-cookie' );
	if ( ! bar ) { return; }
	var KEY = 'su_cookie_choice';
	function load( src ) {
		var s = document.createElement( 'script' );
		s.async = true;
		s.src = src;
		document.head.appendChild( s );
	}
	function start() {
		if ( bar.dataset.ga ) {
			window.dataLayer = window.dataLayer || [];
			window.gtag = function () { window.dataLayer.push( arguments ); };
			window.gtag( 'js', new Date() );
			window.gtag( 'config', bar.dataset.ga );
			load( 'https://www.googletagmanager.com/gtag/js?id=' + bar.dataset.ga );
		}
		if ( bar.dataset.pixel ) {
			var f = window.fbq = function () { if ( f.callMethod ) { f.callMethod.apply( f, arguments ); } else { f.queue.push( arguments ); } };
			window._fbq = f;
			f.push = f;
			f.loaded = true;
			f.version = '2.0';
			f.queue = [];
			f( 'init', bar.dataset.pixel );
			f( 'track', 'PageView' );
			load( 'https://connect.facebook.net/en_US/fbevents.js' );
		}
	}
	var choice = null;
	try { choice = localStorage.getItem( KEY ); } catch ( e ) {}
	if ( choice === 'yes' ) { start(); }
	if ( ! choice && ( bar.dataset.ga || bar.dataset.pixel ) ) { bar.hidden = false; }
	all( '[data-cookie]' ).forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			var was = choice;
			choice = b.dataset.cookie;
			try { localStorage.setItem( KEY, choice ); } catch ( e ) {}
			bar.hidden = true;
			if ( choice === 'yes' && was !== 'yes' ) { start(); }
			if ( choice === 'no' && was === 'yes' ) { location.reload(); }
		} );
	} );
	all( '[data-cookie-open]' ).forEach( function ( b ) {
		b.addEventListener( 'click', function () { bar.hidden = false; bar.querySelector( 'button' ).focus(); } );
	} );
}() );
