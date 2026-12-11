<?php
/**
 * Saved articles for logged-in members.
 *
 * Storage: user meta su_saved_posts (array of post IDs, newest first, max 500).
 * REST:    POST   /shepherd/v1/saved/<id>   save
 *          DELETE /shepherd/v1/saved/<id>   unsave
 *          GET    /shepherd/v1/saved        list IDs
 * Auth:    logged-in users only; WordPress REST nonce (X-WP-Nonce).
 * Privacy: included in Tools → Export/Erase Personal Data.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Saved {

	public const META = 'su_saved_posts';
	public const MAX  = 500;

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'register_eraser' ) );
	}

	/** @return int[] */
	public static function get( int $user_id ): array {
		$ids = get_user_meta( $user_id, self::META, true );
		return is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
	}

	public static function is_saved( int $user_id, int $post_id ): bool {
		return in_array( $post_id, self::get( $user_id ), true );
	}

	public static function set( int $user_id, int $post_id, bool $saved ): array {
		$ids = array_values( array_diff( self::get( $user_id ), array( $post_id ) ) );
		if ( $saved ) {
			array_unshift( $ids, $post_id );
		}
		$ids = array_slice( $ids, 0, self::MAX );
		update_user_meta( $user_id, self::META, $ids );
		return $ids;
	}

	public static function routes(): void {
		$auth = static fn() => is_user_logged_in();
		register_rest_route(
			'shepherd/v1',
			'/saved',
			array(
				'methods'             => 'GET',
				'permission_callback' => $auth,
				'callback'            => static fn() => rest_ensure_response( array( 'saved' => self::get( get_current_user_id() ) ) ),
			)
		);
		register_rest_route(
			'shepherd/v1',
			'/saved/(?P<id>\d+)',
			array(
				'methods'             => array( 'POST', 'DELETE' ),
				'permission_callback' => $auth,
				'args'                => array( 'id' => array( 'sanitize_callback' => 'absint' ) ),
				'callback'            => static function ( \WP_REST_Request $req ) {
					$id   = (int) $req['id'];
					$post = get_post( $id );
					if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status ) {
						return new \WP_Error( 'su_not_found', __( 'Article not found.', 'shepherd-core' ), array( 'status' => 404 ) );
					}
					$save = 'POST' === $req->get_method();
					self::set( get_current_user_id(), $id, $save );
					return rest_ensure_response( array( 'id' => $id, 'saved' => $save ) );
				},
			)
		);
	}

	public static function assets(): void {
		if ( ! is_singular( 'post' ) || ! is_user_logged_in() ) {
			return;
		}
		wp_enqueue_script( 'su-saved', plugins_url( 'assets/saved.js', SU_CORE_FILE ), array(), SU_CORE_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_add_inline_script(
			'su-saved',
			'window.suSaved=' . wp_json_encode(
				array(
					'root'  => esc_url_raw( rest_url( 'shepherd/v1/saved/' ) ),
					'nonce' => wp_create_nonce( 'wp_rest' ),
					'saved' => __( 'Saved', 'shepherd-core' ),
					'save'  => __( 'Save article', 'shepherd-core' ),
					'error' => __( 'Could not save. Please try again.', 'shepherd-core' ),
				)
			) . ';',
			'before'
		);
	}

	public static function register_exporter( array $exporters ): array {
		$exporters['shepherd-saved'] = array(
			'exporter_friendly_name' => __( 'Shepherd Universe saved articles', 'shepherd-core' ),
			'callback'               => static function ( $email ) {
				$user = get_user_by( 'email', $email );
				$data = array();
				if ( $user ) {
					foreach ( self::get( $user->ID ) as $id ) {
						$data[] = array(
							'group_id'    => 'su-saved',
							'group_label' => __( 'Saved articles', 'shepherd-core' ),
							'item_id'     => 'su-saved-' . $id,
							'data'        => array(
								array( 'name' => __( 'Title', 'shepherd-core' ), 'value' => get_the_title( $id ) ),
								array( 'name' => __( 'Link', 'shepherd-core' ), 'value' => get_permalink( $id ) ),
							),
						);
					}
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $exporters;
	}

	public static function register_eraser( array $erasers ): array {
		$erasers['shepherd-saved'] = array(
			'eraser_friendly_name' => __( 'Shepherd Universe saved articles', 'shepherd-core' ),
			'callback'             => static function ( $email ) {
				$user    = get_user_by( 'email', $email );
				$removed = $user && self::get( $user->ID );
				if ( $user ) {
					delete_user_meta( $user->ID, self::META );
				}
				return array( 'items_removed' => (bool) $removed, 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $erasers;
	}
}
