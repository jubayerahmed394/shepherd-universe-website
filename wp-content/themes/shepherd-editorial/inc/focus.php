<?php
/**
 * Photo framing. Each photo has a head box; the crop is placed so ears and muzzle stay in view at any shape.
 *
 * For photos added later: Media Library > open the photo > "Head position".
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/** Head boxes in percent of the photo: left, right, top, bottom. */
function sue_head_boxes() {
	return array(
		'beagle-grass'       => array( 33, 64, 30, 76 ),
		'collie-play'        => array( 38, 68, 5, 42 ),
		'dachshund-look'     => array( 27, 69, 20, 80 ),
		'frenchie-lifevest'  => array( 17, 43, 10, 56 ),
		'golden-grass'       => array( 40, 85, 18, 58 ),
		'goldendoodle-field' => array( 30, 62, 8, 55 ),
		'gsd-ball'           => array( 14, 44, 4, 74 ),
		'gsd-chew'           => array( 24, 56, 9, 64 ),
		'gsd-closeup'        => array( 15, 58, 5, 75 ),
		'gsd-dandelions'     => array( 68, 88, 8, 42 ),
		'gsd-fluffy'         => array( 40, 84, 0, 80 ),
		'gsd-friendly'       => array( 14, 72, 0, 97 ),
		'gsd-garden-run'     => array( 46, 68, 9, 55 ),
		'gsd-hero'           => array( 36, 50, 19, 50 ),
		'gsd-indoors'        => array( 25, 66, 3, 88 ),
		'gsd-leash'          => array( 62, 88, 16, 42 ),
		'gsd-leaves'         => array( 30, 86, 0, 96 ),
		'gsd-longcoat'       => array( 10, 94, 5, 73 ),
		'gsd-lying-grass'    => array( 46, 74, 7, 68 ),
		'gsd-patio'          => array( 26, 64, 4, 92 ),
		'gsd-portrait'       => array( 28, 74, 0, 72 ),
		'gsd-profile'        => array( 26, 64, 10, 66 ),
		'gsd-puppy-deck'     => array( 40, 64, 9, 53 ),
		'gsd-puppy-ears'     => array( 18, 78, 7, 66 ),
		'gsd-puppy-grass'    => array( 36, 64, 10, 56 ),
		'gsd-puppy-yard'     => array( 30, 80, 3, 82 ),
		'gsd-resting'        => array( 58, 81, 8, 52 ),
		'gsd-running'        => array( 53, 70, 10, 50 ),
		'gsd-sitting'        => array( 26, 50, 0, 52 ),
		'gsd-snow'           => array( 31, 90, 5, 98 ),
		'gsd-stick-walk'     => array( 64, 92, 15, 50 ),
		'gsd-waiting'        => array( 42, 78, 7, 76 ),
		'huskies-harness'    => array( 20, 66, 4, 62 ),
		'husky-blue'         => array( 34, 82, 6, 82 ),
		'lab-heather'        => array( 44, 70, 9, 45 ),
		'rottweiler-face'    => array( 4, 56, 20, 80 ),
	);
}

/** Head box of an attachment, or an empty array when unknown. */
function sue_head_box( $id ) {
	$own = array_map( 'floatval', array_filter( preg_split( '/[\s,]+/', (string) get_post_meta( $id, '_sue_head', true ) ), 'is_numeric' ) );
	if ( 4 === count( $own ) && $own[0] < $own[1] && $own[2] < $own[3] && min( $own ) >= 0 && max( $own ) <= 100 ) {
		return array_values( $own );
	}
	$name = preg_replace( '/(-scaled|-\d{1,2})?\.\w+$/', '', wp_basename( (string) get_post_meta( $id, '_wp_attached_file', true ) ) );
	return sue_head_boxes()[ $name ] ?? array();
}

/** The object-position that keeps the box in view in every crop wide or tall enough to hold it. */
function sue_head_position( $box ) {
	$axis = static fn( $a, $b ) => round( 100 * $a / max( 1, $a + 100 - $b ) );
	return $axis( $box[0], $box[1] ) . '% ' . $axis( $box[2], $box[3] ) . '%';
}

/** The head is too tall for a wide crop, so the frame gets a taller shape. */
function sue_head_is_tight( $id, $box ) {
	$meta = wp_get_attachment_metadata( $id );
	return ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && ( $box[3] - $box[2] ) / 100 > $meta['width'] / $meta['height'] / 1.78;
}

add_filter(
	'wp_get_attachment_image_attributes',
	static function ( $attr, $attachment ) {
		$box = is_admin() ? array() : sue_head_box( $attachment->ID );
		if ( $box ) {
			$attr['style'] = 'object-position:' . sue_head_position( $box ) . ( empty( $attr['style'] ) ? '' : ';' . $attr['style'] );
			if ( sue_head_is_tight( $attachment->ID, $box ) ) {
				$attr['class'] = ( $attr['class'] ?? '' ) . ' is-tight';
			}
		}
		return $attr;
	},
	10,
	2
);

/** Photos inside pages and articles. */
add_filter(
	'wp_content_img_tag',
	static function ( $img, $context, $id ) {
		$box = $id ? sue_head_box( $id ) : array();
		return $box && ! str_contains( $img, ' style=' ) ? str_replace( '<img ', '<img style="object-position:' . esc_attr( sue_head_position( $box ) ) . '" ', $img ) : $img;
	},
	10,
	3
);

/** Send the whole photo: a file already cut around its middle can't be framed again. */
add_filter( 'post_thumbnail_size', static fn( $size ) => is_string( $size ) && str_starts_with( $size, 'sue-' ) ? 'large' : $size );

add_filter(
	'attachment_fields_to_edit',
	static function ( $fields, $post ) {
		if ( wp_attachment_is_image( $post ) ) {
			$fields['sue_head'] = array(
				'label' => 'Head position',
				'input' => 'text',
				'value' => implode( ', ', sue_head_box( $post->ID ) ),
				'helps' => 'Where the dog’s head is, in percent: left, right, top, bottom. Example: 30, 60, 5, 55. The site keeps this part in view when it crops the photo.',
			);
		}
		return $fields;
	},
	10,
	2
);
add_filter(
	'attachment_fields_to_save',
	static function ( $post, $data ) {
		if ( isset( $data['sue_head'] ) ) {
			update_post_meta( $post['ID'], '_sue_head', sanitize_text_field( $data['sue_head'] ) );
		}
		return $post;
	},
	10,
	2
);
