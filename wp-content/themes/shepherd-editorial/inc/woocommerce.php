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
add_action(
	'woocommerce_before_main_content',
	static function () {
		if ( ! is_shop() && ! is_product_category() ) {
			woocommerce_breadcrumb();
		}
	},
	15
);

/** Shop and shop section header, like the magazine sections. Photo: the Shop page's featured image, or the section's thumbnail. */
add_action(
	'woocommerce_before_main_content',
	static function () {
		if ( ! is_shop() && ! is_product_category() || is_search() ) {
			return;
		}
		$term = is_product_category() ? get_queried_object() : null;
		$img  = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : (int) get_post_thumbnail_id( wc_get_page_id( 'shop' ) );
		$dek  = $term ? wp_strip_all_tags( $term->description ) : __( 'Gear we’d put on a big dog’s shopping list, with what each piece is good for and what to check before you buy. Plus our own guides.', 'shepherd-editorial' );
		echo '<header class="hub-hero hub-hero--sable"><div class="container hub-hero__grid"><div class="hub-hero__copy">';
		woocommerce_breadcrumb();
		echo '<h1 class="hub-hero__title">' . esc_html( woocommerce_page_title( false ) ) . '</h1><p class="hub-hero__dek">' . esc_html( $dek ) . '</p></div>';
		echo $img ? '<div class="hub-hero__media">' . wp_get_attachment_image( $img, 'medium_large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) . '</div>' : '';
		echo '</div></header>';
	},
	5
);
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

/** What readers should know before they click: how we earn, and that we haven't tested the picks. */
function sue_gear_disclosure() {
	return '<p class="gear-note"><strong>' . esc_html__( 'As an Amazon Associate we earn from qualifying purchases.', 'shepherd-editorial' ) . '</strong> ' . esc_html__( 'You pay the same. We pick by type and size, and haven’t tested these products ourselves. The drawings show the kind of product, not the exact one, and the dog photos are only illustrations.', 'shepherd-editorial' ) . ' <a href="' . esc_url( sue_url( 'affiliate-disclosure' ) ) . '">' . esc_html__( 'How our links work', 'shepherd-editorial' ) . '</a></p>';
}

/** Whole 4:3 pictures in shop lists. */
add_filter( 'single_product_archive_thumbnail_size', static fn() => 'medium_large' );
add_filter( 'woocommerce_gallery_image_size', static fn() => 'large' );

/** Fills the end of the shop list with a way into the gear guides. */
add_filter(
	'woocommerce_product_loop_end',
	static function ( $html ) {
		return is_shop() && ! is_search() && ! is_paged() ? sue_gear_tile( 'gear-tile--shop' ) . $html : $html;
	}
);
function sue_gear_tile( $class = '' ) {
	$shop = false === strpos( $class, 'shop' );
	return '<li class="gear-tile ' . esc_attr( $class ) . '"><h3>' . esc_html( $shop ? __( 'See everything in one place', 'shepherd-editorial' ) : __( 'Not sure which one you need?', 'shepherd-editorial' ) ) . '</h3><p>' . esc_html( $shop ? __( 'Browse all our picks by type, with our free guides and printables.', 'shepherd-editorial' ) : __( 'Our gear guides compare the options side by side, and say when you can skip them.', 'shepherd-editorial' ) ) . '</p><a class="btn" href="' . esc_url( $shop ? wc_get_page_permalink( 'shop' ) : sue_url( 'product-reviews' ) ) . '">' . esc_html( $shop ? __( 'Open the shop', 'shepherd-editorial' ) : __( 'Read the gear guides', 'shepherd-editorial' ) ) . '</a></li>';
}

add_filter(
	'woocommerce_breadcrumb_defaults',
	static function ( $defaults ) {
		$defaults['delimiter']   = '<span aria-hidden="true">/</span>';
		$defaults['wrap_before'] = '<nav class="breadcrumbs" aria-label="Breadcrumb">';
		$defaults['wrap_after']  = '</nav>';
		return $defaults;
	}
);

add_filter( 'loop_shop_columns', static fn() => 3 );
add_filter( 'loop_shop_per_page', static fn() => 16 );
add_filter(
	'woocommerce_output_related_products_args',
	static function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);

/** Fills up the related products of a gear pick with other picks, so the row is never half empty. */
add_filter(
	'woocommerce_related_products',
	static function ( $ids, $product_id ) {
		if ( count( $ids ) >= 3 || ! sue_is_affiliate_product( wc_get_product( $product_id ) ) ) {
			return $ids;
		}
		$more = wc_get_products( array( 'status' => 'publish', 'type' => 'external', 'limit' => 8, 'exclude' => array_merge( $ids, array( $product_id ) ), 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		$more = array_map( static fn( $p ) => $p->get_id(), array_filter( $more, 'sue_is_affiliate_product' ) );
		return array_slice( array_merge( $ids, $more ), 0, 3 );
	},
	10,
	2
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
		echo '</ul>' . ( is_product_category( 'digital-guides' ) ? '' : sue_gear_disclosure() ); // phpcs:ignore WordPress.Security.EscapeOutput
	},
	5
);

/** Short description under the title in product lists. */
add_action(
	'woocommerce_after_shop_loop_item_title',
	static function () {
		global $product;
		$text = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 24 );
		if ( $text ) {
			echo '<p class="loop-text">' . esc_html( $text ) . '</p>';
		}
		$check = $product->get_meta( '_su_check' );
		if ( $check ) {
			echo '<p class="buy-note"><strong>' . esc_html__( 'Before you buy:', 'shepherd-editorial' ) . '</strong> ' . esc_html( $check ) . '</p>';
		}
	},
	4
);

/** "Best for" tag above the title in lists, and above the text on the product page. */
function sue_best_for() {
	global $product;
	$best = $product ? $product->get_meta( '_su_best_for' ) : '';
	if ( $best ) {
		/* translators: %s: dogs or owners */
		echo '<p class="best-for">' . esc_html( sprintf( __( 'Best for: %s', 'shepherd-editorial' ), $best ) ) . '</p>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'sue_best_for', 20 );
add_action( 'woocommerce_single_product_summary', 'sue_best_for', 4 );
add_action(
	'woocommerce_single_product_summary',
	static function () {
		global $product;
		$check = $product->get_meta( '_su_check' );
		if ( $check ) {
			echo '<div class="buy-box"><strong>' . esc_html__( 'Before you buy', 'shepherd-editorial' ) . '</strong><p>' . esc_html( $check ) . '</p></div>';
		}
	},
	25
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
			echo '<p class="note">' . esc_html__( 'As an Amazon Associate we earn from qualifying purchases, at no extra cost to you. The drawing shows the kind of product, not the exact one, and the dog photo is only an illustration.', 'shepherd-editorial' ) . ' <a href="' . esc_url( sue_url( 'affiliate-disclosure' ) ) . '">' . esc_html__( 'Read our disclosure', 'shepherd-editorial' ) . '</a></p>';
		}
	},
	35
);
