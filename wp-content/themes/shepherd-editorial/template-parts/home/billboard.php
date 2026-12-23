<?php
/**
 * Homepage: billboard placement (a labeled ad, our own promo, or nothing).
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_spot = function_exists( 'su_spot' ) ? su_spot( 'billboard' ) : '';
if ( $sue_spot ) {
	echo '<div class="container spot-row">' . $sue_spot . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
