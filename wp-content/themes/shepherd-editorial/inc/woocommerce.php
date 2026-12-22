<?php
/**
 * WooCommerce integration through hooks only (no template overrides to maintain).
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	static function () {
		echo '<div class="shop-wrap container">';
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	static function () {
		echo '</div>';
	},
	10
);
add_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 15 );

add_filter(
	'woocommerce_breadcrumb_defaults',
	static function ( $defaults ) {
		$defaults['delimiter']   = '<span aria-hidden="true">/</span>';
		$defaults['wrap_before'] = '<nav class="breadcrumbs" aria-label="Breadcrumb">';
		$defaults['wrap_after']  = '</nav>';
		return $defaults;
	}
);

add_filter( 'loop_shop_columns', static fn() => 4 );
add_filter( 'loop_shop_per_page', static fn() => 16 );
add_filter(
	'woocommerce_output_related_products_args',
	static function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/** Category filter chips above the product grid. */
add_action(
	'woocommerce_before_shop_loop',
	static function () {
		$cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( is_wp_error( $cats ) || ! $cats ) {
			return;
		}
		echo '<ul class="chips chips--dark"><li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"' . ( is_shop() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All', 'shepherd-editorial' ) . '</a></li>';
		foreach ( $cats as $cat ) {
			printf( '<li><a href="%s"%s>%s</a></li>', esc_url( get_term_link( $cat ) ), is_product_category( $cat->slug ) ? ' aria-current="page"' : '', esc_html( $cat->name ) );
		}
		echo '</ul>';
	},
	5
);

/** Short description under the title in product lists. */
add_action(
	'woocommerce_after_shop_loop_item_title',
	static function () {
		global $product;
		$text = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 14 );
		if ( $text ) {
			echo '<p class="loop-text">' . esc_html( $text ) . '</p>';
		}
	},
	4
);

/** Whether a product sends the visitor to an affiliate link. */
function sue_is_affiliate_product( $product ) {
	return $product && $product->is_type( 'external' ) && false !== strpos( (string) $product->get_product_url(), '/go/' );
}

/** Affiliate buttons in lists are marked as sponsored for search engines. */
add_filter(
	'woocommerce_loop_add_to_cart_args',
	static function ( $args, $product ) {
		if ( sue_is_affiliate_product( $product ) ) {
			$args['attributes']['rel'] = 'sponsored nofollow';
		}
		return $args;
	},
	10,
	2
);

/** Disclosure beside the button on affiliate product pages. */
add_action(
	'woocommerce_single_product_summary',
	static function () {
		global $product;
		if ( sue_is_affiliate_product( $product ) ) {
			echo '<p class="note">' . esc_html__( 'Affiliate link: we may earn a commission if you buy, at no extra cost to you. Photo is illustrative.', 'shepherd-editorial' ) . ' <a href="' . esc_url( sue_url( 'affiliate-disclosure' ) ) . '">' . esc_html__( 'Read our disclosure', 'shepherd-editorial' ) . '</a></p>';
		}
	},
	35
);
