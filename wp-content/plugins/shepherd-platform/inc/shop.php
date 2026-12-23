<?php
/**
 * Store safety: no on-site purchases until the owner turns checkout on.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Whether on-site checkout is allowed. */
function sup_checkout_on() {
	return '1' === su_setting( 'checkout_enabled' );
}

foreach ( array( 'woocommerce_is_purchasable', 'woocommerce_variation_is_purchasable' ) as $sup_hook ) {
	add_filter( $sup_hook, static fn( $ok ) => $ok && sup_checkout_on() );
}

/** Blocks orders through the Store API and classic checkout as well as the buttons. */
add_filter( 'woocommerce_available_payment_gateways', static fn( $g ) => sup_checkout_on() || is_admin() ? $g : array() );

add_action(
	'template_redirect',
	static function () {
		if ( ! sup_checkout_on() && function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
			wp_safe_redirect( wc_get_page_permalink( 'shop' ), 302 );
			exit;
		}
	}
);

/** Own physical products show a "Coming soon" sign-up instead of a cart button. */
add_action(
	'woocommerce_single_product_summary',
	static function () {
		global $product;
		if ( ! sup_checkout_on() && $product && ! $product->is_type( 'external' ) ) {
			echo '<p><strong>Coming soon.</strong> Leave your email and we’ll tell you when ' . ( $product->is_virtual() ? 'it opens' : 'it’s in stock' ) . '.</p>' . do_shortcode( '[su_newsletter lead="shop-waitlist" source="shop" button="Tell me first"]' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	30
);
