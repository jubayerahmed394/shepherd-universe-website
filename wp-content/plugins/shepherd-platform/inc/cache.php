<?php
/**
 * Page cache rules for LiteSpeed Cache. Settings are applied by tools/cache-settings.sh.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Form replies and counted links are personal or must reach WordPress every time. */
add_action(
	'template_redirect',
	static function () {
		if ( isset( $_GET['su_msg'] ) || preg_match( '#^(go|visit)(/|$)#', sup_request_path() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			do_action( 'litespeed_control_set_nocache', 'personal reply or counted link' );
			nocache_headers(); // The CDN in front keeps public pages too.
		}
	},
	-20
);

/** Settings, menus and ads show on many pages, so a change clears them all. */
function sup_purge_pages() {
	do_action( 'litespeed_purge_all' );
}
foreach ( array( 'update_option_su_settings', 'wp_update_nav_menu', 'save_post_su_ad', 'trashed_post' ) as $sup_hook ) {
	add_action( $sup_hook, 'sup_purge_pages', 99, 0 );
}

/** Ads start and end by date, so the hourly job clears kept pages once when a new day begins. */
add_action(
	'su_check_links',
	static function () {
		$today = wp_date( 'Y-m-d' );
		if ( get_option( 'su_cache_day' ) !== $today ) {
			update_option( 'su_cache_day', $today );
			sup_purge_pages();
		}
	},
	20
);
