<?php
/**
 * Cookie consent and consent-gated analytics.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_footer',
	static function () {
		$ga    = preg_match( '/^G-[A-Z0-9]+$/', su_setting( 'ga4_id' ) ) ? su_setting( 'ga4_id' ) : '';
		$pixel = preg_match( '/^\d+$/', su_setting( 'meta_pixel' ) ) ? su_setting( 'meta_pixel' ) : '';
		echo '<div class="cookie" id="su-cookie" role="region" aria-label="Cookie choices" data-ga="' . esc_attr( $ga ) . '" data-pixel="' . esc_attr( $pixel ) . '" hidden><p><strong>Cookies, your choice.</strong> We’d like to use analytics cookies to learn which stories help owners most. The site works fine without them. <a href="' . esc_url( home_url( '/cookie-policy/' ) ) . '">Cookie policy</a></p><div class="cookie__row"><button type="button" class="btn btn--forest btn--sm" data-cookie="no">Reject</button><button type="button" class="btn btn--forest btn--sm" data-cookie="yes">Accept</button></div></div>';
	}
);

/** [su_cookie_settings]: lets visitors change their choice. */
add_shortcode( 'su_cookie_settings', static fn() => '<p><button type="button" class="btn btn--forest btn--sm" data-cookie-open>Change my cookie choice</button></p>' );
