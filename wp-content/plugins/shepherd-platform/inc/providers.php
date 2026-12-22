<?php
/**
 * Email platform connections: MailerLite and Kit.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send a subscriber to the connected platform.
 *
 * @return string "synced", "not connected" or an error description.
 */
function sup_sync_subscriber( $email, $name, $lead ) {
	$provider = su_setting( 'mail_provider' );
	$key      = su_setting( 'mail_api_key' );
	$list     = su_setting( 'mail_list_' . $lead, su_setting( 'mail_list_id' ) );
	if ( ! $provider || ! $key ) {
		return 'not connected';
	}
	if ( 'mailerlite' === $provider ) {
		$body = array( 'email' => $email );
		if ( $name ) {
			$body['fields'] = array( 'name' => $name );
		}
		if ( $list ) {
			$body['groups'] = array( $list );
		}
		return sup_api_post( 'https://connect.mailerlite.com/api/subscribers', array( 'Authorization' => 'Bearer ' . $key ), $body );
	}
	$headers = array( 'X-Kit-Api-Key' => $key );
	$status  = sup_api_post( 'https://api.kit.com/v4/subscribers', $headers, array_filter( array( 'email_address' => $email, 'first_name' => $name ) ) );
	if ( 'synced' === $status && $list ) {
		$status = sup_api_post( 'https://api.kit.com/v4/forms/' . rawurlencode( $list ) . '/subscribers', $headers, array( 'email_address' => $email ) );
	}
	return $status;
}

/** POST JSON and summarise the result. */
function sup_api_post( $url, $headers, $body ) {
	$res = wp_remote_post(
		$url,
		array(
			'timeout' => 8,
			'headers' => $headers + array( 'Content-Type' => 'application/json', 'Accept' => 'application/json' ),
			'body'    => wp_json_encode( $body ),
		)
	);
	if ( is_wp_error( $res ) ) {
		return 'error: ' . $res->get_error_code();
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	return $code >= 200 && $code < 300 ? 'synced' : 'error: HTTP ' . $code;
}
