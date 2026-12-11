<?php
/**
 * Search-engine guards for sample content.
 *
 * Demo films, courses and directory listings (_su_demo) exist only to show the
 * layout. They must never be indexed or listed in XML sitemaps, so a launch that
 * forgets to delete one cannot publish a fake business or film to search engines.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Seo {

	public const DEMO_TYPES = array( 'su_film', 'su_course', 'su_listing' );

	public static function init(): void {
		add_filter( 'wp_robots', array( __CLASS__, 'wp_robots' ) );
		add_filter( 'rank_math/frontend/robots', array( __CLASS__, 'rank_math_robots' ) );
		add_filter( 'rank_math/sitemap/entry', array( __CLASS__, 'sitemap_entry' ), 20, 3 );
	}

	public static function is_demo_item( $post ): bool {
		$post = get_post( $post );
		return $post instanceof \WP_Post && in_array( $post->post_type, self::DEMO_TYPES, true ) && (bool) get_post_meta( $post->ID, '_su_demo', true );
	}

	private static function current_is_demo(): bool {
		return is_singular( self::DEMO_TYPES ) && self::is_demo_item( get_queried_object_id() );
	}

	public static function wp_robots( array $robots ): array {
		if ( self::current_is_demo() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			unset( $robots['index'], $robots['follow'] );
		}
		return $robots;
	}

	public static function rank_math_robots( $robots ) {
		if ( self::current_is_demo() ) {
			$robots = array( 'index' => 'noindex', 'follow' => 'nofollow' );
		}
		return $robots;
	}

	/** @return array|false */
	public static function sitemap_entry( $url, $type, $obj ) {
		if ( 'post' === $type && is_object( $obj ) && isset( $obj->ID ) && self::is_demo_item( (int) $obj->ID ) ) {
			return false;
		}
		return $url;
	}
}
