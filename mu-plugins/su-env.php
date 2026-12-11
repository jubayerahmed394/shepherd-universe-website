<?php
/**
 * Plugin Name: Shepherd Universe — Environment Guards
 * Description: Safety rules for non-production environments. Local: outgoing email is never sent (it is logged instead) and search engines are discouraged.
 *
 * @package ShepherdCore
 */

defined( 'ABSPATH' ) || exit;

if ( 'production' !== wp_get_environment_type() ) {
	// Never let a local or staging site email real people.
	add_filter(
		'pre_wp_mail',
		static function ( $null, $atts ) {
			$to = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : (string) $atts['to'];
			error_log( sprintf( '[su-env] Email suppressed (%s): to=%s subject=%s', wp_get_environment_type(), $to, $atts['subject'] ?? '' ) );
			do_action( 'su_env_mail_suppressed', $atts );
			return true; // Report success so flows continue; nothing is sent.
		},
		10,
		2
	);

	// Keep non-production sites out of search engines.
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
}
