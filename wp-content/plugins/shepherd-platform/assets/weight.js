/* German Shepherd puppy weight calculator. Data and method: inc/weight.php. */
( function () {
	'use strict';
	var LB = 2.20462, NS = 'http://www.w3.org/2000/svg';
	document.querySelectorAll( '[data-weight]' ).forEach( function ( root ) {
		var data = JSON.parse( root.querySelector( 'script' ).textContent );
		var form = root.querySelector( 'form' ), out = root.querySelector( '[data-result]' ), error = root.querySelector( '.calc__error' );

		/* Weight in kg at an age, on a position between the nine curves (0 = lightest, 8 = heaviest). */
		function at( sex, pos, week ) {
			var i = 1, w = data.w;
			while ( i < w.length - 1 && week > w[ i ] ) { i++; }
			var t = ( week - w[ i - 1 ] ) / ( w[ i ] - w[ i - 1 ] );
			function curve( k ) { return data[ sex ][ k ][ i - 1 ] + ( data[ sex ][ k ][ i ] - data[ sex ][ k ][ i - 1 ] ) * t; }
			var k = Math.min( 7, Math.max( 0, Math.floor( pos ) ) );
			return curve( k ) + ( curve( k + 1 ) - curve( k ) ) * ( pos - k );
		}
		function place( sex, week, kg ) {
			for ( var k = 0; k < 8; k++ ) {
				if ( kg <= at( sex, k + 1, week ) ) { return k + ( kg - at( sex, k, week ) ) / ( at( sex, k + 1, week ) - at( sex, k, week ) ); }
			}
			return 9;
		}
		function el( tag, cls, text ) {
			var n = document.createElement( tag );
			if ( cls ) { n.className = cls; }
			if ( text ) { n.textContent = text; }
			return n;
		}
		function fail( text, field ) {
			error.textContent = text;
			field.setAttribute( 'aria-invalid', 'true' );
			field.focus();
		}
		function show( title, body, chart ) {
			out.textContent = '';
			title.forEach( function ( n ) { out.appendChild( n ); } );
			body.forEach( function ( t ) { out.appendChild( el( 'p', '', t ) ); } );
			if ( chart ) { out.appendChild( chart ); }
			out.appendChild( el( 'p', 'calc__note', 'Estimate only; consult your vet for individual health guidance.' ) );
			out.focus( { preventScroll: true } );
			var box = out.getBoundingClientRect();
			if ( box.top > window.innerHeight * 0.6 || box.top < 0 ) { out.scrollIntoView( { block: 'start', behavior: window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth' } ); }
		}
		function range( lo, hi, lbFirst ) {
			var lb = Math.round( lo * LB ) + '–' + Math.round( hi * LB ) + ' lb', kg = Math.round( lo ) + '–' + Math.round( hi ) + ' kg';
			return lbFirst ? [ lb, kg ] : [ kg, lb ];
		}
		function chart( sex, pos, band, week, kg, lb ) {
			var W = 560, H = 330, L = 44, R = 12, T = 14, B = 56, max = sex === 'm' ? 48 : 43;
			var x = function ( w ) { return L + ( w - 12 ) / 92 * ( W - L - R ); }, y = function ( v ) { return H - B - v / max * ( H - T - B ); };
			var svg = document.createElementNS( NS, 'svg' );
			svg.setAttribute( 'viewBox', '0 0 ' + W + ' ' + H );
			svg.setAttribute( 'role', 'img' );
			svg.setAttribute( 'aria-label', 'Growth chart from 3 months to 2 years with your puppy’s weight today and estimated path.' );
			function add( tag, attrs, text ) {
				var n = document.createElementNS( NS, tag );
				Object.keys( attrs ).forEach( function ( a ) { n.setAttribute( a, attrs[ a ] ); } );
				if ( text ) { n.textContent = text; }
				svg.appendChild( n );
			}
			function pts( p, from ) {
				var a = [];
				for ( var w = from; w <= 104; w += 2 ) { a.push( x( w ).toFixed( 1 ) + ',' + y( at( sex, p, w ) ).toFixed( 1 ) ); }
				a.push( x( 104 ).toFixed( 1 ) + ',' + y( at( sex, p, 104 ) ).toFixed( 1 ) );
				return a;
			}
			( lb ? [ 0, 20, 40, 60, 80, 100 ] : [ 0, 10, 20, 30, 40 ] ).forEach( function ( v ) {
				var yy = y( lb ? v / LB : v );
				if ( yy < T - 4 ) { return; }
				add( 'line', { x1: L, x2: W - R, y1: yy, y2: yy, 'class': 'calc__grid' } );
				add( 'text', { x: L - 8, y: yy + 5, 'text-anchor': 'end' }, String( v ) );
			} );
			[ [ 13, '3' ], [ 26, '6' ], [ 39, '9' ], [ 52, '12' ], [ 78, '18' ], [ 104, '24' ] ].forEach( function ( m ) {
				add( 'text', { x: x( m[ 0 ] ), y: H - B + 23, 'text-anchor': m[ 1 ] === '24' ? 'end' : 'middle' }, m[ 1 ] );
			} );
			add( 'text', { x: ( L + W - R ) / 2, y: H - 6, 'text-anchor': 'middle' }, 'Age in months. Weight in ' + ( lb ? 'pounds.' : 'kilos.' ) );
			add( 'polygon', { points: pts( 6, 12 ).concat( pts( 2, 12 ).reverse() ).join( ' ' ), 'class': 'calc__usual' } );
			add( 'polyline', { points: pts( pos, week ).join( ' ' ), 'class': 'calc__path' } );
			var lo = at( sex, Math.max( 0, pos - band ), 104 ), hi = at( sex, Math.min( 8, pos + band ), 104 );
			add( 'line', { x1: x( 104 ) - 2, x2: x( 104 ) - 2, y1: y( lo ), y2: y( hi ), 'class': 'calc__span' } );
			add( 'circle', { cx: x( week ), cy: y( kg ), r: 7, 'class': 'calc__dot' } );
			var fig = el( 'figure', 'calc__chart' );
			fig.appendChild( svg );
			fig.appendChild( el( 'figcaption', '', 'Dot: your puppy today. Line: the estimated path. Shaded: where about 8 in 10 dogs of this size group fall.' ) );
			return fig;
		}

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var f = new FormData( form ), age = parseFloat( f.get( 'age' ) ), weight = parseFloat( f.get( 'weight' ) );
			var sex = f.get( 'sex' ), lb = f.get( 'unit' ) === 'lb', week = f.get( 'ageunit' ) === 'm' ? age * 52.18 / 12 : age, kg = lb ? weight / LB : weight;
			error.textContent = '';
			form.querySelectorAll( '[aria-invalid]' ).forEach( function ( n ) { n.removeAttribute( 'aria-invalid' ); } );
			if ( ! ( age > 0 ) ) { fail( 'Please enter your puppy’s age.', form.elements.age ); return; }
			if ( ! ( weight > 0 ) ) { fail( 'Please enter your puppy’s weight.', form.elements.weight ); return; }
			var adult = range( at( sex, 2, 104 ), at( sex, 6, 104 ), lb );
			var standard = sex === 'm' ? '65–90 lb (29–41 kg) for males' : '50–70 lb (23–32 kg) for females';
			if ( week < 11.8 ) {
				show( [ el( 'h3', '', 'A little too young for an estimate' ) ], [ 'The published growth charts start at 12 weeks, and a guess before then wouldn’t be fair to you. Come back when your puppy is 12 weeks old.', 'Until then: the breed standard is ' + standard + '.' ] );
				return;
			}
			if ( week > 104.5 ) {
				show( [ el( 'h3', '', 'Your Shepherd is grown up' ) ], [ 'By two years, most German Shepherds have reached their adult size, so there is nothing left to predict. The breed standard is ' + standard + '.', 'What matters now is body condition. You should be able to feel the ribs easily and see a waist from above. Your vet can score it in a minute.' ] );
				return;
			}
			week = Math.min( 104, Math.max( 12, week ) );
			var low = at( sex, 0, week ), high = at( sex, 8, week );
			if ( kg < low * 0.6 || kg > high * 1.4 ) { fail( 'That weight is far outside the usual range for this age. Please check the number, pounds or kilos, and weeks or months.', form.elements.weight ); return; }
			var raw = kg < low ? -1 : place( sex, week, kg ), pos = Math.min( 8, Math.max( 0, raw ) );
			var band = week < 20 ? 1.5 : week < 40 ? 1 : 0.67; /* The younger the puppy, the wider the range. */
			var r = range( at( sex, Math.max( 0, pos - band ), 104 ), at( sex, Math.min( 8, pos + band ), 104 ), lb );
			var big = el( 'p', 'calc__big', r[ 0 ] );
			big.appendChild( el( 'span', '', r[ 1 ] ) );
			var where = raw < 0 ? 'Your puppy is lighter than almost every dog on the chart for this age, so treat this as a rough guess and ask your vet to check their weight and growth.'
				: raw > 8 ? 'Your puppy is heavier than almost every dog on the chart for this age, so treat this as a rough guess and ask your vet to check their body condition.'
				: pos < 2 ? 'Your puppy is on the light side for this age. That can be normal, especially from smaller parents. Mention it at your next vet visit.'
				: pos > 6 ? 'Your puppy is on the heavy side for this age. That can be a large-framed dog or too much food. Your vet can tell you which.'
				: 'Your puppy is in the usual range for this age.';
			show( [ el( 'h3', 'calc__label', 'Estimated adult weight' ), big ], [ where, 'For comparison, about 8 in 10 ' + ( sex === 'm' ? 'males' : 'females' ) + ' in this size group weigh ' + adult[ 0 ] + ' at two years, and the breed standard is ' + standard + '.' ], chart( sex, pos, band, week, kg, lb ) );
			if ( window.gtag ) { window.gtag( 'event', 'weight_calculator', { sex: sex } ); }
		} );
	} );
}() );
