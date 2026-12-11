<?php
/**
 * Shepherd Universe theme bootstrap. Presentation only — platform logic lives
 * in the Shepherd Core plugin.
 *
 * @package ShepherdUniverse
 */

defined( 'ABSPATH' ) || exit;

define( 'SU_THEME_VERSION', '0.3.0' );

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'su-card', 720, 480, true );       // 3:2 article cards.
		add_image_size( 'su-portrait', 640, 800, true );   // 4:5 dog cards.
		add_image_size( 'su-square', 720, 720, true );     // 1:1 product cards.
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'shepherd-universe',
			get_theme_file_uri( 'assets/css/theme.css' ),
			array(),
			SU_THEME_VERSION
		);
		if ( is_page( 'directory' ) ) {
			wp_enqueue_script( 'su-directory', get_theme_file_uri( 'assets/js/directory.js' ), array(), SU_THEME_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	}
);

// Preload the two fonts used above the fold to avoid layout shift.
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'manrope-latin-wght-normal.woff2', 'dm-sans-latin-wght-normal.woff2' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
			);
		}
	},
	1
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'shepherd-home', array( 'label' => __( 'Shepherd: Homepage sections', 'shepherd-universe' ) ) );
		register_block_pattern_category( 'shepherd-cards', array( 'label' => __( 'Shepherd: Cards', 'shepherd-universe' ) ) );

		// Small text block styles used across templates.
		register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow', 'shepherd-universe' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'standfirst', 'label' => __( 'Standfirst (serif)', 'shepherd-universe' ) ) );
		register_block_style( 'core/button', array( 'name' => 'accent', 'label' => __( 'Gold accent', 'shepherd-universe' ) ) );
		register_block_style( 'core/button', array( 'name' => 'ghost', 'label' => __( 'Ghost', 'shepherd-universe' ) ) );
		register_block_style( 'core/button', array( 'name' => 'ghost-light', 'label' => __( 'Ghost (on dark)', 'shepherd-universe' ) ) );
	}
);

/**
 * URL of a bundled placeholder image. Placeholders are clearly labelled and
 * exist only until owner-supplied or properly licensed photography is added.
 */
function shepherd_universe_placeholder( string $name ): string {
	return esc_url( get_theme_file_uri( 'assets/img/placeholders/' . $name ) );
}
