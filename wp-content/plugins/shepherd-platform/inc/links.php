<?php
/**
 * Short links: /go/name/ for affiliate links, /fb/d02/ for campaign links with click counts.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Rewrite rules. */
function sup_link_rules() {
	add_rewrite_rule( '^(go|fb)/([^/]+)/?$', 'index.php?su_link_base=$matches[1]&su_link_slug=$matches[2]', 'top' );
}
add_action( 'init', 'sup_link_rules' );
add_filter(
	'query_vars',
	static function ( $vars ) {
		array_push( $vars, 'su_link_base', 'su_link_slug' );
		return $vars;
	}
);

/** Find a link post by base and slug. */
function sup_find_link( $base, $slug ) {
	$found = get_posts( array( 'post_type' => 'su_link', 'post_status' => 'publish', 'name' => sanitize_title( $slug ), 'posts_per_page' => 1, 'meta_key' => '_su_base', 'meta_value' => $base ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $found[0] ?? null;
}

/** Extra shops for one product. A link named “slow-feeder-chewy” adds a Chewy button beside the “slow-feeder” one. */
function sup_shops() {
	return array( 'chewy' => 'Chewy', 'petco' => 'Petco', 'petsmart' => 'PetSmart', 'walmart' => 'Walmart', 'amazon-uk' => 'Amazon UK', 'amazon-ca' => 'Amazon Canada', 'amazon-au' => 'Amazon Australia' );
}

/** Buttons for the extra shops that have an address. */
function sup_shop_buttons( $slug ) {
	$names = array();
	foreach ( sup_shops() as $key => $label ) {
		$names[ sanitize_title( $slug ) . '-' . $key ] = $label;
	}
	$html = array();
	foreach ( get_posts( array( 'post_type' => 'su_link', 'post_status' => 'publish', 'post_name__in' => array_keys( $names ), 'posts_per_page' => 20 ) ) as $l ) {
		if ( 'go' === get_post_meta( $l->ID, '_su_base', true ) && get_post_meta( $l->ID, '_su_target', true ) ) {
			$html[ $l->post_name ] = '<a class="btn btn--sm btn--line" rel="sponsored nofollow" href="' . esc_url( home_url( '/go/' . $l->post_name . '/' ) ) . '">' . esc_html( 'View on ' . $names[ $l->post_name ] ) . '</a>';
		}
	}
	return $html ? ' <span class="more-shops">' . implode( ' ', array_filter( array_map( static fn( $n ) => $html[ $n ] ?? '', array_keys( $names ) ) ) ) . '</span>' : '';
}

/** The same extra buttons on the product page in the shop. */
add_action(
	'woocommerce_single_product_summary',
	static function () {
		global $product;
		if ( $product && $product->is_type( 'external' ) && preg_match( '~/go/([^/]+)~', (string) $product->get_product_url(), $m ) ) {
			echo sup_shop_buttons( $m[1] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		}
	},
	32
);

/** Which program a link belongs to, from its address. */
function sup_link_program( $target ) {
	$host = preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( $target, PHP_URL_HOST ) ) );
	if ( ! $host ) {
		return 'No address yet';
	}
	return array( 'amazon.com' => 'Amazon US', 'amazon.co.uk' => 'Amazon UK', 'amazon.ca' => 'Amazon Canada', 'amazon.com.au' => 'Amazon Australia', wp_parse_url( home_url(), PHP_URL_HOST ) => 'Own page' )[ $host ] ?? $host;
}

/** Clicks per month, newest twelve kept. */
function sup_month_clicks( $id, $month = '' ) {
	$all = get_post_meta( $id, '_su_clicks_month', true );
	return (int) ( ( is_array( $all ) ? $all : array() )[ $month ?: wp_date( 'Y-m' ) ] ?? 0 );
}

/** Add the right Amazon tracking ID to Amazon links. */
function sup_tag_url( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$map  = array( 'amazon.com' => 'amazon_us', 'amazon.co.uk' => 'amazon_uk', 'amazon.ca' => 'amazon_ca', 'amazon.com.au' => 'amazon_au' );
	foreach ( $map as $domain => $key ) {
		if ( ( $host === $domain || 'www.' . $domain === $host ) && su_setting( $key ) ) {
			return add_query_arg( 'tag', rawurlencode( su_setting( $key ) ), $url );
		}
	}
	return $url;
}

add_action(
	'template_redirect',
	static function () {
		$slug = get_query_var( 'su_link_slug' );
		if ( ! $slug ) {
			return;
		}
		$link   = sup_find_link( get_query_var( 'su_link_base' ), $slug );
		$target = $link ? get_post_meta( $link->ID, '_su_target', true ) : '';
		if ( ! $target ) {
			$GLOBALS['wp_query']->set_404();
			status_header( 404 );
			return;
		}
		$agent = sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) );
		if ( $agent && ! preg_match( '/bot|crawl|spider|facebookexternalhit|preview/i', $agent ) ) {
			update_post_meta( $link->ID, '_su_clicks', (int) get_post_meta( $link->ID, '_su_clicks', true ) + 1 );
			$months = get_post_meta( $link->ID, '_su_clicks_month', true );
			$months = is_array( $months ) ? $months : array();
			$months[ wp_date( 'Y-m' ) ] = ( $months[ wp_date( 'Y-m' ) ] ?? 0 ) + 1;
			krsort( $months );
			update_post_meta( $link->ID, '_su_clicks_month', array_slice( $months, 0, 12, true ) );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		wp_redirect( sup_tag_url( $target ), 302, 'Shepherd Universe' ); // phpcs:ignore WordPress.Security.SafeRedirect -- targets are set by administrators.
		exit;
	},
	1
);

add_filter(
	'robots_txt',
	static function ( $txt ) {
		return $txt . "\nUser-agent: *\nDisallow: /go/\n";
	},
	20
);

add_action(
	'add_meta_boxes_su_link',
	static function () {
		add_meta_box(
			'su_link',
			'Link details',
			static function ( $post ) {
				wp_nonce_field( 'sup_link', 'sup_link_nonce' );
				$base = get_post_meta( $post->ID, '_su_base', true ) ?: 'go';
				echo '<p><strong>Your short address:</strong> ' . ( $post->post_name ? '<code>' . esc_html( home_url( '/' . $base . '/' . $post->post_name . '/' ) ) . '</code>' : 'shown after saving' ) . '</p>';
				echo '<p><label><strong>Type</strong><br><select name="su_base"><option value="go"' . selected( $base, 'go', false ) . '>Affiliate link (/go/)</option><option value="fb"' . selected( $base, 'fb', false ) . '>Campaign link (/fb/)</option></select></label></p>';
				echo '<p><label><strong>Short name</strong> (letters, numbers, dashes)<br><input class="regular-text" name="su_slug" value="' . esc_attr( $post->post_name ) . '"></label></p>';
				echo '<p><label><strong>Goes to (full URL)</strong><br><input class="widefat" type="url" name="su_target" value="' . esc_attr( get_post_meta( $post->ID, '_su_target', true ) ) . '"></label></p>';
				echo '<p>Clicks: ' . (int) get_post_meta( $post->ID, '_su_clicks', true ) . ' in total, ' . sup_month_clicks( $post->ID ) . ' this month</p>';
				echo '<p class="description">To add a second shop to a product, add a link whose short name ends in the shop, for example <code>slow-feeder-chewy</code>. Endings that work: ' . esc_html( implode( ', ', array_keys( sup_shops() ) ) ) . '. The button appears by itself.</p>';
			},
			'su_link',
			'normal',
			'high'
		);
	}
);
add_action(
	'save_post_su_link',
	static function ( $post_id ) {
		if ( ! isset( $_POST['sup_link_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sup_link_nonce'] ), 'sup_link' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		update_post_meta( $post_id, '_su_base', 'fb' === ( $_POST['su_base'] ?? '' ) ? 'fb' : 'go' );
		update_post_meta( $post_id, '_su_target', esc_url_raw( wp_unslash( $_POST['su_target'] ?? '' ), array( 'https', 'http' ) ) );
		$slug = sanitize_title( wp_unslash( $_POST['su_slug'] ?? '' ) );
		if ( $slug && get_post_field( 'post_name', $post_id ) !== $slug ) {
			$nonce = $_POST['sup_link_nonce'];
			unset( $_POST['sup_link_nonce'] ); // Prevents this callback from running again.
			wp_update_post( array( 'ID' => $post_id, 'post_name' => $slug ) );
			$_POST['sup_link_nonce'] = $nonce;
		}
		do_action( 'litespeed_purge_all' ); // Pages show different buttons once a partner link has an address.
	}
);
add_filter(
	'manage_su_link_posts_columns',
	static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Name', 'short' => 'Short address', 'program' => 'Program', 'target' => 'Goes to', 'month' => 'Clicks this month', 'before' => 'Last month', 'clicks' => 'All clicks' )
);
add_action(
	'manage_su_link_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'short' === $col ) {
			echo '<code>/' . esc_html( get_post_meta( $id, '_su_base', true ) . '/' . get_post_field( 'post_name', $id ) ) . '/</code>';
		} elseif ( 'target' === $col ) {
			echo esc_html( wp_html_excerpt( get_post_meta( $id, '_su_target', true ), 80, '…' ) );
		} elseif ( 'program' === $col ) {
			echo esc_html( sup_link_program( get_post_meta( $id, '_su_target', true ) ) );
		} elseif ( 'month' === $col ) {
			echo (int) sup_month_clicks( $id );
		} elseif ( 'before' === $col ) {
			echo (int) sup_month_clicks( $id, gmdate( 'Y-m', strtotime( wp_date( 'Y-m-01' ) . ' -1 day' ) ) );
		} elseif ( 'clicks' === $col ) {
			echo (int) get_post_meta( $id, '_su_clicks', true );
		}
	},
	10,
	2
);
