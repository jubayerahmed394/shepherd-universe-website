<?php
/**
 * Store rules for the affiliate-catalogue phase.
 *
 * - Checkout lock: while SU_CHECKOUT_ENABLED is false nothing can be bought on
 *   this site. Cart/checkout redirect to the shop, products are not purchasable.
 * - Affiliate links: outbound product links get rel="sponsored nofollow noopener",
 *   open in a new tab, and are followed by a disclosure.
 * - Demo products (meta _su_demo): no outbound link at all; an honest notice
 *   is shown instead, so a preview can never send visitors to a made-up retailer.
 * - Editorial fields: retailer name, "why we picked it", size guide (meta).
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Store {

	public const META_RETAILER = 'su_retailer';
	public const META_WHY      = 'su_why_we_picked';
	public const META_SIZES    = 'su_size_guide';
	public const META_DEMO     = '_su_demo';
	public const META_GOOD     = 'su_good_to_know';
	public const TAX_PROBLEM   = 'su_problem';

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_meta' ) );
		add_action( 'init', array( __CLASS__, 'register_problem_taxonomy' ) );

		if ( ! Modules::checkout_enabled() ) {
			add_filter( 'woocommerce_is_purchasable', array( __CLASS__, 'purchasable' ), 99, 2 );
			add_action( 'template_redirect', array( __CLASS__, 'redirect_cart_checkout' ) );
			add_filter( 'woocommerce_widget_cart_is_hidden', '__return_true' );
			add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );
			// WooCommerce auto-inserts a mini-cart and account icon into block-theme headers.
			add_filter(
				'hooked_block_types',
				static fn( $hooked ) => array_values( array_diff( (array) $hooked, array( 'woocommerce/mini-cart', 'woocommerce/customer-account' ) ) ),
				99
			);
		}

		add_filter( 'render_block_woocommerce/add-to-cart-form', array( __CLASS__, 'filter_buy_button' ), 20, 3 );
		add_filter( 'render_block_woocommerce/product-button', array( __CLASS__, 'filter_buy_button' ), 20, 3 );
		add_filter( 'render_block_woocommerce/add-to-cart-with-options', array( __CLASS__, 'filter_buy_button' ), 20, 3 );
		add_filter( 'woocommerce_loop_add_to_cart_link', array( __CLASS__, 'filter_loop_link' ), 20, 2 );
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'tabs' ) );
	}

	public static function register_meta(): void {
		foreach ( array( self::META_RETAILER, self::META_WHY, self::META_SIZES, self::META_GOOD ) as $key ) {
			register_post_meta(
				'product',
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => in_array( $key, array( self::META_RETAILER, self::META_GOOD ), true ) ? 'sanitize_text_field' : 'wp_kses_post',
					'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				)
			);
		}
	}

	/** Gear organised by the real-life problem it solves (e.g. "Walks & Pulling"). */
	public static function register_problem_taxonomy(): void {
		register_taxonomy(
			self::TAX_PROBLEM,
			'product',
			array(
				'labels'            => array(
					'name'          => __( 'Problems solved', 'shepherd-core' ),
					'singular_name' => __( 'Problem solved', 'shepherd-core' ),
				),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'shop/problem', 'with_front' => false ),
			)
		);
	}

	/** External (affiliate) products stay "purchasable" so Woo renders their outbound button. */
	public static function purchasable( $purchasable, $product ): bool {
		return $product instanceof \WC_Product && $product->is_type( 'external' ) ? (bool) $purchasable : false;
	}

	public static function redirect_cart_checkout(): void {
		if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
			wp_safe_redirect( wc_get_page_permalink( 'shop' ), 302, 'Shepherd Core' );
			exit;
		}
	}

	public static function admin_notice(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! str_contains( (string) $screen->id, 'woocommerce' ) || ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Checkout is locked by Shepherd Core.', 'shepherd-core' ) . '</strong> ' .
			esc_html__( 'Only affiliate (external) products are shown; cart and checkout redirect to the shop. Enable only after payments, fulfilment and refunds are approved (SU_CHECKOUT_ENABLED).', 'shepherd-core' ) . '</p></div>';
	}

	public static function is_demo( int $product_id ): bool {
		return (bool) get_post_meta( $product_id, self::META_DEMO, true );
	}

	/** Disclosure shown next to every outbound product action. */
	public static function disclosure_html(): string {
		return '<p class="su-disclosure su-disclosure--inline">' .
			esc_html__( 'Affiliate link: if you buy through it, Shepherd Universe may earn a commission at no extra cost to you.', 'shepherd-core' ) .
			' <a href="' . esc_url( home_url( '/about/affiliate-disclosure/' ) ) . '">' . esc_html__( 'How this works', 'shepherd-core' ) . '</a></p>';
	}

	/**
	 * Rewrite outbound buttons in Woo blocks: affiliate attributes, or a demo notice.
	 *
	 * @param string         $html     Rendered block.
	 * @param array          $block    Parsed block.
	 * @param \WP_Block|null $instance Block instance (carries postId context inside product loops).
	 */
	public static function filter_buy_button( $html, $block, $instance = null ): string {
		$product_id = self::current_product_id( $instance );
		if ( ! $product_id ) {
			return (string) $html;
		}
		$product = wc_get_product( $product_id );
		if ( ! $product || ! $product->is_type( 'external' ) ) {
			return (string) $html;
		}

		$single = 'woocommerce/product-button' !== ( $block['blockName'] ?? '' );

		if ( self::is_demo( $product_id ) ) {
			return '<div class="su-buy su-buy--demo"><span class="su-buy__demo">' .
				esc_html__( 'Demo product: retailer link not set', 'shepherd-core' ) . '</span>' .
				( $single ? '<span class="su-buy__retailer">' . esc_html__( 'When live, this button opens the retailer\'s page in a new tab.', 'shepherd-core' ) . '</span>' : '' ) .
				'</div>';
		}

		$p = new \WP_HTML_Tag_Processor( (string) $html );
		while ( $p->next_tag( 'a' ) ) {
			$p->set_attribute( 'rel', 'sponsored nofollow noopener' );
			$p->set_attribute( 'target', '_blank' );
		}
		return $p->get_updated_html() . ( $single ? self::disclosure_html() : '' );
	}

	/** Classic loop buttons (shortcodes, widgets). */
	public static function filter_loop_link( $link, $product ): string {
		if ( ! $product instanceof \WC_Product || ! $product->is_type( 'external' ) ) {
			return (string) $link;
		}
		if ( self::is_demo( $product->get_id() ) ) {
			return '<span class="su-buy__demo">' . esc_html__( 'Demo product', 'shepherd-core' ) . '</span>';
		}
		$p = new \WP_HTML_Tag_Processor( (string) $link );
		if ( $p->next_tag( 'a' ) ) {
			$p->set_attribute( 'rel', 'sponsored nofollow noopener' );
			$p->set_attribute( 'target', '_blank' );
		}
		return $p->get_updated_html();
	}

	/** Removes reviews; adds a "Size guide" tab when the field is filled. */
	public static function tabs( array $tabs ): array {
		global $product;
		if ( ! $product instanceof \WC_Product ) {
			return $tabs;
		}
		unset( $tabs['reviews'] ); // No reviews until authenticity can be verified.
		$id = $product->get_id();
		// "Why we picked it" is shown as a panel beside the buy button (shepherd/product-retailer part=why), not as a tab.
		if ( get_post_meta( $id, self::META_SIZES, true ) ) {
			$tabs['su_sizes'] = array(
				'title'    => __( 'Size guide', 'shepherd-core' ),
				'priority' => 25,
				'callback' => static fn() => print( wp_kses_post( (string) get_post_meta( $id, self::META_SIZES, true ) ) ),
			);
		}
		return $tabs;
	}

	private static function current_product_id( $instance ): int {
		if ( $instance instanceof \WP_Block && ! empty( $instance->context['postId'] ) ) {
			return (int) $instance->context['postId'];
		}
		global $product;
		if ( $product instanceof \WC_Product ) {
			return $product->get_id();
		}
		return (int) get_the_ID();
	}
}
