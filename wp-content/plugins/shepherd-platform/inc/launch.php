<?php
/**
 * Before launch: while Hostinger maintenance mode is on, keep search engines away from the
 * “Coming Soon” page and hide the sitemap. Both lift by themselves when the site opens.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Is Hostinger's maintenance mode switched on? */
function sup_in_maintenance() {
	$o = get_option( 'hostinger_tools' );
	return is_array( $o ) && ! empty( $o['maintenance_mode'] );
}

add_action(
	'template_redirect',
	static function () {
		if ( sup_in_maintenance() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, nofollow' );
		}
	},
	-10
);

add_action(
	'parse_query',
	static function ( $query ) {
		if ( $query->is_main_query() && $query->get( 'sitemap' ) && sup_in_maintenance() && ! current_user_can( 'manage_options' ) ) {
			status_header( 503 );
			nocache_headers();
			header( 'X-Robots-Tag: noindex' );
			exit;
		}
	},
	0
);

/** Hostinger Reach loads an outside script on every page. Skip it unless the page has a Reach form. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$content = is_singular() ? (string) get_post_field( 'post_content', get_queried_object_id() ) : '';
		if ( false !== strpos( $content, 'hostinger-reach' ) ) {
			return;
		}
		foreach ( wp_scripts()->registered as $handle => $script ) {
			if ( is_string( $script->src ) && false !== strpos( $script->src, 'cdn-reach.hostinger.com' ) ) {
				wp_dequeue_script( $handle );
			}
		}
	},
	9999
);
