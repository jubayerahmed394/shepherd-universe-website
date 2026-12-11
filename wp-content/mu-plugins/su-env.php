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

/*
 * Local only: let WordPress use the machine's outbound HTTPS proxy and CA bundle
 * (standard HTTPS_PROXY / SSL_CERT_FILE variables). WordPress ignores these by
 * default because it ships its own certificates and reads proxy constants instead.
 * Never active on staging or production, where hosting provides direct access.
 */
if ( 'local' === wp_get_environment_type() ) {
	$su_proxy = getenv( 'HTTPS_PROXY' ) ?: getenv( 'https_proxy' );
	if ( $su_proxy && ! defined( 'WP_PROXY_HOST' ) ) {
		$su_parts = wp_parse_url( $su_proxy );
		if ( ! empty( $su_parts['host'] ) ) {
			define( 'WP_PROXY_HOST', $su_parts['host'] );
			define( 'WP_PROXY_PORT', (string) ( $su_parts['port'] ?? 80 ) );
			define( 'WP_PROXY_BYPASS_HOSTS', 'localhost, 127.0.0.1' );
		}
	}
	// WordPress.org answers HTTP 434 when the User-Agent names a localhost site URL.
	add_filter(
		'http_headers_useragent',
		static fn() => 'WordPress/' . get_bloginfo( 'version' )
	);

	$su_ca = getenv( 'SSL_CERT_FILE' ) ?: getenv( 'CURL_CA_BUNDLE' );
	if ( $su_ca && is_readable( $su_ca ) ) {
		add_filter(
			'http_request_args',
			static function ( $args ) use ( $su_ca ) {
				$args['sslcertificates'] = $su_ca;
				return $args;
			}
		);
	}
}
