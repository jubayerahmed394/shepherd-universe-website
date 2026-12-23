<?php
/**
 * Sends the site's emails from a real mailbox on the domain, so that they are signed and reach
 * the inbox. The access lives in wp-config.php, never in the code or the database:
 *
 * - SU_MAIL_TOKEN and SU_MAIL_BOX: a Hostinger Mail API token and the mailbox it belongs to.
 *   Works without the mailbox password. The API has no Reply-To, so that goes in the text.
 * - or SU_SMTP_USER and SU_SMTP_PASS: the mailbox login. Used first when both are set.
 *
 * With neither, WordPress sends the ordinary way.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Is a mailbox login set up in wp-config.php? */
function sup_smtp_ready() {
	return defined( 'SU_SMTP_USER' ) && defined( 'SU_SMTP_PASS' ) && SU_SMTP_USER && SU_SMTP_PASS;
}

/** Is a Mail API token set up in wp-config.php? */
function sup_mail_api_ready() {
	return defined( 'SU_MAIL_TOKEN' ) && defined( 'SU_MAIL_BOX' ) && SU_MAIL_TOKEN && SU_MAIL_BOX;
}

if ( sup_smtp_ready() ) {
	add_filter( 'wp_mail_from', static fn() => SU_SMTP_USER, 99 );
	add_filter( 'wp_mail_from_name', static fn() => 'Shepherd Universe', 99 );
	add_action(
		'phpmailer_init',
		static function ( $mailer ) {
			// phpcs:disable WordPress.NamingConventions.ValidVariableName -- PHPMailer's own names.
			$mailer->isSMTP();
			$mailer->Host       = defined( 'SU_SMTP_HOST' ) ? SU_SMTP_HOST : 'smtp.hostinger.com';
			$mailer->Port       = 465;
			$mailer->SMTPSecure = 'ssl';
			$mailer->SMTPAuth   = true;
			$mailer->Username   = SU_SMTP_USER;
			$mailer->Password   = SU_SMTP_PASS;
			$mailer->Sender     = SU_SMTP_USER;
			$mailer->Timeout    = 15;
			// phpcs:enable
		},
		99
	);
} elseif ( sup_mail_api_ready() ) {
	add_filter( 'pre_wp_mail', 'sup_mail_api_send', 99, 2 );
}

/** Plain addresses from "Name <a@b.c>, d@e.f" or a list of those. */
function sup_mail_addresses( $list ) {
	$out = array();
	foreach ( is_array( $list ) ? $list : explode( ',', (string) $list ) as $one ) {
		$one = trim( preg_match( '/<([^>]+)>/', $one, $m ) ? $m[1] : $one );
		if ( is_email( $one ) ) {
			$out[] = $one;
		}
	}
	return $out;
}

/** Turn a wp_mail() call into the Mail API's message. */
function sup_mail_api_payload( $atts ) {
	$headers = $atts['headers'] ?? array();
	$headers = is_array( $headers ) ? $headers : preg_split( '/\r\n|\r|\n/', (string) $headers );
	$type    = '';
	$copies  = array( 'cc' => array(), 'bcc' => array() );
	$reply   = array();
	foreach ( $headers as $key => $line ) {
		$line = is_string( $key ) ? $key . ': ' . $line : $line;
		if ( ! str_contains( (string) $line, ':' ) ) {
			continue;
		}
		list( $name, $value ) = array_map( 'trim', explode( ':', $line, 2 ) );
		$name                 = strtolower( $name );
		if ( 'content-type' === $name ) {
			$type = $value;
		} elseif ( isset( $copies[ $name ] ) ) {
			$copies[ $name ] = array_merge( $copies[ $name ], sup_mail_addresses( $value ) );
		} elseif ( 'reply-to' === $name ) {
			$reply = sup_mail_addresses( $value );
		}
	}
	$type = apply_filters( 'wp_mail_content_type', $type ? strtok( $type, ';' ) : 'text/plain' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WordPress's own filter.
	$html = 'text/html' === strtolower( trim( $type ) );
	$body = (string) $atts['message'];
	if ( $reply && ! $html ) {
		/* translators: %s: email address */
		$body = sprintf( __( 'Answer to: %s', 'shepherd-platform' ), implode( ', ', $reply ) ) . "\n\n" . $body;
	}
	$out = array( 'to' => sup_mail_addresses( $atts['to'] ), 'displayName' => 'Shepherd Universe', 'subject' => (string) $atts['subject'], $html ? 'html' : 'text' => $body ) + array_filter( $copies );

	$files = $atts['attachments'] ?? array();
	foreach ( is_array( $files ) ? $files : explode( "\n", str_replace( "\r\n", "\n", (string) $files ) ) as $name => $path ) {
		if ( $path && is_readable( $path ) ) {
			$out['attachments'][] = array(
				'filename'    => is_string( $name ) ? $name : basename( $path ),
				'content'     => base64_encode( file_get_contents( $path ) ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions, WordPress.WP.AlternativeFunctions
				'contentType' => wp_check_filetype( $path )['type'] ?: 'application/octet-stream',
			);
		}
	}
	return $out;
}

/** Send one email through the Mail API. Reports failure the way wp_mail() does. */
function sup_mail_api_send( $done, $atts ) {
	if ( null !== $done ) {
		return $done;
	}
	$payload = sup_mail_api_payload( $atts );
	$answer  = wp_remote_post(
		'https://api.mail.hostinger.com/api/v1/mailboxes/' . rawurlencode( SU_MAIL_BOX ) . '/send',
		array(
			'timeout' => 15,
			'headers' => array( 'Authorization' => 'Bearer ' . SU_MAIL_TOKEN, 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $payload ),
		)
	);
	$code = is_wp_error( $answer ) ? 0 : wp_remote_retrieve_response_code( $answer );
	if ( $code >= 200 && $code < 300 ) {
		do_action( 'wp_mail_succeeded', $atts ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WordPress's own action.
		return true;
	}
	$why = $code ? 'Mail API answered ' . $code . ' ' . substr( wp_remote_retrieve_body( $answer ), 0, 200 ) : $answer->get_error_message();
	error_log( 'Shepherd Platform mail: ' . $why ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	do_action( 'wp_mail_failed', new WP_Error( 'wp_mail_failed', $why, $atts ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WordPress's own action.
	return false;
}
