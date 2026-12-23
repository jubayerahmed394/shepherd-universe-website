<?php
/**
 * Sponsored placements: three labeled slots, booking requests and click counts.
 *
 * An ad shows only while it is published, inside its dates and complete. An empty slot shows
 * one of our own promos, or nothing, as chosen in Settings. No outside ad code is loaded.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Slots: key => name. */
function sup_ad_slots() {
	return array(
		'billboard' => 'Homepage billboard',
		'feed'      => 'Homepage sponsored card',
		'article'   => 'Article card',
	);
}

/** Labels a paid ad may carry. */
function sup_ad_labels() {
	return array( 'Sponsored', 'Partner' );
}

add_action(
	'init',
	static function () {
		$caps = array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts', 'create_posts' ), 'manage_options' );
		register_post_type(
			'su_ad',
			array(
				'labels'       => array( 'name' => 'Ads', 'singular_name' => 'Ad', 'add_new_item' => 'Add ad', 'edit_item' => 'Edit ad', 'featured_image' => 'Ad image (3:2, at least 1200 × 800)' ),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'su-home',
				'map_meta_cap' => false,
				'capabilities' => $caps,
				'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
			)
		);
		add_rewrite_rule( '^visit/(\d+)/?$', 'index.php?su_visit=$matches[1]', 'top' );
	}
);
add_filter( 'query_vars', static fn( $v ) => array_merge( $v, array( 'su_visit' ) ) );
add_filter( 'robots_txt', static fn( $txt ) => $txt . "Disallow: /visit/\n", 21 );

/** All details of an ad. */
function sup_ad( $id ) {
	$ad = array( 'id' => (int) $id );
	foreach ( array( 'slot', 'label', 'headline', 'text', 'button', 'url', 'start', 'end' ) as $k ) {
		$ad[ $k ] = (string) get_post_meta( $id, '_su_ad_' . $k, true );
	}
	return $ad;
}

/** Why an ad is or isn’t showing: live, draft, incomplete, scheduled or ended. */
function sup_ad_state( $id ) {
	$ad    = sup_ad( $id );
	$today = current_time( 'Y-m-d' );
	if ( 'publish' !== get_post_status( $id ) ) {
		return 'draft';
	}
	if ( ! $ad['headline'] || ! $ad['url'] || ! isset( sup_ad_slots()[ $ad['slot'] ] ) ) {
		return 'incomplete';
	}
	if ( $ad['start'] && $today < $ad['start'] ) {
		return 'scheduled';
	}
	return $ad['end'] && $today > $ad['end'] ? 'ended' : 'live';
}

/** The ad that owns a slot today. With several, the lowest “Order” wins, then the oldest. */
function sup_ad_for( $slot ) {
	$ids = get_posts( array( 'post_type' => 'su_ad', 'post_status' => 'publish', 'posts_per_page' => 50, 'fields' => 'ids', 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ), 'meta_key' => '_su_ad_slot', 'meta_value' => $slot ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $ids as $id ) {
		if ( 'live' === sup_ad_state( $id ) ) {
			return $id;
		}
	}
	return 0;
}

/** Our own promos for empty slots. */
function sup_house_promos() {
	$img = get_theme_file_uri( 'assets/img/' );
	return array(
		'advertise' => array( 'headline' => 'Sponsor Shepherd Universe', 'text' => 'Your brand here: one clearly labeled place, in front of people who live with dogs.', 'button' => 'Become a sponsor', 'url' => home_url( '/advertise/' ), 'img' => $img . 'promo-advertise.jpg', 'size' => array( 1024, 683 ), 'art' => 'photo' ),
		'bundle'    => array( 'headline' => 'Two training plans, one bundle', 'text' => 'Land Shark to Best Friend and Calm on the Leash: step-by-step PDF guides for ' . su_setting( 'guide_price', '$27' ) . '.', 'button' => 'See what’s inside', 'url' => home_url( '/owners-guide/' ), 'img' => $img . 'promo-bundle.jpg', 'size' => array( 658, 542 ), 'art' => 'photo' ),
		'quiz'      => array( 'headline' => 'What kind of Shepherd do you have?', 'text' => 'Guardian, Velcro Dog, Athlete or Clown? Find out in 60 seconds.', 'button' => 'Take the quiz', 'url' => home_url( '/quiz/' ), 'img' => $img . 'dotw.jpg', 'size' => array( 640, 820 ), 'art' => 'photo' ),
	);
}

/** Markup shared by paid ads, house promos and the preview on /advertise/. */
function sup_spot_html( $slot, $d ) {
	$paid = ! empty( $d['paid'] );
	$tag  = empty( $d['url'] ) ? 'div' : 'a';
	$attr = 'a' === $tag ? ' href="' . esc_url( $d['url'] ) . '"' . ( $paid ? ' rel="sponsored nofollow noopener" target="_blank"' : '' ) : '';
	$html = '<aside class="spot spot--' . esc_attr( $slot ) . ( $paid ? '' : ' spot--house' ) . ( $d['media'] ? '' : ' spot--text' ) . '" aria-label="' . esc_attr( $d['label'] ) . '"><p class="spot__label">' . esc_html( $d['label'] ) . '</p>';
	$html .= '<' . $tag . ' class="spot__box"' . $attr . '>';
	$html .= $d['media'] ? '<span class="spot__media spot__media--' . esc_attr( $d['art'] ?? 'photo' ) . '">' . $d['media'] . '</span>' : '';
	$html .= '<span class="spot__body"><strong class="spot__title">' . esc_html( $d['headline'] ) . '</strong>' . ( $d['text'] ? '<span class="spot__text">' . esc_html( $d['text'] ) . '</span>' : '' ) . '<span class="btn btn--sm spot__btn">' . esc_html( $d['button'] ?: 'Learn more' ) . '</span>';
	return $html . ( $paid && 'a' === $tag ? '<span class="screen-reader-text">(opens in a new tab)</span>' : '' ) . '</span></' . $tag . '></aside>';
}

/** HTML for a slot: the paid ad, our own promo, or an empty string. */
function su_spot( $slot ) {
	$id = sup_ad_for( $slot );
	if ( $id ) {
		$ad = sup_ad( $id );
		return sup_spot_html( $slot, array( 'paid' => true, 'label' => in_array( $ad['label'], sup_ad_labels(), true ) ? $ad['label'] : 'Sponsored', 'url' => home_url( '/visit/' . $id . '/' ), 'media' => get_the_post_thumbnail( $id, 'billboard' === $slot ? 'large' : 'sue-card', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '', 'sizes' => '(max-width: 900px) 92vw, ' . ( 'billboard' === $slot ? '480px' : '320px' ) ) ) ) + $ad );
	}
	$promo = sup_house_promos()[ su_setting( 'house_' . $slot, array( 'billboard' => 'advertise', 'feed' => 'bundle', 'article' => 'advertise' )[ $slot ] ?? 'none' ) ] ?? null;
	if ( ! $promo ) {
		return '';
	}
	return sup_spot_html( $slot, array( 'label' => 'From Shepherd Universe', 'media' => '<img src="' . esc_url( $promo['img'] ) . '" alt="" loading="lazy" decoding="async" width="' . $promo['size'][0] . '" height="' . $promo['size'][1] . '">' ) + $promo );
}

/** [su_spot_preview]: what a booked billboard looks like. */
add_shortcode(
	'su_spot_preview',
	static fn() => sup_spot_html( 'billboard', array( 'paid' => true, 'label' => 'Sponsored', 'url' => '', 'headline' => 'Your headline, up to 60 characters', 'text' => 'One or two short sentences about your product, up to 140 characters.', 'button' => 'Your button', 'media' => '<span class="spot__ph">Your image<br>3:2, at least 1200 × 800 px</span>' ) )
);

/** Count the click, then send the visitor on. Only published, complete ads work. */
add_action(
	'template_redirect',
	static function () {
		$id = (int) get_query_var( 'su_visit' );
		if ( ! $id ) {
			return;
		}
		$ok = 'su_ad' === get_post_type( $id ) && in_array( sup_ad_state( $id ), array( 'live', 'ended' ), true );
		if ( ! $ok ) {
			$GLOBALS['wp_query']->set_404();
			status_header( 404 );
			return;
		}
		$agent = sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) );
		if ( $agent && 'live' === sup_ad_state( $id ) && ! current_user_can( 'manage_options' ) && ! preg_match( '/bot|crawl|spider|facebookexternalhit|preview/i', $agent ) ) {
			update_post_meta( $id, '_su_clicks', (int) get_post_meta( $id, '_su_clicks', true ) + 1 );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		wp_redirect( get_post_meta( $id, '_su_ad_url', true ), 302, 'Shepherd Universe' ); // phpcs:ignore WordPress.Security.SafeRedirect -- set by administrators.
		exit;
	},
	1
);

/* ---------- Booking requests ---------- */

add_shortcode(
	'su_ad_form',
	static function () {
		return sup_form_open( 'ad', '', true ) . '<div class="su-form__grid">'
			. sup_field( 'Your name', 'name', 'text', 'required autocomplete="name"' ) . sup_field( 'Contact email', 'email', 'email', 'required autocomplete="email"' )
			. sup_field( 'Brand or business', 'company', 'text', 'required autocomplete="organization"' ) . sup_field( 'Page to link to', 'url', 'url', 'required placeholder="https://"' )
			. sup_field( 'Placement', 'slot', 'select', '', array_merge( array_values( sup_ad_slots() ), array( 'Not sure yet' ) ) )
			. sup_field( 'How long', 'duration', 'select', '', sup_ad_durations() )
			. sup_field( 'Preferred start date (optional)', 'start', 'date', 'min="' . esc_attr( current_time( 'Y-m-d' ) ) . '"' ) . sup_field( 'Button text (optional)', 'button', 'text', 'maxlength="24" placeholder="Shop now"' ) . '</div>'
			. sup_field( 'Headline (up to 60 characters)', 'headline', 'text', 'required maxlength="60"' )
			. sup_field( 'Text (up to 140 characters)', 'text', 'text', 'maxlength="140"' )
			. '<fieldset class="su-media"><legend>Your image</legend><div class="su-form__grid">'
			. sup_field( "Upload (JPG, PNG or WebP, up to 8\u{a0}MB)", 'image', 'file', 'accept="image/jpeg,image/png,image/webp" data-max="' . ( 8 * MB_IN_BYTES ) . '"' )
			. sup_field( 'Or paste a link to it', 'image_link', 'url', 'placeholder="https://"' ) . '</div></fieldset>'
			. sup_field( 'Anything else we should know? (optional)', 'message', 'textarea' )
			. '<label class="su-check"><input type="checkbox" name="agree" value="1" required><span>I have the right to use this image and text, and I accept that the ad will be labeled “Sponsored” or “Partner” and must follow the ad rules on this page.</span></label><p></p>'
			. '<button class="btn" type="submit">Send request</button><p class="su-form__hint">Nothing is charged and nothing is published now. We review every request and reply by email. See our ' . sup_privacy_link() . '.</p></form>';
	}
);

/** Booking lengths. */
function sup_ad_durations() {
	return array( '1 week', '2 weeks', '1 month', '3 months', 'Not sure yet' );
}

/** Check a request, save it as a message and prepare a draft ad for the owner to approve. */
function sup_process_ad( WP_REST_Request $req, $get, $long, $name, $email ) {
	$brand = $get( 'company', 100 );
	$head  = $get( 'headline', 60 );
	if ( '' === $name || '' === $brand || '' === $head ) {
		return new WP_Error( 'fields', 'Please add your name, your brand and a headline.' );
	}
	$check = static fn( $k ) => wp_http_validate_url( esc_url_raw( $get( $k, 500 ), array( 'https', 'http' ) ) );
	$url   = $check( 'url' );
	if ( ! $url ) {
		return new WP_Error( 'url', 'Please check the page to link to. It should start with https://' );
	}
	$image_link = '' === $get( 'image_link' ) ? '' : $check( 'image_link' );
	if ( false === $image_link ) {
		return new WP_Error( 'image', 'Please check the image link. It should start with https://' );
	}
	if ( ! $req->get_param( 'agree' ) ) {
		return new WP_Error( 'agree', 'Please confirm that you have the rights to this ad and accept the ad rules.' );
	}
	$file  = $req->get_file_params()['image'] ?? null;
	$image = $file && UPLOAD_ERR_NO_FILE !== (int) $file['error'] ? sup_store_photo( $file, 'sponsor', 'Ad image: ' . $brand ) : 0;
	if ( is_wp_error( $image ) ) {
		return $image;
	}
	$slot  = array_search( $get( 'slot' ), sup_ad_slots(), true ) ?: 'billboard';
	$days  = array( '1 week' => 7, '2 weeks' => 14, '1 month' => 30, '3 months' => 90 )[ $get( 'duration' ) ] ?? 0;
	$start = preg_match( '/^\d{4}-\d\d-\d\d$/', $get( 'start' ) ) && strtotime( $get( 'start' ) ) ? $get( 'start' ) : '';
	$ad    = wp_insert_post( wp_slash( array( 'post_type' => 'su_ad', 'post_status' => 'draft', 'post_title' => $brand ) ) );
	$meta  = array( 'slot' => $slot, 'label' => 'Sponsored', 'headline' => $head, 'text' => $get( 'text', 140 ), 'button' => $get( 'button', 24 ), 'url' => $url, 'start' => $start, 'end' => $start && $days ? gmdate( 'Y-m-d', strtotime( $start . ' +' . ( $days - 1 ) . ' days' ) ) : '' );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $ad, '_su_ad_' . $k, wp_slash( $v ) );
	}
	if ( $image ) {
		set_post_thumbnail( $ad, $image );
	}
	$id = sup_save_message(
		'Ad request',
		$name,
		$email,
		array_filter(
			array(
				'Brand'      => $brand,
				'Placement'  => $get( 'slot' ),
				'How long'   => $get( 'duration' ),
				'Start date' => $start ?: 'Not given',
				'Links to'   => $url,
				'Headline'   => $head,
				'Text'       => $meta['text'],
				'Button'     => $meta['button'],
				'Image'      => $image ? wp_get_attachment_url( $image ) : ( $image_link ?: 'None sent' ),
				'Message'    => $long( 'message' ),
				'Draft ad (not public until you publish it)' => admin_url( 'post.php?action=edit&post=' . $ad ),
			)
		)
	);
	update_post_meta( $id, '_su_ad', $ad );
	return 'Thank you. Your request is with us. We’ll review it and email you about availability, price and next steps.';
}

/* ---------- Owner screens ---------- */

add_action(
	'add_meta_boxes_su_ad',
	static function () {
		add_meta_box(
			'su_ad',
			'Ad details',
			static function ( $post ) {
				wp_nonce_field( 'sup_ad', 'sup_ad_nonce' );
				$ad  = sup_ad( $post->ID );
				$row = static fn( $k, $label, $type, $max = 500 ) => '<p><label><strong>' . esc_html( $label ) . '</strong><br><input class="' . ( 'date' === $type ? '' : 'widefat' ) . '" type="' . $type . '" name="su_ad[' . $k . ']" maxlength="' . $max . '" value="' . esc_attr( $ad[ $k ] ) . '"></label></p>';
				$sel = static function ( $k, $label, $opts ) use ( $ad ) {
					$h = '<p><label><strong>' . esc_html( $label ) . '</strong><br><select name="su_ad[' . $k . ']">';
					foreach ( $opts as $v => $t ) {
						$h .= '<option value="' . esc_attr( $v ) . '"' . selected( $ad[ $k ], $v, false ) . '>' . esc_html( $t ) . '</option>';
					}
					return $h . '</select></label></p>';
				};
				echo '<p>The title above is only for you. The ad goes live when you press <strong>Publish</strong>, within the dates below. Publish only after payment and rights are settled.</p>';
				// phpcs:disable WordPress.Security.EscapeOutput -- built from escaped parts.
				echo $sel( 'slot', 'Placement', sup_ad_slots() ) . $sel( 'label', 'Label readers see', array_combine( sup_ad_labels(), sup_ad_labels() ) );
				echo $row( 'headline', 'Headline (up to 60 characters)', 'text', 60 ) . $row( 'text', 'Text (up to 140 characters)', 'text', 140 ) . $row( 'button', 'Button text', 'text', 24 ) . $row( 'url', 'Goes to (full URL)', 'url' );
				echo $row( 'start', 'First day (empty = now)', 'date' ) . $row( 'end', 'Last day (empty = until you unpublish it)', 'date' );
				// phpcs:enable
				echo '<p>Clicks: ' . (int) get_post_meta( $post->ID, '_su_clicks', true ) . '</p>';
			},
			'su_ad',
			'normal',
			'high'
		);
	}
);
add_action(
	'save_post_su_ad',
	static function ( $post_id ) {
		if ( ! isset( $_POST['sup_ad_nonce'], $_POST['su_ad'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sup_ad_nonce'] ), 'sup_ad' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$in = array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['su_ad'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( array( 'slot', 'label', 'headline', 'text', 'button', 'url', 'start', 'end' ) as $k ) {
			$v = $in[ $k ] ?? '';
			if ( 'url' === $k ) {
				$v = esc_url_raw( $v, array( 'https', 'http' ) );
			} elseif ( in_array( $k, array( 'start', 'end' ), true ) && ! preg_match( '/^\d{4}-\d\d-\d\d$/', $v ) ) {
				$v = '';
			}
			update_post_meta( $post_id, '_su_ad_' . $k, wp_slash( $v ) );
		}
	}
);
add_filter( 'manage_su_ad_posts_columns', static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Ad', 'slot' => 'Placement', 'state' => 'Status', 'dates' => 'Dates', 'clicks' => 'Clicks' ) );
add_action(
	'manage_su_ad_posts_custom_column',
	static function ( $col, $id ) {
		$ad = sup_ad( $id );
		if ( 'slot' === $col ) {
			echo esc_html( sup_ad_slots()[ $ad['slot'] ] ?? '' );
		} elseif ( 'state' === $col ) {
			$s = sup_ad_state( $id );
			$s = 'live' === $s && sup_ad_for( $ad['slot'] ) !== $id ? 'waiting' : $s;
			echo esc_html( array( 'live' => 'Showing now', 'waiting' => 'Waiting: another ad holds this placement', 'draft' => 'Draft, not public', 'incomplete' => 'Needs a headline and a link', 'scheduled' => 'Scheduled', 'ended' => 'Ended' )[ $s ] );
		} elseif ( 'dates' === $col ) {
			echo esc_html( ( $ad['start'] ?: 'now' ) . ' to ' . ( $ad['end'] ?: 'no end date' ) );
		} elseif ( 'clicks' === $col ) {
			echo (int) get_post_meta( $id, '_su_clicks', true );
		}
	},
	10,
	2
);
