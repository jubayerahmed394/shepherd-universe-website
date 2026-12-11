/**
 * Pet Directory prototype: filters the demo listings by the finder's
 * service / country / city (also read from the URL, so the homepage finder
 * deep-links here). Progressive enhancement: without JS all listings show.
 */
( function () {
	const list = document.querySelector( '[data-su-listings]' );
	if ( ! list ) {
		return;
	}
	const form = document.querySelector( '.su-finder' );
	const results = document.querySelector( '[data-su-results]' );
	const empty = document.querySelector( '[data-su-empty]' );
	const cards = Array.from( list.querySelectorAll( '.su-listing' ) );
	const labels = { breeders: 'breeders', trainers: 'trainers', groomers: 'groomers', vets: 'veterinary clinics', boarding: 'boarding', walking: 'dog walking' };

	function apply( params ) {
		const cat = params.get( 'category' ) || '';
		const country = params.get( 'country' ) || '';
		const city = ( params.get( 'city' ) || '' ).trim().toLowerCase();
		let shown = 0;
		cards.forEach( ( card ) => {
			const ok = ( ! cat || card.dataset.category === cat ) && ( ! country || card.dataset.country === country ) && ( ! city || card.dataset.city.includes( city ) );
			card.hidden = ! ok;
			shown += ok ? 1 : 0;
		} );
		if ( form ) {
			form.category.value = cat;
			form.country.value = country;
			form.city.value = params.get( 'city' ) || '';
		}
		const what = cat ? labels[ cat ] || cat : 'all services';
		results.textContent = `Showing ${ shown } demo listing${ shown === 1 ? '' : 's' } for ${ what }`;
		empty.hidden = shown > 0;
	}

	if ( form ) {
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			const params = new URLSearchParams( new FormData( form ) );
			history.replaceState( null, '', '?' + params.toString() );
			apply( params );
		} );
	}
	apply( new URLSearchParams( window.location.search ) );
} )();
