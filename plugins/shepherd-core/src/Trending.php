<?php
/**
 * Honest "Trending" stories.
 *
 * Article views are counted by a tiny beacon (POST /shepherd/v1/view/{id})
 * sent after the page loads, so page caching does not break counting. No
 * cookies are set and no personal data is stored: repeat views from the same
 * connection within 30 minutes are ignored using a short-lived, salted hash.
 * Counts are kept per day for 30 days in post meta "_su_views".
 *
 * The Trending block shows "Most read this fortnight" only when there is real
 * data (enough articles with enough views). Otherwise it falls back to the
 * editor-curated "Editors' picks" and is labelled that way.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Trending {

	public const META     = '_su_views';
	public const DAYS     = 14;
	public const MIN_VIEW = 5;  // Views an article needs to count as trending.
	public const MIN_POST = 3;  // Articles that must qualify before "Most read" is shown.

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'beacon' ) );
	}

	public static function routes(): void {
		register_rest_route(
			'shepherd/v1',
			'/view/(?P<id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'record' ),
				'permission_callback' => '__return_true', // Public, write-only counter with dedupe and validation.
				'args'                => array( 'id' => array( 'validate_callback' => static fn( $v ) => is_numeric( $v ) ) ),
			)
		);
	}

	public static function beacon(): void {
		if ( ! is_singular( 'post' ) || is_preview() || current_user_can( 'edit_posts' ) ) {
			return;
		}
		wp_register_script( 'su-view', '', array(), SU_CORE_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_enqueue_script( 'su-view' );
		wp_add_inline_script( 'su-view', sprintf( 'window.addEventListener("load",function(){try{navigator.sendBeacon?navigator.sendBeacon(%1$s):fetch(%1$s,{method:"POST",keepalive:true})}catch(e){}});', wp_json_encode( esc_url_raw( rest_url( 'shepherd/v1/view/' . get_queried_object_id() ) ) ) ) );
	}

	public static function record( \WP_REST_Request $req ): \WP_REST_Response {
		$id = (int) $req['id'];
		if ( 'post' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
			return new \WP_REST_Response( array( 'counted' => false ), 404 );
		}
		$ua = strtolower( (string) $req->get_header( 'user_agent' ) );
		if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp|headless|preview/', $ua ) ) {
			return new \WP_REST_Response( array( 'counted' => false ), 200 );
		}
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'su_v_' . substr( hash_hmac( 'sha256', $ip . '|' . $ua . '|' . $id, wp_salt( 'nonce' ) ), 0, 32 );
		if ( get_transient( $key ) ) {
			return new \WP_REST_Response( array( 'counted' => false ), 200 );
		}
		set_transient( $key, 1, 30 * MINUTE_IN_SECONDS );
		self::add( $id, 1 );
		return new \WP_REST_Response( array( 'counted' => true ), 200 );
	}

	/** Add views for today, keeping the last 30 days. */
	public static function add( int $id, int $n, ?string $day = null ): void {
		$log         = (array) get_post_meta( $id, self::META, true );
		$day         = $day ?? gmdate( 'Y-m-d' );
		$log[ $day ] = (int) ( $log[ $day ] ?? 0 ) + $n;
		$cut         = gmdate( 'Y-m-d', time() - 30 * DAY_IN_SECONDS );
		$log         = array_filter( $log, static fn( $v, $d ) => is_string( $d ) && $d >= $cut, ARRAY_FILTER_USE_BOTH );
		update_post_meta( $id, self::META, $log );
	}

	public static function recent( int $id, int $days = self::DAYS ): int {
		$cut = gmdate( 'Y-m-d', time() - $days * DAY_IN_SECONDS );
		$sum = 0;
		foreach ( (array) get_post_meta( $id, self::META, true ) as $d => $v ) {
			if ( is_string( $d ) && $d > $cut ) {
				$sum += (int) $v;
			}
		}
		return $sum;
	}

	/** @return \WP_Post[] Most-read articles, or [] when there is not enough real data. */
	public static function most_read( int $count ): array {
		$posts = get_posts( array( 'numberposts' => 60, 'meta_key' => self::META, 'ignore_sticky_posts' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$score = array();
		foreach ( $posts as $p ) {
			$v = self::recent( $p->ID );
			if ( $v >= self::MIN_VIEW ) {
				$score[ $p->ID ] = $v;
			}
		}
		if ( count( $score ) < self::MIN_POST ) {
			return array();
		}
		arsort( $score );
		return array_map( 'get_post', array_slice( array_keys( $score ), 0, $count ) );
	}

	/** Numbered trending list with an honest label. */
	public static function render( array $attrs ): string {
		$count = max( 3, min( 8, (int) ( $attrs['count'] ?? 5 ) ) );
		$posts = self::most_read( $count );
		$label = __( 'Most read this fortnight', 'shepherd-core' );
		$note  = __( 'Ranked by article views over the last 14 days.', 'shepherd-core' );
		if ( ! $posts ) {
			$posts = get_posts( array( 'numberposts' => $count, 'tag' => 'editors-pick', 'ignore_sticky_posts' => true ) );
			$label = __( "Editors' picks", 'shepherd-core' );
			$note  = __( 'Chosen by our editors. Reader rankings appear once enough people are reading.', 'shepherd-core' );
		}
		if ( ! $posts ) {
			return '';
		}
		$items = '';
		foreach ( $posts as $i => $p ) {
			$cats   = get_the_category( $p->ID );
			$items .= sprintf(
				'<li class="su-trend__item"><span class="su-trend__num" aria-hidden="true">%1$d</span><a class="su-trend__media" href="%2$s" tabindex="-1" aria-hidden="true">%3$s</a><div><p class="su-eyebrow">%4$s</p><h3 class="su-trend__title"><a href="%2$s">%5$s</a></h3></div></li>',
				$i + 1,
				esc_url( get_permalink( $p ) ),
				get_the_post_thumbnail( $p, 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ),
				esc_html( $cats ? $cats[0]->name : '' ),
				esc_html( get_the_title( $p ) )
			);
		}
		return '<div class="su-trend"><p class="su-trend__label">' . esc_html( $label ) . '</p><ol class="su-trend__list">' . $items . '</ol><p class="su-note">' . esc_html( $note ) . '</p></div>';
	}
}
