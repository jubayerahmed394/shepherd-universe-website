<?php
/**
 * Content types: breed profiles, links, subscribers, messages. Plus top-level article URLs.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Register post types. Subscribers and messages hold personal data: administrators only. */
function sup_register_types() {
	register_post_type(
		'su_breed',
		array(
			'labels'       => array( 'name' => 'Breed profiles', 'singular_name' => 'Breed profile', 'add_new_item' => 'Add breed profile', 'edit_item' => 'Edit breed profile' ),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-pets',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'rewrite'      => array( 'slug' => 'breed', 'with_front' => false ),
			'has_archive'  => false,
		)
	);
	$admin = array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts', 'create_posts' ), 'manage_options' );
	$private = array(
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => 'su-home',
		'map_meta_cap' => false,
		'capabilities' => $admin,
	);
	register_post_type( 'su_link', array( 'labels' => array( 'name' => 'Links', 'singular_name' => 'Link', 'add_new_item' => 'Add link', 'edit_item' => 'Edit link' ), 'supports' => array( 'title', 'slug' ) ) + $private );
	register_post_type( 'su_reel', array( 'labels' => array( 'name' => 'Reels', 'singular_name' => 'Reel', 'add_new_item' => 'Add Reel', 'edit_item' => 'Edit Reel', 'featured_image' => 'Reel cover (tall photo)' ), 'supports' => array( 'title', 'thumbnail', 'page-attributes' ) ) + $private );
	$no_new                 = $private;
	$no_new['capabilities'] = array( 'create_posts' => 'do_not_allow' ) + $admin;
	register_post_type( 'su_lead', array( 'labels' => array( 'name' => 'Subscribers', 'singular_name' => 'Subscriber', 'edit_item' => 'Subscriber' ), 'supports' => array( 'title' ) ) + $no_new );
	register_post_type( 'su_message', array( 'labels' => array( 'name' => 'Messages', 'singular_name' => 'Message', 'edit_item' => 'Message' ), 'supports' => array( 'title', 'editor' ) ) + $no_new );
}
add_action( 'init', 'sup_register_types' );

/** Breed profile fields. */
function sup_breed_fields() {
	return array(
		'su_breed_group'    => 'Group (for example Herding group)',
		'su_breed_size'     => 'Size',
		'su_breed_height'   => 'Height',
		'su_breed_weight'   => 'Weight',
		'su_breed_life'     => 'Life span',
		'su_breed_energy'   => 'Energy',
		'su_breed_coat'     => 'Coat',
		'su_breed_goodwith' => 'Good with',
		'su_breed_bestfor'  => 'Best for',
	);
}

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'su_breed', 'Breed facts', 'sup_breed_box', 'su_breed', 'normal', 'high' );
		add_meta_box( 'su_reel', 'Reel link', 'sup_reel_box', 'su_reel', 'normal', 'high' );
		add_meta_box( 'su_article', 'Shepherd article options', 'sup_article_box', 'post', 'side' );
	}
);

/** Breed facts box. */
function sup_breed_box( $post ) {
	wp_nonce_field( 'sup_meta', 'sup_meta_nonce' );
	foreach ( sup_breed_fields() as $key => $label ) {
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br><input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( get_post_meta( $post->ID, $key, true ) ) . '"></p>';
	}
}

/** Reel link box. */
function sup_reel_box( $post ) {
	wp_nonce_field( 'sup_meta', 'sup_meta_nonce' );
	echo '<p><label for="_su_reel_url"><strong>Address of the Reel on Facebook</strong></label><input class="widefat" type="url" id="_su_reel_url" name="_su_reel_url" placeholder="https://www.facebook.com/reel/…" value="' . esc_attr( get_post_meta( $post->ID, '_su_reel_url', true ) ) . '"><span class="description">The homepage shows the first four Reels with a link. “Order” decides which come first.</span></p>';
}

/** Article options box. */
function sup_article_box( $post ) {
	wp_nonce_field( 'sup_meta', 'sup_meta_nonce' );
	echo '<p><label for="su_reviewed_by"><strong>Medically reviewed by</strong></label><input class="widefat" id="su_reviewed_by" name="su_reviewed_by" placeholder="Name, DVM" value="' . esc_attr( get_post_meta( $post->ID, 'su_reviewed_by', true ) ) . '"><span class="description">Only a licensed vet who really reviewed the article.</span></p>';
	echo '<p><label for="_su_root_slug"><strong>Short top-level address</strong></label><input class="widefat" id="_su_root_slug" name="_su_root_slug" value="' . esc_attr( get_post_meta( $post->ID, '_su_root_slug', true ) ) . '"><span class="description">Optional. “best-brushes” makes the article live at /best-brushes/.</span></p>';
	echo '<p><label><input type="checkbox" name="_su_members_only" value="1"' . checked( get_post_meta( $post->ID, '_su_members_only', true ), '1', false ) . '> <strong>Only for Shepherd Club members</strong></label><br><span class="description">Everyone else sees the short summary and an invitation.</span></p>';
}

add_action(
	'save_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['sup_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sup_meta_nonce'] ), 'sup_meta' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( 'su_reel' === get_post_type( $post_id ) ) {
			update_post_meta( $post_id, '_su_reel_url', esc_url_raw( wp_unslash( $_POST['_su_reel_url'] ?? '' ), array( 'https' ) ) );
			return;
		}
		$keys = 'su_breed' === get_post_type( $post_id ) ? array_keys( sup_breed_fields() ) : ( 'post' === get_post_type( $post_id ) ? array( 'su_reviewed_by', '_su_root_slug', '_su_members_only' ) : array() );
		foreach ( $keys as $key ) {
			$val = sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) );
			update_post_meta( $post_id, $key, '_su_root_slug' === $key ? sanitize_title( $val ) : $val );
		}
		sup_rebuild_roots();
	}
);
add_action( 'trashed_post', 'sup_rebuild_roots' );
add_action( 'untrashed_post', 'sup_rebuild_roots' );

/** Rebuild the slug => post ID map for articles with a top-level address. */
function sup_rebuild_roots() {
	$map = array();
	$ids = get_posts( array( 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft' ), 'posts_per_page' => 200, 'fields' => 'ids', 'meta_key' => '_su_root_slug', 'meta_compare' => '!=', 'meta_value' => '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $ids as $id ) {
		$slug = get_post_meta( $id, '_su_root_slug', true );
		if ( $slug && ! get_page_by_path( $slug ) ) {
			$map[ $slug ] = $id;
		}
	}
	if ( get_option( 'su_root_slugs', array() ) !== $map ) {
		update_option( 'su_root_slugs', $map );
		sup_root_rules();
		flush_rewrite_rules( false );
	}
}

/** Rewrite rules for top-level article addresses. */
function sup_root_rules() {
	foreach ( (array) get_option( 'su_root_slugs', array() ) as $slug => $id ) {
		add_rewrite_rule( '^' . preg_quote( $slug, '/' ) . '/?$', 'index.php?p=' . (int) $id, 'top' );
	}
}
add_action( 'init', 'sup_root_rules' );

add_filter(
	'post_link',
	static function ( $url, $post ) {
		$slug = array_search( (int) $post->ID, (array) get_option( 'su_root_slugs', array() ), true );
		return $slug && 'publish' === $post->post_status ? home_url( user_trailingslashit( '/' . $slug ) ) : $url;
	},
	10,
	2
);

/** Use the article's main category in its address, for example /training/better-walks/. */
add_filter(
	'post_link_category',
	static function ( $cat, $cats, $post ) {
		$main = (int) get_post_meta( $post->ID, 'rank_math_primary_category', true );
		foreach ( $cats as $c ) {
			if ( (int) $c->term_id === $main ) {
				return $c;
			}
		}
		return $cat;
	},
	20,
	3
);

/** The homepage and the article list don’t belong in search results. */
add_action(
	'pre_get_posts',
	static function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
			$q->set( 'post__not_in', array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ) );
		}
	}
);

/** One address per article: send every other category path to the main one. */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_singular( 'post' ) || is_preview() || ! get_query_var( 'category_name' ) ) {
			return;
		}
		$want = get_permalink( get_queried_object_id() );
		$have = home_url( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( untrailingslashit( $have ) !== untrailingslashit( $want ) && ! get_query_var( 'cpage' ) && ! get_query_var( 'page' ) && ! is_feed() ) {
			wp_safe_redirect( $want, 301 );
			exit;
		}
	}
);

/** Old and commonly guessed addresses go to the finished page. */
add_action(
	'template_redirect',
	static function () {
		$path = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$to   = array(
			'about/contact'              => 'contact',
			'about/editorial-policy'     => 'editorial-policy',
			'about/affiliate-disclosure' => 'affiliate-disclosure',
			'partnerships'               => 'partners',
			'partnership'                => 'partners',
			'sponsor'                    => 'advertise',
			'media-kit'                  => 'advertise',
			'submit-your-story'          => 'dog-of-the-week',
			'shepherd-of-the-week'       => 'dog-of-the-week',
			'pet-insurance'              => 'best-pet-insurance-for-german-shepherds',
			'puppy-weight-tracker'       => 'puppy-weight-calculator',
			'gear'                       => 'product-reviews',
			'privacy'                    => 'privacy-policy',
			'newsletter'                 => 'free-guide',
			'club'                       => 'community',
			'membership'                 => 'community',
			'brand-partnerships'         => 'partners',
			'terms-and-conditions'       => 'terms',
			'refunds'                    => 'refund-policy',
			'returns'                    => 'refund-policy',
			'reviews'                    => 'product-reviews',
			'cookies'                    => 'cookie-policy',
			'courses'                    => 'academy',
			'course'                     => 'academy',
		)[ $path ] ?? '';
		if ( $to && ! is_preview() ) {
			wp_safe_redirect( home_url( '/' . $to . '/' ), 301 );
			exit;
		}
	},
	1
);

/** Categories left from the first site version lead to the matching section while they hold no articles. */
add_action(
	'template_redirect',
	static function () {
		if ( is_category() && ! have_posts() && ! is_paged() ) {
			$to = array(
				'behaviour'        => 'training',
				'health'           => 'wellness',
				'senior-dogs'      => 'wellness',
				'owner-stories'    => 'stories',
				'dog-facts'        => 'stories',
				'latest'           => 'magazine',
				'news'             => 'magazine',
				'uncategorized'    => 'magazine',
				'breed-guides'     => 'breeds',
				'rescue-adoption'  => 'rescue',
				'german-shepherds' => 'german-shepherd',
			)[ get_queried_object()->slug ?? '' ] ?? '';
			if ( $to ) {
				wp_safe_redirect( home_url( '/' . $to . '/' ), 302 );
				exit;
			}
		}
		if ( function_exists( 'is_product_category' ) && is_product_category() && ! have_posts() && ! is_paged() ) {
			wp_safe_redirect( wc_get_page_permalink( 'shop' ), 302 );
			exit;
		}
	},
	2
);
