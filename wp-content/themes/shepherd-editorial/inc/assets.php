<?php
/**
 * Styles, scripts and font preloading.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = SUE_VERSION . '.' . (int) filemtime( SUE_DIR . '/assets/css/main.css' );
		wp_enqueue_style( 'sue-main', SUE_URI . '/assets/css/main.css', array(), $ver );
		$shop = sue_needs_shop_assets();
		if ( $shop ) {
			wp_enqueue_style( 'sue-shop', SUE_URI . '/assets/css/shop.css', array( 'sue-main' ), SUE_VERSION . '.' . (int) filemtime( SUE_DIR . '/assets/css/shop.css' ) );
		}
		wp_enqueue_script( 'sue-site', SUE_URI . '/assets/js/site.js', array(), SUE_VERSION . '.' . (int) filemtime( SUE_DIR . '/assets/js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

		if ( is_singular( 'su_course' ) ) {
			wp_enqueue_script( 'sue-course', SUE_URI . '/assets/js/course.js', array(), SUE_VERSION . '.' . (int) filemtime( SUE_DIR . '/assets/js/course.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}

		// Block library CSS for core blocks is kept; classic theme CSS is not needed.
		wp_dequeue_style( 'classic-theme-styles' );
	}
);

/** Shop files are needed only on shop, product, cart, checkout and account pages. */
function sue_needs_shop_assets() {
	return function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'products' ) );
}
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( sue_needs_shop_assets() || ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		foreach ( wp_styles()->queue as $handle ) {
			if ( 0 === strpos( $handle, 'woocommerce' ) || 0 === strpos( $handle, 'wc-' ) || 'brands-styles' === $handle ) {
				wp_dequeue_style( $handle );
			}
		}
		foreach ( wp_scripts()->queue as $handle ) {
			if ( 0 === strpos( $handle, 'woocommerce' ) || 0 === strpos( $handle, 'wc-' ) || 'sourcebuster-js' === $handle ) {
				wp_dequeue_script( $handle );
			}
		}
	},
	999
);

/** Preload the two fonts every page uses above the fold. */
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'fredoka.woff2', 'nunitosans.woff2' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( SUE_URI . '/assets/fonts/' . $font ) );
		}
		echo '<meta name="theme-color" content="#fffbf0">' . "\n";
	},
	1
);

/** SVG favicon fallback when no site icon is set. */
add_action(
	'wp_head',
	static function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( SUE_URI . '/assets/img/favicon.svg' ) );
		}
	}
);
