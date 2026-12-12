<?php
/**
 * E2E ONLY: Kit stand-in for the browser suite. Never ship this file.
 *
 * tests/e2e/run.mjs copies it into wp-content/mu-plugins/ for one run and
 * deletes it afterwards (the copy is gitignored). It is inert unless BOTH:
 *  - the environment is 'local', and
 *  - the option su_e2e_kit is set (the suite sets and deletes it).
 * When active it connects the newsletter to a fake Kit form (1234567) and
 * answers every request to *.kit.com itself, so no request ever leaves the
 * machine. Requests are logged to the option su_e2e_kit_log for assertions.
 * Reply mode comes from su_e2e_kit['reply']: success | failed | 500 | network.
 */

defined( 'ABSPATH' ) || exit;

if ( 'local' !== wp_get_environment_type() || ! is_array( get_option( 'su_e2e_kit' ) ) ) {
	return;
}

add_filter( 'shepherd_core_kit_form_id', static fn( $id, $list ) => 'newsletter' === $list ? '1234567' : $id, 10, 2 );
add_filter( 'shepherd_core_kit_live', '__return_true' );

add_filter(
	'pre_http_request',
	static function ( $pre, $args, $url ) {
		$host = (string) wp_parse_url( $url, PHP_URL_HOST );
		if ( 'kit.com' !== $host && ! str_ends_with( $host, '.kit.com' ) && ! str_ends_with( $host, 'convertkit.com' ) ) {
			return $pre;
		}
		$log   = (array) get_option( 'su_e2e_kit_log', array() );
		$log[] = array( 'url' => $url, 'method' => $args['method'] ?? '', 'body' => $args['body'] ?? null );
		update_option( 'su_e2e_kit_log', $log, false );
		$cfg  = (array) get_option( 'su_e2e_kit', array() );
		$resp = static fn( int $code, string $body ) => array( 'headers' => array(), 'cookies' => array(), 'response' => array( 'code' => $code, 'message' => '' ), 'body' => $body );
		switch ( $cfg['reply'] ?? 'success' ) {
			case 'failed':
				return $resp( 200, '{"status":"failed","error":"stand-in"}' );
			case '500':
				return $resp( 500, 'stand-in server error' );
			case 'network':
				return new WP_Error( 'http_request_failed', 'stand-in network error' );
			default:
				return $resp( 200, '{"status":"success"}' );
		}
	},
	10,
	3
);
