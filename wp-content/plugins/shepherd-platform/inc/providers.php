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
	$tag = 'synced' === $status ? sup_kit_tag( $lead, $headers ) : 0;
	if ( $tag ) {
		$status = sup_api_post( 'https://api.kit.com/v4/tags/' . $tag . '/subscribers', $headers, array( 'email_address' => $email ) );
	} elseif ( null === $tag ) {
		$status = 'error: tag';
	}
	return $status;
}

/** Kit tag for each sign-up form. The 30-Day Reset emails go to people with that tag. */
function sup_kit_tags() {
	return array(
		'letter'         => 'Weekly email',
		'free-guide'     => 'Free guide',
		'reset'          => '30-Day Reset',
		'quiz'           => 'Quiz',
		'guide-waitlist' => 'Guide bundle waitlist',
		'shop-waitlist'  => 'Shop waitlist',
		'academy-waitlist'    => 'Academy waitlist',
		'membership-waitlist' => 'Club waitlist',
	);
}

/**
 * Kit tag ID for a form. Kit returns the existing tag when the name is already there.
 *
 * @return int|null 0 when the form has no tag, null when Kit could not be reached.
 */
function sup_kit_tag( $lead, $headers ) {
	$name = sup_kit_tags()[ $lead ] ?? '';
	if ( ! $name ) {
		return 0;
	}
	$account = md5( $headers['X-Kit-Api-Key'] );
	$saved   = get_option( 'su_kit_tags', array() );
	$ids     = ( $saved['account'] ?? '' ) === $account ? $saved['ids'] : array();
	if ( empty( $ids[ $lead ] ) ) {
		$res = wp_remote_post( 'https://api.kit.com/v4/tags', array( 'timeout' => 8, 'headers' => $headers + array( 'Content-Type' => 'application/json' ), 'body' => wp_json_encode( array( 'name' => $name ) ) ) );
		$id  = is_wp_error( $res ) ? 0 : (int) ( json_decode( wp_remote_retrieve_body( $res ), true )['tag']['id'] ?? 0 );
		if ( ! $id ) {
			return null;
		}
		$ids[ $lead ] = $id;
		update_option( 'su_kit_tags', array( 'account' => $account, 'ids' => $ids ), false );
	}
	return (int) $ids[ $lead ];
}

/** Every hour: send sign-ups that have not reached the email platform yet. Gives up after 48 tries (two days). */
function sup_retry_leads() {
	if ( ! su_setting( 'mail_provider' ) || ! su_setting( 'mail_api_key' ) ) {
		return;
	}
	$leads = get_posts(
		array(
			'post_type'      => 'su_lead',
			'post_status'    => 'private',
			'posts_per_page' => 10,
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => 'platform', 'value' => 'synced', 'compare' => '!=' ),
				array(
					'relation' => 'OR',
					array( 'key' => 'platform_tries', 'compare' => 'NOT EXISTS' ),
					array( 'key' => 'platform_tries', 'value' => 48, 'compare' => '<', 'type' => 'NUMERIC' ),
				),
			),
		)
	);
	foreach ( $leads as $lead ) {
		$status = 'synced';
		foreach ( array_filter( explode( ', ', (string) get_post_meta( $lead->ID, 'lists', true ) ) ) as $list ) {
			$one    = sup_sync_subscriber( $lead->post_title, (string) get_post_meta( $lead->ID, 'name', true ), $list );
			$status = 'synced' === $one ? $status : $one;
		}
		update_post_meta( $lead->ID, 'platform', $status );
		update_post_meta( $lead->ID, 'platform_tries', 1 + (int) get_post_meta( $lead->ID, 'platform_tries', true ) );
	}
}
add_action( 'su_check_links', 'sup_retry_leads' );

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

/** Links between our own articles don't need a notice to moderate. */
add_action(
	'pre_ping',
	static function ( &$links ) {
		foreach ( $links as $i => $link ) {
			if ( str_starts_with( $link, home_url() ) ) {
				unset( $links[ $i ] );
			}
		}
	}
);
