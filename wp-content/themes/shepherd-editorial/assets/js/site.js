/* Shepherd Editorial: drawer, search, submenus, breed rail, copy link. No dependencies. */
( function () {
	'use strict';
	function $( s, c ) { return ( c || document ).querySelector( s ); }
	function $$( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); }

	// Mobile drawer.
	var drawer = $( '[data-drawer]' );
	var opener = $( '[data-drawer-open]' );
	function setDrawer( open ) {
		drawer.hidden = ! open;
		opener.setAttribute( 'aria-expanded', String( open ) );
		document.documentElement.classList.toggle( 'is-locked', open );
		if ( open ) { $( '[data-drawer-close]', drawer ).focus(); } else { opener.focus(); }
	}
	if ( drawer && opener ) {
		opener.addEventListener( 'click', function () { setDrawer( true ); } );
		$( '[data-drawer-close]', drawer ).addEventListener( 'click', function () { setDrawer( false ); } );
		drawer.addEventListener( 'click', function ( e ) { if ( e.target === drawer ) { setDrawer( false ); } } );
		drawer.addEventListener( 'keydown', function ( e ) {
			if ( e.key !== 'Tab' ) { return; }
			var f = $$( 'a[href],button,input', drawer ).filter( function ( el ) { return el.offsetParent !== null; } );
			var first = f[ 0 ];
			var last = f[ f.length - 1 ];
			if ( e.shiftKey && document.activeElement === first ) { e.preventDefault(); last.focus(); }
			else if ( ! e.shiftKey && document.activeElement === last ) { e.preventDefault(); first.focus(); }
		} );
	}

	// Search panel.
	var search = $( '#site-search' );
	var toggle = $( '[data-search-toggle]' );
	function setSearch( open ) {
		search.hidden = ! open;
		toggle.setAttribute( 'aria-expanded', String( open ) );
		if ( open ) { $( 'input', search ).focus(); }
	}
	if ( search && toggle ) {
		toggle.addEventListener( 'click', function () { setSearch( search.hidden ); } );
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) { return; }
		if ( drawer && ! drawer.hidden ) { setDrawer( false ); }
		if ( search && ! search.hidden ) { setSearch( false ); toggle.focus(); }
		$$( '.primary-nav .is-open' ).forEach( function ( li ) {
			var btn = $( '.submenu-toggle', li );
			li.classList.remove( 'is-open' );
			btn.setAttribute( 'aria-expanded', 'false' );
			btn.focus();
		} );
	} );

	// Submenus.
	$$( '.submenu-toggle' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var open = btn.getAttribute( 'aria-expanded' ) !== 'true';
			btn.setAttribute( 'aria-expanded', String( open ) );
			btn.parentNode.classList.toggle( 'is-open', open );
		} );
	} );

	// Breed rail buttons.
	$$( '[data-rail]' ).forEach( function ( rail ) {
		var track = $( '.rail__track', rail );
		function move( dir ) { track.scrollBy( { left: dir * track.clientWidth * 0.7, behavior: 'smooth' } ); }
		$( '[data-rail-prev]', rail ).addEventListener( 'click', function () { move( -1 ); } );
		$( '[data-rail-next]', rail ).addEventListener( 'click', function () { move( 1 ); } );
	} );

	// Copy link.
	$$( '[data-copy]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			if ( ! navigator.clipboard ) { return; }
			navigator.clipboard.writeText( btn.dataset.copy ).then( function () {
				var old = btn.textContent;
				btn.textContent = 'Copied';
				setTimeout( function () { btn.textContent = old; }, 1800 );
			} );
		} );
	} );
}() );
