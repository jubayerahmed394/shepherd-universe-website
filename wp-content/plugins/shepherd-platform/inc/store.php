<?php
/**
 * Outside shops: the guide bundle checkout and the ShepherdGear store.
 *
 * A shop that is closed (password page, unavailable) never gets a buy button. The address is
 * checked every hour, so buttons switch on by themselves once the shop opens.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

const SUP_STORE = 'https://dooglike.myshopify.com';

/** Is this outside address open to customers, as of the last check? */
function su_link_live( $url ) {
	return ! empty( get_option( 'su_link_status', array() )[ $url ] );
}

/** Product page of the guide bundle (Gumroad). Empty until the owner pastes it: nothing is on sale. */
function sup_guide_product_url() {
	return su_setting( 'guide_url' );
}

/** Where the buy button goes: the direct checkout link, or the product page. */
function su_guide_url() {
	return su_setting( 'guide_checkout' ) ?: sup_guide_product_url();
}

/** Can the guide be bought right now? */
function su_guide_live() {
	return sup_guide_product_url() && su_setting( 'guide_confirmed' ) && su_link_live( sup_guide_product_url() );
}

/** Where the bundle stands, for the owner's screens. Visitors never see this. */
function su_guide_status() {
	if ( ! sup_guide_product_url() ) {
		return 'no Gumroad link yet';
	}
	if ( ! su_setting( 'guide_confirmed' ) ) {
		return 'publishing pending PDF verification';
	}
	return su_guide_live() ? 'on sale' : 'the Gumroad page is not open to customers';
}

/** Visit both addresses and remember which are open. */
function sup_check_links() {
	$old = (array) get_option( 'su_link_status', array() );
	$new = array();
	foreach ( array_filter( array( sup_guide_product_url(), su_setting( 'store_url', SUP_STORE ) ) ) as $url ) {
		$res  = wp_safe_remote_get( $url, array( 'timeout' => 12, 'redirection' => 0, 'user-agent' => 'Mozilla/5.0 (compatible; link check)' ) );
		$hops = 0;
		$at   = $url;
		while ( ! is_wp_error( $res ) && in_array( wp_remote_retrieve_response_code( $res ), array( 301, 302, 303, 307, 308 ), true ) && $hops++ < 5 ) {
			$at = WP_Http::make_absolute_url( (string) wp_remote_retrieve_header( $res, 'location' ), $at );
			if ( '/password' === untrailingslashit( (string) wp_parse_url( $at, PHP_URL_PATH ) ) ) {
				break;
			}
			$res = wp_safe_remote_get( $at, array( 'timeout' => 12, 'redirection' => 0, 'user-agent' => 'Mozilla/5.0 (compatible; link check)' ) );
		}
		$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		if ( in_array( $code, array( 0, 403, 429 ), true ) || $code >= 500 ) { // No clear answer: keep what we knew.
			$new[ $url ] = ! empty( $old[ $url ] );
			continue;
		}
		$new[ $url ] = 200 === $code;
	}
	if ( $new !== $old ) {
		update_option( 'su_link_status', $new );
		do_action( 'litespeed_purge_all' );
	}
	return $new;
}
add_action( 'su_check_links', 'sup_check_links' );
add_action( 'update_option_su_settings', 'sup_check_links' );
add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( 'su_check_links' ) ) {
			wp_schedule_event( time() + MINUTE_IN_SECONDS, 'hourly', 'su_check_links' );
		}
	}
);
register_deactivation_hook( SUP_DIR . 'shepherd-platform.php', static fn() => wp_clear_scheduled_hook( 'su_check_links' ) );

/** Pages may be kept by browsers for five minutes, not for days. */
add_filter(
	'wp_headers',
	static function ( $headers ) {
		if ( ! is_user_logged_in() && empty( $headers['Cache-Control'] ) ) {
			$headers['Cache-Control'] = 'public, max-age=300';
			$headers['Expires']       = gmdate( 'D, d M Y H:i:s', time() + 300 ) . ' GMT';
		}
		return $headers;
	}
);
