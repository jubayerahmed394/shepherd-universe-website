<?php
/**
 * Dog profiles ("My Dogs").
 *
 * A separate structured entity linked to its owner (post_author). One member
 * can own many dogs. Each dog has a visibility setting:
 *   public  – anyone; members – logged-in users only; private – owner and staff.
 * See docs/DATABASE_SCHEMA.md §2.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Dogs {

	public const POST_TYPE   = 'su_dog';
	public const VISIBILITY  = array( 'public', 'members', 'private' );
	public const AGE_GROUPS  = array( 'puppy', 'young', 'adult', 'senior' );
	public const GENDERS     = array( 'male', 'female', 'undisclosed' );

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'limit_queries' ) );
		add_action( 'template_redirect', array( __CLASS__, 'guard_single' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( __CLASS__, 'sitemap_public_only' ), 10, 2 );
		// Rank Math builds its sitemap with direct queries: exclude non-public dogs there too.
		add_filter( 'rank_math/sitemap/entry', array( __CLASS__, 'rank_math_sitemap_entry' ), 10, 3 );
	}

	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'          => __( 'Dog Profiles', 'shepherd-core' ),
					'singular_name' => __( 'Dog Profile', 'shepherd-core' ),
					'add_new_item'  => __( 'Add a dog', 'shepherd-core' ),
					'edit_item'     => __( 'Edit dog profile', 'shepherd-core' ),
					'all_items'     => __( 'All dog profiles', 'shepherd-core' ),
					'menu_name'     => __( 'Dog Profiles', 'shepherd-core' ),
				),
				'public'          => true,
				'show_in_rest'    => true,
				'menu_icon'       => 'dashicons-pets',
				'has_archive'     => 'community/dogs',
				'rewrite'         => array(
					'slug'       => 'community/dogs',
					'with_front' => false,
				),
				'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
				'capability_type' => array( 'su_dog', 'su_dogs' ),
				'map_meta_cap'    => true,
				'taxonomies'      => array( 'su_breed', 'su_temperament' ),
			)
		);

		register_taxonomy(
			'su_temperament',
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Personality', 'shepherd-core' ),
					'singular_name' => __( 'Personality trait', 'shepherd-core' ),
				),
				'public'            => true,
				'hierarchical'      => false,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'community/personality' ),
				'capabilities'      => array(
					'manage_terms' => 'manage_categories', // Curated list; members only pick.
					'edit_terms'   => 'manage_categories',
					'delete_terms' => 'manage_categories',
					'assign_terms' => 'edit_su_dogs',
				),
			)
		);

		$meta = array(
			'su_dob'        => array( 'string', array( __CLASS__, 'sanitize_date' ) ),
			'su_age_approx' => array( 'string', static fn( $v ) => in_array( $v, self::AGE_GROUPS, true ) ? $v : '' ),
			'su_gender'     => array( 'string', static fn( $v ) => in_array( $v, self::GENDERS, true ) ? $v : 'undisclosed' ),
			'su_location'   => array( 'string', 'sanitize_text_field' ),
			'su_visibility' => array( 'string', static fn( $v ) => in_array( $v, self::VISIBILITY, true ) ? $v : 'members' ),
		);
		foreach ( $meta as $key => list( $type, $sanitize ) ) {
			register_post_meta(
				self::POST_TYPE,
				$key,
				array(
					'type'              => $type,
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => 'su_visibility' === $key ? 'members' : '',
					'sanitize_callback' => $sanitize,
					'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				)
			);
		}
		register_post_meta(
			self::POST_TYPE,
			'su_gallery',
			array(
				'type'              => 'array',
				'single'            => true,
				'show_in_rest'      => array( 'schema' => array( 'items' => array( 'type' => 'integer' ) ) ),
				'sanitize_callback' => static fn( $v ) => array_slice( array_values( array_filter( array_map( 'absint', (array) $v ) ) ), 0, 12 ),
				'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
			)
		);
	}

	public static function sanitize_date( $value ): string {
		$d = \DateTime::createFromFormat( 'Y-m-d', (string) $value );
		if ( ! $d || $d->format( 'Y-m-d' ) !== $value || $d > new \DateTime() ) {
			return '';
		}
		return $value;
	}

	/** Who may see this dog? */
	public static function can_view( int $dog_id, int $user_id = 0 ): bool {
		$user_id    = $user_id ?: get_current_user_id();
		$visibility = (string) get_post_meta( $dog_id, 'su_visibility', true ) ?: 'members';
		if ( 'public' === $visibility ) {
			return true;
		}
		if ( ! $user_id ) {
			return false;
		}
		if ( 'members' === $visibility ) {
			return true;
		}
		return (int) get_post_field( 'post_author', $dog_id ) === $user_id || user_can( $user_id, 'edit_others_su_dogs' );
	}

	/** Archives, search and feeds only list dogs the visitor may see. */
	public static function limit_queries( \WP_Query $q ): void {
		// Visitor-facing rule only: admin screens and WP-CLI tools (seeding, tests) see every dog.
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			return;
		}
		if ( is_admin() || ! ( $q->is_post_type_archive( self::POST_TYPE ) || $q->is_search() || $q->is_tax( 'su_temperament' ) || $q->is_tax( 'su_breed' ) || self::POST_TYPE === $q->get( 'post_type' ) ) ) {
			return;
		}
		if ( $q->is_singular() ) {
			return; // Handled by guard_single so owners can still open private profiles.
		}
		$allowed = is_user_logged_in() ? array( 'public', 'members' ) : array( 'public' );
		$mq      = (array) $q->get( 'meta_query' );
		$visible = array(
			'key'     => 'su_visibility',
			'value'   => $allowed,
			'compare' => 'IN',
		);
		$dogs_only = $q->is_post_type_archive( self::POST_TYPE ) || self::POST_TYPE === $q->get( 'post_type' );
		// Dog-only queries require an explicit visibility; mixed queries (search, breed hubs) let other post types through.
		$mq[] = $dogs_only ? $visible : array(
			'relation' => 'OR',
			$visible,
			array(
				'key'     => 'su_visibility',
				'compare' => 'NOT EXISTS',
			),
		);
		$q->set( 'meta_query', $mq );
	}

	public static function guard_single(): void {
		if ( is_singular( self::POST_TYPE ) && ! self::can_view( get_queried_object_id() ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}

	/**
	 * @param array|false $url    Sitemap entry.
	 * @param string      $type   Entry type ("post", "term", "user").
	 * @param mixed       $object The post/term object.
	 */
	public static function rank_math_sitemap_entry( $url, $type, $object ) {
		// Rank Math passes a database row (stdClass), not always a WP_Post.
		if ( 'post' === $type && is_object( $object ) && isset( $object->ID, $object->post_type )
			&& self::POST_TYPE === $object->post_type
			&& 'public' !== get_post_meta( (int) $object->ID, 'su_visibility', true ) ) {
			return false;
		}
		return $url;
	}

	public static function sitemap_public_only( array $args, string $post_type ): array {
		if ( self::POST_TYPE === $post_type ) {
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => 'su_visibility',
					'value' => 'public',
				),
			);
		}
		return $args;
	}

	/** Human-readable age from DOB or the approximate group. */
	public static function age_label( int $dog_id ): string {
		$dob = (string) get_post_meta( $dog_id, 'su_dob', true );
		if ( $dob ) {
			$diff = ( new \DateTime( $dob ) )->diff( new \DateTime() );
			if ( $diff->y >= 1 ) {
				/* translators: %d years */
				return sprintf( _n( '%d year old', '%d years old', $diff->y, 'shepherd-core' ), $diff->y );
			}
			/* translators: %d months */
			return sprintf( _n( '%d month old', '%d months old', max( 1, $diff->m ), 'shepherd-core' ), max( 1, $diff->m ) );
		}
		$labels = array(
			'puppy'  => __( 'Puppy', 'shepherd-core' ),
			'young'  => __( 'Young dog', 'shepherd-core' ),
			'adult'  => __( 'Adult', 'shepherd-core' ),
			'senior' => __( 'Senior', 'shepherd-core' ),
		);
		return $labels[ (string) get_post_meta( $dog_id, 'su_age_approx', true ) ] ?? '';
	}
}
