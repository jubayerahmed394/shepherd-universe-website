<?php
/**
 * Shepherd Club membership: access until a date, sold as passes for a number of days.
 * Nothing is for sale until the owner publishes a pass, sets a price and turns checkout on.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Last day of membership as Y-m-d, or an empty string. */
function sup_member_until( $user = 0 ) {
	$d = (string) get_user_meta( $user ?: get_current_user_id(), '_su_member_until', true );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? $d : '';
}

/** Whether somebody is a member today. */
function sup_is_member( $user = 0 ) {
	$user = $user ?: get_current_user_id();
	return $user && sup_member_until( $user ) >= wp_date( 'Y-m-d' );
}

/** Passes customers can buy right now, shortest first. */
function sup_club_passes() {
	if ( ! function_exists( 'wc_get_products' ) || ! sup_checkout_on() ) {
		return array();
	}
	$ids = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 10, 'fields' => 'ids', 'meta_key' => '_su_club_days', 'orderby' => 'meta_value_num', 'order' => 'ASC', 'meta_compare' => '>', 'meta_value' => 0, 'meta_type' => 'NUMERIC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return array_filter( array_map( 'wc_get_product', $ids ), static fn( $p ) => $p && $p->is_purchasable() );
}

/** Whether membership is on sale. */
function sup_club_open() {
	return (bool) sup_club_passes();
}

/** [su_club_plans]: the passes on sale, or the waitlist. */
add_shortcode(
	'su_club_plans',
	static function () {
		if ( sup_is_member() ) {
			return '<p><strong>You’re a member until ' . esc_html( wp_date( 'F j, Y', strtotime( sup_member_until() ) ) ) . '.</strong> Thank you for being part of the Club.</p>';
		}
		$html = '';
		foreach ( sup_club_passes() as $p ) {
			$html .= '<div class="lp-card"><h3>' . esc_html( $p->get_name() ) . '</h3><p class="price-box__price">' . wp_kses_post( $p->get_price_html() ) . '</p><p>' . wp_kses_post( $p->get_short_description() ) . '</p><p><a class="btn" href="' . esc_url( $p->get_permalink() ) . '">Choose this pass</a></p></div>';
		}
		return $html ? '<div class="lp-cards lp-cards--two">' . $html . '</div>' : '<p>Membership isn’t open yet. Leave your email and you’ll hear first.</p>' . do_shortcode( '[su_newsletter lead="membership-waitlist" source="community" style="inline" button="Tell me when it opens"]' );
	}
);

/* ---------- Products ---------- */

add_action(
	'woocommerce_product_options_general_product_data',
	static function () {
		woocommerce_wp_text_input( array( 'id' => '_su_club_days', 'label' => 'Shepherd Club days', 'type' => 'number', 'custom_attributes' => array( 'min' => 0, 'step' => 1 ), 'desc_tip' => true, 'description' => 'Buying this product gives this many days of Club membership. For example 30 or 365. Leave empty for normal products.' ) );
	}
);
add_action( 'woocommerce_admin_process_product_object', static fn( $p ) => $p->update_meta_data( '_su_club_days', absint( $_POST['_su_club_days'] ?? 0 ) ?: '' ) ); // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks it.

/** Whether a product unlocks something on the site, so the buyer needs an account. */
function sup_needs_account( $product ) {
	if ( (int) get_post_meta( $product, '_su_club_days', true ) > 0 ) {
		return true;
	}
	return (bool) get_posts( array( 'post_type' => 'su_course', 'fields' => 'ids', 'posts_per_page' => 1, 'meta_key' => '_su_course_product', 'meta_value' => (int) $product ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

/** Orders with only passes or courses need no packing: they complete as soon as they’re paid. */
add_filter( 'woocommerce_order_item_needs_processing', static fn( $needs, $product ) => $needs && ! ( $product->is_virtual() && sup_needs_account( $product->get_id() ) ), 10, 2 );

/** Whether the cart holds something that needs an account. */
function sup_cart_needs_account() {
	$cart = function_exists( 'WC' ) ? WC()->cart : null;
	foreach ( $cart ? $cart->get_cart() : array() as $line ) {
		if ( sup_needs_account( $line['product_id'] ) ) {
			return true;
		}
	}
	return false;
}
add_filter( 'woocommerce_checkout_registration_enabled', static fn( $on ) => $on || sup_cart_needs_account() );
add_filter( 'woocommerce_checkout_registration_required', static fn( $on ) => $on || sup_cart_needs_account() );

/** Add or take back days. */
function sup_club_shift( $user, $days ) {
	$today = wp_date( 'Y-m-d' );
	$from  = max( sup_member_until( $user ), $days > 0 ? $today : '' );
	if ( $user && $from ) {
		update_user_meta( $user, '_su_member_until', gmdate( 'Y-m-d', strtotime( $from . ' UTC' ) + $days * DAY_IN_SECONDS ) );
	}
}

/** Completed order: grant the days once. */
add_action(
	'woocommerce_order_status_completed',
	static function ( $id, $order ) {
		foreach ( $order->get_items() as $item ) {
			$days = (int) get_post_meta( $item->get_product_id(), '_su_club_days', true ) * $item->get_quantity();
			if ( $days > 0 && $order->get_customer_id() && ! (int) $item->get_meta( '_su_club_granted' ) ) {
				sup_club_shift( $order->get_customer_id(), $days );
				$item->update_meta_data( '_su_club_granted', $days );
				$item->save();
				$order->add_order_note( "Shepherd Club: $days days added." );
			}
		}
	},
	10,
	2
);

/** Refunded or canceled order: take the days back. */
foreach ( array( 'refunded', 'cancelled', 'failed' ) as $sup_status ) {
	add_action(
		'woocommerce_order_status_' . $sup_status,
		static function ( $id, $order ) {
			foreach ( $order->get_items() as $item ) {
				$days = (int) $item->get_meta( '_su_club_granted' );
				if ( $days > 0 ) {
					sup_club_shift( $order->get_customer_id(), -$days );
					$item->delete_meta_data( '_su_club_granted' );
					$item->save();
					$order->add_order_note( "Shepherd Club: $days days removed." );
				}
			}
		},
		10,
		2
	);
}

/* ---------- Accounts ---------- */

/** What the customer has, on their account page. */
add_action(
	'woocommerce_account_dashboard',
	static function () {
		$until = sup_member_until();
		if ( $until ) {
			echo '<p><strong>Shepherd Club:</strong> ' . esc_html( sup_is_member() ? 'member until ' : 'ended on ' ) . esc_html( wp_date( 'F j, Y', strtotime( $until ) ) ) . '</p>';
		}
		echo '<p><a class="btn" href="' . esc_url( home_url( '/academy/' ) ) . '">Go to the Academy</a></p>';
	}
);

/** The owner can give, extend or end a membership on the user’s profile. */
$sup_field = static function ( $user ) {
	if ( current_user_can( 'manage_options' ) ) {
		wp_nonce_field( 'sup_member', 'sup_member_nonce' );
		echo '<h2>Shepherd Club</h2><table class="form-table"><tr><th><label for="su_member_until">Member until</label></th><td><input type="date" id="su_member_until" name="su_member_until" value="' . esc_attr( sup_member_until( $user->ID ) ) . '"><p class="description">Empty = not a member. Paid passes update this date by themselves.</p></td></tr></table>';
	}
};
add_action( 'show_user_profile', $sup_field );
add_action( 'edit_user_profile', $sup_field );
$sup_save = static function ( $user ) {
	if ( isset( $_POST['sup_member_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['sup_member_nonce'] ), 'sup_member' ) && current_user_can( 'manage_options' ) ) {
		$d = sanitize_text_field( wp_unslash( $_POST['su_member_until'] ?? '' ) );
		preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? update_user_meta( $user, '_su_member_until', $d ) : delete_user_meta( $user, '_su_member_until' );
	}
};
add_action( 'personal_options_update', $sup_save );
add_action( 'edit_user_profile_update', $sup_save );
add_filter( 'manage_users_columns', static fn( $c ) => $c + array( 'su_member' => 'Club member until' ) );
add_filter( 'manage_users_custom_column', static fn( $out, $col, $id ) => 'su_member' === $col ? esc_html( sup_member_until( $id ) ?: '–' ) : $out, 10, 3 );
