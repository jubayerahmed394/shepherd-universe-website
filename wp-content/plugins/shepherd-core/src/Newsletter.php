<?php
/**
 * Newsletter signup (block shepherd/newsletter-form).
 *
 * Consent-based and self-contained: each signup is stored as a private
 * "Newsletter subscriber" in the dashboard. Nothing is emailed and no third
 * party is contacted. The list can be exported (CSV-ready via the WordPress
 * list screen) when the owner chooses an email service, which must then send
 * a confirmation (double opt-in) before the first issue.
 *
 * Abuse protection matches the partner form: nonce, honeypot, signed time
 * trap, per-connection rate limit (salted hash, no IP stored), length limits,
 * required consent. Duplicate addresses are accepted silently, so the form
 * never reveals whether an address is already on the list.
 * Privacy: WordPress personal-data exporter and eraser, keyed by email.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Newsletter {

	public const POST_TYPE = 'su_subscriber';

	private static int $instance = 0;

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'admin_post_nopriv_su_newsletter', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_su_newsletter', array( __CLASS__, 'handle' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'eraser' ) );
	}

	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array( 'name' => __( 'Newsletter subscribers', 'shepherd-core' ), 'singular_name' => __( 'Subscriber', 'shepherd-core' ) ),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email',
				'menu_position'   => 9,
				'supports'        => array( 'title', 'custom-fields' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}

	private static function sign( int $ts ): string {
		return hash_hmac( 'sha256', 'su_newsletter|' . $ts, wp_salt( 'nonce' ) );
	}

	private static function client_key(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return 'su_nl_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), 0, 32 );
	}

	public static function render_form( array $attrs = array() ): string {
		++self::$instance;
		$n = self::$instance;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only status flag.
		$status = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
		if ( 'joined' === $status ) {
			return '<div class="su-nl-form su-nl-form--done" role="status"><p class="su-nl-form__done">' . esc_html__( 'Thank you. You are on the list.', 'shepherd-core' ) . '</p><p class="su-nl-form__note">' . esc_html__( 'We will ask you to confirm your address before the first issue is sent.', 'shepherd-core' ) . '</p></div>';
		}
		$ts    = time();
		$error = 'error' === $status ? '<p class="su-form-error" role="alert">' . esc_html__( 'Please enter a valid email address and tick the consent box.', 'shepherd-core' ) . '</p>' : '';
		$id    = 'su-nl-email-' . $n;
		return '<form class="su-nl-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . $error
			. wp_nonce_field( 'su_newsletter', 'su_newsletter_nonce', true, false )
			. '<input type="hidden" name="action" value="su_newsletter"><input type="hidden" name="su_ts" value="' . esc_attr( (string) $ts ) . '"><input type="hidden" name="su_sig" value="' . esc_attr( self::sign( $ts ) ) . '">'
			. '<div class="su-hp" aria-hidden="true"><label for="su-nl-url-' . $n . '">Leave empty</label><input id="su-nl-url-' . $n . '" name="website_url" tabindex="-1" autocomplete="off"></div>'
			. '<div class="su-nl-form__row"><label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Email address', 'shepherd-core' ) . '</label>'
			. '<input id="' . esc_attr( $id ) . '" type="email" name="su_email" required maxlength="120" autocomplete="email" placeholder="' . esc_attr__( 'Your email address', 'shepherd-core' ) . '">'
			. '<button type="submit" class="su-nl-form__submit">' . esc_html__( 'Subscribe', 'shepherd-core' ) . '</button></div>'
			. '<p class="su-nl-form__consent"><label><input type="checkbox" name="su_consent" value="1" required> ' . esc_html__( 'Yes, email me the Shepherd Universe newsletter. I can unsubscribe at any time.', 'shepherd-core' ) . '</label> <a href="' . esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'Privacy policy', 'shepherd-core' ) . '</a></p></form>';
	}

	public static function handle(): void {
		$back = remove_query_arg( 'newsletter', wp_get_referer() ?: home_url( '/' ) );
		$go   = static function ( string $state ) use ( $back ) {
			wp_safe_redirect( add_query_arg( 'newsletter', $state, $back ) . '#newsletter', 303 );
			exit;
		};
		if ( ! isset( $_POST['su_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_newsletter_nonce'] ) ), 'su_newsletter' ) ) {
			$go( 'error' );
		}
		$ts  = (int) ( $_POST['su_ts'] ?? 0 );
		$sig = sanitize_text_field( wp_unslash( $_POST['su_sig'] ?? '' ) );
		// Bots: honeypot filled, or submitted too fast. Pretend success so they learn nothing.
		if ( ! empty( $_POST['website_url'] ) || ! hash_equals( self::sign( $ts ), $sig ) || time() - $ts < 3 ) {
			$go( 'joined' );
		}
		if ( time() - $ts > DAY_IN_SECONDS ) {
			$go( 'error' );
		}
		$key   = self::client_key();
		$count = (int) get_transient( $key );
		if ( $count >= 5 ) {
			$go( 'error' );
		}
		$email = sanitize_email( wp_unslash( $_POST['su_email'] ?? '' ) );
		if ( ! is_email( $email ) || strlen( $email ) > 120 || empty( $_POST['su_consent'] ) ) {
			$go( 'error' );
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		$email = strtolower( $email );
		if ( ! self::by_email( $email ) ) {
			wp_insert_post(
				array(
					'post_type'   => self::POST_TYPE,
					'post_status' => 'private',
					'post_title'  => $email,
					'meta_input'  => array(
						'su_email'     => $email,
						'su_consent'   => gmdate( 'c' ),
						'su_confirmed' => '0', // Double opt-in happens when an email service is connected.
						'su_source'    => mb_substr( (string) wp_parse_url( $back, PHP_URL_PATH ), 0, 120 ),
					),
				)
			);
		}
		$go( 'joined' );
	}

	private static function by_email( string $email ): array {
		return get_posts( array( 'post_type' => self::POST_TYPE, 'post_status' => 'any', 'numberposts' => 5, 'meta_key' => 'su_email', 'meta_value' => strtolower( $email ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	public static function exporter( array $exporters ): array {
		$exporters['shepherd-newsletter'] = array(
			'exporter_friendly_name' => __( 'Shepherd Universe newsletter', 'shepherd-core' ),
			'callback'               => static function ( $email ) {
				$data = array();
				foreach ( self::by_email( (string) $email ) as $p ) {
					$data[] = array(
						'group_id'    => 'shepherd-newsletter',
						'group_label' => __( 'Newsletter', 'shepherd-core' ),
						'item_id'     => 'subscriber-' . $p->ID,
						'data'        => array(
							array( 'name' => __( 'Email', 'shepherd-core' ), 'value' => (string) get_post_meta( $p->ID, 'su_email', true ) ),
							array( 'name' => __( 'Consent given', 'shepherd-core' ), 'value' => (string) get_post_meta( $p->ID, 'su_consent', true ) ),
							array( 'name' => __( 'Signed up on', 'shepherd-core' ), 'value' => (string) get_post_meta( $p->ID, 'su_source', true ) ),
						),
					);
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $exporters;
	}

	public static function eraser( array $erasers ): array {
		$erasers['shepherd-newsletter'] = array(
			'eraser_friendly_name' => __( 'Shepherd Universe newsletter', 'shepherd-core' ),
			'callback'             => static function ( $email ) {
				$posts = self::by_email( (string) $email );
				foreach ( $posts as $p ) {
					wp_delete_post( $p->ID, true );
				}
				return array( 'items_removed' => count( $posts ) > 0, 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $erasers;
	}
}
