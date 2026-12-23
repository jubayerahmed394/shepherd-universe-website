<?php
/**
 * Fills the site with its pages, articles, breeds, products, links, menus and SEO settings.
 *
 *   wp eval-file tools/seed-editorial.php
 *
 * Safe to run again: content the owner has edited since the last run is left alone.
 * Nothing is deleted. Unused old pages are only switched to draft.
 *
 * @package ShepherdUniverse
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
kses_remove_filters();
if ( ! function_exists( 'sup_rebuild_roots' ) || ! function_exists( 'wc_get_product' ) ) {
	WP_CLI::error( 'Activate Shepherd Platform and WooCommerce first.' );
}

$root = dirname( __DIR__ );
$data = json_decode( file_get_contents( $root . '/content/seed.json' ), true );
$user = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) )[0];
wp_set_current_user( $user->ID );
$reel_order = 0;
$log = array( 'created' => 0, 'updated' => 0, 'kept' => 0 );

/* ---------- Settings ---------- */
update_option( 'blogname', 'Shepherd Universe' );
update_option( 'blogdescription', 'Dog stories, guides, sports and honest gear advice' );
update_option( 'comment_moderation', 1 );
update_option( 'permalink_structure', '/%category%/%postname%/' );
$GLOBALS['wp_rewrite']->set_permalink_structure( '/%category%/%postname%/' );
update_option( 'category_base', '' );
update_option( 'tag_base', '' );
$GLOBALS['wp_rewrite']->set_category_base( '' );
$GLOBALS['wp_rewrite']->set_tag_base( '' );
wp_update_user( array( 'ID' => $user->ID, 'nickname' => 'Editorial Team', 'display_name' => 'Shepherd Universe Editorial Team', 'user_nicename' => 'editorial-team' ) );

/* ---------- Media ---------- */
$credits = array_merge( json_decode( (string) file_get_contents( $root . '/tools/sample-media/licensed/credits.json' ), true ) ?: array(), json_decode( (string) file_get_contents( $root . '/content/products/scenes/credits.json' ), true ) ?: array() );
$media   = array();
/** Import a file once and remember it by name. */
$import = static function ( $file, $alt = '', $title = '' ) use ( &$media, $credits ) {
	$name = pathinfo( $file, PATHINFO_FILENAME );
	if ( isset( $media[ $name ] ) ) {
		return $media[ $name ];
	}
	$hash  = md5_file( $file );
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_su_seed_file', 'meta_value' => $name . ':' . $hash ) );
	$credit = $credits[ $name ] ?? null; // Kept up to date on every run.
	if ( $found && file_exists( get_attached_file( $found[0] ) ) ) {
		if ( $credit ) {
			update_post_meta( $found[0], '_su_image_credit', wp_slash( wp_json_encode( $credit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
		}
		return $media[ $name ] = $found[0];
	}
	$tmp = wp_tempnam( $name );
	copy( $file, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0, $title ?: ucfirst( str_replace( '-', ' ', $name ) ) );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $name . ': ' . $id->get_error_message() );
	}
	update_post_meta( $id, '_su_seed_file', $name . ':' . $hash );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	if ( $credit ) {
		update_post_meta( $id, '_su_image_credit', wp_slash( wp_json_encode( $credit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
	}
	return $media[ $name ] = $id;
};
$photo = static fn( $name, $alt = '' ) => $import( $root . '/tools/sample-media/licensed/' . $name . '.jpg', $alt );
foreach ( glob( $root . '/content/products/*.jpg' ) as $f ) {
	$n = pathinfo( $f, PATHINFO_FILENAME );
	$import( $f, 'Illustration of a ' . str_replace( '-', ' ', $n ) );
}
foreach ( glob( $root . '/content/products/scenes/gear-*.jpg' ) as $f ) {
	$n = pathinfo( $f, PATHINFO_FILENAME );
	$import( $f, ( $credits[ $n ]['alt'] ?? '' ) . ', with a drawing of a ' . str_replace( '-', ' ', substr( $n, 5 ) ) );
}
$import( $root . '/content/products/scenes/guide-bundle.jpg', 'Covers of Land Shark to Best Friend and Calm on the Leash' );
$import( $root . '/content/products/scenes/guide-free-guide.jpg', 'Cover of the free guide, 10 Mistakes New Shepherd Owners Make' );
$import( $root . '/content/products/scenes/guide-reset.jpg', 'The 30-Day Shepherd Reset calendar page' );
$import( $root . '/content/pdf/cover-free-guide.jpg', 'Cover of the free guide, 10 Mistakes New Shepherd Owners Make' );
$import( $root . '/content/pdf/cover-reset.jpg', 'Printable 30-day calendar for the Shepherd Reset' );
$import( $root . '/content/pdf/cover-bundle.jpg', 'Covers of the guides in The German Shepherd Bundle' );

/** Replace {{home}} and {{img:name:id|url}} tokens. */
$fill = static function ( $html ) use ( &$media, $photo ) {
	$html = str_replace( '{{home}}', untrailingslashit( home_url() ), $html );
	$html = preg_replace_callback( '/\[su_product link="([a-z-]+)"/', static fn( $m ) => $m[0] . ( isset( $media[ 'gear-' . $m[1] ] ) ? ' image="' . $media[ 'gear-' . $m[1] ] . '"' : '' ), $html );
	return preg_replace_callback(
		'/\{\{img:([a-z0-9-]+):(id|url)\}\}/',
		static function ( $m ) use ( &$media, $photo ) {
			$id = $media[ $m[1] ] ?? $photo( $m[1] );
			return 'id' === $m[2] ? $id : wp_get_attachment_url( $id );
		},
		$html
	);
};

/** Create or update one item unless the owner changed it. */
$save = static function ( $type, $slug, $args, $meta = array(), $thumb = 0 ) use ( &$log ) {
	$old = get_posts( array( 'post_type' => $type, 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => 1, 'post_parent' => $args['post_parent'] ?? 0 ) );
	$old = $old[0] ?? null;
	if ( $old && ( $seeded = get_post_meta( $old->ID, '_su_seed_hash', true ) ) && md5( $old->post_title . $old->post_content . $old->post_excerpt ) !== $seeded ) {
		++$log['kept'];
		return $old->ID;
	}
	$args = array( 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ) + $args;
	if ( $old ) {
		unset( $args['post_date'], $args['post_date_gmt'] );
	}
	$id = $old ? wp_update_post( wp_slash( array( 'ID' => $old->ID ) + $args ), true ) : wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $slug . ': ' . $id->get_error_message() );
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, wp_slash( $v ) );
	}
	if ( $thumb ) {
		set_post_thumbnail( $id, $thumb );
	}
	$p = get_post( $id );
	update_post_meta( $id, '_su_seed_hash', md5( $p->post_title . $p->post_content . $p->post_excerpt ) );
	++$log[ $old ? 'updated' : 'created' ];
	return $id;
};
$seo = static fn( $d ) => array_filter( array( 'rank_math_title' => $d['seo'] ?? '', 'rank_math_description' => $d['desc'] ?? '', 'rank_math_focus_keyword' => $d['kw'] ?? '' ) );

/* ---------- Categories ---------- */
$cats = array(
	'german-shepherd' => array( 'German Shepherd', 'Everything about living well with a German Shepherd.' ),
	'training'        => array( 'Training', 'Kind, clear training that fits into ten minutes a day.' ),
	'puppies'         => array( 'Puppies', 'The first year: biting, sleep, ears and good habits.' ),
	'rescue'          => array( 'Rescue', 'Adopting, fostering and settling in.' ),
	'wellness'        => array( 'Wellness', 'Coat, teeth, joints and the warning signs worth knowing.' ),
	'nutrition'       => array( 'Nutrition', 'How much, how often and what never to share.' ),
	'lifestyle'       => array( 'Lifestyle', 'Homes, travel and everyday life with a dog.' ),
	'stories'         => array( 'Stories', 'Famous dogs, working dogs and yours.' ),
	'breeds'          => array( 'Breeds', 'Breed advice, temperament and how to choose.' ),
	'sports'          => array( 'Sports', 'Agility, rally, scent work and other jobs for clever dogs.' ),
	'product-reviews' => array( 'Gear', 'What to buy, what to skip and how to choose.' ),
);
$cat = array();
foreach ( $cats as $slug => $c ) {
	$t = get_term_by( 'slug', $slug, 'category' );
	$r = $t ? wp_update_term( $t->term_id, 'category', array( 'name' => $c[0], 'description' => $c[1] ) ) : wp_insert_term( $c[0], 'category', array( 'slug' => $slug, 'description' => $c[1] ) );
	if ( is_wp_error( $r ) ) {
		WP_CLI::error( $slug . ': ' . $r->get_error_message() );
	}
	$cat[ $slug ] = (int) $r['term_id'];
}
foreach ( array( 'editors-pick' => 'Editor’s pick', 'start-here' => 'Start here', 'dog-of-the-week' => 'Dog of the Week', 'german-shepherd' => 'German Shepherd' ) as $slug => $name ) {
	if ( ! get_term_by( 'slug', $slug, 'post_tag' ) ) {
		wp_insert_term( $name, 'post_tag', array( 'slug' => $slug ) );
	}
}

/* ---------- Articles ---------- */
$slugs = array( 'best-brushes' => 'best-brushes-for-german-shepherds', 'best-toys' => 'best-toys-for-german-shepherds' );
foreach ( $data['posts'] as $i => $d ) {
	$list  = array_map( 'trim', explode( ',', $d['cats'] ) );
	$time  = time() - 600 * ( $i + 1 );
	$thumb = $photo( $d['image'], $d['alt'] );
	$id = $save(
		'post',
		$slugs[ $d['slug'] ] ?? $d['slug'],
		array(
			'post_title'    => $d['title'],
			'post_content'  => $fill( $d['content'] ),
			'post_excerpt'  => $d['excerpt'],
			'post_author'   => $user->ID,
			'post_category' => array_map( static fn( $s ) => $cat[ $s ], $list ),
			'post_date'     => wp_date( 'Y-m-d H:i:s', $time ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $time ),
			'comment_status' => 'open',
		),
		$seo( $d ) + array( 'rank_math_primary_category' => $cat[ $list[0] ], '_su_root_slug' => $d['root'] ?? '', '_su_hero_caption' => $d['caption'] ?? '' ),
		$thumb
	);
	wp_set_post_terms( $id, array_filter( array_map( static fn( $s ) => ( $t = get_term_by( 'slug', trim( $s ), 'post_tag' ) ) ? $t->term_id : 0, explode( ',', $d['tags'] ) ) ), 'post_tag' );
}

/* ---------- Breeds ---------- */
foreach ( $data['breeds'] as $i => $d ) {
	$meta = array();
	foreach ( array( 'group', 'size', 'height', 'weight', 'life', 'energy', 'coat', 'goodwith', 'bestfor' ) as $f ) {
		$meta[ 'su_breed_' . $f ] = $d[ $f ];
	}
	$meta += array( 'rank_math_title' => $d['title'] . ' Breed Profile: Temperament, Size & Care', 'rank_math_description' => wp_html_excerpt( $d['title'] . ' breed profile: ' . lcfirst( $d['energy'] ) . ' energy, ' . $d['weight'] . ', ' . $d['life'] . '. What they’re like to live with, who they suit and what to know first.', 158 ), 'rank_math_focus_keyword' => strtolower( $d['title'] ) );
	$save( 'su_breed', $d['slug'], array( 'post_title' => $d['title'], 'post_content' => $fill( $d['content'] ), 'post_excerpt' => $d['excerpt'], 'menu_order' => $i + 1 ), $meta, $photo( $d['image'], $d['title'] ) );
}

/* ---------- Academy ---------- */
$courses = array();
foreach ( $data['courses'] as $i => $d ) {
	$up = isset( $d['course'] ) ? $courses[ $d['course'] ] : 0;
	$id = $save(
		'su_course',
		$d['slug'],
		array( 'post_title' => $d['title'], 'post_content' => $fill( $d['content'] ), 'post_excerpt' => $d['excerpt'], 'post_parent' => $up, 'menu_order' => $up ? $i : 1 ),
		$up ? array( 'rank_math_title' => $d['title'] . ' | ' . get_the_title( $up ), 'rank_math_description' => 'Lesson ' . $i . ' of our free course ' . get_the_title( $up ) . '. ' . $d['excerpt'] ) : $seo( $d ),
		empty( $d['image'] ) ? 0 : $photo( $d['image'] )
	);
	if ( ! $up ) {
		$courses[ $d['slug'] ] = $id;
	}
}

/* ---------- Pages ---------- */
$page = array();
foreach ( $data['pages'] as $d ) {
	$meta = $seo( $d ) + array( '_sue_subtitle' => $d['subtitle'] ?? '', '_sue_hub_category' => $d['hub'] ?? '' );
	$tpl  = array( 'hub' => 'page-templates/hub.php', 'landing' => 'page-templates/landing.php' )[ $d['template'] ?? '' ] ?? 'default';
	$page[ $d['slug'] ] = $save( 'page', $d['slug'], array( 'post_title' => $d['title'], 'post_content' => $fill( $d['content'] ), 'post_excerpt' => $d['desc'], 'comment_status' => 'closed' ), $meta + array( '_wp_page_template' => $tpl ), empty( $d['image'] ) ? 0 : $photo( $d['image'] ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page['home'] );
update_option( 'page_for_posts', $page['magazine'] );
update_option( 'wp_page_for_privacy_policy', $page['privacy-policy'] );
foreach ( array( 'directory', 'saved-articles', 'join', 'hello-world', 'sample-page', 'refund_returns' ) as $slug ) {
	foreach ( get_posts( array( 'post_type' => array( 'page', 'post' ), 'name' => $slug, 'post_status' => 'publish', 'posts_per_page' => 5 ) ) as $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
		WP_CLI::log( "Switched to draft: $slug" );
	}
}

/* ---------- Downloads and platform settings ---------- */
$up = wp_upload_dir();
wp_mkdir_p( $up['basedir'] . '/guides' );
$set = get_option( 'su_settings', array() );
foreach ( array( 'free-guide' => '10-mistakes-new-shepherd-owners-make.pdf', 'reset-calendar' => '30-day-shepherd-reset-calendar.pdf', 'media-kit' => 'shepherd-universe-media-kit.pdf' ) as $src => $dst ) {
	copy( "$root/content/pdf/$src.pdf", $up['basedir'] . '/guides/' . $dst );
	$key = array( 'free-guide' => 'file_free-guide', 'reset-calendar' => 'file_reset', 'media-kit' => 'file_media_kit' )[ $src ];
	if ( empty( $set[ $key ] ) || false !== strpos( $set[ $key ], '/guides/' ) ) {
		$set[ $key ] = $up['baseurl'] . '/guides/' . $dst;
	}
}
$set += array( 'social_facebook' => 'https://www.facebook.com/ShepherdUniverseOfficial', 'guide_price' => '$27' );
if ( '$14' === $set['guide_price'] ) { // The old planned price. The bundle costs $27 in the shop.
	$set['guide_price'] = '$27';
}
unset( $set['gumroad_url'] );
update_option( 'su_settings', $set );

/* ---------- Links ---------- */
$amazon = static fn( $q ) => 'https://www.amazon.com/s?k=' . rawurlencode( $q );
$gear   = array(
	'undercoat-rake'     => array( 'Undercoat Rake', 'Grooming', 'undercoat rake for large dogs', 'Lifts out loose undercoat before it reaches the couch.', 'The one grooming tool every German Shepherd home needs. Look for rounded metal teeth about an inch long and a comfortable handle. Use short strokes in the direction the hair grows, two to four times a week.', '/best-brushes-for-german-shepherds/', 'Start here' ),
	'slicker-brush'      => array( 'Slicker Brush', 'Grooming', 'slicker brush large dog', 'Removes tangles and leaves a tidy finish.', 'Fine bent wires pick up loose hair and separate small tangles behind the ears, on the tail and around the back legs. Choose a large, slightly curved head with some flex, and brush gently.', '/best-brushes-for-german-shepherds/', '' ),
	'deshedding-tool'    => array( 'De-shedding Tool', 'Grooming', 'deshedding tool large dog long hair', 'For the weeks when the whole coat comes out at once.', 'Clears heavy shedding quickly during the spring and fall coat blow. Use it on a dry, tangle-free coat for ten minutes at most, once a week in season. Stop if the skin looks pink.', '/best-brushes-for-german-shepherds/', '' ),
	'tough-rubber-toy'   => array( 'Stuffable Rubber Toy', 'Toys & enrichment', 'extra large tough rubber stuffable dog toy', 'Fill it, freeze it, enjoy the silence.', 'A strong rubber toy for dogs who take things apart. Choose the toughest rubber in a size for large or extra-large dogs, fill it with part of dinner and freeze it. Check it for damage every week.', '/best-toys-for-german-shepherds/', '' ),
	'tug-toy'            => array( 'Long Tug Toy', 'Toys & enrichment', 'long tug toy large dogs', 'A rainy-day workout that needs two of you.', 'A long, soft tug keeps your hands away from teeth and gives strong dogs a good game indoors. Teach “drop it” first, and keep it for playing together.', '/best-toys-for-german-shepherds/', '' ),
	'flirt-pole'         => array( 'Flirt Pole', 'Toys & enrichment', 'flirt pole for large dogs', 'Big energy, small yard.', 'A lure on a rope and pole. A few minutes of chasing with sits and “leave it” in between is a serious workout. Keep the lure low, and wait until puppies have finished growing.', '/best-toys-for-german-shepherds/', '' ),
	'snuffle-mat'        => array( 'Snuffle Mat', 'Toys & enrichment', 'snuffle mat large dogs', 'Ten minutes of sniffing, one tired dog.', 'Scatter dry food in the fabric and let the nose do the work. Good for rainy days, older dogs and dogs who eat too fast. Wash it often and supervise dogs who chew fabric.', '/best-toys-for-german-shepherds/', '' ),
	'long-line'          => array( 'Long Training Line', 'Training & walks', '30 ft long line dog training leash', 'Freedom to sniff, with a safety net.', 'A line of 15 to 30 feet lets your dog explore while you practice recall. Clip it to a harness, never to a collar, and keep it away from other people and dogs.', '/training/better-walks/', '' ),
	'front-clip-harness' => array( 'Front-Clip Harness', 'Training & walks', 'front clip dog harness large', 'Helps strong dogs learn to walk beside you.', 'A well-fitted harness lets the shoulders move freely, and a front clip can help while you’re teaching a loose leash. Measure the chest at its widest point before you order.', '/training/leash-pulling/', '' ),
	'slow-feeder'        => array( 'Slow-Feeder Bowl', 'Feeding', 'slow feeder bowl large dog', 'For dogs who inhale dinner.', 'Ridges make fast eaters work a little harder for each bite. Pick a stable, dishwasher-safe bowl with ridges wide enough for a Shepherd’s nose. Ask your vet about bloat risk and meal routines.', '/nutrition/how-much-to-feed/', '' ),
);
/* The product each /go/ link opens: ASIN and name. Edit a link later under Shepherd Universe > Links. */
$picks = array(
	'undercoat-rake' => array( 'B07P2N8HQH', 'Maxpower Planet undercoat rake' ),
	'slicker-brush' => array( 'B00ZGPI3OY', 'Hertzko slicker brush' ),
	'deshedding-tool' => array( 'B07MZDTG76', 'FURminator de-shedding tool for large, long-haired dogs' ),
	'tough-rubber-toy' => array( 'B0002DHNZA', 'KONG Extreme, XL' ),
	'tug-toy' => array( 'B0996YDBXX', 'Goughnuts tug toy' ),
	'flirt-pole' => array( 'B00HFFXEWE', 'Squishy Face Studio Flirt Pole V2, 36 inch' ),
	'snuffle-mat' => array( 'B07N1JYYCW', 'AWOOF snuffle mat' ),
	'long-line' => array( 'B072MNCJ8K', 'Hi Kiss training leash, 30 ft' ),
	'front-clip-harness' => array( 'B01M8JT6FT', 'rabbitgoo harness, large' ),
	'slow-feeder' => array( 'B00FPKNRG4', 'Outward Hound slow feeder, large' ),
);
$link = static function ( $base, $slug, $title, $target ) use ( &$log ) {
	$old = get_posts( array( 'post_type' => 'su_link', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1, 'meta_key' => '_su_base', 'meta_value' => $base ) );
	if ( $old ) {
		++$log['kept'];
		return;
	}
	$id = wp_insert_post( array( 'post_type' => 'su_link', 'post_name' => $slug, 'post_title' => $title, 'post_status' => 'publish' ) );
	update_post_meta( $id, '_su_base', $base );
	update_post_meta( $id, '_su_target', $target );
	++$log['created'];
};
foreach ( $gear as $slug => $g ) {
	$link( 'go', $slug, $picks[ $slug ][1], 'https://www.amazon.com/dp/' . $picks[ $slug ][0] );
	// The first version opened Amazon searches. Links the owner has changed are left alone.
	$old = get_posts( array( 'post_type' => 'su_link', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1, 'meta_key' => '_su_base', 'meta_value' => 'go' ) )[0];
	if ( $amazon( $g[2] ) === get_post_meta( $old->ID, '_su_target', true ) ) {
		update_post_meta( $old->ID, '_su_target', 'https://www.amazon.com/dp/' . $picks[ $slug ][0] );
		wp_update_post( array( 'ID' => $old->ID, 'post_title' => $picks[ $slug ][1] ) );
		++$log['updated'];
	}
}
/* Partner slots for the pet insurance guide. They stay empty, and the guide says "coming soon", until the owner pastes an affiliate URL. */
foreach ( array( 'fetch-insurance' => 'Fetch pet insurance', 'pets-best-insurance' => 'Pets Best pet insurance', 'lemonade-insurance' => 'Lemonade pet insurance' ) as $slug => $name ) {
	$link( 'go', $slug, $name, '' );
}
foreach ( array( 'd02' => 'free-guide', 'd05' => 'reset', 'd08' => 'reset', 'd12' => 'dog-of-the-week', 'd16' => 'best-brushes-for-german-shepherds', 'd19' => 'quiz', 'd22' => 'best-toys-for-german-shepherds', 'd25' => 'owners-guide', 'd29' => 'owners-guide' ) as $day => $to ) {
	$link( 'fb', $day, 'Facebook day ' . (int) substr( $day, 1 ) . ': ' . $to, home_url( "/$to/?utm_source=facebook&utm_medium=social&utm_campaign=jan27&utm_content=$day" ) );
}

/* ---------- Shop ---------- */
$pcat = array();
$pdesc = array(
	'Grooming'          => 'Rakes, brushes and de-shedding tools for double-coated dogs, with clear advice on what each one does and how often to use it.',
	'Toys & enrichment' => 'Tough toys, tugs and brain games for German Shepherds and other large dogs, sorted by how your dog likes to play.',
	'Training & walks'  => 'Long lines, harnesses and other walking gear that support kind, reward-based training for strong dogs.',
	'Feeding'           => 'Slow feeders and mealtime gear for large dogs, with advice on what to look for before you buy.',
	'Apparel'           => 'Clothing and gifts for people who live with German Shepherds.',
	'Accessories'       => 'Collars, tags, bandanas and other everyday things for large dogs.',
	'Digital guides'    => 'Practical guides and printables from Shepherd Universe, including free downloads for new German Shepherd owners.',
);
foreach ( array_keys( $pdesc ) as $name ) {
	$t             = get_term_by( 'name', esc_html( $name ), 'product_cat' ) ?: get_term_by( 'slug', sanitize_title( $name ), 'product_cat' );
	$pcat[ $name ] = $t ? $t->term_id : wp_insert_term( $name, 'product_cat', array( 'slug' => sanitize_title( $name ) ) )['term_id'];
	if ( ! term_description( $pcat[ $name ] ) ) {
		wp_update_term( $pcat[ $name ], 'product_cat', array( 'description' => $pdesc[ $name ] ) );
	}
}
$product = static function ( $slug, $name, $category, $short, $long, $url, $button, $img, $order, $tags = array(), $badge = '', $desc = '' ) use ( $pcat, &$log ) {
	$old = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ) );
	if ( $old ) {
		++$log['kept'];
		return $old[0]->ID;
	}
	$p = new WC_Product_External();
	$p->set_name( $name );
	$p->set_slug( $slug );
	$p->set_short_description( $short );
	$p->set_description( $long );
	$p->set_product_url( $url );
	$p->set_button_text( $button );
	$p->set_category_ids( array( $pcat[ $category ] ) );
	$p->set_image_id( $img );
	$p->set_menu_order( $order );
	$p->set_reviews_allowed( false );
	$id = $p->save();
	wp_set_object_terms( $id, $tags, 'product_tag' );
	update_post_meta( $id, '_su_badge', $badge );
	update_post_meta( $id, 'rank_math_title', $desc ? $name . ' | Shepherd Universe' : $name . ' for Large Dogs: What to Look For' );
	update_post_meta( $id, 'rank_math_description', wp_html_excerpt( wp_strip_all_tags( $short . ' ' . $long ), 155, '…' ) );
	++$log['created'];
	return $id;
};
$h = untrailingslashit( home_url() );
$o = 10;
$gear_note = static fn( $slug ) => '<p>Our shortlist pick is the <strong>' . $picks[ $slug ][1] . '</strong>. We chose it for its type and size and haven’t tested it ourselves, so check the current size, price and reviews on Amazon before you buy.</p>';
foreach ( $gear as $slug => $g ) {
	$product( $slug, $g[0], $g[1], $g[3], '<p>' . $g[4] . '</p><p>Read more: <a href="' . $h . $g[5] . '">our full guide</a>.</p>' . $gear_note( $slug ), "$h/go/$slug/", 'View on Amazon', $media[ $slug ], $o++, in_array( $slug, array( 'undercoat-rake', 'tough-rubber-toy', 'long-line', 'slow-feeder' ), true ) ? array( 'recommended' ) : array(), $g[6] );
}
$product( 'german-shepherd-owners-guide', 'The German Shepherd Bundle', 'Digital guides', 'Two PDF guides for biting puppies and calm walks.', '<p>Two printable PDF guides and a bonus.</p>', "$h/owners-guide/", 'See the bundle', $media['cover-bundle'], 1, array(), 'Digital guide', 'x' );
$product( 'free-guide-10-mistakes', '10 Mistakes New Shepherd Owners Make', 'Digital guides', 'Free PDF: the ten most common mistakes and how to fix each one.', '<p>A short, practical guide with a printable checklist.</p>', "$h/free-guide/", 'Get it free', $media['cover-free-guide'], 2, array(), 'Free', 'x' );
/* Club passes: drafts without a price. The owner sets the price and publishes them. */
foreach ( array( 'club-pass-month' => array( 'Shepherd Club: one month', 30 ), 'club-pass-year' => array( 'Shepherd Club: one year', 365 ) ) as $slug => $c ) {
	if ( ! get_posts( array( 'post_type' => 'product', 'name' => $slug, 'post_status' => array( 'any', 'trash' ), 'posts_per_page' => 1 ) ) ) {
		$p = new WC_Product_Simple();
		$p->set_name( $c[0] );
		$p->set_slug( $slug );
		$p->set_status( 'draft' );
		$p->set_virtual( true );
		$p->set_sold_individually( true );
		$p->set_catalog_visibility( 'hidden' );
		$p->set_short_description( 'Club membership for ' . $c[1] . ' days. It ends by itself and never renews without you.' );
		$p->update_meta_data( '_su_club_days', $c[1] );
		$p->save();
		++$log['created'];
	}
}
$product( 'reset-calendar', '30-Day Shepherd Reset Calendar', 'Digital guides', 'Free printable calendar: one small task a day for 30 days.', '<p>Better walks, calmer evenings and a stronger recall.</p>', "$h/reset/", 'Join free', $media['cover-reset'], 3, array(), 'Free', 'x' );
/* New covers for the free downloads. */
foreach ( array( 'free-guide-10-mistakes' => 'cover-free-guide', 'reset-calendar' => 'cover-reset' ) as $slug => $img ) {
	$old = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ) );
	if ( $old && preg_match( '/^cover-/', (string) get_post_meta( get_post_thumbnail_id( $old[0] ), '_su_seed_file', true ) ) ) {
		set_post_thumbnail( $old[0], $media[ $img ] );
	}
}

/* 4:3 pictures, "best for" tags and buying notes. Pictures and texts the owner has changed are left alone. */
$notes = array(
	'undercoat-rake'               => array( 'gear-undercoat-rake', 'Heavy shedders', 'Look for rounded teeth, and use light strokes. Skip sore or broken skin.' ),
	'slicker-brush'                => array( 'gear-slicker-brush', 'Tangles and finishing', 'Choose fine, flexible pins. Press them on your own arm first: they shouldn’t scratch.' ),
	'deshedding-tool'              => array( 'gear-deshedding-tool', 'Big seasonal sheds', 'Match the tool to your dog’s size and coat length. Go gently: too much can thin the coat.' ),
	'tough-rubber-toy'             => array( 'gear-tough-rubber-toy', 'Strong chewers', 'Size up, so it can’t slip behind the back teeth. Throw it out once pieces come off.' ),
	'tug-toy'                      => array( 'gear-tug-toy', 'Playing together', 'Pick one long enough to keep teeth away from your hands. Put it away between games.' ),
	'flirt-pole'                   => array( 'gear-flirt-pole', 'High energy, small yards', 'Check the cord and lure before every game. Wait until puppies have finished growing.' ),
	'snuffle-mat'                  => array( 'gear-snuffle-mat', 'Rainy days and seniors', 'Tug the fabric strips first: they shouldn’t pull out. Check for tears after each use, and don’t leave a chewer alone with it.' ),
	'long-line'                    => array( 'gear-long-line', 'Recall practice', 'Check the grip. A line that runs through your hand can burn it, so look for a padded handle, wear gloves and never wrap it around your hand.' ),
	'front-clip-harness'           => array( 'gear-front-clip-harness', 'Dogs who pull', 'Check that the listing shows a leash ring on the chest, not only on the back. Measure the widest part of the chest.' ),
	'slow-feeder'                  => array( 'gear-slow-feeder', 'Fast eaters', 'Look for a base that doesn’t slide, and ridges wide enough for a long muzzle.' ),
	'german-shepherd-owners-guide' => array( 'guide-bundle', 'Biting puppies and leash trouble', '' ),
	'free-guide-10-mistakes'       => array( 'guide-free-guide', 'New owners', '' ),
	'reset-calendar'               => array( 'guide-reset', 'Building a routine', '' ),
);
foreach ( $notes as $slug => $n ) {
	$old = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) )[0] ?? 0;
	if ( ! $old ) {
		continue;
	}
	if ( ! get_post_thumbnail_id( $old ) || get_post_meta( get_post_thumbnail_id( $old ), '_su_seed_file', true ) ) {
		set_post_thumbnail( $old, $media[ $n[0] ] );
	}
	foreach ( array( '_su_best_for' => $n[1], '_su_check' => $n[2] ) as $key => $text ) {
		if ( ! metadata_exists( 'post', $old, $key ) ) {
			update_post_meta( $old, $key, $text );
		}
	}
	wc_delete_product_transients( $old );
}
/* Header photos of the shop and its sections: only where none is set. */
$shop_page = wc_get_page_id( 'shop' );
if ( $shop_page > 0 && ! has_post_thumbnail( $shop_page ) ) {
	set_post_thumbnail( $shop_page, $photo( 'gsd-ball' ) );
}
foreach ( array( 'Grooming' => 'gsd-resting', 'Toys & enrichment' => 'gsd-lawn', 'Training & walks' => 'gsd-stick-walk', 'Feeding' => 'lab-lick', 'Digital guides' => 'gsd-puppy-deck' ) as $name => $ph ) {
	if ( ! get_term_meta( $pcat[ $name ], 'thumbnail_id', true ) ) {
		update_term_meta( $pcat[ $name ], 'thumbnail_id', $photo( $ph ) );
	}
}

/* American spelling in the product texts from the first version. */
foreach ( array_keys( $gear ) as $slug ) {
	$old = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ) );
	$fix = static fn( $s ) => str_replace( array( ' sofa', 'practise ' ), array( ' couch', 'practice ' ), $s );
	if ( $old && str_contains( $old[0]->post_content, 'The button opens current options on Amazon' ) ) { // Now one product, not a search.
		$old[0]->post_content = preg_replace( '~<p>We recommend this type of product\..*?</p>~s', $gear_note( $slug ), $old[0]->post_content );
		wp_update_post( wp_slash( array( 'ID' => $old[0]->ID, 'post_content' => $old[0]->post_content ) ) );
		update_post_meta( $old[0]->ID, '_button_text', 'View on Amazon' );
	}
	if ( $old && $fix( $old[0]->post_excerpt . $old[0]->post_content ) !== $old[0]->post_excerpt . $old[0]->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $old[0]->ID, 'post_excerpt' => $fix( $old[0]->post_excerpt ), 'post_content' => $fix( $old[0]->post_content ) ) ) );
	}
}

global $wpdb;
$wpdb->query( "UPDATE $wpdb->postmeta SET meta_value = REPLACE( meta_value, 'practise ', 'practice ' ) WHERE meta_key = 'rank_math_description'" );

/* The guide product became the bundle that is really on sale. */
$old = get_posts( array( 'post_type' => 'product', 'name' => 'german-shepherd-owners-guide', 'post_status' => 'any', 'posts_per_page' => 1 ) );
if ( $old && ! get_post_meta( $old[0]->ID, '_su_bundle', true ) ) {
	$p = wc_get_product( $old[0]->ID );
	$p->set_name( 'The German Shepherd Bundle' );
	$p->set_short_description( 'Two PDF guides: a 4-week plan for puppy biting and an 8-week plan for calm walks. ' . $set['guide_price'] . '.' );
	$p->set_description( '<p>Land Shark to Best Friend (52 pages), Calm on the Leash (59 pages) and a 16-page bonus guide to the mistakes new owners make most. Reward-based, printable and easy to follow.</p>' );
	$p->set_button_text( 'See the bundle' );
	$p->set_image_id( $media['cover-bundle'] );
	$p->save();
	update_post_meta( $p->get_id(), '_su_bundle', 1 );
	update_post_meta( $p->get_id(), 'rank_math_title', 'The German Shepherd Bundle | Shepherd Universe' );
	update_post_meta( $p->get_id(), 'rank_math_description', 'Two German Shepherd training guides in one PDF bundle: puppy biting and calm leash walks, plus a bonus guide for new owners.' );
}

/* ---------- Reels (covers and links from our own Facebook page) ---------- */
foreach ( array(
	'reel-trust'  => array( '3 signs your Shepherd truly trusts you', '895046143666872' ),
	'reel-bath'   => array( 'Selective hearing level: German Shepherd', '1153798764243368' ),
	'reel-talk'   => array( 'If only I could talk, I’d say how happy I am', '2596605127477813' ),
	'reel-dinner' => array( 'Thanksgiving: before dinner vs. after dinner', '1980621859565255' ),
) as $slug => $r ) {
	if ( get_posts( array( 'post_type' => 'su_reel', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ) ) ) {
		continue;
	}
	$id = wp_insert_post( array( 'post_type' => 'su_reel', 'post_name' => $slug, 'post_title' => $r[0], 'post_status' => 'publish', 'menu_order' => ++$reel_order ) );
	update_post_meta( $id, '_su_reel_url', 'https://www.facebook.com/reel/' . $r[1] . '/' );
	set_post_thumbnail( $id, $import( $root . '/content/reels/' . $slug . '.jpg', $r[0] ) );
	++$log['created'];
}
$shop = wc_get_page_id( 'shop' );
if ( $shop > 0 ) {
	update_post_meta( $shop, 'rank_math_title', 'Shop: Dog Gear and Guides We’d Recommend' );
	update_post_meta( $shop, 'rank_math_description', 'Grooming tools, toys, walking gear and digital guides chosen for German Shepherds and other large dogs, with clear advice on what to look for.' );
}
foreach ( array( 'cart', 'checkout', 'myaccount' ) as $w ) {
	if ( ( $id = wc_get_page_id( $w ) ) > 0 ) {
		update_post_meta( $id, 'rank_math_robots', array( 'noindex' ) );
	}
}
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_currency', 'USD' );

/* ---------- Menus ---------- */
$locations = get_theme_mod( 'nav_menu_locations', array() );
$names     = array( 'primary' => 'Main menu', 'utility' => 'Top bar', 'footer_explore' => 'Footer: Explore', 'footer_shop' => 'Footer: Shop', 'footer_company' => 'Footer: Company', 'footer_legal' => 'Footer: Legal' );
foreach ( $names as $loc => $name ) {
	$have = wp_get_nav_menu_object( $name );
	$new  = '3' !== (string) get_option( '_su_menu_rev' ) && 'footer_legal' !== $loc; // The redesign changed these menus once.
	if ( $have && ! $new ) {
		$locations[ $loc ] = $have->term_id;
		continue;
	}
	foreach ( $have ? (array) wp_get_nav_menu_items( $have->term_id, array( 'post_status' => 'any' ) ) : array() as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$menu = $have ? $have->term_id : wp_create_nav_menu( $name );
	$add = static function ( $slug, $label, $parent = 0 ) use ( $menu, $page, $shop ) {
		$pid = 'shop' === $slug ? $shop : ( $page[ $slug ] ?? 0 );
		if ( ! $pid ) {
			WP_CLI::warning( "Menu item without page: $slug" );
			return 0;
		}
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $pid, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) );
	};
	foreach ( sue_default_menu( $loc ) as $slug => $label ) {
		$item = $add( $slug, is_array( $label ) ? $label[0] : $label );
		foreach ( is_array( $label ) ? $label[1] : array() as $sub => $sub_label ) {
			$add( $sub, $sub_label, $item );
		}
	}
	$locations[ $loc ] = $menu;
}
set_theme_mod( 'nav_menu_locations', $locations );
update_option( '_su_menu_rev', '3' );
/* Pages added later join the existing menus once. Nothing else in the menus changes, and an item the owner removes stays removed. */
if ( ! get_option( '_su_menu_tools' ) ) {
	foreach ( array( 'primary' => array( 'best-pet-insurance-for-german-shepherds' => 'Pet Insurance', 'puppy-weight-calculator' => 'Puppy Weight Calculator' ), 'footer_shop' => array( 'puppy-weight-calculator' => 'Puppy Weight Calculator', 'best-pet-insurance-for-german-shepherds' => 'Pet Insurance Guide' ) ) as $loc => $adds ) {
		$items  = (array) wp_get_nav_menu_items( $locations[ $loc ] );
		$parent = 0;
		foreach ( $items as $i ) {
			$parent = 'primary' === $loc && (int) $i->object_id === (int) $page['guides'] ? $i->ID : $parent;
		}
		foreach ( $adds as $slug => $label ) {
			if ( ! in_array( (int) $page[ $slug ], array_map( static fn( $i ) => (int) $i->object_id, $items ), true ) ) {
				wp_update_nav_menu_item( $locations[ $loc ], 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $page[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) );
			}
		}
	}
	update_option( '_su_menu_tools', 1 );
}
$legal = $locations['footer_legal'];
if ( ! get_option( '_su_menu_refund' ) ) {
	if ( ! in_array( (int) $page['refund-policy'], array_map( static fn( $i ) => (int) $i->object_id, (array) wp_get_nav_menu_items( $legal ) ), true ) ) {
		wp_update_nav_menu_item( $legal, 0, array( 'menu-item-title' => 'Refunds', 'menu-item-object' => 'page', 'menu-item-object-id' => $page['refund-policy'], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	}
	$have = array_map( static fn( $i ) => (int) $i->object_id, (array) wp_get_nav_menu_items( $locations['primary'] ) );
	foreach ( (array) wp_get_nav_menu_items( $locations['primary'] ) as $i ) {
		if ( (int) $i->object_id === (int) $page['guides'] && ! in_array( (int) $page['academy'], $have, true ) ) {
			wp_update_nav_menu_item( $locations['primary'], 0, array( 'menu-item-title' => 'Academy', 'menu-item-object' => 'page', 'menu-item-object-id' => $page['academy'], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $i->ID ) );
		}
	}
	update_option( '_su_menu_refund', 1 );
}
if ( ! in_array( (int) $page['photo-credits'], array_map( static fn( $i ) => (int) $i->object_id, (array) wp_get_nav_menu_items( $legal ) ), true ) ) {
	wp_update_nav_menu_item( $legal, 0, array( 'menu-item-title' => 'Photo Credits', 'menu-item-object' => 'page', 'menu-item-object-id' => $page['photo-credits'], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
}

/* ---------- Search engines (Rank Math) ---------- */
$t = get_option( 'rank-math-options-titles', array() );
$t = array_merge(
	$t,
	array(
		'title_separator'         => '|',
		'knowledgegraph_type'     => 'company',
		'knowledgegraph_name'     => 'Shepherd Universe',
		'website_name'            => 'Shepherd Universe',
		'open_graph_image'        => wp_get_attachment_url( $media['gsd-hero'] ),
		'open_graph_image_id'     => $media['gsd-hero'],
		'twitter_card_type'       => 'summary_large_image',
		'social_url_facebook'     => $set['social_facebook'],
		'disable_author_archives' => 'on',
		'disable_date_archives'   => 'on',
		'tax_product_cat_description' => '%term_description%',
		'pt_post_title'           => '%title%',
		'pt_page_title'           => '%title% %sep% %sitename%',
		'pt_post_default_article_type' => 'BlogPosting',
		'pt_page_default_rich_snippet' => 'off',
		'pt_product_default_rich_snippet' => 'off',
		'tax_post_tag_custom_robots' => 'on',
		'tax_post_tag_robots'     => array( 'noindex' ),
		'tax_category_custom_robots' => 'on',
		'tax_category_robots'     => array( 'noindex' ),
		'tax_product_tag_custom_robots' => 'on',
		'tax_product_tag_robots'  => array( 'noindex' ),
	)
);
update_option( 'rank-math-options-titles', $t );
$s = get_option( 'rank-math-options-sitemap', array() );
$s = array_merge( $s, array( 'pt_post_sitemap' => 'on', 'pt_page_sitemap' => 'on', 'pt_product_sitemap' => 'on', 'pt_su_breed_sitemap' => 'on', 'pt_su_course_sitemap' => 'on', 'pt_attachment_sitemap' => 'off', 'tax_category_sitemap' => 'off', 'tax_post_tag_sitemap' => 'off', 'authors_sitemap' => 'off' ) );
update_option( 'rank-math-options-sitemap', $s );
$g = get_option( 'rank-math-options-general', array() );
$g['breadcrumbs'] = 'off';
$g['usage_tracking'] = 'off';
update_option( 'rank-math-options-general', $g );
update_option( 'rank_math_modules', array( 'link-counter', 'sitemap', 'rich-snippet', 'woocommerce' ) );
update_option( 'rank_math_registration_skip', 1 ); // Same as choosing “Skip” in the setup wizard: no Rank Math account needed.
update_option( 'rank_math_is_configured', true );
update_option( 'rank_math_wizard_completed', true );

sup_check_links();
sup_rebuild_roots();
sup_link_rules();
sup_root_rules();
update_option( 'rewrite_rules', '' );
wp_cache_flush();
WP_CLI::success( sprintf( 'Created %d, updated %d, left alone %d. Images: %d.', $log['created'], $log['updated'], $log['kept'], count( $media ) ) );
