<?php
/**
 * Menus with sensible fallbacks, so the site never shows an empty header.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/** Default links per menu location (used until the owner assigns a menu). */
function sue_default_menu( $location ) {
	$sets = array(
		'primary' => array(
			'german-shepherd' => __( 'Shepherds', 'shepherd-editorial' ),
			'puppies' => __( 'Puppies', 'shepherd-editorial' ),
			'training' => __( 'Training', 'shepherd-editorial' ),
			'wellness' => __( 'Wellness', 'shepherd-editorial' ),
			'nutrition' => __( 'Nutrition', 'shepherd-editorial' ),
			'rescue' => __( 'Rescue', 'shepherd-editorial' ),
			'breeds' => __( 'Breeds', 'shepherd-editorial' ),
			'stories' => __( 'Stories', 'shepherd-editorial' ),
			'product-reviews' => __( 'Gear', 'shepherd-editorial' ),
		),
		'utility' => array(
			'start-here' => __( 'Start Here', 'shepherd-editorial' ),
			'dog-of-the-week' => __( 'Submit Your Story', 'shepherd-editorial' ),
			'community' => __( 'The Shepherd Club', 'shepherd-editorial' ),
			'about' => __( 'About', 'shepherd-editorial' ),
			'contact' => __( 'Contact', 'shepherd-editorial' ),
		),
		'footer_explore' => array(
			'german-shepherd' => __( 'German Shepherd', 'shepherd-editorial' ),
			'puppies' => __( 'Puppies', 'shepherd-editorial' ),
			'training' => __( 'Training', 'shepherd-editorial' ),
			'wellness' => __( 'Wellness', 'shepherd-editorial' ),
			'nutrition' => __( 'Nutrition', 'shepherd-editorial' ),
			'rescue' => __( 'Rescue', 'shepherd-editorial' ),
			'breeds' => __( 'Dog Breeds', 'shepherd-editorial' ),
			'stories' => __( 'Stories', 'shepherd-editorial' ),
			'lifestyle' => __( 'Lifestyle', 'shepherd-editorial' ),
		),
		'footer_shop' => array(
			'start-here' => __( 'Start Here', 'shepherd-editorial' ),
			'free-guide' => __( 'Free Guide', 'shepherd-editorial' ),
			'owners-guide' => __( 'Guide Bundle', 'shepherd-editorial' ),
			'reset' => __( '30-Day Reset', 'shepherd-editorial' ),
			'quiz' => __( 'Personality Quiz', 'shepherd-editorial' ),
			'academy' => __( 'Academy', 'shepherd-editorial' ),
			'product-reviews' => __( 'Gear Guides', 'shepherd-editorial' ),
		),
		'footer_company' => array(
			'about' => __( 'About', 'shepherd-editorial' ),
			'editorial-policy' => __( 'Editorial Standards', 'shepherd-editorial' ),
			'dog-of-the-week' => __( 'Submit Your Story', 'shepherd-editorial' ),
			'community' => __( 'The Shepherd Club', 'shepherd-editorial' ),
			'partners' => __( 'Brand Partnerships', 'shepherd-editorial' ),
			'contact' => __( 'Contact', 'shepherd-editorial' ),
		),
		'footer_legal'   => array(
			'privacy-policy'       => __( 'Privacy', 'shepherd-editorial' ),
			'terms'                => __( 'Terms', 'shepherd-editorial' ),
			'cookie-policy'        => __( 'Cookies', 'shepherd-editorial' ),
			'affiliate-disclosure' => __( 'Affiliate Disclosure', 'shepherd-editorial' ),
		),
	);
	return $sets[ $location ] ?? array();
}

/**
 * Print a menu location, with the default links as fallback.
 *
 * @param string $location Location slug.
 * @param string $class    UL class.
 */
function sue_menu( $location, $class = 'menu' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 'primary' === $location ? 2 : 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( sue_default_menu( $location ) as $path => $label ) {
		$url     = sue_url( $path );
		$current = untrailingslashit( $url ) === untrailingslashit( home_url( add_query_arg( array() ) ) ) ? ' aria-current="page"' : '';
		printf( '<li class="menu-item"><a href="%s"%s>%s</a></li>', esc_url( $url ), $current, esc_html( $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}

/** Add a toggle button after parent menu items for keyboard and touch users. */
add_filter(
	'walker_nav_menu_start_el',
	static function ( $output, $item, $depth, $args ) {
		if ( 'primary' === ( $args->theme_location ?? '' ) && in_array( 'menu-item-has-children', (array) $item->classes, true ) && 0 === $depth ) {
			/* translators: %s: menu item */
			$output .= '<button class="submenu-toggle" aria-expanded="false" aria-label="' . esc_attr( sprintf( __( 'Show %s submenu', 'shepherd-editorial' ), $item->title ) ) . '"><span aria-hidden="true">▾</span></button>';
		}
		return $output;
	},
	10,
	4
);
