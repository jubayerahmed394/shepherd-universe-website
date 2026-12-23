<?php
/**
 * Link previews for Facebook and other apps: a 1200 × 630 JPEG with the dog's head in view.
 *
 * Made once per photo and saved in uploads/share/. The site's own WebP photos stay as they are.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/** Address of the preview picture for a photo. Empty when it can't be made. */
function sue_share_image( $id ) {
	$source = $id ? get_attached_file( $id ) : '';
	if ( ! $source || ! is_file( $source ) || ! function_exists( 'imagecreatefromstring' ) ) {
		return '';
	}
	$box  = sue_head_box( $id );
	$dir  = wp_upload_dir( null, false );
	$name = '/share/' . $id . '-' . substr( md5( $source . filemtime( $source ) . implode( ',', $box ) ), 0, 8 ) . '.jpg';
	if ( is_file( $dir['basedir'] . $name ) ) {
		return $dir['baseurl'] . $name;
	}
	$photo = @imagecreatefromstring( (string) file_get_contents( $source ) ); // phpcs:ignore
	if ( ! $photo || ! wp_mkdir_p( $dir['basedir'] . '/share' ) ) {
		return '';
	}
	$w      = imagesx( $photo );
	$h      = imagesy( $photo );
	$canvas = imagecreatetruecolor( 1200, 630 );
	imagefill( $canvas, 0, 0, imagecolorallocate( $canvas, 60, 38, 24 ) );
	$box    = $box ? $box : array( 25, 75, 10, 60 );
	$crop_h = $w * 630 / 1200;
	if ( $crop_h > $h ) { // Wider than the card: cut the sides.
		$crop_w = $h * 1200 / 630;
		$x      = min( max( 0, $w * ( $box[0] + $box[1] ) / 200 - $crop_w / 2 ), $w - $crop_w );
		imagecopyresampled( $canvas, $photo, 0, 0, (int) $x, 0, 1200, 630, (int) $crop_w, $h );
	} elseif ( ( $box[3] - $box[2] ) / 100 * $h <= $crop_h ) { // The head fits: cut top and bottom.
		$y = min( max( 0, $h * ( $box[2] + $box[3] ) / 200 - $crop_h / 2 ), $h - $crop_h );
		imagecopyresampled( $canvas, $photo, 0, 0, 0, (int) $y, 1200, 630, $w, (int) $crop_h );
	} else { // A tall close-up: show the whole photo on our brown.
		$fit = (int) round( 630 * $w / $h );
		imagecopyresampled( $canvas, $photo, (int) ( ( 1200 - $fit ) / 2 ), 0, 0, 0, $fit, 630, $w, $h );
	}
	$saved = imagejpeg( $canvas, $dir['basedir'] . $name, 85 );
	return $saved ? $dir['baseurl'] . $name : '';
}

foreach ( array( 'facebook', 'twitter' ) as $sue_network ) {
	add_filter(
		"rank_math/opengraph/{$sue_network}/image_array",
		static function ( $image ) {
			$url = is_array( $image ) ? sue_share_image( (int) ( $image['id'] ?? 0 ) ) : '';
			return $url ? array_merge( $image, array( 'url' => $url, 'width' => 1200, 'height' => 630, 'type' => 'image/jpeg' ) ) : $image;
		}
	);
}
