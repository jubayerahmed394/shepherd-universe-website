/* Author photo picker on the profile screen (Media Library, images only). */
( function ( $ ) {
	var frame;
	var $id = $( '#su-author-photo' );
	var $img = $( '#su-author-photo-preview' );
	var $remove = $( '#su-author-photo-remove' );

	$( '#su-author-photo-choose' ).on( 'click', function ( e ) {
		e.preventDefault();
		if ( ! frame ) {
			frame = wp.media( {
				title: 'Choose your author photo',
				button: { text: 'Use this photo' },
				library: { type: 'image' },
				multiple: false
			} );
			frame.on( 'select', function () {
				var a = frame.state().get( 'selection' ).first().toJSON();
				var s = a.sizes && ( a.sizes.thumbnail || a.sizes.medium );
				$id.val( a.id );
				$img.attr( 'src', s ? s.url : a.url );
				$remove.prop( 'hidden', false );
			} );
		}
		frame.open();
	} );

	$remove.on( 'click', function ( e ) {
		e.preventDefault();
		$id.val( '' );
		$img.attr( 'src', $img.data( 'default' ) );
		$remove.prop( 'hidden', true );
	} );
} )( jQuery );
