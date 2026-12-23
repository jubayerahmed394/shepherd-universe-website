<?php
/**
 * Public form endpoint: newsletter, contact, partnership, ad booking and Submit your story.
 *
 * Forms carry no nonce on purpose: pages are cached, visitors are anonymous, and nothing here
 * acts on a logged-in user's behalf. Spam control: honeypot and rate limits.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'su/v1',
			'/form',
			array(
				'methods'             => 'POST',
				'callback'            => 'sup_handle_form',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/** Allow N actions per window for a key. */
function sup_rate_ok( $key, $max, $seconds ) {
	$k = 'su_rl_' . md5( $key . wp_salt() );
	$n = (int) get_transient( $k );
	if ( $n >= $max ) {
		return false;
	}
	set_transient( $k, $n + 1, $seconds );
	return true;
}

/** Entry point. Returns JSON to scripts and redirects plain form posts back to the page. */
function sup_handle_form( WP_REST_Request $req ) {
	$result = sup_process_form( $req );
	$ok     = ! is_wp_error( $result );
	$msg    = $ok ? $result : esc_html( $result->get_error_message() );
	if ( $req->get_param( 'su_js' ) ) {
		return new WP_REST_Response( array( 'ok' => $ok, 'html' => $msg ), $ok ? 200 : 422 );
	}
	$token = wp_generate_password( 20, false );
	set_transient( 'su_msg_' . $token, array( 'ok' => $ok, 'html' => $msg ), 10 * MINUTE_IN_SECONDS );
	$back = wp_validate_redirect( (string) $req->get_header( 'referer' ), '' ) ?: home_url( '/' );
	$res  = new WP_REST_Response( null, 303 );
	$res->header( 'Location', add_query_arg( 'su_msg', $token, $back ) . '#su-notice' );
	return $res;
}

/** Validate and store a submission. */
function sup_process_form( WP_REST_Request $req ) {
	$get  = static fn( $k, $max = 200 ) => mb_substr( sanitize_text_field( (string) ( is_scalar( $req->get_param( $k ) ) ? $req->get_param( $k ) : '' ) ), 0, $max );
	$long = static fn( $k ) => mb_substr( sanitize_textarea_field( (string) ( is_scalar( $req->get_param( $k ) ) ? $req->get_param( $k ) : '' ) ), 0, 5000 );
	$type = sanitize_key( $get( 'su_type' ) );
	if ( '' !== $get( 'website' ) ) { // Honeypot: pretend it worked.
		return esc_html__( 'Thank you!', 'shepherd-platform' );
	}
	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	if ( ! sup_rate_ok( 'form|' . $ip, 12, 10 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'rate', __( 'Too many tries in a short time. Please wait a few minutes and try again.', 'shepherd-platform' ) );
	}
	$email = sanitize_email( $get( 'email', 190 ) );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'email', __( 'Please check your email address and try again.', 'shepherd-platform' ) );
	}
	$name = $get( 'name', 100 );

	if ( 'newsletter' === $type ) {
		$lead = sanitize_title( $get( 'lead', 40 ) ) ?: 'letter';
		sup_save_lead( $email, $name, $lead, sanitize_title( $get( 'source', 60 ) ), $get( 'result', 60 ) );
		return sup_thanks( $lead, $email );
	}

	if ( 'contact' === $type ) {
		$message = $long( 'message' );
		if ( '' === $name || mb_strlen( $message ) < 10 ) {
			return new WP_Error( 'fields', __( 'Please add your name and a message of at least 10 characters.', 'shepherd-platform' ) );
		}
		sup_save_message( 'Contact', $name, $email, array( 'Topic' => $get( 'topic' ), 'Message' => $message ) );
		return esc_html__( 'Thank you. Your message is with us, and we aim to reply within two working days.', 'shepherd-platform' );
	}

	if ( 'partnership' === $type ) {
		if ( '' === $name || '' === $get( 'company' ) || '' === $long( 'message' ) ) {
			return new WP_Error( 'fields', __( 'Please fill in your name, company and what you have in mind.', 'shepherd-platform' ) );
		}
		sup_save_message( 'Partnership', $name, $email, array( 'Company' => $get( 'company' ), 'Website' => esc_url_raw( $get( 'site', 300 ) ), 'Interested in' => $get( 'interest' ), 'Budget (USD)' => $get( 'budget' ), 'Media kit requested' => $get( 'mediakit' ) ? 'Yes' : 'No', 'Message' => $long( 'message' ) ) );
		return esc_html__( 'Thank you. We’ll review your brief and reply by email within two working days.', 'shepherd-platform' );
	}

	if ( 'mediakit' === $type ) {
		if ( '' === $name || '' === $get( 'company' ) ) {
			return new WP_Error( 'fields', __( 'Please add your name and your company.', 'shepherd-platform' ) );
		}
		sup_save_message( 'Media kit', $name, $email, array( 'Company' => $get( 'company' ), 'Message' => $long( 'message' ) ) );
		return esc_html__( 'Thank you. We’ll reply by email within two working days with formats, audience details and rates.', 'shepherd-platform' );
	}

	if ( 'ad' === $type ) {
		return sup_process_ad( $req, $get, $long, $name, $email );
	}

	if ( 'dog' === $type ) {
		if ( ! $req->get_param( 'permission' ) ) {
			return new WP_Error( 'permission', __( 'Please check the “Yes, you may share it” box so we’re allowed to publish your story.', 'shepherd-platform' ) );
		}
		if ( '' === $get( 'dog' ) || '' === $name || '' === $long( 'message' ) ) {
			return new WP_Error( 'fields', __( 'Please add your dog’s name, your first name and a short story.', 'shepherd-platform' ) );
		}
		$files = $req->get_file_params();
		$sent  = static fn( $k ) => ! empty( $files[ $k ] ) && UPLOAD_ERR_NO_FILE !== (int) $files[ $k ]['error'];
		$link  = esc_url_raw( $get( 'video_link', 500 ), array( 'https', 'http' ) );
		if ( '' !== $get( 'video_link' ) && ! wp_http_validate_url( $link ) ) {
			return new WP_Error( 'link', __( 'Please check the video link. It should start with https://', 'shepherd-platform' ) );
		}
		if ( ! $sent( 'photo' ) && ! $sent( 'video' ) && ! $link ) {
			return new WP_Error( 'media', __( 'Please add a photo of your dog, or a video under “Have a video instead?”', 'shepherd-platform' ) );
		}
		$photo = $sent( 'photo' ) ? sup_store_photo( $files['photo'] ) : 0;
		if ( is_wp_error( $photo ) ) {
			return $photo;
		}
		$video = $sent( 'video' ) ? sup_store_video( $files['video'] ) : 0;
		if ( is_wp_error( $video ) ) {
			if ( $photo ) {
				wp_delete_attachment( $photo, true );
			}
			return $video;
		}
		$id = sup_save_message( 'Story', $name, $email, array_filter( array( 'Dog' => $get( 'dog' ), 'Age' => $get( 'age', 40 ), 'Country' => in_array( $get( 'country' ), sup_story_countries(), true ) ? $get( 'country' ) : '', 'State or region' => $get( 'place' ), 'Permission to edit and publish' => 'Yes, ' . current_time( 'Y-m-d H:i' ), 'Photo' => $photo ? wp_get_attachment_url( $photo ) : '', 'Video clip' => $video ? wp_get_attachment_url( $video ) : '', 'Video link' => $link, 'Story' => $long( 'message' ) ) ) );
		if ( $photo ) {
			set_post_thumbnail( $id, $photo );
		}
		if ( $video ) {
			update_post_meta( $id, '_su_video', $video );
		}
		if ( $req->get_param( 'subscribe' ) ) {
			sup_save_lead( $email, $name, 'letter', 'submit-your-story', '' );
		}
		return esc_html__( 'Thank you! Your story is with us. If we feature your dog, we’ll email you first.', 'shepherd-platform' );
	}
	return new WP_Error( 'type', __( 'Something went wrong. Please reload the page and try again.', 'shepherd-platform' ) );
}

/** Save an uploaded photo: images only, resized, re-encoded so location data is removed. */
function sup_store_photo( $file, $prefix = 'dog', $title = 'Story submission photo' ) {
	if ( ! $file || ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) {
		return new WP_Error( 'photo', __( 'That photo didn’t arrive. Please send a JPG, PNG or WebP up to 8 MB.', 'shepherd-platform' ) );
	}
	$info = @getimagesize( $file['tmp_name'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( $file['size'] > 8 * MB_IN_BYTES || ! $info || ! in_array( $info[2], array( IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP ), true ) || $info[0] * $info[1] > 50000000 ) {
		return new WP_Error( 'photo', __( 'That photo can’t be used. Please send a JPG, PNG or WebP up to 8 MB.', 'shepherd-platform' ) );
	}
	wp_raise_memory_limit( 'image' );
	$img = @imagecreatefromstring( file_get_contents( $file['tmp_name'] ) ); // phpcs:ignore
	if ( ! $img ) {
		return new WP_Error( 'photo', __( 'That photo can’t be read. Please try another one.', 'shepherd-platform' ) );
	}
	if ( IMAGETYPE_JPEG === $info[2] && function_exists( 'exif_read_data' ) ) {
		$exif   = @exif_read_data( $file['tmp_name'] ); // phpcs:ignore
		$rotate = array( 3 => 180, 6 => -90, 8 => 90 )[ $exif['Orientation'] ?? 0 ] ?? 0;
		$img    = $rotate ? imagerotate( $img, $rotate, 0 ) : $img;
	}
	if ( max( imagesx( $img ), imagesy( $img ) ) > 2000 ) {
		$scale = 2000 / max( imagesx( $img ), imagesy( $img ) );
		$img   = imagescale( $img, (int) round( imagesx( $img ) * $scale ), (int) round( imagesy( $img ) * $scale ) );
	}
	$flat = imagecreatetruecolor( imagesx( $img ), imagesy( $img ) ); // Transparent areas become white, not black.
	imagefill( $flat, 0, 0, imagecolorallocate( $flat, 255, 255, 255 ) );
	imagecopy( $flat, $img, 0, 0, 0, 0, imagesx( $img ), imagesy( $img ) );
	ob_start();
	imagejpeg( $flat, null, 86 );
	$up = wp_upload_bits( $prefix . '-' . strtolower( wp_generate_password( 14, false ) ) . '.jpg', null, ob_get_clean() );
	if ( ! empty( $up['error'] ) ) {
		return new WP_Error( 'photo', __( 'We couldn’t save the photo. Please try again.', 'shepherd-platform' ) );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $title, 'post_status' => 'private' ), $up['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	return $id;
}

/** Save an uploaded clip: MP4 or MOV only, checked by content, under a name nobody can guess. */
function sup_store_video( $file ) {
	$bad = new WP_Error( 'video', sprintf( /* translators: %d: megabytes */ __( 'That clip can’t be used. Please send an MP4 or MOV up to %d MB, or paste a link to it instead.', 'shepherd-platform' ), floor( sup_video_limit() / MB_IN_BYTES ) ) );
	if ( ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) || $file['size'] > sup_video_limit() ) {
		return $bad;
	}
	$kind = (string) ( new finfo( FILEINFO_MIME_TYPE ) )->file( $file['tmp_name'] );
	$ext  = array( 'video/mp4' => 'mp4', 'video/x-m4v' => 'mp4', 'video/quicktime' => 'mov' )[ $kind ] ?? '';
	if ( ! $ext ) {
		return $bad;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$file['name'] = 'clip-' . strtolower( wp_generate_password( 20, false ) ) . '.' . $ext;
	$up           = wp_handle_upload( $file, array( 'test_form' => false, 'mimes' => array( 'mp4' => 'video/mp4', 'mov' => 'video/quicktime' ) ) );
	if ( ! empty( $up['error'] ) ) {
		return $bad;
	}
	return wp_insert_attachment( array( 'post_mime_type' => $up['type'], 'post_title' => 'Story submission clip', 'post_status' => 'private' ), $up['file'] );
}

/** Create or update a subscriber. */
function sup_save_lead( $email, $name, $lead, $source, $result ) {
	$email = strtolower( $email );
	$found = get_posts( array( 'post_type' => 'su_lead', 'post_status' => 'private', 'title' => $email, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	$id    = $found[0] ?? wp_insert_post( array( 'post_type' => 'su_lead', 'post_status' => 'private', 'post_title' => $email ) );
	$lists = array_filter( explode( ', ', (string) get_post_meta( $id, 'lists', true ) ) );
	$lists[] = $lead;
	update_post_meta( $id, 'lists', implode( ', ', array_unique( $lists ) ) );
	if ( $name ) {
		update_post_meta( $id, 'name', $name );
	}
	if ( $result ) {
		update_post_meta( $id, 'quiz_result', $result );
	}
	if ( ! $found ) {
		update_post_meta( $id, 'source', $source );
		update_post_meta( $id, 'consent', current_time( 'mysql' ) );
	}
	$status = sup_sync_subscriber( $email, $name, $lead );
	$before = (string) get_post_meta( $id, 'platform', true );
	// An earlier list that has not reached the platform stays marked, so the hourly retry still sends it.
	update_post_meta( $id, 'platform', 'synced' === $status && $found && $before && 'synced' !== $before ? $before : $status );
	delete_post_meta( $id, 'platform_tries' );
	return $id;
}

/** Thank-you text, with the download when there is one. Also emails the download once a day at most. */
function sup_thanks( $lead, $email ) {
	$file  = su_setting( 'file_' . $lead );
	$names = array( 'free-guide' => __( '10 Mistakes New Shepherd Owners Make', 'shepherd-platform' ), 'reset' => __( '30-Day Shepherd Reset calendar', 'shepherd-platform' ) );
	if ( $file && isset( $names[ $lead ] ) ) {
		if ( sup_rate_ok( 'mail|' . $lead . '|' . strtolower( $email ), 1, DAY_IN_SECONDS ) ) {
			/* translators: 1: file name, 2: URL */
			wp_mail( $email, sprintf( __( 'Your download: %s', 'shepherd-platform' ), $names[ $lead ] ), sprintf( __( "Thank you for joining Shepherd Universe.\n\nHere is your copy of “%1\$s”:\n%2\$s\n\nIf you didn’t ask for this, you can ignore this email.\n\nShepherd Universe", 'shepherd-platform' ), $names[ $lead ], $file ) );
		}
		return esc_html__( 'You’re in. Your PDF is ready:', 'shepherd-platform' ) . ' <a href="' . esc_url( $file ) . '" target="_blank" rel="noopener">' . esc_html( sprintf( /* translators: %s: file name */ __( 'Download “%s”', 'shepherd-platform' ), $names[ $lead ] ) ) . '</a>';
	}
	if ( str_contains( $lead, 'waitlist' ) ) {
		return esc_html__( 'You’re on the list. We’ll email you as soon as it’s ready.', 'shepherd-platform' );
	}
	return esc_html__( 'You’re in. Welcome to Shepherd Universe.', 'shepherd-platform' );
}

/** Save a message to the inbox and notify the owner. */
function sup_save_message( $type, $name, $email, $fields ) {
	$body = '';
	foreach ( array( 'Name' => $name, 'Email' => $email ) + $fields as $k => $v ) {
		$body .= $k . ': ' . $v . "\n\n";
	}
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'su_message', 'post_status' => 'private', 'post_title' => $type . ': ' . $name, 'post_content' => $body ) ) );
	update_post_meta( $id, 'type', $type );
	update_post_meta( $id, 'email', $email );
	wp_mail( su_setting( 'contact_email', get_option( 'admin_email' ) ), '[Shepherd Universe] ' . $type . ': ' . $name, $body . admin_url( 'post.php?action=edit&post=' . $id ), array( 'Reply-To: ' . $email ) );
	return $id;
}

/* ---------- Admin lists ---------- */

add_filter( 'manage_su_lead_posts_columns', static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Email', 'name' => 'Name', 'lists' => 'Signed up for', 'source' => 'First source', 'quiz_result' => 'Quiz result', 'platform' => 'Email platform', 'date' => 'Date' ) );
add_filter( 'manage_su_message_posts_columns', static fn() => array( 'cb' => '<input type="checkbox">', 'title' => 'Message', 'type' => 'Type', 'email' => 'Email', 'date' => 'Date' ) );
foreach ( array( 'su_lead', 'su_message' ) as $sup_type ) {
	add_action(
		"manage_{$sup_type}_posts_custom_column",
		static function ( $col, $id ) {
			echo esc_html( (string) get_post_meta( $id, $col, true ) );
		},
		10,
		2
	);
}

/** Export button and CSV download. */
add_action(
	'manage_posts_extra_tablenav',
	static function ( $which ) {
		if ( 'top' === $which && 'su_lead' === ( get_current_screen()->post_type ?? '' ) ) {
			echo '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=su_export' ), 'su_export' ) ) . '">Export CSV</a>';
		}
	}
);
add_action(
	'admin_post_su_export',
	static function () {
		check_admin_referer( 'su_export' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="subscribers-' . gmdate( 'Y-m-d' ) . '.csv"' );
		$out  = fopen( 'php://output', 'w' );
		$cols = array( 'name', 'lists', 'source', 'quiz_result', 'consent', 'platform' );
		fputcsv( $out, array_merge( array( 'email' ), $cols ), ',', '"', '' );
		foreach ( get_posts( array( 'post_type' => 'su_lead', 'post_status' => 'private', 'posts_per_page' => -1 ) ) as $p ) {
			$row = array( $p->post_title );
			foreach ( $cols as $c ) {
				$v     = (string) get_post_meta( $p->ID, $c, true );
				$row[] = preg_match( '/^[=+\-@\t\r]/', $v ) ? "'" . $v : $v; // Stops spreadsheet formulas.
			}
			fputcsv( $out, $row, ',', '"', '' );
		}
		exit;
	}
);

/* ---------- Privacy tools (Tools → Export / Erase Personal Data) ---------- */

/** All records for an email address. */
function sup_person_posts( $email ) {
	$leads = get_posts( array( 'post_type' => 'su_lead', 'post_status' => 'private', 'title' => strtolower( $email ), 'posts_per_page' => -1 ) );
	return array_merge( $leads, get_posts( array( 'post_type' => 'su_message', 'post_status' => 'private', 'posts_per_page' => -1, 'meta_key' => 'email', 'meta_value' => $email ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}
add_filter(
	'wp_privacy_personal_data_exporters',
	static function ( $list ) {
		$list['shepherd'] = array(
			'exporter_friendly_name' => 'Shepherd Universe forms',
			'callback'               => static function ( $email ) {
				$data = array();
				foreach ( sup_person_posts( $email ) as $p ) {
					$data[] = array( 'group_id' => 'shepherd', 'group_label' => 'Shepherd Universe', 'item_id' => $p->post_type . '-' . $p->ID, 'data' => array( array( 'name' => 'Record', 'value' => $p->post_title ), array( 'name' => 'Date', 'value' => $p->post_date ), array( 'name' => 'Details', 'value' => $p->post_content ?: get_post_meta( $p->ID, 'lists', true ) ) ) );
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $list;
	}
);
add_filter(
	'wp_privacy_personal_data_erasers',
	static function ( $list ) {
		$list['shepherd'] = array(
			'eraser_friendly_name' => 'Shepherd Universe forms',
			'callback'             => static function ( $email ) {
				$n = 0;
				foreach ( sup_person_posts( $email ) as $p ) {
					$ad = (int) get_post_meta( $p->ID, '_su_ad', true );
					if ( $ad && 'draft' === get_post_status( $ad ) ) { // An unpublished ad goes with its request.
						wp_delete_attachment( (int) get_post_thumbnail_id( $ad ), true );
						wp_delete_post( $ad, true );
					}
					foreach ( array_filter( array( get_post_thumbnail_id( $p ), (int) get_post_meta( $p->ID, '_su_video', true ) ) ) as $file ) {
						wp_delete_attachment( $file, true );
					}
					wp_delete_post( $p->ID, true );
					++$n;
				}
				return array( 'items_removed' => $n, 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $list;
	}
);
