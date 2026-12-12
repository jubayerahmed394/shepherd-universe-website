<?php
/**
 * Newsletter signup (block shepherd/newsletter-form).
 *
 * Connected to Kit, or hidden. Two states:
 *  - Kit form ID configured (SU_KIT_FORM_NEWSLETTER in wp-config.php or the
 *    environment): the signup is forwarded server-side to that Kit form's public
 *    endpoint. Kit sends the double opt-in confirmation; nothing is stored here.
 *    No API key is used or needed (form IDs are public).
 *  - Not configured: the form renders nothing (the band using it hides via
 *    su-requires-newsletter), and the handler stores nothing.
 * In the local environment no request leaves the machine unless
 * SU_KIT_ALLOW_LOCAL is true (filter: shepherd_core_kit_live).
 * Older local-only signups (post type su_subscriber, never confirmed) stay
 * visible in the dashboard so the owner can export or delete them.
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

	/** Kit form ID for a list ('newsletter' or 'checklist'), digits only, or ''. */
	public static function kit_form_id( string $list = 'newsletter' ): string {
		$name = 'SU_KIT_FORM_' . strtoupper( $list );
		$id   = defined( $name ) ? (string) constant( $name ) : (string) getenv( $name );
		$id   = (string) apply_filters( 'shepherd_core_kit_form_id', trim( $id ), $list );
		return preg_match( '/^\d{1,12}$/', $id ) ? $id : '';
	}

	public static function connected( string $list = 'newsletter' ): bool {
		return '' !== self::kit_form_id( $list );
	}

	/** Whether outgoing requests to Kit are allowed (never by default on local). */
	private static function kit_live(): bool {
		$opt  = defined( 'SU_KIT_ALLOW_LOCAL' ) ? SU_KIT_ALLOW_LOCAL : getenv( 'SU_KIT_ALLOW_LOCAL' );
		$live = 'local' !== wp_get_environment_type() || filter_var( $opt, FILTER_VALIDATE_BOOLEAN );
		return (bool) apply_filters( 'shepherd_core_kit_live', $live );
	}

	/**
	 * Forward one confirmed-consent address to a Kit form. Kit then emails the
	 * double opt-in confirmation. Returns true only when Kit accepted it.
	 */
	public static function send_to_kit( string $email, string $list = 'newsletter' ): bool {
		$id = self::kit_form_id( $list );
		if ( '' === $id ) {
			return false;
		}
		if ( ! self::kit_live() ) {
			error_log( '[shepherd-core] Kit signup not sent: local environment (set SU_KIT_ALLOW_LOCAL to test for real).' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			return true;
		}
		$res = wp_remote_post(
			'https://app.kit.com/forms/' . rawurlencode( $id ) . '/subscriptions',
			array(
				'timeout' => 10,
				'headers' => array( 'Accept' => 'application/json' ),
				'body'    => array( 'email_address' => $email ),
			)
		);
		if ( is_wp_error( $res ) ) {
			error_log( '[shepherd-core] Kit signup failed: ' . $res->get_error_code() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			return false;
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$json = json_decode( (string) wp_remote_retrieve_body( $res ), true );
		$ok   = $code >= 200 && $code < 300 && ! ( is_array( $json ) && ( 'failed' === ( $json['status'] ?? '' ) || ! empty( $json['error'] ) ) );
		if ( ! $ok ) {
			error_log( '[shepherd-core] Kit signup rejected: HTTP ' . $code ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
		return $ok;
	}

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
		$status    = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
		$connected = self::connected();
		if ( ! $connected && ! Modules::design_preview() ) {
			return ''; // Hidden until Kit is connected: never collect addresses that go nowhere.
		}
		if ( 'joined' === $status ) {
			return '<div class="su-nl-form su-nl-form--done" role="status"><p class="su-nl-form__done">' . esc_html__( 'Almost there! Check your inbox for a confirmation email from Shepherd Universe and tap the button inside. No confirmation, no emails.', 'shepherd-core' ) . '</p><p class="su-nl-form__note">' . esc_html__( 'Nothing after five minutes? Check your spam or Promotions tab.', 'shepherd-core' ) . '</p></div>';
		}
		$ts       = time();
		$messages = array(
			'error' => __( 'Please enter a valid email address and tick the consent box.', 'shepherd-core' ),
			'retry' => __( 'Sorry, we couldn’t sign you up just now. Please try again in a minute.', 'shepherd-core' ),
			'off'   => __( 'Sign-ups are paused right now. Please check back soon.', 'shepherd-core' ),
		);
		$error = isset( $messages[ $status ] ) ? '<p class="su-form-error" role="alert">' . esc_html( $messages[ $status ] ) . '</p>' : '';
		if ( ! $connected ) {
			$error .= '<p class="su-nl-form__note">' . esc_html__( 'Design preview: not connected to Kit yet, so nothing is stored or sent.', 'shepherd-core' ) . '</p>';
		}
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
		$back  = remove_query_arg( 'newsletter', wp_get_referer() ?: home_url( '/' ) );
		$state = self::process( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified in process().
		wp_safe_redirect( add_query_arg( 'newsletter', $state, $back ) . '#newsletter', 303 );
		exit;
	}

	/**
	 * Validate and forward one signup. Returns the display state:
	 * joined | error | retry | off. Testable without a redirect.
	 *
	 * @param array $post Unslashed POST fields.
	 */
	public static function process( array $post ): string {
		if ( ! isset( $post['su_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( (string) $post['su_newsletter_nonce'] ), 'su_newsletter' ) ) {
			return 'error';
		}
		if ( ! self::connected() ) {
			return 'off'; // Not connected: store nothing, send nothing.
		}
		$ts  = (int) ( $post['su_ts'] ?? 0 );
		$sig = sanitize_text_field( (string) ( $post['su_sig'] ?? '' ) );
		// Bots: honeypot filled, or submitted too fast. Pretend success so they learn nothing.
		if ( ! empty( $post['website_url'] ) || ! hash_equals( self::sign( $ts ), $sig ) || time() - $ts < 3 ) {
			return 'joined';
		}
		if ( time() - $ts > DAY_IN_SECONDS ) {
			return 'error';
		}
		$key   = self::client_key();
		$count = (int) get_transient( $key );
		if ( $count >= 5 ) {
			return 'error';
		}
		$email = sanitize_email( (string) ( $post['su_email'] ?? '' ) );
		if ( ! is_email( $email ) || strlen( $email ) > 120 || empty( $post['su_consent'] ) ) {
			return 'error';
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		return self::send_to_kit( strtolower( $email ) ) ? 'joined' : 'retry';
	}

	/** Signed timestamp pair for tests and custom forms. */
	public static function signed_time( int $ts ): array {
		return array( 'su_ts' => (string) $ts, 'su_sig' => self::sign( $ts ) );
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
