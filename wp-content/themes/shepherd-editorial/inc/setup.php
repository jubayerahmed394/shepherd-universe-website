<?php
/**
 * Theme supports, menus, image sizes, widgets.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'shepherd-editorial', SUE_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 900 ) );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

		// Editorial color palette in the block editor, so owners pick brand colors.
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => __( 'Espresso', 'shepherd-editorial' ), 'slug' => 'espresso', 'color' => '#3b2618' ),
				array( 'name' => __( 'Cream', 'shepherd-editorial' ), 'slug' => 'cream', 'color' => '#fffbf0' ),
				array( 'name' => __( 'Oat', 'shepherd-editorial' ), 'slug' => 'oat', 'color' => '#f8eedb' ),
				array( 'name' => __( 'Amber', 'shepherd-editorial' ), 'slug' => 'amber', 'color' => '#ffc94d' ),
				array( 'name' => __( 'Olive', 'shepherd-editorial' ), 'slug' => 'olive', 'color' => '#bccf6e' ),
				array( 'name' => __( 'Tomato', 'shepherd-editorial' ), 'slug' => 'tomato', 'color' => '#f0503c' ),
				array( 'name' => __( 'Rust', 'shepherd-editorial' ), 'slug' => 'rust', 'color' => '#a8371b' ),
				array( 'name' => __( 'White', 'shepherd-editorial' ), 'slug' => 'white', 'color' => '#ffffff' ),
			)
		);

		register_nav_menus(
			array(
				'primary'         => __( 'Primary navigation', 'shepherd-editorial' ),
				'utility'         => __( 'Extra links (mobile menu)', 'shepherd-editorial' ),
				'footer_explore'  => __( 'Footer: Explore', 'shepherd-editorial' ),
				'footer_shop'     => __( 'Footer: Learn', 'shepherd-editorial' ),
				'footer_company'  => __( 'Footer: Company', 'shepherd-editorial' ),
				'footer_legal'    => __( 'Footer: Legal', 'shepherd-editorial' ),
			)
		);

		add_image_size( 'sue-hero', 1800, 1100, true );
		add_image_size( 'sue-hero-s', 900, 550, true ); // The -s sizes are phone versions, picked by the browser.
		add_image_size( 'sue-wide', 1400, 788, true );
		add_image_size( 'sue-wide-s', 700, 394, true );
		add_image_size( 'sue-card-s', 480, 336, true );
		add_image_size( 'sue-square-s', 320, 320, true );
		add_image_size( 'sue-portrait-s', 320, 410, true );
		add_image_size( 'sue-card', 800, 560, true );
		add_image_size( 'sue-square', 640, 640, true );
		add_image_size( 'sue-portrait', 640, 820, true );
	}
);

add_action(
	'widgets_init',
	static function () {
		register_sidebar(
			array(
				'name'          => __( 'Article sidebar', 'shepherd-editorial' ),
				'id'            => 'article-sidebar',
				'description'   => __( 'Shown beside long articles on wide screens.', 'shepherd-editorial' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
);

/** Excerpt length tuned for editorial cards. */
add_filter( 'excerpt_length', static fn() => 26 );
add_filter( 'excerpt_more', static fn() => '…' );

/** Content width for embeds. */
$GLOBALS['content_width'] = 760;

/** Body classes used by the stylesheet. */
add_filter(
	'body_class',
	static function ( $classes ) {
		if ( is_singular( 'post' ) ) {
			$classes[] = 'is-article';
		}
		if ( is_page_template() ) {
			$classes[] = 'tpl-' . sanitize_html_class( str_replace( array( 'page-templates/', '.php' ), '', get_page_template_slug() ) );
		}
		return $classes;
	}
);

/** Remove emoji scripts: faster pages. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** Group blocks print their children directly, so grid classes on a group work. */
remove_filter( 'render_block_core/group', 'wp_restore_group_inner_container', 10 );

/** Page numbers in titles of paged lists, so every page has its own title. */
add_filter(
	'rank_math/frontend/title',
	static function ( $title ) {
		$n = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
		/* translators: %d: page number */
		return $n > 1 && false === stripos( $title, 'page ' . $n ) ? $title . ' | ' . sprintf( __( 'Page %d', 'shepherd-editorial' ), $n ) : $title;
	}
);

/** Save resized photos as WebP when the server supports it: much smaller files. */
add_filter(
	'image_editor_output_format',
	static function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/jpeg'] = 'image/webp';
		}
		return $formats;
	}
);
add_filter( 'wp_editor_set_quality', static fn( $q, $mime ) => 'image/webp' === $mime ? 74 : $q, 10, 2 );
