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
		'allow' => array( 'read', 'su_manage_own_dogs' ),
		'deny'  => array( 'edit_posts', 'upload_files', 'moderate_comments', 'list_users', 'manage_options', 'su_moderate_community', 'su_submit_listings', 'su_manage_leads' ),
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
$check( 'su-requires-store hidden while WooCommerce inactive (preview off)', '' === $sv( 'su-requires-store', '<section>x</section>' ) );
$check( 'su-requires-partners shown (always active)', '' !== $sv( 'su-requires-partners', '<section>x</section>' ) );
$check( 'su-preview-only hidden when preview off', '' === $sv( 'su-preview-only', '<section>x</section>' ) );
$check( 'unknown module is treated as inactive', '' === $sv( 'su-requires-nonsense', '<section>x</section>' ) );
update_option( 'su_design_preview', 1 );
$check( 'su-preview-only shown when preview on (local)', '' !== $sv( 'su-preview-only', '<section>x</section>' ) );
update_option( 'su_design_preview', $preview );

$check( 'checkout is disabled', false === ShepherdCore\Modules::checkout_enabled() );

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
