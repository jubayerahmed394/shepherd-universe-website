<?php
/**
 * Advertising: labeled placements, booking requests and click counts.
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
		'hub'       => 'Section page billboard',
		'feed'      => 'Homepage feed card',
		'mid'       => 'Mid-article banner',
		'article'   => 'End-of-article banner',
		'sidebar'   => 'Article sidebar (desktop)',
	);
}

/** Recommended picture for each slot: what readers see, and the size of a finished banner. */
function sup_ad_sizes() {
	return array( 'billboard' => '1940 × 500', 'hub' => '1940 × 500', 'feed' => '1200 × 800', 'mid' => '1456 × 500', 'article' => '1456 × 500', 'sidebar' => '600 × 1000' );
}

/** What an empty slot can show. */
function sup_house_choices() {
	return array( 'advertise' => '“Your brand here” (invites advertisers)', 'bundle' => 'The guide bundle', 'quiz' => 'The personality quiz', 'none' => 'Nothing (hide the slot)' );
}

/** What an empty slot shows until the owner picks something else in Settings. */
function sup_house_default( $slot ) {
	return 'feed' === $slot ? 'bundle' : 'advertise';
}

/** Labels a paid ad may carry. */
function sup_ad_labels() {
	return array( 'Sponsored', 'Partner', 'Advertisement', 'Community notice' );
}

add_action(
	'init',
	static function () {
		$caps = array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts', 'create_posts' ), 'manage_options' );
		register_post_type(
			'su_ad',
			array(
				'labels'       => array( 'name' => 'Ads', 'singular_name' => 'Ad', 'add_new_item' => 'Add ad', 'edit_item' => 'Edit ad', 'featured_image' => 'Ad image' ),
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
	foreach ( array( 'slot', 'format', 'label', 'headline', 'text', 'button', 'url', 'start', 'end' ) as $k ) {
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
		'bundle'    => array( 'headline' => 'Two training plans, one bundle', 'text' => 'Land Shark to Best Friend and Calm on the Leash: step-by-step PDF guides for ' . su_setting( 'guide_price', '$27' ) . '.', 'button' => 'See what’s inside', 'url' => home_url( '/owners-guide/' ), 'img' => $img . 'promo-bundle.jpg', 'size' => array( 1024, 680 ), 'art' => 'photo' ),
		'quiz'      => array( 'headline' => 'What kind of Shepherd do you have?', 'text' => 'Guardian, Velcro Dog, Athlete or Clown? Find out in 60 seconds.', 'button' => 'Take the quiz', 'url' => home_url( '/quiz/' ), 'img' => $img . 'promo-quiz.jpg', 'size' => array( 1024, 683 ), 'art' => 'photo' ),
	);
}

/** “Your brand here”: the frame an open placement shows. */
function sup_open_spot( $slot ) {
	$url = add_query_arg( 'format', in_array( $slot, array( 'billboard', 'hub' ), true ) ? 'billboard' : 'display', home_url( '/advertise/' ) ) . '#book';
	return '<aside class="spot spot--' . esc_attr( $slot ) . ' spot--open" aria-label="Advertisement"><p class="spot__label">Advertisement</p><a class="spot__open" href="' . esc_url( $url ) . '" rel="nofollow"><span class="spot__open-text"><strong class="spot__title">Your Brand Here</strong><span class="spot__text">Advertise on Shepherd Universe</span></span><span class="btn btn--sm spot__btn">See options</span></a></aside>';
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
		$label = in_array( $ad['label'], sup_ad_labels(), true ) ? $ad['label'] : 'Sponsored';
		if ( 'banner' === $ad['format'] && has_post_thumbnail( $id ) ) { // A finished banner: shown whole, never cropped.
			return '<aside class="spot spot--' . esc_attr( $slot ) . ' spot--banner" aria-label="' . esc_attr( $label ) . '"><p class="spot__label">' . esc_html( $label ) . '</p><a class="spot__banner" href="' . esc_url( home_url( '/visit/' . $id . '/' ) ) . '" rel="sponsored nofollow noopener" target="_blank">' . get_the_post_thumbnail( $id, 'full', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $ad['headline'], 'sizes' => 'sidebar' === $slot ? '240px' : '(max-width: 900px) 92vw, 1240px' ) ) . '<span class="screen-reader-text"> (opens in a new tab)</span></a></aside>';
		}
		$wide = in_array( $slot, array( 'billboard', 'hub' ), true );
		return sup_spot_html( $slot, array( 'paid' => true, 'label' => $label, 'url' => home_url( '/visit/' . $id . '/' ), 'media' => get_the_post_thumbnail( $id, $wide ? 'large' : 'sue-card', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '', 'sizes' => '(max-width: 900px) 92vw, ' . ( $wide ? '480px' : '320px' ) ) ) ) + $ad );
	}
	$house = su_setting( 'house_' . $slot, sup_house_default( $slot ) );
	if ( 'advertise' === $house ) {
		return sup_open_spot( $slot );
	}
	$promo = sup_house_promos()[ $house ] ?? null;
	if ( ! $promo ) {
		return '';
	}
	return sup_spot_html( $slot, array( 'label' => 'From Shepherd Universe', 'media' => '<img src="' . esc_url( $promo['img'] ) . '" alt="" loading="lazy" decoding="async" width="' . $promo['size'][0] . '" height="' . $promo['size'][1] . '">' ) + $promo );
}

/**
 * Put the mid-article banner in front of the section heading nearest the middle.
 * Pages with an emergency box (bloat, poisoning) and short pages get none.
 */
function su_mid_article( $html ) {
	if ( str_contains( $html, 'callout--alert' ) || ! preg_match_all( '/<h2[\s>]/', $html, $m, PREG_OFFSET_CAPTURE ) || count( $m[0] ) < 3 ) {
		return $html;
	}
	$spot = su_spot( 'mid' );
	$half = strlen( $html ) * .45;
	$at   = array_slice( array_column( $m[0], 1 ), 1 );
	usort( $at, static fn( $a, $b ) => abs( $a - $half ) <=> abs( $b - $half ) );
	return $spot ? substr_replace( $html, $spot, $at[0], 0 ) : $html;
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

/** What people can ask for: key => name. The key works in links: /advertise/?format=newsletter#book */
function sup_ad_formats() {
	return array(
		'billboard'  => 'Billboard ad',
		'display'    => 'Web banner or display ad',
		'article'    => 'Sponsored article',
		'review'     => 'Gear review',
		'newsletter' => 'Newsletter sponsorship',
		'reset'      => '30-Day Reset sponsorship',
		'community'  => 'Community or public notice',
		'unsure'     => 'Not sure yet',
	);
}

add_shortcode(
	'su_ad_form',
	static function () {
		$formats = sup_ad_formats();
		$pick    = sanitize_key( wp_unslash( $_GET['format'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( isset( $formats[ $pick ] ) ) {
			$formats = array( $pick => $formats[ $pick ] ) + $formats;
		}
		return sup_form_open( 'ad', '', true ) . '<div class="su-form__grid">'
			. sup_field( 'Your name', 'name', 'text', 'required autocomplete="name"' ) . sup_field( 'Email', 'email', 'email', 'required autocomplete="email"' )
			. sup_field( 'I’m writing as', 'who', 'select', '', array( 'A business or brand', 'An agency', 'A rescue, club or nonprofit', 'A dog owner' ) )
			. sup_field( 'Business or group (optional)', 'company', 'text', 'autocomplete="organization"' )
			. sup_field( 'I’m interested in', 'format', 'select', '', array_values( $formats ) )
			. sup_field( 'How long', 'duration', 'select', '', sup_ad_durations() )
			. sup_field( 'Website (optional)', 'url', 'url', 'placeholder="https://"' )
			. sup_field( 'Preferred start (optional)', 'start', 'date', 'min="' . esc_attr( current_time( 'Y-m-d' ) ) . '"' ) . '</div>'
			. sup_field( 'What would you like to promote or share?', 'message', 'textarea', 'required' )
			. '<details class="su-more"><summary>Ad ready? Add your picture and text (optional)</summary>'
			. sup_field( 'Placement', 'slot', 'select', '', array_merge( array( 'Not sure yet' ), array_values( sup_ad_slots() ) ) )
			. sup_field( 'Headline (up to 60 characters)', 'headline', 'text', 'maxlength="60"' )
			. sup_field( 'Text (up to 140 characters)', 'text', 'text', 'maxlength="140"' )
			. sup_field( 'Button text', 'button', 'text', 'maxlength="24" placeholder="Shop now"' )
			. sup_field( "Picture (JPG, PNG or WebP, up to 8\u{a0}MB)", 'image', 'file', 'accept="image/jpeg,image/png,image/webp" data-max="' . ( 8 * MB_IN_BYTES ) . '"' )
			. sup_field( 'Or paste a link to it', 'image_link', 'url', 'placeholder="https://"' ) . '</details>'
			. '<label class="su-check"><input type="checkbox" name="agree" value="1" required><span>I have the right to use everything I send, and I accept the ad rules on this page.</span></label><p></p>'
			. '<button class="btn" type="submit">Send request</button><p class="su-form__hint">Nothing is charged or published now. We review every request and reply by email. See our ' . sup_privacy_link() . '.</p></form>';
	}
);

/** Booking lengths. */
function sup_ad_durations() {
	return array( '1 week', '2 weeks', '1 month', '3 months', 'Not sure yet' );
}

/** Check a request, save it as a message and prepare a draft ad for the owner to approve. */
function sup_process_ad( WP_REST_Request $req, $get, $long, $name, $email ) {
	$brand = $get( 'company', 100 ) ?: $name;
	$head  = $get( 'headline', 60 );
	if ( '' === $name || '' === trim( $long( 'message' ) ) ) {
		return new WP_Error( 'fields', 'Please add your name and a few words about what you’d like to promote.' );
	}
	$check = static fn( $k ) => wp_http_validate_url( esc_url_raw( $get( $k, 500 ), array( 'https', 'http' ) ) );
	$url   = '' === $get( 'url' ) ? '' : $check( 'url' );
	if ( false === $url ) {
		return new WP_Error( 'url', 'Please check your website address. It should start with https://' );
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
	// Only a finished ad becomes a draft in the Ads list. Everything else is a message.
	$ad    = $head && $url ? wp_insert_post( wp_slash( array( 'post_type' => 'su_ad', 'post_status' => 'draft', 'post_title' => $brand ) ) ) : 0;
	$meta  = array( 'slot' => $slot, 'label' => 'Sponsored', 'headline' => $head, 'text' => $get( 'text', 140 ), 'button' => $get( 'button', 24 ), 'url' => $url, 'start' => $start, 'end' => $start && $days ? gmdate( 'Y-m-d', strtotime( $start . ' +' . ( $days - 1 ) . ' days' ) ) : '' );
	foreach ( $ad ? $meta : array() as $k => $v ) {
		update_post_meta( $ad, '_su_ad_' . $k, wp_slash( $v ) );
	}
	if ( $image && $ad ) {
		set_post_thumbnail( $ad, $image );
	}
	$id = sup_save_message(
		'Ad request',
		$name,
		$email,
		array_filter(
			array(
				'Interested in' => $get( 'format' ),
				'Writing as' => $get( 'who' ),
				'Business or group' => $brand,
				'Placement'  => $head ? $get( 'slot' ) : '',
				'How long'   => $get( 'duration' ),
				'Start date' => $start ?: 'Not given',
				'Website'    => $url,
				'Headline'   => $head,
				'Text'       => $meta['text'],
				'Button'     => $meta['button'],
				'Image'      => $image ? wp_get_attachment_url( $image ) : ( $image_link ?: 'None sent' ),
				'Message'    => $long( 'message' ),
				'Draft ad (not public until you publish it)' => $ad ? admin_url( 'post.php?action=edit&post=' . $ad ) : '',
			)
		)
	);
	if ( $ad ) {
		update_post_meta( $id, '_su_ad', $ad );
	}
	return 'Thank you. Your request is with us. We’ll review it and email you with availability, options and next steps.';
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
				echo '<p>The title above is only for you. The ad goes live when you press <strong>Publish</strong>, within the dates below. Publish only after payment and rights are settled.</p><p><strong>Picture:</strong> add it with “Set featured image” on the right. For a normal ad use a 3:2 photo (1200 × 800). For a finished banner use these sizes: ' . esc_html( implode( ', ', array_map( static fn( $k, $v ) => sup_ad_slots()[ $k ] . ' ' . $v, array_keys( sup_ad_sizes() ), sup_ad_sizes() ) ) ) . '.</p>';
				// phpcs:disable WordPress.Security.EscapeOutput -- built from escaped parts.
				echo $sel( 'slot', 'Placement', sup_ad_slots() ) . $sel( 'format', 'Format', array( 'card' => 'Picture with headline, text and button', 'banner' => 'Finished banner: show only the picture, uncropped' ) ) . $sel( 'label', 'Label readers see', array_combine( sup_ad_labels(), sup_ad_labels() ) );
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
		foreach ( array( 'slot', 'format', 'label', 'headline', 'text', 'button', 'url', 'start', 'end' ) as $k ) {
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
