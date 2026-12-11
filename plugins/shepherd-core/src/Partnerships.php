<?php
/**
 * Brand partnership enquiries.
 *
 * A self-contained enquiry form (block shepherd/partner-form). Submissions are
 * stored as private "Enquiries" in the dashboard; nothing is emailed (email is
 * off until the owner chooses an SMTP provider).
 *
 * Spam and abuse protection: nonce, honeypot field, signed time trap (form
 * must be open at least 4 seconds), per-connection rate limit (5 per hour,
 * salted hash, no IP stored), length limits, required consent.
 * Privacy: covered by the WordPress personal-data exporter and eraser, keyed
 * by email address.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Partnerships {

	public const POST_TYPE = 'su_enquiry';

	public const TYPES = array(
		'sponsored'   => 'Sponsored editorial',
		'product'     => 'Product feature or review',
		'films'       => 'Films and video',
		'newsletter'  => 'Newsletter sponsorship',
		'academy'     => 'Academy or education',
		'other'       => 'Something else',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'admin_post_nopriv_su_partner', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_su_partner', array( __CLASS__, 'handle' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'eraser' ) );
	}

	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array( 'name' => __( 'Partner enquiries', 'shepherd-core' ), 'singular_name' => __( 'Enquiry', 'shepherd-core' ) ),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 9,
				'supports'        => array( 'title', 'editor', 'custom-fields' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}

	private static function sign( int $ts ): string {
		return hash_hmac( 'sha256', 'su_partner|' . $ts, wp_salt( 'nonce' ) );
	}

	private static function client_key(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return 'su_pe_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), 0, 32 );
	}

	public static function render_form(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only status flag.
		$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';
		if ( 'sent' === $status ) {
			return '<div class="su-form-done" role="status"><h3>' . esc_html__( 'Thank you. Your enquiry has been received.', 'shepherd-core' ) . '</h3><p>' . esc_html__( 'Our partnerships team reads every enquiry and replies to relevant ones within a few working days.', 'shepherd-core' ) . '</p></div>';
		}
		$ts    = time();
		$types = '';
		foreach ( self::TYPES as $k => $l ) {
			$types .= sprintf( '<option value="%s">%s</option>', esc_attr( $k ), esc_html( $l ) );
		}
		$error = 'error' === $status ? '<p class="su-form-error" role="alert">' . esc_html__( 'Something was missing or the form expired. Please check the fields and try again.', 'shepherd-core' ) . '</p>' : '';
		$field = static fn( $id, $label, $input ) => '<p class="su-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>' . $input . '</p>';
		return '<form class="su-form su-partner-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . $error .
			wp_nonce_field( 'su_partner', 'su_partner_nonce', true, false ) .
			'<input type="hidden" name="action" value="su_partner"><input type="hidden" name="su_ts" value="' . esc_attr( (string) $ts ) . '"><input type="hidden" name="su_sig" value="' . esc_attr( self::sign( $ts ) ) . '">' .
			'<div class="su-hp" aria-hidden="true"><label for="su-website-url">Leave empty</label><input id="su-website-url" name="website_url" tabindex="-1" autocomplete="off"></div>' .
			'<div class="su-form__grid">' .
			$field( 'su-pe-name', __( 'Your name', 'shepherd-core' ), '<input id="su-pe-name" name="su_name" required maxlength="100" autocomplete="name">' ) .
			$field( 'su-pe-company', __( 'Company or brand', 'shepherd-core' ), '<input id="su-pe-company" name="su_company" required maxlength="120" autocomplete="organization">' ) .
			$field( 'su-pe-email', __( 'Work email', 'shepherd-core' ), '<input id="su-pe-email" type="email" name="su_email" required maxlength="120" autocomplete="email">' ) .
			$field( 'su-pe-type', __( 'Partnership type', 'shepherd-core' ), '<select id="su-pe-type" name="su_type">' . $types . '</select>' ) .
			'</div>' .
			$field( 'su-pe-msg', __( 'Tell us about your brand and idea', 'shepherd-core' ), '<textarea id="su-pe-msg" name="su_message" rows="5" required minlength="20" maxlength="3000"></textarea>' ) .
			'<p class="su-field su-field--check"><label><input type="checkbox" name="su_consent" value="1" required> ' . esc_html__( 'I agree that Shepherd Universe may store these details to reply to my enquiry.', 'shepherd-core' ) . ' <a href="' . esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'Privacy policy', 'shepherd-core' ) . '</a></label></p>' .
			'<p><button type="submit" class="su-btn su-btn--accent">' . esc_html__( 'Send enquiry', 'shepherd-core' ) . '</button></p>' .
			'<p class="su-note">' . esc_html__( 'Sponsored content is always labelled. We only partner with brands whose products we would recommend to our own readers.', 'shepherd-core' ) . '</p></form>';
	}

	public static function handle(): void {
		$back = wp_get_referer() ?: home_url( '/partners/' );
		$back = remove_query_arg( 'enquiry', $back );
		$fail = static function () use ( $back ) {
			wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#partner-form', 303 );
			exit;
		};
		if ( ! isset( $_POST['su_partner_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_partner_nonce'] ) ), 'su_partner' ) ) {
			$fail();
		}
		$ts  = (int) ( $_POST['su_ts'] ?? 0 );
		$sig = sanitize_text_field( wp_unslash( $_POST['su_sig'] ?? '' ) );
		// Bots: honeypot filled, or form submitted too fast. Pretend success so they learn nothing.
		if ( ! empty( $_POST['website_url'] ) || ! hash_equals( self::sign( $ts ), $sig ) || time() - $ts < 4 ) {
			wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#partner-form', 303 );
			exit;
		}
		if ( time() - $ts > DAY_IN_SECONDS ) {
			$fail();
		}
		$key   = self::client_key();
		$count = (int) get_transient( $key );
		if ( $count >= 5 ) {
			$fail();
		}
		$name    = sanitize_text_field( wp_unslash( $_POST['su_name'] ?? '' ) );
		$company = sanitize_text_field( wp_unslash( $_POST['su_company'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['su_email'] ?? '' ) );
		$type    = sanitize_key( wp_unslash( $_POST['su_type'] ?? 'other' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['su_message'] ?? '' ) );
		if ( '' === $name || '' === $company || ! is_email( $email ) || mb_strlen( $message ) < 20 || empty( $_POST['su_consent'] ) ) {
			$fail();
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		$id = wp_insert_post(
			array(
				'post_type'    => self::POST_TYPE,
				'post_status'  => 'private',
				'post_title'   => mb_substr( $company . ' — ' . $name, 0, 200 ),
				'post_content' => mb_substr( $message, 0, 3000 ),
				'meta_input'   => array(
					'su_email'   => $email,
					'su_company' => mb_substr( $company, 0, 120 ),
					'su_name'    => mb_substr( $name, 0, 100 ),
					'su_type'    => isset( self::TYPES[ $type ] ) ? $type : 'other',
					'su_consent' => gmdate( 'c' ),
				),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$fail();
		}
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#partner-form', 303 );
		exit;
	}

	private static function by_email( string $email ): array {
		return get_posts( array( 'post_type' => self::POST_TYPE, 'post_status' => 'any', 'numberposts' => 50, 'meta_key' => 'su_email', 'meta_value' => $email ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	public static function exporter( array $exporters ): array {
		$exporters['shepherd-enquiries'] = array(
			'exporter_friendly_name' => __( 'Shepherd Universe partner enquiries', 'shepherd-core' ),
			'callback'               => static function ( $email ) {
				$data = array();
				foreach ( self::by_email( (string) $email ) as $p ) {
					$data[] = array(
						'group_id'    => 'shepherd-enquiries',
						'group_label' => __( 'Partner enquiries', 'shepherd-core' ),
						'item_id'     => 'enquiry-' . $p->ID,
						'data'        => array(
							array( 'name' => __( 'Company', 'shepherd-core' ), 'value' => (string) get_post_meta( $p->ID, 'su_company', true ) ),
							array( 'name' => __( 'Name', 'shepherd-core' ), 'value' => (string) get_post_meta( $p->ID, 'su_name', true ) ),
							array( 'name' => __( 'Message', 'shepherd-core' ), 'value' => $p->post_content ),
							array( 'name' => __( 'Sent', 'shepherd-core' ), 'value' => $p->post_date_gmt ),
						),
					);
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $exporters;
	}

	public static function eraser( array $erasers ): array {
		$erasers['shepherd-enquiries'] = array(
			'eraser_friendly_name' => __( 'Shepherd Universe partner enquiries', 'shepherd-core' ),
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
