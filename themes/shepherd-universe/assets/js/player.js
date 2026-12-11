/* Shepherd Universe Films: click-to-load player. Nothing loads from the video host until the visitor presses play. */
( function () {
	document.querySelectorAll( '.su-player[data-embed]' ).forEach( function ( box ) {
		var btn = box.querySelector( '.su-player__play' );
		if ( ! btn ) {
			return;
		}
		btn.addEventListener( 'click', function () {
			var src = box.getAttribute( 'data-embed' );
			if ( ! /^https:\/\/(www\.youtube-nocookie\.com|player\.vimeo\.com)\//.test( src ) ) {
				return;
			}
			var frame = document.createElement( 'iframe' );
			frame.src = src;
			frame.title = box.getAttribute( 'data-title' ) || 'Film';
			frame.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
			frame.allowFullscreen = true;
			frame.referrerPolicy = 'strict-origin-when-cross-origin';
			box.classList.add( 'is-playing' );
			box.replaceChildren( frame );
			frame.focus();
		} );
	} );
} )();
