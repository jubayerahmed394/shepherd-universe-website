<?php
/**
 * Sends the site's emails through a real mailbox on the domain, so that they are signed and
 * reach the inbox. The login lives in wp-config.php (SU_SMTP_USER, SU_SMTP_PASS), never in
 * the code or the database. Without it, WordPress sends the ordinary way.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Is a mailbox set up in wp-config.php? */
function sup_smtp_ready() {
	return defined( 'SU_SMTP_USER' ) && defined( 'SU_SMTP_PASS' ) && SU_SMTP_USER && SU_SMTP_PASS;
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
}
