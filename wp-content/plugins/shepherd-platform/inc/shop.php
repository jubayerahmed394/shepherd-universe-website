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

/** "Best for" and "Before you buy": two short texts per product, shown on cards and product pages. */
function sup_product_notes() {
	return array(
		'_su_best_for' => array( 'Best for', 'A few words, for example: Dogs who pull. Shown as a tag on the product card.' ),
		'_su_check'    => array( 'Before you buy', 'One or two sentences on what to check: size, fit, safety. Shown on the card and the product page.' ),
	);
}
add_action(
	'woocommerce_product_options_general_product_data',
	static function () {
		echo '<div class="options_group">';
		woocommerce_wp_text_input( array( 'id' => '_su_best_for', 'label' => 'Best for', 'desc_tip' => true, 'description' => sup_product_notes()['_su_best_for'][1] ) );
		woocommerce_wp_textarea_input( array( 'id' => '_su_check', 'label' => 'Before you buy', 'desc_tip' => true, 'description' => sup_product_notes()['_su_check'][1] ) );
		echo '</div>';
	}
);
add_action(
	'woocommerce_admin_process_product_object',
	static function ( $p ) {
		foreach ( array_keys( sup_product_notes() ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks it.
				$p->update_meta_data( $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
			}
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
