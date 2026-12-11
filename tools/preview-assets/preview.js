/**
 * Static-preview behaviours (used only in the exported preview, not on the
 * WordPress site, where core and WooCommerce scripts provide these):
 *  - mobile/tablet navigation drawer (open, close, Escape, focus return)
 *  - product detail tabs
 *  - product gallery thumbnails
 */
( function () {
	// Navigation drawer.
	document.querySelectorAll( '.wp-block-navigation' ).forEach( ( nav ) => {
		const open = nav.querySelector( '.wp-block-navigation__responsive-container-open' );
		const panel = nav.querySelector( '.wp-block-navigation__responsive-container' );
		const close = nav.querySelector( '.wp-block-navigation__responsive-container-close' );
		if ( ! open || ! panel ) {
			return;
		}
		const setOpen = ( isOpen ) => {
			panel.classList.toggle( 'is-menu-open', isOpen );
			panel.classList.toggle( 'has-modal-open', isOpen );
			open.setAttribute( 'aria-expanded', String( isOpen ) );
			document.documentElement.classList.toggle( 'has-modal-open', isOpen );
			if ( isOpen ) {
				( close || panel.querySelector( 'a' ) )?.focus();
			} else {
				open.focus();
			}
		};
		open.addEventListener( 'click', () => setOpen( true ) );
		close?.addEventListener( 'click', () => setOpen( false ) );
		panel.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Escape' ) {
				setOpen( false );
			}
		} );
	} );

	// Product tabs.
	document.querySelectorAll( '.wc-tabs-wrapper, .woocommerce-tabs' ).forEach( ( wrap ) => {
		const tabs = Array.from( wrap.querySelectorAll( '.wc-tabs li, ul.tabs li' ) );
		const panels = Array.from( wrap.querySelectorAll( '.woocommerce-Tabs-panel' ) );
		const show = ( i ) => {
			tabs.forEach( ( t, k ) => t.classList.toggle( 'active', k === i ) );
			panels.forEach( ( p, k ) => ( p.hidden = k !== i ) );
		};
		tabs.forEach( ( t, i ) =>
			t.querySelector( 'a' )?.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				show( i );
			} )
		);
		if ( tabs.length ) {
			show( 0 );
		}
	} );

	// Product gallery: clicking a thumbnail swaps the main image.
	document.querySelectorAll( '.woocommerce-product-gallery' ).forEach( ( g ) => {
		const items = Array.from( g.querySelectorAll( '.woocommerce-product-gallery__image' ) );
		if ( items.length < 2 ) {
			return;
		}
		const main = items[ 0 ].querySelector( 'img' );
		items.slice( 1 ).forEach( ( item ) => {
			item.querySelector( 'a' )?.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				const img = item.querySelector( 'img' );
				const big = item.querySelector( 'a' )?.getAttribute( 'href' );
				if ( main && big ) {
					main.removeAttribute( 'srcset' );
					main.src = big;
					main.alt = img?.alt || main.alt;
				}
			} );
		} );
		items[ 0 ].querySelector( 'a' )?.addEventListener( 'click', ( e ) => e.preventDefault() );
	} );
} )();
