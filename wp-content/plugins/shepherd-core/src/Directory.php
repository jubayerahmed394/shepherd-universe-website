<?php
/**
 * Pet Services Directory.
 *
 * Listings are a post type (su_listing) with a service taxonomy and location
 * fields for the four launch markets. Search works with plain GET parameters,
 * so it needs no JavaScript and every result page has a shareable URL.
 *
 * Trust rules:
 * - "Verified" can be set only by someone who can publish others' posts, and
 *   only after checking the business (documented in SECURITY_PLAN).
 * - Demo listings (_su_demo) are labelled "Sample listing: not a real business"
 *   and are never linked to a website.
 * - No reviews or ratings until authenticity can be verified.
 * - Public listings show business details only: no personal phone numbers.
 *
 * GeoDirectory remains an option for maps and claim flows later; this module
 * keeps the data in standard WordPress tables so it can be migrated.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Directory {

	public const POST_TYPE = 'su_listing';
	public const TAX       = 'su_service';

	public const SERVICES = array(
		'veterinarians'   => 'Veterinarians',
		'trainers'        => 'Dog Trainers',
		'groomers'        => 'Groomers',
		'boarding'        => 'Boarding & Daycare',
		'walkers'         => 'Dog Walkers & Sitters',
		'rescues'         => 'Rescues & Shelters',
		'pet-friendly'    => 'Dog-Friendly Places',
	);

	public const COUNTRIES = array( 'US' => 'United States', 'UK' => 'United Kingdom', 'CA' => 'Canada', 'AU' => 'Australia' );

	private const META = array(
		'su_country' => 'sanitize_text_field',
		'su_region'  => 'sanitize_text_field',
		'su_city'    => 'sanitize_text_field',
		'su_website' => 'esc_url_raw',
		'su_area'    => 'sanitize_text_field', // Areas served, free text.
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes_' . self::POST_TYPE, static fn() => add_meta_box( 'su-listing', __( 'Listing details', 'shepherd-core' ), array( __CLASS__, 'render_box' ), self::POST_TYPE, 'normal', 'high' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_box' ) );
	}

	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array( 'name' => __( 'Directory listings', 'shepherd-core' ), 'singular_name' => __( 'Listing', 'shepherd-core' ), 'add_new_item' => __( 'Add new listing', 'shepherd-core' ), 'edit_item' => __( 'Edit listing', 'shepherd-core' ) ),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-location-alt',
				'menu_position' => 8,
				'has_archive'   => false, // The /directory/ page is the hub.
				'rewrite'       => array( 'slug' => 'directory/listing', 'with_front' => false ),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
			)
		);
		register_taxonomy(
			self::TAX,
			self::POST_TYPE,
			array(
				'labels'            => array( 'name' => __( 'Services', 'shepherd-core' ), 'singular_name' => __( 'Service', 'shepherd-core' ) ),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'directory/service', 'with_front' => false ),
			)
		);
		$auth = static fn( $a, $k, $id ) => current_user_can( 'edit_post', $id );
		foreach ( self::META as $key => $cb ) {
			register_post_meta( self::POST_TYPE, $key, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => $cb, 'auth_callback' => $auth ) );
		}
		register_post_meta( self::POST_TYPE, 'su_verified', array( 'type' => 'boolean', 'single' => true, 'show_in_rest' => true, 'auth_callback' => static fn() => current_user_can( 'edit_others_posts' ) ) );
	}

	public static function seed_terms(): void {
		foreach ( self::SERVICES as $slug => $name ) {
			if ( ! term_exists( $slug, self::TAX ) ) {
				wp_insert_term( $name, self::TAX, array( 'slug' => $slug ) );
			}
		}
	}

	public static function render_box( \WP_Post $post ): void {
		wp_nonce_field( 'su_listing_save', 'su_listing_nonce' );
		$v    = static fn( $k ) => (string) get_post_meta( $post->ID, $k, true );
		$opts = '';
		foreach ( self::COUNTRIES as $code => $name ) {
			$opts .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $code ), selected( $v( 'su_country' ), $code, false ), esc_html( $name ) );
		}
		echo '<p><label>' . esc_html__( 'Country', 'shepherd-core' ) . ' <select name="su_country">' . $opts . '</select></label></p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		foreach ( array( 'su_region' => __( 'State / county / province', 'shepherd-core' ), 'su_city' => __( 'City or town', 'shepherd-core' ), 'su_area' => __( 'Areas served', 'shepherd-core' ), 'su_website' => __( 'Business website', 'shepherd-core' ) ) as $k => $label ) {
			echo '<p><label>' . esc_html( $label ) . '<br><input class="widefat" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v( $k ) ) . '"></label></p>';
		}
		if ( current_user_can( 'edit_others_posts' ) ) {
			echo '<p><label><input type="checkbox" name="su_verified" value="1"' . checked( (bool) get_post_meta( $post->ID, 'su_verified', true ), true, false ) . '> ' . esc_html__( 'Verified: I have confirmed this business exists and operates as described.', 'shepherd-core' ) . '</label></p>';
		}
	}

	public static function save_box( int $post_id ): void {
		if ( ! isset( $_POST['su_listing_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_listing_nonce'] ) ), 'su_listing_save' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		foreach ( self::META as $key => $cb ) {
			$val = call_user_func( $cb, wp_unslash( $_POST[ $key ] ?? '' ) );
			if ( 'su_country' === $key && ! isset( self::COUNTRIES[ $val ] ) ) {
				$val = 'US';
			}
			update_post_meta( $post_id, $key, $val );
		}
		if ( current_user_can( 'edit_others_posts' ) ) {
			update_post_meta( $post_id, 'su_verified', ! empty( $_POST['su_verified'] ) && ! Store::is_demo( $post_id ) );
		}
	}

	private static function card( \WP_Post $p ): string {
		$demo     = Store::is_demo( $p->ID );
		$services = get_the_terms( $p->ID, self::TAX );
		$country  = self::COUNTRIES[ (string) get_post_meta( $p->ID, 'su_country', true ) ] ?? '';
		$place    = implode( ', ', array_filter( array( get_post_meta( $p->ID, 'su_city', true ), get_post_meta( $p->ID, 'su_region', true ), $country ) ) );
		$badge    = $demo
			? '<span class="su-badge">' . esc_html__( 'Sample listing: not a real business', 'shepherd-core' ) . '</span>'
			: ( get_post_meta( $p->ID, 'su_verified', true ) ? '<span class="su-badge su-badge--verified">' . esc_html__( 'Verified by Shepherd Universe', 'shepherd-core' ) . '</span>' : '' );
		return sprintf(
			'<article class="su-listing-card"><a class="su-listing-card__media" href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a><div class="su-listing-card__body"><p class="su-eyebrow">%3$s</p><h3 class="su-listing-card__title"><a href="%1$s">%4$s</a></h3><p class="su-listing-card__place">%5$s</p><p class="su-listing-card__excerpt">%6$s</p>%7$s</div></article>',
			esc_url( get_permalink( $p ) ),
			get_the_post_thumbnail( $p, 'su-card', array( 'loading' => 'lazy', 'alt' => '' ) ),
			esc_html( $services && ! is_wp_error( $services ) ? $services[0]->name : '' ),
			esc_html( get_the_title( $p ) ),
			esc_html( $place ),
			esc_html( wp_trim_words( get_the_excerpt( $p ), 18 ) ),
			$badge
		);
	}

	/** Search form + results. GET: service, country, q. */
	public static function render_search( array $attrs ): string {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only public search.
		$service = isset( $_GET['service'] ) ? sanitize_title( wp_unslash( $_GET['service'] ) ) : '';
		$country = isset( $_GET['country'] ) ? strtoupper( sanitize_key( wp_unslash( $_GET['country'] ) ) ) : '';
		$q       = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
		// phpcs:enable
		$obj = get_queried_object();
		if ( $obj instanceof \WP_Term && self::TAX === $obj->taxonomy ) {
			$service = $obj->slug;
		}
		$country = isset( self::COUNTRIES[ $country ] ) ? $country : '';

		$svc_opts = '<option value="">' . esc_html__( 'All services', 'shepherd-core' ) . '</option>';
		foreach ( get_terms( array( 'taxonomy' => self::TAX, 'hide_empty' => false, 'orderby' => 'term_id' ) ) as $t ) {
			$svc_opts .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $t->slug ), selected( $service, $t->slug, false ), esc_html( $t->name ) );
		}
		$c_opts = '<option value="">' . esc_html__( 'All countries', 'shepherd-core' ) . '</option>';
		foreach ( self::COUNTRIES as $code => $name ) {
			$c_opts .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $code ), selected( $country, $code, false ), esc_html( $name ) );
		}
		$form = sprintf(
			'<form class="su-dir-search" method="get" action="%1$s" role="search"><label><span>%2$s</span><select name="service">%3$s</select></label><label><span>%4$s</span><select name="country">%5$s</select></label><label class="su-dir-search__q"><span>%6$s</span><input type="search" name="q" value="%7$s" placeholder="%8$s"></label><button type="submit" class="su-btn su-btn--accent">%9$s</button></form>',
			esc_url( home_url( '/directory/' ) ),
			esc_html__( 'Service', 'shepherd-core' ),
			$svc_opts,
			esc_html__( 'Country', 'shepherd-core' ),
			$c_opts,
			esc_html__( 'City or keyword', 'shepherd-core' ),
			esc_attr( $q ),
			esc_attr__( 'e.g. Austin, puppy classes', 'shepherd-core' ),
			esc_html__( 'Find services', 'shepherd-core' )
		);

		$args = array( 'post_type' => self::POST_TYPE, 'numberposts' => (int) ( $attrs['count'] ?? 12 ), 'orderby' => 'title', 'order' => 'ASC' );
		if ( $service ) {
			$args['tax_query'] = array( array( 'taxonomy' => self::TAX, 'field' => 'slug', 'terms' => $service ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		if ( $country ) {
			$args['meta_query'] = array( array( 'key' => 'su_country', 'value' => $country ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		if ( '' !== $q ) {
			$args['s'] = $q;
		}
		$listings = get_posts( $args );
		$results  = $listings
			? '<div class="su-listing-grid">' . implode( '', array_map( array( __CLASS__, 'card' ), $listings ) ) . '</div>'
			: '<div class="su-empty"><p>' . esc_html__( 'No listings match yet. The directory is growing market by market. Businesses can apply to be listed below.', 'shepherd-core' ) . '</p></div>';
		/* translators: %d: number of results */
		$count = '<p class="su-dir-count" aria-live="polite">' . esc_html( sprintf( _n( '%d listing', '%d listings', count( $listings ), 'shepherd-core' ), count( $listings ) ) ) . '</p>';
		return '<div class="su-directory">' . $form . $count . $results . '</div>';
	}

	/** Single listing facts. */
	public static function render_details( array $attrs, string $content, $block ): string {
		$id = $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( self::POST_TYPE !== get_post_type( $id ) ) {
			return '';
		}
		$demo  = Store::is_demo( $id );
		$site  = (string) get_post_meta( $id, 'su_website', true );
		$facts = array_filter(
			array(
				__( 'Location', 'shepherd-core' )     => implode( ', ', array_filter( array( get_post_meta( $id, 'su_city', true ), get_post_meta( $id, 'su_region', true ), self::COUNTRIES[ (string) get_post_meta( $id, 'su_country', true ) ] ?? '' ) ) ),
				__( 'Areas served', 'shepherd-core' ) => (string) get_post_meta( $id, 'su_area', true ),
			)
		);
		$dl = '';
		foreach ( $facts as $k => $v ) {
			$dl .= '<div><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
		}
		$out = $demo ? '<p class="su-demo-notice" role="note"><span class="su-badge">' . esc_html__( 'Sample', 'shepherd-core' ) . '</span> ' . esc_html__( 'Sample listing for the website preview. This is not a real business.', 'shepherd-core' ) . '</p>' : '';
		$out .= '<dl class="su-breed-facts">' . $dl . '</dl>';
		if ( ! $demo && $site && wp_http_validate_url( $site ) ) {
			$out .= '<p><a class="su-btn" href="' . esc_url( $site ) . '" rel="nofollow noopener" target="_blank">' . esc_html__( 'Visit website', 'shepherd-core' ) . '</a></p>';
		}
		$out .= '<p class="su-note">' . esc_html__( 'Listings are information, not endorsements. Check qualifications, insurance and reviews yourself before booking.', 'shepherd-core' ) . '</p>';
		return '<div class="su-listing-details">' . $out . '</div>';
	}
}
