<?php
/**
 * Shepherd Core — integration checks run inside WordPress (Phase 2).
 *
 *   tools/wp eval-file tests/php/run-checks.php
 *
 * Creates throwaway users (one per role), asserts allowed AND denied
 * capabilities, then deletes them. Exits non-zero on any failure.
 * A full PHPUnit + WP test-suite setup is planned once there is more logic.
 *
 * @package ShepherdCore
 */

$pass = 0;
$fail = 0;
$check = static function ( string $name, bool $ok, string $detail = '' ) use ( &$pass, &$fail ) {
	$ok ? $pass++ : $fail++;
	WP_CLI::log( ( $ok ? 'PASS  ' : 'FAIL  ' ) . $name . ( ! $ok && $detail ? "\n      $detail" : '' ) );
};

// ---------- Roles: allowed / denied matrix ----------
$matrix = array(
	'su_platform_manager'    => array(
		'allow' => array( 'publish_posts', 'edit_others_posts', 'edit_pages', 'moderate_comments', 'list_users', 'su_moderate_community', 'su_manage_listings', 'su_manage_leads' ),
		'deny'  => array( 'manage_options', 'activate_plugins', 'install_plugins', 'edit_plugins', 'switch_themes', 'edit_theme_options', 'edit_users', 'create_users', 'promote_users', 'delete_users', 'unfiltered_html', 'update_core' ),
	),
	'su_magazine_editor'     => array(
		'allow' => array( 'publish_posts', 'edit_others_posts', 'delete_others_posts', 'manage_categories', 'moderate_comments', 'upload_files' ),
		'deny'  => array( 'edit_pages', 'publish_pages', 'list_users', 'manage_options', 'activate_plugins', 'unfiltered_html', 'su_moderate_community', 'su_manage_leads', 'su_manage_listings' ),
	),
	'su_community_moderator' => array(
		'allow' => array( 'read', 'su_moderate_community' ),
		'deny'  => array( 'edit_posts', 'publish_posts', 'moderate_comments', 'upload_files', 'list_users', 'manage_options', 'su_manage_leads', 'su_manage_listings' ),
	),
	'su_member'              => array(
		'allow' => array( 'read', 'su_manage_own_dogs', 'edit_su_dogs', 'publish_su_dogs', 'delete_su_dogs' ),
		'deny'  => array( 'edit_posts', 'upload_files', 'moderate_comments', 'list_users', 'manage_options', 'su_moderate_community', 'su_submit_listings', 'su_manage_leads', 'edit_others_su_dogs', 'delete_others_su_dogs', 'read_private_su_dogs' ),
	),
	'su_directory_pro'       => array(
		'allow' => array( 'read', 'su_submit_listings', 'su_manage_own_dogs' ),
		'deny'  => array( 'edit_posts', 'upload_files', 'su_manage_listings', 'su_moderate_community', 'manage_options' ),
	),
	'su_partnership_manager' => array(
		'allow' => array( 'read', 'su_manage_leads' ),
		'deny'  => array( 'edit_posts', 'upload_files', 'list_users', 'su_moderate_community', 'su_manage_listings', 'manage_options' ),
	),
);

$created = array();
foreach ( $matrix as $role => $caps ) {
	$check( "role exists: $role", (bool) get_role( $role ) );
	$uid = wp_insert_user(
		array(
			'user_login' => 'su_test_' . $role . '_' . wp_rand(),
			'user_pass'  => wp_generate_password( 24 ),
			'user_email' => $role . wp_rand() . '@example.test',
			'role'       => $role,
		)
	);
	if ( is_wp_error( $uid ) ) {
		$check( "create test user for $role", false, $uid->get_error_message() );
		continue;
	}
	$created[] = $uid;
	$user = get_user_by( 'id', $uid );
	foreach ( $caps['allow'] as $cap ) {
		$check( "$role CAN $cap", $user->has_cap( $cap ) );
	}
	foreach ( $caps['deny'] as $cap ) {
		$check( "$role CANNOT $cap", ! $user->has_cap( $cap ) );
	}
}

$admin = get_role( 'administrator' );
foreach ( ShepherdCore\Roles::CAPS as $cap ) {
	$check( "administrator has $cap", $admin && $admin->has_cap( $cap ) );
}

// ---------- Registration default role ----------
$check( 'default role for new registrations is su_member', 'su_member' === get_option( 'default_role' ), get_option( 'default_role' ) );

// ---------- Taxonomies ----------
$check( 'su_breed taxonomy registered', taxonomy_exists( 'su_breed' ) );
$check( 'su_breed attached to posts', in_array( 'post', get_taxonomy( 'su_breed' )->object_type, true ) );
$check( 'su_breed: members cannot create breeds', 'manage_categories' === get_taxonomy( 'su_breed' )->cap->edit_terms );
foreach ( array_keys( ShepherdCore\Taxonomies::MAGAZINE_CATEGORIES ) as $slug ) {
	$check( "magazine category exists: $slug", (bool) term_exists( $slug, 'category' ) );
}
$check( "'trending' tag exists", (bool) term_exists( 'trending', 'post_tag' ) );

// ---------- Magazine routes ----------
$post = get_posts( array( 'numberposts' => 1 ) );
if ( $post ) {
	$url = get_permalink( $post[0] );
	$check( 'article permalink follows /magazine/{category}/{slug}/', (bool) preg_match( '#/magazine/[^/]+/[^/]+/$#', $url ), $url );
	$check( 'article permalink resolves to the article', url_to_postid( $url ) === $post[0]->ID, $url );
}

// ---------- Section visibility ----------
$sv = static fn( string $class, string $html ) => ShepherdCore\SectionVisibility::filter( $html, array( 'attrs' => array( 'className' => $class ) ) );
$empty_query = '<section class="su-auto-hide"><div class="wp-block-query"></div></section>';
$full_query  = '<section class="su-auto-hide"><ul class="wp-block-post-template"><li class="wp-block-post post-1"></li></ul></section>';
$check( 'su-auto-hide hides a section whose query found nothing', '' === $sv( 'su-auto-hide', $empty_query ) );
$check( 'su-auto-hide keeps a section whose query found posts', '' !== $sv( 'su-auto-hide', $full_query ) );

$preview = get_option( 'su_design_preview' );
update_option( 'su_design_preview', 0 );
$check( 'su-requires-store shown now that WooCommerce is active', class_exists( 'WooCommerce' ) === ( '' !== $sv( 'su-requires-store', '<section>x</section>' ) ) );
$check( 'su-requires-community hidden while BuddyPress inactive (preview off)', '' === $sv( 'su-requires-community', '<section>x</section>' ) );
$check( 'su-requires-partners shown (always active)', '' !== $sv( 'su-requires-partners', '<section>x</section>' ) );
$check( 'su-preview-only hidden when preview off', '' === $sv( 'su-preview-only', '<section>x</section>' ) );
$check( 'unknown module is treated as inactive', '' === $sv( 'su-requires-nonsense', '<section>x</section>' ) );
update_option( 'su_design_preview', 1 );
$check( 'su-preview-only shown when preview on (local)', '' !== $sv( 'su-preview-only', '<section>x</section>' ) );
update_option( 'su_design_preview', $preview );

$check( 'checkout is disabled', false === ShepherdCore\Modules::checkout_enabled() );

// ---------- Dog profiles: ownership and visibility ----------
$owner_a = wp_insert_user( array( 'user_login' => 'su_test_owner_a_' . wp_rand(), 'user_pass' => wp_generate_password( 24 ), 'user_email' => wp_rand() . 'a@example.test', 'role' => 'su_member' ) );
$owner_b = wp_insert_user( array( 'user_login' => 'su_test_owner_b_' . wp_rand(), 'user_pass' => wp_generate_password( 24 ), 'user_email' => wp_rand() . 'b@example.test', 'role' => 'su_member' ) );
$staff   = wp_insert_user( array( 'user_login' => 'su_test_staff_' . wp_rand(), 'user_pass' => wp_generate_password( 24 ), 'user_email' => wp_rand() . 's@example.test', 'role' => 'su_platform_manager' ) );
$created = array_merge( $created, array( $owner_a, $owner_b, $staff ) );
$dog     = wp_insert_post( array( 'post_type' => 'su_dog', 'post_status' => 'publish', 'post_title' => 'Test Dog', 'post_author' => $owner_a ) );
update_post_meta( $dog, 'su_visibility', 'private' );
$check( 'owner can edit their own dog', user_can( $owner_a, 'edit_post', $dog ) );
$check( 'owner can delete their own dog', user_can( $owner_a, 'delete_post', $dog ) );
$check( 'another member CANNOT edit someone else\'s dog', ! user_can( $owner_b, 'edit_post', $dog ) );
$check( 'another member CANNOT delete someone else\'s dog', ! user_can( $owner_b, 'delete_post', $dog ) );
$check( 'platform manager can edit any dog', user_can( $staff, 'edit_post', $dog ) );
$check( 'private dog: visible to owner', ShepherdCore\Dogs::can_view( $dog, $owner_a ) );
$check( 'private dog: hidden from other members', ! ShepherdCore\Dogs::can_view( $dog, $owner_b ) );
$check( 'private dog: hidden from visitors', ! ShepherdCore\Dogs::can_view( $dog, 0 ) || is_user_logged_in() );
update_post_meta( $dog, 'su_visibility', 'members' );
$check( 'members-only dog: visible to other members', ShepherdCore\Dogs::can_view( $dog, $owner_b ) );
$check( 'invalid visibility value is sanitised to "members"', 'members' === sanitize_meta( 'su_visibility', 'everyone!', 'post', 'su_dog' ) );
$check( 'future date of birth is rejected', '' === ShepherdCore\Dogs::sanitize_date( gmdate( 'Y-m-d', time() + 30 * DAY_IN_SECONDS ) ) );
$check( 'gallery is capped at 12 images', 12 === count( sanitize_meta( 'su_gallery', range( 1, 20 ), 'post', 'su_dog' ) ) );
wp_delete_post( $dog, true );

// ---------- Store: checkout lock ----------
if ( class_exists( 'WC_Product_Simple' ) ) {
	$simple = new WC_Product_Simple();
	$simple->set_name( 'Lock test' );
	$simple->set_regular_price( '10' );
	$simple->set_status( 'publish' );
	$simple->save();
	$check( 'regular (non-affiliate) products are NOT purchasable while checkout is locked', ! $simple->is_purchasable() );
	$simple->delete( true );
	$check( 'no payment gateway is enabled', 0 === count( array_filter( WC()->payment_gateways()->payment_gateways(), static fn( $g ) => 'yes' === $g->enabled ) ) );
	$demo = get_posts( array( 'post_type' => 'product', 'numberposts' => 1, 'meta_key' => '_su_demo' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $demo ) {
		$check( 'demo products carry the _su_demo flag', ShepherdCore\Store::is_demo( $demo[0]->ID ) );
		$check( 'product reviews are disabled', 'no' === get_option( 'woocommerce_enable_reviews' ) );
	}
}

// ---------- Saved articles ----------
$reader = wp_insert_user( array( 'user_login' => 'su_test_reader_' . wp_rand(), 'user_pass' => wp_generate_password( 24 ), 'user_email' => 'reader' . wp_rand() . '@example.test', 'role' => 'su_member' ) );
$created[] = $reader;
$some_post = get_posts( array( 'numberposts' => 2 ) );
if ( count( $some_post ) === 2 ) {
	ShepherdCore\Saved::set( $reader, $some_post[0]->ID, true );
	ShepherdCore\Saved::set( $reader, $some_post[1]->ID, true );
	$check( 'saved articles: newest first', ShepherdCore\Saved::get( $reader ) === array( $some_post[1]->ID, $some_post[0]->ID ) );
	ShepherdCore\Saved::set( $reader, $some_post[1]->ID, false );
	$check( 'saved articles: unsave removes it', ShepherdCore\Saved::get( $reader ) === array( $some_post[0]->ID ) );
	$exp = apply_filters( 'wp_privacy_personal_data_exporters', array() );
	$out = call_user_func( $exp['shepherd-saved']['callback'], get_userdata( $reader )->user_email );
	$check( 'privacy export includes saved articles', 1 === count( $out['data'] ) );
	$era = apply_filters( 'wp_privacy_personal_data_erasers', array() );
	$res = call_user_func( $era['shepherd-saved']['callback'], get_userdata( $reader )->user_email );
	$check( 'privacy erase clears saved articles', $res['items_removed'] && array() === ShepherdCore\Saved::get( $reader ) );
}
for ( $i = 1; $i <= 505; $i++ ) {
	$ids_cap = ShepherdCore\Saved::set( $reader, $i, true );
}
$check( 'saved articles are capped at 500', 500 === count( $ids_cap ) );
delete_user_meta( $reader, ShepherdCore\Saved::META );
$check( 'saved REST route registered', array_key_exists( '/shepherd/v1/saved/(?P<id>\\d+)', rest_get_server()->get_routes() ) );

// ---------- Editorial checklist ----------
$draft = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => 'Checklist test', 'post_content' => 'See /shop/ gear.' ) );
$c     = ShepherdCore\Editorial::checks( get_post( $draft ) );
$check( 'checklist flags missing featured image, standfirst and sources', ! $c['Featured image set'] && ! $c['Standfirst written (Excerpt)'] && ! $c['Sources & references added'] );
$check( 'checklist adds the affiliate reminder when an article links to the shop', count( $c ) === 6 );
wp_delete_post( $draft, true );

// ---------- Rank Math sitemap privacy ----------
$row  = (object) array( 'ID' => 0, 'post_type' => 'su_dog' );
$priv = get_posts( array( 'post_type' => 'su_dog', 'numberposts' => 1, 'meta_key' => 'su_visibility', 'meta_value' => 'private' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
$pub  = get_posts( array( 'post_type' => 'su_dog', 'numberposts' => 1, 'meta_key' => 'su_visibility', 'meta_value' => 'public' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( $priv && $pub ) {
	$check( 'Rank Math sitemap: private dog row is excluded', false === ShepherdCore\Dogs::rank_math_sitemap_entry( array( 'loc' => 'x' ), 'post', (object) array( 'ID' => $priv[0]->ID, 'post_type' => 'su_dog' ) ) );
	$check( 'Rank Math sitemap: public dog row is kept', is_array( ShepherdCore\Dogs::rank_math_sitemap_entry( array( 'loc' => 'x' ), 'post', (object) array( 'ID' => $pub[0]->ID, 'post_type' => 'su_dog' ) ) ) );
}
$check( 'Rank Math: Instant Indexing (external pings) disabled', ! in_array( 'instant-indexing', (array) get_option( 'rank_math_modules' ), true ) );

// ---------- 0.5.0 platform modules ----------
foreach ( array( 'su_film', 'su_course', 'su_listing', 'su_enquiry' ) as $pt ) {
	$check( "post type registered: $pt", post_type_exists( $pt ) );
}
$check( 'enquiries are not public', ! get_post_type_object( 'su_enquiry' )->public && ! get_post_type_object( 'su_enquiry' )->publicly_queryable );
$check( 'enquiries cannot be created from the admin UI', 'do_not_allow' === get_post_type_object( 'su_enquiry' )->cap->create_posts );
foreach ( array( 'su_film_cat' => 7, 'su_course_cat' => 7, 'su_service' => 7 ) as $tax => $n ) {
	$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
	$check( "$tax seeded with $n terms", ! is_wp_error( $terms ) && count( $terms ) === $n, is_wp_error( $terms ) ? $terms->get_error_message() : (string) count( $terms ) );
}
foreach ( array( 'german-shepherds', 'training', 'behaviour', 'health', 'nutrition', 'puppies', 'senior-dogs' ) as $slug ) {
	$check( "new magazine category exists: $slug", (bool) term_exists( $slug, 'category' ) );
}
$check( 'product category training-equipment exists', (bool) term_exists( 'training-equipment', 'product_cat' ) );
// Film URL parsing: only YouTube / Vimeo, privacy-enhanced embeds.
$yt = ShepherdCore\Films::video( 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' );
$check( 'film: YouTube link becomes a youtube-nocookie embed', is_array( $yt ) && str_contains( $yt['embed'] ?? '', 'youtube-nocookie.com/embed/dQw4w9WgXcQ' ), wp_json_encode( $yt ) );
$vm = ShepherdCore\Films::video( 'https://vimeo.com/76979871' );
$check( 'film: Vimeo link becomes a dnt=1 player embed', is_array( $vm ) && str_contains( $vm['embed'] ?? '', 'player.vimeo.com/video/76979871' ) && str_contains( $vm['embed'] ?? '', 'dnt=1' ), wp_json_encode( $vm ) );
$check( 'film: other hosts are rejected', ! ShepherdCore\Films::video( 'https://evil.example/video.mp4' ) );
$check( 'film: demo films have no video URL (no fake players)', array() === get_posts( array( 'post_type' => 'su_film', 'numberposts' => -1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_su_demo', 'value' => '1' ), array( 'key' => 'su_video_url', 'value' => '', 'compare' => '!=' ) ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
// Breeds: ten profiles with every section and sources.
$breed_slugs = array( 'german-shepherd', 'golden-retriever', 'labrador-retriever', 'french-bulldog', 'goldendoodle', 'border-collie', 'rottweiler', 'siberian-husky', 'beagle', 'dachshund' );
foreach ( $breed_slugs as $slug ) {
	$t       = get_term_by( 'slug', $slug, 'su_breed' );
	$missing = $t ? array_filter( array_keys( ShepherdCore\Breeds::SECTIONS ), static fn( $k ) => '' === trim( (string) get_term_meta( $t->term_id, 'su_breed_' . $k, true ) ) ) : array( 'term' );
	$check( "breed profile complete: $slug", ! $missing, 'missing: ' . implode( ', ', $missing ) );
}
// Directory: verified flag rules.
$listing = get_posts( array( 'post_type' => 'su_listing', 'numberposts' => 1 ) );
if ( $listing ) {
	$check( 'demo listings are never verified', ! get_post_meta( $listing[0]->ID, 'su_verified', true ) );
	$author = get_users( array( 'role' => 'su_member', 'number' => 1 ) );
	$check( 'members cannot set the verified flag', ! $author || ! user_can( $author[0], 'edit_others_posts' ) );
}
// Academy: no course is purchasable or open in the demo.
$open = get_posts( array( 'post_type' => 'su_course', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => 'su_course_status', 'meta_value' => 'open' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
$check( 'no demo course is marked open for enrolment', array() === $open );
// Affiliate: route, robots and prices.
global $wp_rewrite;
$check( '/go/ID rewrite rule registered', isset( get_option( 'rewrite_rules' )['^go/([0-9]+)/?$'] ) );
$check( 'robots.txt disallows /go/ when the site is public', str_contains( apply_filters( 'robots_txt', "User-agent: *\n", 1 ), 'Disallow: /go/' ) );
// SEO guard: demo items excluded from sitemaps.
$demo_film = get_posts( array( 'post_type' => 'su_film', 'numberposts' => 1, 'meta_key' => '_su_demo', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( $demo_film ) {
	$check( 'sitemap: demo film row is excluded', false === ShepherdCore\Seo::sitemap_entry( array( 'loc' => 'x' ), 'post', $demo_film[0] ) );
}
$check( 'sitemap: a normal article row is kept', is_array( ShepherdCore\Seo::sitemap_entry( array( 'loc' => 'x' ), 'post', get_posts( array( 'numberposts' => 1 ) )[0] ) ) );
// Trending + partnerships plumbing.
$check( 'view beacon REST route registered', (bool) array_filter( array_keys( rest_get_server()->get_routes() ), static fn( $r ) => str_starts_with( $r, '/shepherd/v1/view' ) ) );
$check( 'partner form handler registered for visitors', has_action( 'admin_post_nopriv_su_partner' ) && has_action( 'admin_post_su_partner' ) );
$check( 'enquiry privacy exporter registered', array_key_exists( 'shepherd-enquiries', apply_filters( 'wp_privacy_personal_data_exporters', array() ) ) );
$check( 'enquiry privacy eraser registered', array_key_exists( 'shepherd-enquiries', apply_filters( 'wp_privacy_personal_data_erasers', array() ) ) );

// ---------- Editorial redesign (0.6.0) ----------
$reg = WP_Block_Type_Registry::get_instance();
foreach ( array( 'cover-story', 'latest-stories', 'long-read', 'breed-index', 'living-with-dogs', 'community-stories' ) as $b ) {
	$check( "editorial block registered: $b", $reg->is_registered( "shepherd-universe/$b" ) );
}
$check( 'newsletter form block registered', $reg->is_registered( 'shepherd/newsletter-form' ) );
$check( 'newsletter handler registered for visitors', has_action( 'admin_post_nopriv_su_newsletter' ) && has_action( 'admin_post_su_newsletter' ) );
$check( 'newsletter privacy exporter registered', array_key_exists( 'shepherd-newsletter', apply_filters( 'wp_privacy_personal_data_exporters', array() ) ) );
$check( 'newsletter privacy eraser registered', array_key_exists( 'shepherd-newsletter', apply_filters( 'wp_privacy_personal_data_erasers', array() ) ) );
// Kit wiring: hidden and inert until a Kit form ID is set; then forwards server-side.
$NL     = 'ShepherdCore\\Newsletter';
$nl_key = ( new ReflectionMethod( $NL, 'client_key' ) )->invoke( null );
$nl_rl  = static fn() => delete_transient( $nl_key );
$nl_sub = static fn() => count( get_posts( array( 'post_type' => 'su_subscriber', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) );
$nl_post = static function ( array $extra = array() ) use ( $NL ) {
	return array_merge( array( 'su_newsletter_nonce' => wp_create_nonce( 'su_newsletter' ), 'su_email' => 'Reader@Example.com', 'su_consent' => '1', 'website_url' => '' ), $NL::signed_time( time() - 10 ), $extra );
};
$subs0 = $nl_sub();
$prev_on = ShepherdCore\Modules::design_preview();
$check( 'newsletter: not connected without a Kit form ID', ! $NL::connected() && '' === $NL::kit_form_id() );
$check( 'newsletter module inactive until Kit is connected (band hides)', ! ShepherdCore\Modules::is_active( 'newsletter' ) );
$nl_off = do_blocks( '<!-- wp:shepherd/newsletter-form /-->' );
$check( 'newsletter form: hidden when not connected (or a labelled preview stub)', $prev_on ? str_contains( $nl_off, 'not connected to Kit' ) : '' === $nl_off );
$check( 'newsletter: unconnected submit stores nothing, sends nothing', 'off' === $NL::process( $nl_post() ) && $nl_sub() === $subs0 );
$check( 'newsletter: invalid Kit form IDs are rejected', '' === ( static function () use ( $NL ) { $f = static fn() => 'abc/../1'; add_filter( 'shepherd_core_kit_form_id', $f ); $v = $NL::kit_form_id(); remove_filter( 'shepherd_core_kit_form_id', $f ); return $v; } )() );

$kit_id = static fn( $id, $list ) => 'newsletter' === $list ? '1234567' : $id;
add_filter( 'shepherd_core_kit_form_id', $kit_id, 10, 2 );
$check( 'newsletter: connected with a Kit form ID; module active', $NL::connected() && ShepherdCore\Modules::is_active( 'newsletter' ) && ! $NL::connected( 'checklist' ) );
$nl = do_blocks( '<!-- wp:shepherd/newsletter-form /-->' );
$check( 'newsletter form has nonce, honeypot and required consent', str_contains( $nl, 'su_newsletter_nonce' ) && str_contains( $nl, 'website_url' ) && (bool) preg_match( '/type="checkbox"[^>]*required/', $nl ) );
$check( 'newsletter form exposes no Kit URL or key in the page', ! str_contains( $nl, 'kit.com' ) && ! preg_match( '/api[_-]?key/i', $nl ) );

// Stub Kit: record requests, reply as told. Nothing leaves the machine.
$kit_calls = array();
$kit_reply = array( 'response' => array( 'code' => 200 ), 'body' => '{"status":"success"}' );
$kit_stub  = static function ( $pre, $args, $url ) use ( &$kit_calls, &$kit_reply ) {
	if ( ! str_contains( $url, 'kit.com' ) ) { return $pre; }
	$kit_calls[] = array( 'url' => $url, 'args' => $args );
	return is_wp_error( $kit_reply ) ? $kit_reply : array_merge( array( 'headers' => array(), 'cookies' => array() ), $kit_reply );
};
add_filter( 'pre_http_request', $kit_stub, 10, 3 );
add_filter( 'shepherd_core_kit_live', '__return_true' );
$nl_rl(); $st = $NL::process( $nl_post() );
$c = $kit_calls[0] ?? array( 'url' => '', 'args' => array( 'body' => array() ) );
$check( 'newsletter: success -> joined', 'joined' === $st, $st );
$check( 'newsletter: posts to the Kit form endpoint', 'https://app.kit.com/forms/1234567/subscriptions' === $c['url'] && 'POST' === ( $c['args']['method'] ?? '' ), $c['url'] );
$check( 'newsletter: sends only email_address, lowercased', array( 'email_address' => 'reader@example.com' ) === $c['args']['body'] );
$check( 'newsletter: connected signups are not stored in WordPress', $nl_sub() === $subs0 );
foreach ( array(
	'JSON failed'  => array( 'response' => array( 'code' => 200 ), 'body' => '{"status":"failed"}' ),
	'HTTP 500'     => array( 'response' => array( 'code' => 500 ), 'body' => 'oops' ),
	'HTTP 404'     => array( 'response' => array( 'code' => 404 ), 'body' => '' ),
	'network error' => new WP_Error( 'http_request_failed', 'timeout' ),
) as $label => $reply ) {
	$kit_reply = $reply; $nl_rl();
	$check( "newsletter: Kit $label -> retry (no false success)", 'retry' === $NL::process( $nl_post() ) );
}
$kit_reply = array( 'response' => array( 'code' => 200 ), 'body' => '{"status":"success"}' );
$n = count( $kit_calls ); $nl_rl();
$check( 'newsletter: honeypot looks joined, nothing sent', 'joined' === $NL::process( $nl_post( array( 'website_url' => 'x' ) ) ) && count( $kit_calls ) === $n );
$nl_rl();
$check( 'newsletter: bad email or missing consent -> error, nothing sent', 'error' === $NL::process( $nl_post( array( 'su_email' => 'nope' ) ) ) && 'error' === $NL::process( $nl_post( array( 'su_consent' => '' ) ) ) && count( $kit_calls ) === $n );
$check( 'newsletter: bad nonce -> error', 'error' === $NL::process( $nl_post( array( 'su_newsletter_nonce' => 'x' ) ) ) );
remove_filter( 'shepherd_core_kit_live', '__return_true' );
$nl_rl(); $n = count( $kit_calls );
$st = $NL::process( $nl_post() );
$check( 'newsletter: local environment never calls Kit by default', 'local' !== wp_get_environment_type() || ( 'joined' === $st && count( $kit_calls ) === $n ), "state=$st calls=" . ( count( $kit_calls ) - $n ) );
$nl_rl();
remove_filter( 'pre_http_request', $kit_stub, 10 );
remove_filter( 'shepherd_core_kit_form_id', $kit_id, 10 );
$check( 'subscriber post type is not public', ! get_post_type_object( 'su_subscriber' )->public );
$home = do_blocks( file_get_contents( get_theme_file_path( 'templates/front-page.html' ) ) );
$check( 'editorial homepage renders exactly one h1', 1 === substr_count( $home, '<h1' ) );
$check( 'editorial homepage does not repeat a story link in two lead slots', 1 === substr_count( $home, 'class="su-longread"' ) );
$home_main = preg_replace( '/<footer.*$/s', '', $home );
$check( 'homepage has no eyebrow labels above headings', ! str_contains( $home_main, 'su-ed-kicker' ) && ! str_contains( $home_main, 'is-style-eyebrow' ) );
$check( 'homepage has no arrow glyphs on links', ! str_contains( $home_main, '→' ) );
$check( 'homepage has no middle-dot meta strings', ! str_contains( $home_main, ' · ' ) );
$check( 'homepage has no decorative 01/02 numbering', ! str_contains( $home_main, 'su-latest__num' ) );
$check( 'homepage headings carry no single-word italic accent', ! preg_match( '/<h[12][^>]*>[^<]*<em/', $home_main ) );
$check( 'Living with dogs shows a licensed photo in every pillar', 3 <= substr_count( preg_match( '/class="su-living".*?(?=class="[^"]*su-community)/s', $home_main, $su_m ) ? $su_m[0] : '', '<img' ) );
$css = file_get_contents( get_theme_file_path( 'assets/css/editorial.css' ) ) . file_get_contents( get_theme_file_path( 'assets/css/theme.css' ) );
$check( 'theme CSS sets no all-caps labels', ! str_contains( $css, 'text-transform: uppercase' ) && ! str_contains( (string) file_get_contents( get_theme_file_path( 'theme.json' ) ), '"uppercase"' ) );
$check( 'Films moment runs only without reduced motion and where supported', (bool) preg_match( '/@supports \(animation-timeline: view\(\)\)\s*\{\s*@media \(prefers-reduced-motion: no-preference\)/', $css ) );
$check( 'empty editorial band renders nothing', '' === Shepherd_Universe_Editorial::drop_empty_band( '<section class="wp-block-group su-band"><div></div></section>', array( 'attrs' => array( 'className' => 'su-band' ) ) ) );

// ---------- Local author photos (no Gravatar) ----------
$editor_id = (int) get_post_field( 'post_author', get_posts( array( 'numberposts' => 1 ) )[0] );
$default   = ShepherdCore\Avatars::default_url();
$check( 'avatar: no author photo falls back to the local monogram', get_avatar_url( $editor_id ) === $default );
$check( 'avatar: a guest email never produces a Gravatar URL', ! str_contains( get_avatar_url( 'reader@example.test' ), 'gravatar' ) );
$guest = new WP_Comment( (object) array( 'comment_ID' => 0, 'user_id' => 0, 'comment_author_email' => 'reader@example.test' ) );
$check( 'avatar: a guest comment uses the local monogram', get_avatar_url( $guest ) === $default );
$img_id = (int) ( get_posts( array( 'post_type' => 'attachment', 'post_mime_type' => 'image', 'numberposts' => 1, 'fields' => 'ids' ) )[0] ?? 0 );
$had    = get_user_meta( $editor_id, ShepherdCore\Avatars::META, true );
if ( $img_id ) {
	update_user_meta( $editor_id, ShepherdCore\Avatars::META, $img_id );
	$check( 'avatar: an author photo from the Media Library is used', get_avatar_url( $editor_id ) === wp_get_attachment_image_url( $img_id, 'thumbnail' ) );
	$check( 'avatar: large sizes use the medium image', get_avatar_url( $editor_id, array( 'size' => 300 ) ) === wp_get_attachment_image_url( $img_id, 'medium' ) );
	$check( 'avatar: author photo also used for the post object (author box)', get_avatar_url( get_posts( array( 'numberposts' => 1, 'author' => $editor_id ) )[0] ) === wp_get_attachment_image_url( $img_id, 'thumbnail' ) );
}
update_user_meta( $editor_id, ShepherdCore\Avatars::META, PHP_INT_MAX );
$check( 'avatar: a deleted or non-image attachment falls back to the monogram', get_avatar_url( $editor_id ) === $default );
// Profile save: nonce and capabilities are enforced.
$prev_user = get_current_user_id();
$admins    = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ids' ) );
if ( $img_id && $admins ) {
	wp_set_current_user( (int) $admins[0] );
	$_POST = array( 'su_author_photo' => (string) $img_id, 'su_author_photo_nonce' => 'bad' );
	delete_user_meta( $editor_id, ShepherdCore\Avatars::META );
	ShepherdCore\Avatars::save( $editor_id );
	$check( 'avatar save: rejected without a valid nonce', '' === get_user_meta( $editor_id, ShepherdCore\Avatars::META, true ) );
	$_POST['su_author_photo_nonce'] = wp_create_nonce( 'su_author_photo' );
	ShepherdCore\Avatars::save( $editor_id );
	$check( 'avatar save: an image is stored with a valid nonce', (int) get_user_meta( $editor_id, ShepherdCore\Avatars::META, true ) === $img_id );
	$_POST['su_author_photo'] = (string) get_posts( array( 'numberposts' => 1, 'fields' => 'ids' ) )[0];
	ShepherdCore\Avatars::save( $editor_id );
	$check( 'avatar save: a non-image ID clears the photo', '' === get_user_meta( $editor_id, ShepherdCore\Avatars::META, true ) );
	$subs = get_users( array( 'role__in' => array( 'su_member', 'subscriber' ), 'number' => 1, 'fields' => 'ids' ) );
	if ( $subs ) {
		wp_set_current_user( (int) $subs[0] );
		$_POST = array( 'su_author_photo' => (string) $img_id, 'su_author_photo_nonce' => wp_create_nonce( 'su_author_photo' ) );
		ShepherdCore\Avatars::save( $editor_id );
		$check( "avatar save: a member cannot set another user's photo", '' === get_user_meta( $editor_id, ShepherdCore\Avatars::META, true ) );
	}
	$_POST = array();
	wp_set_current_user( $prev_user );
}
$check( 'Rank Math profile SEO box is off (its script blocks saving profiles)', 'off' === ( get_option( 'rank-math-options-titles' )['author_add_meta_box'] ?? '' ) );
// Restore the author's real setting.
$had ? update_user_meta( $editor_id, ShepherdCore\Avatars::META, $had ) : delete_user_meta( $editor_id, ShepherdCore\Avatars::META );

// ---------- Environment guard ----------
$sent = wp_mail( 'someone@example.test', 'Test', 'Body' );
$check( 'local environment suppresses outgoing email (wp_mail short-circuited)', $sent && has_filter( 'pre_wp_mail' ) );

// ---------- Cleanup ----------
require_once ABSPATH . 'wp-admin/includes/user.php';
foreach ( $created as $uid ) {
	wp_delete_user( $uid );
}

WP_CLI::log( "\n$pass passed, $fail failed" );
if ( $fail ) {
	WP_CLI::halt( 1 );
}
