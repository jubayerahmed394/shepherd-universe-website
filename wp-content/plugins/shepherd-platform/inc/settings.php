<?php
/**
 * Owner settings, launch checklist and dashboard widget.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Read one setting. */
function su_setting( $key, $default = '' ) {
	$all = get_option( 'su_settings', array() );
	return isset( $all[ $key ] ) && '' !== $all[ $key ] ? $all[ $key ] : $default;
}

/** Field definitions: section => fields (key => label, type, help). */
function sup_fields() {
	return array(
		'Contact & social'      => array(
			'contact_email'    => array( 'Email that receives form messages', 'email', 'Empty = the site administrator email.' ),
			'public_email'     => array( 'Email shown to visitors', 'email', 'Shown in the footer. Empty = not shown. The Contact, Privacy and Terms pages have their own text.' ),
			'social_facebook'  => array( 'Facebook URL', 'url', 'Your main page. All Facebook buttons open it.' ),
			'fb_group_1_name'  => array( 'Facebook group 1: name', 'text', 'Empty = ShepherdUniverse Meg.com' ),
			'fb_group_1_url'   => array( 'Facebook group 1: link', 'url', 'Paste the group address. Until then, The Shepherd Club page says “Link coming soon”.' ),
			'fb_group_2_name'  => array( 'Facebook group 2: name', 'text', 'Empty = ShepherdUniverse' ),
			'fb_group_2_url'   => array( 'Facebook group 2: link', 'url', '' ),
			'social_instagram' => array( 'Instagram URL', 'url', '' ),
			'social_youtube'   => array( 'YouTube URL', 'url', '' ),
			'social_tiktok'    => array( 'TikTok URL', 'url', '' ),
			'social_pinterest' => array( 'Pinterest URL', 'url', '' ),
		),
		'Email platform'        => array(
			'mail_provider' => array( 'Send new subscribers to', 'select', 'Sign-ups are always saved on this site too, so nothing is lost before you connect one.', array( '' => 'Not connected (save here only)', 'mailerlite' => 'MailerLite', 'kit' => 'Kit' ) ),
			'mail_api_key'  => array( 'API key', 'secret', 'MailerLite: Integrations → API. Kit: Settings → Developer → V4 key.' ),
			'mail_list_id'  => array( 'MailerLite group ID or Kit form ID', 'text', 'MailerLite: used when a list below is empty. Kit: leave all of these empty. Sign-ups are tagged instead, and a Kit form would also send its own “confirm your subscription” email.' ),
			'mail_list_free-guide' => array( 'List ID: free guide', 'text', '' ),
			'mail_list_reset'      => array( 'List ID: 30-Day Reset', 'text', '' ),
			'mail_list_quiz'       => array( 'List ID: quiz', 'text', '' ),
			'mail_list_guide-waitlist' => array( 'List ID: guide bundle waitlist', 'text', '' ),
			'mail_list_shop-waitlist'  => array( 'List ID: shop launch', 'text', '' ),
		),
		'Free downloads'        => array(
			'file_free-guide' => array( 'Free guide PDF URL', 'url', 'Copy the file URL from the Media Library.' ),
			'file_reset'      => array( '30-Day Reset calendar PDF URL', 'url', '' ),
			'file_media_kit'  => array( 'Media kit PDF URL', 'url', 'For the Advertise page. Upload the PDF to the Media Library and paste its URL here: a download button appears. Empty = visitors ask for it with a form.' ),
		),
		'Guide bundle and gear store' => array(
			'guide_price'      => array( 'Bundle price', 'text', 'Must match the price in your shop. For example $27' ),
			'guide_price_note' => array( 'Price note', 'text', 'Optional. For example: Launch price until February 2' ),
			'guide_url'        => array( 'Bundle product page', 'url', 'Paste the Gumroad product address when the bundle is ready to sell. The site checks it every hour and shows the buy button only while customers can open it. Empty = not on sale, visitors join the waitlist.' ),
			'guide_checkout'   => array( 'Direct checkout link', 'url', 'Optional. Empty = the buy button opens the product page.' ),
			'store_url'        => array( 'ShepherdGear store', 'url', 'Checked every hour too. While the store is closed, visitors are sent to the gear guides.' ),
		),
		'Affiliate programs'    => array(
			'amazon_us' => array( 'Amazon.com tracking ID', 'text', 'Added automatically to every /go/ link that points to amazon.com.' ),
			'amazon_uk' => array( 'Amazon.co.uk tracking ID', 'text', '' ),
			'amazon_ca' => array( 'Amazon.ca tracking ID', 'text', '' ),
			'amazon_au' => array( 'Amazon.com.au tracking ID', 'text', '' ),
		),
		'Ads: what an empty placement shows' => array_combine(
			array_map( static fn( $k ) => 'house_' . $k, array_keys( sup_ad_slots() ) ),
			array_map( static fn( $k, $name ) => array( $name, 'select', 'billboard' === $k ? 'Used only while no paid ad is running. To run one, go to Shepherd Universe → Ads → Add ad.' : '', array_merge( array( sup_house_default( $k ) => '' ), sup_house_choices() ) ), array_keys( sup_ad_slots() ), sup_ad_slots() )
		),
		'Analytics (loads only after cookie consent)' => array(
			'ga4_id'     => array( 'Google Analytics 4 ID', 'text', 'Starts with G-' ),
			'meta_pixel' => array( 'Meta Pixel ID', 'text', 'Numbers only' ),
		),
		'Store'                 => array(
			'checkout_enabled' => array( 'Allow customers to buy on this site: own products, downloads, courses and Club passes', 'checkbox', 'Leave off until a payment provider has approved your account and is set up under WooCommerce → Settings → Payments. While off, own products show “Coming soon”; affiliate links and the guide bundle still work.' ),
		),
	);
}

add_action(
	'admin_menu',
	static function () {
		add_menu_page( 'Shepherd Universe', 'Shepherd Universe', 'manage_options', 'su-home', 'sup_home_page', 'dashicons-pets', 3 );
		add_submenu_page( 'su-home', 'Overview', 'Overview', 'manage_options', 'su-home', 'sup_home_page', 0 );
		add_submenu_page( 'su-home', 'Settings', 'Settings', 'manage_options', 'su-settings', 'sup_settings_page', 99 );
	}
);

add_action(
	'admin_init',
	static function () {
		register_setting( 'su_settings', 'su_settings', array( 'type' => 'array', 'sanitize_callback' => 'sup_sanitize', 'autoload' => true ) );
	}
);

/** Sanitize settings; an empty secret keeps the saved one. */
function sup_sanitize( $input ) {
	$old = get_option( 'su_settings', array() );
	$out = is_array( $old ) ? $old : array();
	foreach ( sup_fields() as $fields ) {
		foreach ( $fields as $key => $f ) {
			$raw = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';
			switch ( $f[1] ) {
				case 'email':
					$out[ $key ] = sanitize_email( $raw );
					break;
				case 'url':
					$out[ $key ] = esc_url_raw( $raw, array( 'https', 'http' ) );
					break;
				case 'checkbox':
					$out[ $key ] = $raw ? '1' : '';
					break;
				case 'select':
					$out[ $key ] = isset( $f[3][ $raw ] ) ? $raw : '';
					break;
				case 'secret':
					if ( '' !== $raw ) {
						$out[ $key ] = sanitize_text_field( $raw );
					}
					if ( ! empty( $input[ $key . '_clear' ] ) ) {
						$out[ $key ] = '';
					}
					break;
				default:
					$out[ $key ] = sanitize_text_field( $raw );
			}
		}
	}
	return $out;
}

/** Settings screen. */
function sup_settings_page() {
	echo '<div class="wrap"><h1>Shepherd Universe settings</h1><form method="post" action="options.php">';
	settings_errors();
	settings_fields( 'su_settings' );
	foreach ( sup_fields() as $title => $fields ) {
		echo '<h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $fields as $key => $f ) {
			$id   = 'su-' . $key;
			$name = 'su_settings[' . $key . ']';
			$val  = su_setting( $key );
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
			if ( 'select' === $f[1] ) {
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( $f[3] as $k => $label ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $val, $k, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
			} elseif ( 'checkbox' === $f[1] ) {
				echo '<input type="checkbox" value="1" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . checked( $val, '1', false ) . '>';
			} elseif ( 'secret' === $f[1] ) {
				echo '<input type="password" class="regular-text" autocomplete="new-password" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" placeholder="' . ( $val ? 'Saved. Type a new key to replace it' : '' ) . '">';
				if ( $val ) {
					echo ' <label><input type="checkbox" value="1" name="su_settings[' . esc_attr( $key ) . '_clear]"> Remove</label>';
				}
			} else {
				echo '<input type="' . esc_attr( $f[1] ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
			}
			if ( $f[2] ) {
				echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}

/** Launch checklist: label, done?, link. */
function sup_checklist() {
	$set  = admin_url( 'admin.php?page=su-settings' );
	$host = get_option( 'hostinger_tools', array() );
	return array(
		array( 'Free guide PDF is linked', (bool) su_setting( 'file_free-guide' ), $set ),
		array( 'Reset calendar PDF is linked', (bool) su_setting( 'file_reset' ), $set ),
		array( 'Email platform connected', su_setting( 'mail_provider' ) && su_setting( 'mail_api_key' ), $set ),
		array( 'Guide bundle is on sale (Gumroad product link pasted)', su_guide_live(), $set ),
		array( 'ShepherdGear store is open to customers', su_link_live( su_setting( 'store_url', SUP_STORE ) ), $set ),
		array( 'Amazon tracking ID added', (bool) su_setting( 'amazon_us' ), $set ),
		array( 'Google Analytics 4 connected', (bool) su_setting( 'ga4_id' ), $set ),
		array( 'Search engines allowed', '1' === (string) get_option( 'blog_public' ), admin_url( 'options-reading.php' ) ),
		array( 'Maintenance mode switched off (only when you are ready to go public)', empty( $host['maintenance_mode'] ), admin_url( 'admin.php?page=hostinger-tools' ) ),
	);
}

/** The six income streams: name, status, next step, admin page. */
function sup_revenue() {
	$links = array( 0, 0, 0 );
	foreach ( get_posts( array( 'post_type' => 'su_link', 'post_status' => 'publish', 'posts_per_page' => 500, 'meta_key' => '_su_base', 'meta_value' => 'go' ) ) as $l ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		++$links[ get_post_meta( $l->ID, '_su_target', true ) ? 0 : 1 ];
		$links[2] += sup_month_clicks( $l->ID );
	}
	$ads = array_count_values( array_map( 'sup_ad_state', get_posts( array( 'post_type' => 'su_ad', 'post_status' => 'any', 'posts_per_page' => 200, 'fields' => 'ids' ) ) ) );
	$pay = sup_checkout_on() ? 'Checkout is on' : 'Checkout is off';
	$courses = count( get_posts( array( 'post_type' => 'su_course', 'post_parent' => 0, 'posts_per_page' => 100, 'fields' => 'ids' ) ) );
	$members = count( get_users( array( 'fields' => 'ID', 'meta_key' => '_su_member_until', 'meta_compare' => '>=', 'meta_value' => wp_date( 'Y-m-d' ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return array(
		array( 'Magazine: ads and sponsored stories', (int) ( $ads['live'] ?? 0 ) . ' ads running', 'Requests arrive under Messages. Approve one, then add it under Ads.', 'edit.php?post_type=su_ad' ),
		array( 'Academy: guides and courses', $courses . ' courses published. The guide bundle is ' . ( su_guide_live() ? 'on sale' : 'not on sale yet' ), su_guide_live() ? 'Add the next course.' : 'Gumroad: confirm the Bangladesh payout settings, then paste the product link under Settings.', 'edit.php?post_type=su_course' ),
		array( 'Affiliate links', $links[0] . ' links work, ' . $links[2] . ' clicks this month', $links[1] ? $links[1] . ' links are waiting for a partner address.' : 'Check your picks once a month.', 'edit.php?post_type=su_link' ),
		array( 'Online store', $pay, sup_checkout_on() ? 'Watch your orders.' : 'A payment provider that accepts your account, then Settings → Store.', 'edit.php?post_type=product' ),
		array( 'Shepherd Club', $members . ' members. ' . ( sup_club_open() ? 'On sale' : 'Waitlist open' ), sup_club_open() ? 'Publish something for members.' : 'Set a price on the two draft passes under Products, and switch checkout on.', 'users.php' ),
		array( 'Brand partnerships', 'Forms and media kit page are live', su_setting( 'file_media_kit' ) ? 'Reply to requests within a few days.' : 'Upload the media kit PDF under Settings.', 'edit.php?post_type=su_message' ),
	);
}

/** Overview screen. */
function sup_home_page() {
	$count = static function ( $type ) {
		$c = (array) wp_count_posts( $type );
		return (int) ( $c['private'] ?? 0 ) + (int) ( $c['publish'] ?? 0 );
	};
	$links = array(
		'Write an article'           => 'post-new.php',
		'Edit pages'                 => 'edit.php?post_type=page',
		'Homepage & brand text'      => 'customize.php?autofocus[panel]=sue_panel',
		'Menus'                      => 'nav-menus.php',
		'Reels'                      => 'edit.php?post_type=su_reel',
		'Breed profiles'             => 'edit.php?post_type=su_breed',
		'Ads'                        => 'edit.php?post_type=su_ad',
		'Affiliate & campaign links' => 'edit.php?post_type=su_link',
		'Products'                   => 'edit.php?post_type=product',
		'Academy courses'            => 'edit.php?post_type=su_course',
		'Club members'               => 'users.php',
		'Orders'                     => 'admin.php?page=wc-orders',
	);
	echo '<div class="wrap"><h1>Shepherd Universe</h1>';
	echo '<p style="font-size:15px">Subscribers: <a href="edit.php?post_type=su_lead"><strong>' . esc_html( number_format_i18n( $count( 'su_lead' ) ) ) . '</strong></a> &nbsp; Messages: <a href="edit.php?post_type=su_message"><strong>' . esc_html( number_format_i18n( $count( 'su_message' ) ) ) . '</strong></a></p>';
	echo '<h2>Everyday tasks</h2><p>';
	foreach ( $links as $label => $href ) {
		echo '<a class="button" style="margin:0 6px 6px 0" href="' . esc_url( admin_url( $href ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</p><h2>How the site earns</h2><table class="widefat striped" style="max-width:960px"><thead><tr><th>Income</th><th>Status</th><th>What it needs next</th></tr></thead><tbody>';
	foreach ( sup_revenue() as $r ) {
		echo '<tr><td><a href="' . esc_url( admin_url( $r[3] ) ) . '"><strong>' . esc_html( $r[0] ) . '</strong></a></td><td>' . esc_html( $r[1] ) . '</td><td>' . esc_html( $r[2] ) . '</td></tr>';
	}
	echo '</tbody></table><h2>Launch checklist</h2><table class="widefat striped" style="max-width:760px"><tbody>';
	foreach ( sup_checklist() as $row ) {
		echo '<tr><td style="width:90px"><strong style="color:' . ( $row[1] ? '#1a7f37' : '#9a5b00' ) . '">' . ( $row[1] ? 'Done' : 'To do' ) . '</strong></td><td><a href="' . esc_url( $row[2] ) . '">' . esc_html( $row[0] ) . '</a></td></tr>';
	}
	echo '</tbody></table></div>';
}
